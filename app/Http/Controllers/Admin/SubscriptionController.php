<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubscriptionRequest;
use App\Models\Subscription;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function edit(Subscription $subscription): View
    {
        return view('admin.subscriptions.edit', compact('subscription'));
    }

    public function update(SubscriptionRequest $request, Subscription $subscription): RedirectResponse
    {
        $subscription->update($request->validated());

        return redirect()->route('admin.users.show', $subscription->user_id)
            ->with('status', 'Langganan diperbarui.');
    }

    public function destroy(Subscription $subscription): RedirectResponse
    {
        $userId = $subscription->user_id;
        $subscription->delete();

        return redirect()->route('admin.users.show', $userId)->with('status', 'Langganan dihapus.');
    }
}