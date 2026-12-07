<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubscriptionRequest;
use App\Models\Subscription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function index(Request $request): View
    {
        $subscriptions = $request->user()->subscriptions()
            ->orderByRaw("CASE status WHEN 'active' THEN 0 WHEN 'paused' THEN 1 ELSE 2 END")
            ->orderBy('next_billing_date')
            ->get();

        $active = $subscriptions->where('status', 'active');
        $monthlyTotal = $active->sum(fn ($s) => $s->monthly_cost);

        return view('subscriptions.index', [
            'subscriptions' => $subscriptions,
            'monthlyTotal' => $monthlyTotal,
            'yearlyTotal' => $monthlyTotal * 12,
            'dueSoonCount' => $active->filter(fn ($s) => $s->is_overdue || $s->is_due_soon)->count(),
        ]);
    }

    public function create(): View
    {
        return view('subscriptions.create', ['subscription' => new Subscription([
            'billing_cycle' => 'monthly',
            'status' => 'active',
            'remind_days_before' => 3,
            'next_billing_date' => today(),
        ])]);
    }

    public function store(SubscriptionRequest $request): RedirectResponse
    {
        $request->user()->subscriptions()->create($request->validated());

        return redirect()->route('subscriptions.index')->with('status', 'Langganan ditambahkan.');
    }

    public function edit(Request $request, Subscription $subscription): View
    {
        $this->own($request, $subscription);

        return view('subscriptions.edit', compact('subscription'));
    }

    public function update(SubscriptionRequest $request, Subscription $subscription): RedirectResponse
    {
        $this->own($request, $subscription);
        $subscription->update($request->validated());

        return redirect()->route('subscriptions.index')->with('status', 'Langganan diperbarui.');
    }

    public function destroy(Request $request, Subscription $subscription): RedirectResponse
    {
        $this->own($request, $subscription);
        $subscription->delete();

        return redirect()->route('subscriptions.index')->with('status', 'Langganan dihapus.');
    }

    public function pay(Request $request, Subscription $subscription): RedirectResponse
    {
        $this->own($request, $subscription);
        abort_unless($subscription->status === 'active', 422);

        DB::transaction(function () use ($subscription) {
            // SESUAIKAN dengan tabel transaksimu:
            // \App\Models\Transaction::create([
            //     'user_id' => $subscription->user_id,
            //     'type' => 'expense',
            //     'amount' => $subscription->amount,
            //     'description' => 'Langganan: '.$subscription->name,
            //     'category' => $subscription->category,
            //     'date' => $subscription->next_billing_date,
            // ]);

            $subscription->update([
                'next_billing_date' => $subscription->billing_cycle->advance($subscription->next_billing_date),
            ]);
        });

        return back()->with('status', "{$subscription->name} ditandai sudah dibayar.");
    }

    private function own(Request $request, Subscription $subscription): void
    {
        abort_unless($subscription->user_id === $request->user()->id, 403);
    }
}