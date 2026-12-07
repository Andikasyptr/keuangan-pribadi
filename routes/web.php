<?php

use App\Http\Controllers\{BudgetController, CategoryController, CheckupController, DashboardController, GoalController, ProfileController, TransactionController};
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{TransferController, WalletController};
use App\Http\Controllers\ReportController;





Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('transactions', TransactionController::class)->except('show');
    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'destroy']);

    Route::get('budgets', [BudgetController::class, 'index'])->name('budgets.index');
    Route::post('budgets', [BudgetController::class, 'store'])->name('budgets.store');

    Route::resource('goals', GoalController::class)->only(['index', 'store', 'destroy']);
    Route::post('goals/{goal}/contribute', [GoalController::class, 'contribute'])->name('goals.contribute');

    Route::get('checkup', [CheckupController::class, 'index'])->name('checkup');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('wallets', WalletController::class)->only(['index', 'store', 'update', 'destroy']);
Route::post('transfers', [TransferController::class, 'store'])->name('transfers.store');
Route::delete('transfers/{transfer}', [TransferController::class, 'destroy'])->name('transfers.destroy');

Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
});

require __DIR__ . '/auth.php';