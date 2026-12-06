<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['month' => 'nullable|date_format:Y-m', 'type' => 'nullable|in:income,expense', 'category_id' => 'nullable|integer']);
        $user  = $request->user();
        $month = Carbon::createFromFormat('Y-m-d', ($request->month ?? now()->format('Y-m')) . '-01')->startOfMonth();

        $q = $user->transactions()->with('category')->forMonth($month)
            ->when($request->type, fn ($q, $t) => $q->where('type', $t))
            ->when($request->category_id, fn ($q, $c) => $q->where('category_id', $c));

        return view('transactions.index', [
            'month' => $month,
            'income' => (clone $q)->where('type', 'income')->sum('amount'),
            'expense' => (clone $q)->where('type', 'expense')->sum('amount'),
            'transactions' => $q->latest('transaction_date')->latest('id')->paginate(15)->withQueryString(),
            'categories' => $user->categories()->orderBy('name')->get(),
        ]);
    }

    public function create(Request $request)
    {
        return view('transactions.create', ['categories' => $request->user()->categories()->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $request->user()->transactions()->create($request->validate($this->rules($request)));
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil disimpan.');
    }

    public function edit(Request $request, Transaction $transaction)
    {
        $this->own($request, $transaction);
        return view('transactions.edit', [
            'transaction' => $transaction,
            'categories' => $request->user()->categories()->orderBy('name')->get(),
        ]);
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

    private function own(Request $r, Transaction $t): void
    {
        abort_unless($t->user_id === $r->user()->id, 403);
    }

    private function rules(Request $r): array
    {
        return [
            'type' => 'required|in:income,expense',
            'category_id' => ['required', Rule::exists('categories', 'id')->where('user_id', $r->user()->id)->where('type', $r->type)],
            'amount' => 'required|numeric|min:1|max:999999999999',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string|max:255',
            'payment_method' => 'nullable|string|max:50',
        ];
    }
}