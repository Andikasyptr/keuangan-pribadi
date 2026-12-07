<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\{BudgetController, CategoryController, CheckupController, DashboardController, GoalController, ProfileController, TransactionController};
use App\Http\Controllers\{TransferController, WalletController};
use App\Http\Controllers\PlanController;
use App\Http\Controllers\ReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('auth')->group(function () {

    // ===== Semua user (free & pro) — admin otomatis diarahkan ke admin.dashboard =====
    Route::get('/dashboard', function (Request $request) {
        if ($request->user()?->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return app()->call([app(DashboardController::class), 'index']);
    })->name('dashboard');

    Route::resource('transactions', TransactionController::class)->except('show');

    Route::get('budgets', [BudgetController::class, 'index'])->name('budgets.index');
    Route::post('budgets', [BudgetController::class, 'store'])->name('budgets.store');

    Route::resource('goals', GoalController::class)->only(['index', 'store', 'destroy']);
    Route::post('goals/{goal}/contribute', [GoalController::class, 'contribute'])->name('goals.contribute');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('wallets', WalletController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::post('transfers', [TransferController::class, 'store'])->name('transfers.store');
    Route::delete('transfers/{transfer}', [TransferController::class, 'destroy'])->name('transfers.destroy');

    // Halaman info paket Pro (HARUS di luar grup 'pro', kalau tidak akan redirect loop)
    Route::get('upgrade', [PlanController::class, 'index'])->name('plan.upgrade');

    // ===== Khusus paket Pro (admin otomatis lolos) =====
    Route::middleware('pro')->group(function () {
        Route::resource('categories', CategoryController::class)->only(['index', 'store', 'destroy']);
        Route::get('checkup', [CheckupController::class, 'index'])->name('checkup');
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    });
});

// Area admin: hanya untuk user dengan role admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard monitoring: jumlah pengguna, pendapatan, pembayaran masuk
    Route::get('dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::get('users/{user}', [Admin\UserController::class, 'show'])->name('users.show');
    Route::patch('users/{user}', [Admin\UserController::class, 'update'])->name('users.update');

    Route::post('users/{user}/plan', [Admin\UserController::class, 'grantPlan'])->name('users.plan.grant');
    Route::delete('users/{user}/plan', [Admin\UserController::class, 'revokePlan'])->name('users.plan.revoke');

    Route::post('users/{user}/payments', [Admin\PaymentController::class, 'store'])->name('users.payments.store');
    Route::get('payments', [Admin\PaymentController::class, 'index'])->name('payments.index');
    Route::patch('payments/{payment}', [Admin\PaymentController::class, 'update'])->name('payments.update');
    Route::delete('payments/{payment}', [Admin\PaymentController::class, 'destroy'])->name('payments.destroy');
});

require __DIR__ . '/auth.php';