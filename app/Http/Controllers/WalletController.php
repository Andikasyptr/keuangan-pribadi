<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WalletController extends Controller
{
    public function __construct(private WalletService $service) {}

    public function index(Request $request)
    {
        $user = $request->user();
        return view('wallets.index', [
            'wallets' => $this->service->balances($user),
            'transfers' => $user->transfers()->with(['from', 'to'])->latest('transfer_date')->latest('id')->limit(20)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60', Rule::unique('wallets')->where('user_id', $request->user()->id)],
            'type' => 'required|in:bank,cash,ewallet',
            'opening_balance' => 'nullable|numeric|min:0',
            'color' => 'required|regex:/^#[0-9a-fA-F]{6}$/',
        ]);
        $data['opening_balance'] = $data['opening_balance'] ?? 0;

        $request->user()->wallets()->create($data);
        return back()->with('success', 'Kantong ditambahkan.');
    }

    public function update(Request $request, Wallet $wallet)
    {
        abort_unless($wallet->user_id === $request->user()->id, 403);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60', Rule::unique('wallets')->where('user_id', $request->user()->id)->ignore($wallet->id)],
            'opening_balance' => 'required|numeric|min:0',
        ]);
        $wallet->update($data);
        return back()->with('success', 'Kantong diperbarui.');
    }

    public function destroy(Request $request, Wallet $wallet)
    {
        abort_unless($wallet->user_id === $request->user()->id, 403);

        $used = $wallet->transactions()->exists()
            || $request->user()->transfers()->where(fn ($q) => $q->where('from_wallet_id', $wallet->id)->orWhere('to_wallet_id', $wallet->id))->exists();

        if ($used) {
            return back()->withErrors(['wallet' => 'Kantong sudah punya riwayat transaksi/perpindahan, tidak bisa dihapus.']);
        }
        $wallet->delete();
        return back()->with('success', 'Kantong dihapus.');
    }
}