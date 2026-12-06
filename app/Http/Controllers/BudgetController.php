<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    private function month(Request $r): Carbon
    {
        $r->validate(['month' => 'nullable|date_format:Y-m']);
        return Carbon::createFromFormat('Y-m-d', ($r->month ?? now()->format('Y-m')) . '-01')->startOfMonth();
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $month = $this->month($request);

        return view('budgets.index', [
            'month' => $month,
            'categories' => $user->categories()->where('type', 'expense')->orderBy('name')->get()->groupBy('bucket'),
            'budgets' => $user->budgets()->where('month', $month->toDateString())->pluck('amount', 'category_id'),
            'spent' => $user->transactions()->forMonth($month)->where('type', 'expense')
                ->selectRaw('category_id, SUM(amount) as t')->groupBy('category_id')->pluck('t', 'category_id'),
            'income' => (float) $user->transactions()->forMonth($month)->where('type', 'income')->sum('amount'),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $month = $this->month($request);
        $request->validate(['budgets' => 'array', 'budgets.*' => 'nullable|numeric|min:0']);

        $valid = $user->categories()->where('type', 'expense')->pluck('id')->all();
        foreach ($request->input('budgets', []) as $categoryId => $amount) {
            if (!in_array((int) $categoryId, $valid, true)) continue;
            $key = ['user_id' => $user->id, 'category_id' => $categoryId, 'month' => $month->toDateString()];
            ((float) $amount) > 0
                ? Budget::updateOrCreate($key, ['amount' => $amount])
                : Budget::where($key)->delete();
        }

        return redirect()->route('budgets.index', ['month' => $month->format('Y-m')])->with('success', 'Anggaran disimpan.');
    }
}