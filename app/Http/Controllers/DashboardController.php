<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $now       = now();
        $thisMonth = $now->copy()->startOfMonth();
        $lastMonth = $thisMonth->copy()->subMonth();
        $from      = $thisMonth->copy()->subMonths(11);

        // Tanggal pembayaran: pakai paid_at bila kolomnya ada, jika tidak created_at
        $dateCol = Schema::hasColumn('payments', 'paid_at') ? 'paid_at' : 'created_at';

        $growth = fn (float $cur, float $prev): ?float => $prev > 0 ? round(($cur - $prev) / $prev * 100, 1) : null;

        // ---------- Pengguna ----------
        $totalUsers = User::where('role', 'user')->count();
        $adminCount = User::where('role', 'admin')->count();
        $newThis    = User::where('role', 'user')->where('created_at', '>=', $thisMonth)->count();
        $newLast    = User::where('role', 'user')->where('created_at', '>=', $lastMonth)->where('created_at', '<', $thisMonth)->count();

        // Status Pro dinilai lewat hasActivePlan() agar konsisten dengan aturan di model
        $paidPlanUsers = User::where('role', 'user')->where('plan', '!=', 'free')->get();
        $activePro     = $paidPlanUsers->filter(fn ($u) => $u->hasActivePlan());
        $proActive     = $activePro->count();
        $proExpired    = $paidPlanUsers->count() - $proActive;
        $freeCount     = max($totalUsers - $proActive - $proExpired, 0);
        $conversion    = $totalUsers > 0 ? round($proActive / $totalUsers * 100, 1) : 0;

        $expiringSoon = $activePro
            ->filter(fn ($u) => $u->plan_expires_at && $u->plan_expires_at->between($now, $now->copy()->addDays(7)))
            ->sortBy('plan_expires_at')->values();

        // ---------- Pendapatan ----------
        $totalRevenue = (float) Payment::where('status', 'paid')->sum('amount');
        $paidCount    = Payment::where('status', 'paid')->count();
        $payingUsers  = Payment::where('status', 'paid')->distinct()->count('user_id');

        $revenueByMonth = Payment::where('status', 'paid')->where($dateCol, '>=', $from)
            ->get(['amount', $dateCol])
            ->groupBy(fn ($p) => Carbon::parse($p->{$dateCol})->format('Y-m'))
            ->map(fn ($g) => (float) $g->sum('amount'));

        $signupsByMonth = User::where('role', 'user')->where('created_at', '>=', $from)
            ->pluck('created_at')
            ->groupBy(fn ($d) => Carbon::parse($d)->format('Y-m'))
            ->map->count();

        $months = collect(range(11, 0))->map(fn ($i) => $thisMonth->copy()->subMonths($i));
        $series = [
            'labels'  => $months->map(fn ($m) => $m->translatedFormat('M y'))->all(),
            'revenue' => $months->map(fn ($m) => (float) ($revenueByMonth[$m->format('Y-m')] ?? 0))->all(),
            'signups' => $months->map(fn ($m) => (int) ($signupsByMonth[$m->format('Y-m')] ?? 0))->all(),
        ];

        $revThis = $series['revenue'][11];
        $revLast = $series['revenue'][10];

        // ---------- Status pembayaran ----------
        $byStatus = Payment::selectRaw('status, COUNT(*) as c, SUM(amount) as total')
            ->groupBy('status')->get()->keyBy('status');

        // ---------- Daftar terbaru ----------
        $recentPayments = Payment::latest()->limit(8)->get();
        $payUsers = User::whereIn('id', $recentPayments->pluck('user_id')->filter()->unique())->get()->keyBy('id');
        $recentUsers = User::where('role', 'user')->latest()->limit(6)->get();

        return view('admin.dashboard', [
            'totalUsers' => $totalUsers, 'adminCount' => $adminCount,
            'newThis' => $newThis, 'newLast' => $newLast, 'newGrowth' => $growth($newThis, $newLast),
            'proActive' => $proActive, 'proExpired' => $proExpired, 'freeCount' => $freeCount, 'conversion' => $conversion,
            'expiringSoon' => $expiringSoon,
            'totalRevenue' => $totalRevenue, 'paidCount' => $paidCount, 'payingUsers' => $payingUsers,
            'revThis' => $revThis, 'revLast' => $revLast, 'revGrowth' => $growth($revThis, $revLast),
            'series' => $series, 'byStatus' => $byStatus,
            'recentPayments' => $recentPayments, 'payUsers' => $payUsers, 'recentUsers' => $recentUsers,
        ]);
    }
}