<?php

namespace App\Http\Controllers;

use App\Models\{Transaction, Wallet};
use App\Services\WalletService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function __construct(private WalletService $wallets) {}

    public function index(Request $request)
    {
        $request->validate(['month' => 'nullable|date_format:Y-m', 'type' => 'nullable|in:income,expense', 'category_id' => 'nullable|integer', 'wallet_id' => 'nullable|integer']);
        $user  = $request->user();
        $month = Carbon::createFromFormat('Y-m-d', ($request->month ?? now()->format('Y-m')) . '-01')->startOfMonth();

        $q = $user->transactions()->with(['category', 'wallet'])->forMonth($month)
            ->when($request->type, fn ($q, $t) => $q->where('type', $t))
            ->when($request->category_id, fn ($q, $c) => $q->where('category_id', $c))
            ->when($request->wallet_id, fn ($q, $w) => $q->where('wallet_id', $w));

        return view('transactions.index', [
            'month' => $month,
            'income' => (clone $q)->where('type', 'income')->sum('amount'),
            'expense' => (clone $q)->where('type', 'expense')->sum('amount'),
            'transactions' => $q->latest('transaction_date')->latest('id')->paginate(15)->withQueryString(),
            'categories' => $user->categories()->orderBy('name')->get(),
            'wallets' => $this->wallets->balances($user),
        ]);
    }

    public function create(Request $request)
    {
        return view('transactions.create', $this->formData($request));
    }

    public function store(Request $request)
    {
        if ($request->boolean('is_withdrawal')) {
            return $this->withdraw($request);
        }

        $request->user()->transactions()->create($request->validate($this->rules($request)));
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil disimpan.');
    }

    public function edit(Request $request, Transaction $transaction)
    {
        $this->own($request, $transaction);
        return view('transactions.edit', $this->formData($request) + ['transaction' => $transaction]);
    }

    public function update(Request $request, Transaction $transaction)
    {
        $this->own($request, $transaction);
        $transaction->update($request->validate($this->rules($request)));
        return redirect()->route('transactions.index')->with('success', 'Transaksi diperbarui.');
    }

    public function destroy(Request $request, Transaction $transaction)
    {
        $this->own($request, $transaction);
        $transaction->delete();
        return back()->with('success', 'Transaksi dihapus.');
    }

    /** Tarik tunai: pindahkan saldo rekening ke kantong Cash (bukan pengeluaran). */
    private function withdraw(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'wallet_id' => ['required', Rule::exists('wallets', 'id')->where('user_id', $user->id)],
            'amount' => 'required|numeric|min:1|max:999999999999',
            'fee' => 'nullable|numeric|min:0',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string|max:255',
        ]);

        $from = Wallet::findOrFail($data['wallet_id']);
        $cash = $this->wallets->cashWallet($user);

        if ($from->id === $cash->id) {
            throw ValidationException::withMessages(['wallet_id' => 'Pilih rekening sumber, bukan kantong Cash.']);
        }

        $this->wallets->transfer($user, $from, $cash, (float) $data['amount'], $data['transaction_date'],
            $data['description'] ?? null, (float) ($data['fee'] ?? 0), 'wallet_id');

        return redirect()->route('wallets.index')
            ->with('success', 'Tarik tunai ' . rupiah($data['amount']) . " dari {$from->name} dipindahkan ke {$cash->name}.");
    }

    private function formData(Request $request): array
    {
        $user = $request->user();
        return [
            'categories' => $user->categories()->orderBy('name')->get(),
            'wallets' => $this->wallets->balances($user),
            'defaultWalletId' => $this->wallets->defaultWallet($user)->id,
        ];
    }

    private function own(Request $r, Transaction $t): void
    {
        abort_unless($t->user_id === $r->user()->id, 403);
    }

    private function rules(Request $r): array
    {
        return [
            'type' => 'required|in:income,expense',
            'wallet_id' => ['required', Rule::exists('wallets', 'id')->where('user_id', $r->user()->id)],
            'category_id' => ['required', Rule::exists('categories', 'id')->where('user_id', $r->user()->id)->where('type', $r->type)],
            'amount' => 'required|numeric|min:1|max:999999999999',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string|max:255',
            'payment_method' => 'nullable|string|max:50',
        ];
    }
}