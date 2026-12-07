<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index(Request $request)
{
    return view('plan.upgrade', [
        'user'  => $request->user(),
        'price' => config('app.pro_price', 29000),
    ]);
}
}