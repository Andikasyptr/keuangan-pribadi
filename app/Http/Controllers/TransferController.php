<?php

namespace App\Http\Controllers;

use App\Models\{Transaction, Transfer, Wallet};
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TransferController extends Controller
{
    public function __construct(private WalletService $service) {}

    public function store(Request $request)
    {
        $user = $request->user();
        $owned = Rule::exists('wallets', 'id')->where('user_id', $user->id);

        $data = $request->validate([
            'from_wallet_id' => ['required', $owned],
            'to_wallet_id' => ['required', 'different:from_wallet_id', $owned],
            'amount' => 'required|numeric|min:1|max:999999999999',
            'fee' => 'nullable|numeric|min:0',
            'transfer_date' => 'required|date',
            'note' => 'nullable|string|max:255',
        ]);

        $this->service->transfer($user, Wallet::findOrFail($data['from_wallet_id']), Wallet::findOrFail($data['to_wallet_id']),
            (float) $data['amount'], $data['transfer_date'], $data['note'] ?? null, (float) ($data['fee'] ?? 0));

        return back()->with('success', 'Saldo berhasil dipindahkan.');
    }

    public function destroy(Request $request, Transfer $transfer)
    {
        abort_unless($transfer->user_id === $request->user()->id, 403);

        DB::transaction(function () use ($transfer) {
            $feeId = $transfer->fee_transaction_id;
            $transfer->delete();
            if ($feeId) Transaction::whereKey($feeId)->delete();
        });

        return back()->with('success', 'Perpindahan dibatalkan.');
    }
}