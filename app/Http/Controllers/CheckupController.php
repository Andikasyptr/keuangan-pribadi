<?php

namespace App\Http\Controllers;

use App\Services\FinancialCheckupService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CheckupController extends Controller
{
    public function index(Request $request, FinancialCheckupService $service)
    {
        $request->validate(['month' => 'nullable|date_format:Y-m']);
        $month = Carbon::createFromFormat('Y-m-d', ($request->month ?? now()->format('Y-m')) . '-01')->startOfMonth();

        return view('checkup.index', [
            'r' => $service->analyze($request->user(), $month),
            'goals' => $request->user()->goals()->withSum('contributions as saved_amount', 'amount')->orderBy('target_date')->get(),
        ]);
    }
}