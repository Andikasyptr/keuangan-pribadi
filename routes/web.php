<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Statistik pengguna
        $totalUsers = User::where('role', '!=', 'admin')->count();
        $proUsers   = User::where('plan', 'pro')->count(); // sesuaikan nama kolom paketmu
        $freeUsers  = $totalUsers - $proUsers;

        // Statistik pembayaran & pendapatan (sesuaikan nama kolom/status di tabel payments)
        $totalRevenue = Payment::where('status', 'paid')->sum('amount');
        $monthlyRevenue = Payment::where('status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');

        // Daftar pembayaran terbaru
        $recentPayments = Payment::with('user')
            ->latest()
            ->limit(10)
            ->get();

        // Daftar pengguna terbaru
        $recentUsers = User::where('role', '!=', 'admin')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'totalUsers'     => $totalUsers,
            'proUsers'       => $proUsers,
            'freeUsers'      => $freeUsers,
            'totalRevenue'   => $totalRevenue,
            'monthlyRevenue' => $monthlyRevenue,
            'recentPayments' => $recentPayments,
            'recentUsers'    => $recentUsers,
        ]);
    }
}