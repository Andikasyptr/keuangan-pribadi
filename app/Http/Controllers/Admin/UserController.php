<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ProActivatedMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->when($request->q, fn ($q, $s) => $q->where(
                fn ($w) => $w->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%")
            ))
            ->withCount('subscriptions')
            ->withSum(['payments as paid_total' => fn ($q) => $q->where('status', 'paid')], 'amount')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user): View
    {
        return view('admin.users.show', [
            'user'     => $user,
            'payments' => $user->payments()->latest()->get(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(['user', 'admin'])],
            'plan' => ['required', Rule::in(array_keys(User::PLANS))],
            'plan_expires_at' => ['nullable', 'date'],
        ]);

        if ($user->is($request->user()) && $data['role'] !== 'admin') {
            return back()->withErrors(['role' => 'Kamu tidak bisa menurunkan role akunmu sendiri.']);
        }

        $user->forceFill($data)->save();

        return back()->with('status', 'Akun diperbarui.');
    }

    public function grantPlan(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'months' => ['required', 'integer', 'min:1', 'max:36'],
        ]);

        $months = (int) $data['months'];
        $user->activatePlan($months);
        $user->refresh();

        $expiresAtFormatted = optional($user->plan_expires_at)->translatedFormat('d F Y');
        $statusMessage = "Paket Pro {$user->name} aktif" . ($expiresAtFormatted ? " sampai {$expiresAtFormatted}" : '') . '.';

        try {
            Mail::to($user->email)->send(new ProActivatedMail(
                user: $user,
                months: $months,
                expiresAtFormatted: $expiresAtFormatted,
            ));

            return back()->with('success', "{$statusMessage} Email konfirmasi telah dikirim ke {$user->email}.");
        // // } catch (\Throwable $e) {
        // //     Log::error('Gagal mengirim email aktivasi Pro: ' . $e->getMessage(), [
        // //         'user_id' => $user->id,
        // //         'email'   => $user->email,
        // //     ]);

        //     return back()->with('success', "{$statusMessage} Namun email notifikasi gagal dikirim (cek konfigurasi MAIL di server).");
        // }
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email aktivasi Pro: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'email'   => $user->email,
            ]);

            return back()->with('success', "{$statusMessage} Gagal kirim email: " . $e->getMessage());
        }
    }

    public function revokePlan(User $user): RedirectResponse
    {
        $user->forceFill([
            'plan'            => 'free',
            'plan_expires_at' => null,
        ])->save();

        return back()->with('success', "Paket Pro {$user->name} dicabut, kembali ke Free.");
    }
}