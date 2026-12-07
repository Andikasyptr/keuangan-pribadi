<?php

namespace App\Http\Controllers;

use App\Services\FinancialCheckupService;
use App\Services\WalletService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, FinancialCheckupService $checkup, WalletService $walletService)
    {
        $user = $request->user();

        // Admin punya dashboard sendiri
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $request->validate(['month' => 'nullable|date_format:Y-m']);
        $month = Carbon::createFromFormat('Y-m-d', ($request->month ?? now()->format('Y-m')) . '-01')->startOfMonth();

        $sum = fn ($type, $m) => (float) $user->transactions()->forMonth($m)->where('type', $type)->sum('amount');

        $income  = $sum('income', $month);
        $expense = $sum('expense', $month);
        $savings = (float) $user->transactions()->forMonth($month)->where('type', 'expense')
            ->whereHas('category', fn ($q) => $q->where('bucket', 'savings'))->sum('amount');

        $byCategory = $user->transactions()->forMonth($month)->where('type', 'expense')->with('category')->get()
            ->groupBy('category_id')
            ->map(fn ($g) => ['name' => $g->first()->category->name, 'color' => $g->first()->category->color, 'total' => $g->sum('amount')])
            ->sortByDesc('total')->values();

        $trend = collect(range(5, 0))->map(function ($i) use ($month, $sum) {
            $m = $month->copy()->subMonths($i);
            return ['label' => $m->translatedFormat('M y'), 'income' => $sum('income', $m), 'expense' => $sum('expense', $m)];
        });

        return view('dashboard', [
            'month' => $month, 'income' => $income, 'expense' => $expense, 'savings' => $savings,
            'balance' => $income - $expense,
            'byCategory' => $byCategory, 'trend' => $trend,
            'recent' => $user->transactions()->with('category')->latest('transaction_date')->latest('id')->limit(6)->get(),
            'goals' => $user->goals()->withSum('contributions as saved_amount', 'amount')->orderBy('target_date')->limit(3)->get(),
            'checkup' => $checkup->analyze($user, $month),
            'wallets' => $walletService->balances($user),
        ]);
    }
}