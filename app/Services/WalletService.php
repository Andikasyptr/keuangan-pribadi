<?php

namespace App\Services;

use App\Models\{Category, Transaction, Transfer, User, Wallet};
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WalletService
{
    public function ensureDefaults(User $user): void
    {
        if (!$user->wallets()->exists()) {
            Wallet::seedDefaults($user);
        }
    }

    /** Kantong cash tujuan tarik tunai (dibuat otomatis bila belum ada). */
    public function cashWallet(User $user): Wallet
    {
        $this->ensureDefaults($user);
        return $user->wallets()->where('type', 'cash')->orderBy('id')->first()
            ?? $user->wallets()->create(['name' => 'Cash', 'type' => 'cash', 'color' => '#f59e0b']);
    }

    /** Kantong bawaan untuk transaksi otomatis (mis. setoran target tabungan). */
    public function defaultWallet(User $user): Wallet
    {
        $this->ensureDefaults($user);
        return $user->wallets()->where('type', 'bank')->orderBy('id')->first()
            ?? $user->wallets()->orderBy('id')->first();
    }

    /** Semua kantong beserta atribut ->balance. */
    public function balances(User $user): Collection
    {
        $this->ensureDefaults($user);

        $sum = fn ($q, $col) => $q->selectRaw("$col as k, SUM(amount) as t")->groupBy($col)->pluck('t', 'k');

        $income  = $sum($user->transactions()->where('type', 'income'), 'wallet_id');
        $expense = $sum($user->transactions()->where('type', 'expense'), 'wallet_id');
        $in      = $sum($user->transfers(), 'to_wallet_id');
        $out     = $sum($user->transfers(), 'from_wallet_id');

        return $user->wallets()->orderBy('id')->get()->each(function (Wallet $w) use ($income, $expense, $in, $out) {
            $w->setAttribute('balance',
                (float) $w->opening_balance
                + (float) ($income[$w->id] ?? 0) - (float) ($expense[$w->id] ?? 0)
                + (float) ($in[$w->id] ?? 0) - (float) ($out[$w->id] ?? 0)
            );
        });
    }

    /**
     * Pindahkan saldo antar kantong. Biaya admin (opsional) dicatat sebagai pengeluaran di kantong sumber.
     * Jenis "withdrawal" otomatis bila tujuan = Cash dan sumber bukan Cash.
     */
    public function transfer(User $user, Wallet $from, Wallet $to, float $amount, string $date,
                             ?string $note = null, float $fee = 0, string $errorKey = 'from_wallet_id'): Transfer
    {
        $available = (float) $this->balances($user)->firstWhere('id', $from->id)->balance;
        if ($available + 0.001 < $amount + $fee) {
            throw ValidationException::withMessages([
                $errorKey => "Saldo {$from->name} tidak cukup. Tersedia " . rupiah($available) . ', dibutuhkan ' . rupiah($amount + $fee) . '.',
            ]);
        }

        $kind = ($to->type === 'cash' && $from->type !== 'cash') ? 'withdrawal' : 'transfer';

        return DB::transaction(function () use ($user, $from, $to, $amount, $date, $note, $fee, $kind) {
            $feeTxId = null;
            if ($fee > 0) {
                $cat = Category::firstOrCreate(
                    ['user_id' => $user->id, 'name' => 'Biaya Admin & Bank', 'type' => 'expense'],
                    ['bucket' => 'needs', 'color' => '#94a3b8']
                );
                $feeTxId = Transaction::create([
                    'user_id' => $user->id, 'wallet_id' => $from->id, 'category_id' => $cat->id,
                    'type' => 'expense', 'amount' => $fee, 'transaction_date' => $date,
                    'description' => 'Biaya ' . ($kind === 'withdrawal' ? 'tarik tunai' : 'transfer') . ": {$from->name} → {$to->name}",
                ])->id;
            }

            return Transfer::create([
                'user_id' => $user->id, 'from_wallet_id' => $from->id, 'to_wallet_id' => $to->id,
                'amount' => $amount, 'fee' => $fee, 'fee_transaction_id' => $feeTxId,
                'kind' => $kind, 'transfer_date' => $date, 'note' => $note,
            ]);
        });
    }
}