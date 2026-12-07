<?php

namespace App\Http\Controllers;

use App\Models\{Category, Goal, Transaction};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GoalController extends Controller
{
    public function index(Request $request)
    {
        return view('goals.index', [
            'goals' => $request->user()->goals()->withSum('contributions as saved_amount', 'amount')->orderBy('target_date')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:80',
            'target_amount' => 'required|numeric|min:1',
            'target_date' => 'required|date|after:today',
            'notes' => 'nullable|string|max:500',
            'is_emergency_fund' => 'nullable|boolean',
        ]);
        $data['is_emergency_fund'] = $request->boolean('is_emergency_fund');
        $request->user()->goals()->create($data);
        return back()->with('success', 'Target tabungan dibuat.');
    }

    public function contribute(Request $request, Goal $goal)
    {
        abort_unless($goal->user_id === $request->user()->id, 403);
        $data = $request->validate([
            'amount' => 'required|numeric|min:1',
            'contributed_at' => 'required|date',
            'note' => 'nullable|string|max:255',
        ]);
        $user = $request->user();

        // Setoran target otomatis tercatat sebagai pengeluaran bucket "tabungan"
        DB::transaction(function () use ($goal, $data, $user) {
            $category = Category::firstOrCreate(
                ['user_id' => $user->id, 'name' => $goal->is_emergency_fund ? 'Dana Darurat' : 'Tabungan Tujuan', 'type' => 'expense'],
                ['bucket' => 'savings', 'color' => '#059669']
            );
            $goal->contributions()->create($data + ['user_id' => $user->id]);
            Transaction::create([
                'user_id' => $user->id, 'category_id' => $category->id, 'type' => 'expense',
                'amount' => $data['amount'], 'transaction_date' => $data['contributed_at'],
                'description' => 'Setoran target: ' . $goal->name, 'payment_method' => 'Transfer',
                'wallet_id' => app(\App\Services\WalletService::class)->defaultWallet($user)->id,
            ]);
        });

        return back()->with('success', 'Setoran tabungan dicatat.');
    }

    public function destroy(Request $request, Goal $goal)
    {
        abort_unless($goal->user_id === $request->user()->id, 403);
        $goal->delete(); // riwayat transaksi tetap tersimpan
        return back()->with('success', 'Target dihapus.');
    }
}