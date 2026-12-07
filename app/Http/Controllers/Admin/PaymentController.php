<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $base = Payment::query()->when($request->status, fn ($q, $s) => $q->where('status', $s));

        return view('admin.payments.index', [
            'payments'  => (clone $base)->with('user')->latest()->paginate(20)->withQueryString(),
            'paidTotal' => (clone $base)->where('status', 'paid')->sum('amount'),
        ]);
    }

    public function store(Request $request, User $user): RedirectResponse
    {
        $request->merge(['amount' => preg_replace('/\D/', '', (string) $request->input('amount'))]);

        $data = $request->validate([
            'amount'    => ['required', 'integer', 'min:0'],
            'status'    => ['required', Rule::in(array_keys(Payment::STATUSES))],
            'method'    => ['nullable', 'string', 'max:50'],
            'reference' => ['nullable', 'string', 'max:100'],
            'paid_at'   => ['nullable', 'date'],
            'notes'     => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['status'] === 'paid' && empty($data['paid_at'])) {
            $data['paid_at'] = now();
        }

        $payment = $user->payments()->create($data);
        $this->activatePlanIfNeeded($payment);

        return back()->with('success', $payment->status === 'paid'
            ? 'Pembayaran dicatat dan paket Pro diaktifkan.'
            : 'Pembayaran dicatat.');
    }

    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Payment::STATUSES))],
        ]);

        $wasPaid = $payment->status === 'paid';

        if ($data['status'] === 'paid' && ! $payment->paid_at) {
            $data['paid_at'] = now();
        }

        $payment->update($data);

        if (! $wasPaid) {
            $this->activatePlanIfNeeded($payment);
        }

        return back()->with('success', 'Status pembayaran diperbarui.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $payment->delete();

        return back()->with('success', 'Catatan pembayaran dihapus.');
    }

    /** Pembayaran yang lunas mengaktifkan/memperpanjang paket Pro user. */
    private function activatePlanIfNeeded(Payment $payment): void
    {
        if ($payment->status === 'paid') {
            $payment->user->activatePlan((int) config('billing.months', 1));
        }
    }
}