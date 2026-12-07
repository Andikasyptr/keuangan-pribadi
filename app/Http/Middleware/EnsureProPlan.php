<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProPlan
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Admin tetap diizinkan jika diperlukan; sesuaikan bila admin juga harus mengikuti aturan paket
        if ($user->role === 'admin') {
            return $next($request);
        }

        $isPro = ($user->plan === 'pro')
            && (! $user->plan_expires_at || ! $user->is_plan_expired);

        if (! $isPro) {
            return redirect()
                ->route('dashboard') // atau route halaman upgrade / paket Pro kamu
                ->with('error', 'Fitur ini khusus pengguna paket Pro. Silakan aktifkan atau perpanjang paket Pro terlebih dahulu.');
        }

        return $next($request);
    }
}