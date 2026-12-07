<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $planPayments = $user->payments()->whereNull('subscription_id');

        return view('billing.index', [
            'user' => $user,
            'price' => config('billing.price'),
            'months' => config('billing.months'),
            'bank' => config('billing.bank'),
            'payments' => (clone $planPayments)->latest()->get(),
            'hasPending' => (clone $planPayments)->where('status', 'pending')->exists(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->payments()->whereNull('subscription_id')->where('status', 'pending')->exists()) {
            return back()->with('success', 'Pembayaranmu sedang menunggu konfirmasi admin.');
        }

        $data = $request->validate([
            'method' => ['required', 'string', 'max:50'],
            'reference' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $user->payments()->create($data + [
            'amount' => config('billing.price'),
            'status' => 'pending',
        ]);

        return back()->with('success', 'Terima kasih! Admin akan mengonfirmasi pembayaranmu.');
    }
}