<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProPlan
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->hasActivePlan()) {
            return $next($request);
        }

        return redirect()
            ->route('plan.upgrade')
            ->with('status', 'Fitur ini khusus paket Pro. Silakan berlangganan terlebih dahulu.');
    }
}