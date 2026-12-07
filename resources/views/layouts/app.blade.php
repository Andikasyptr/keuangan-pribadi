<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    // ---- Menu untuk pengguna biasa ----
    $userGroups = [
        'Utama' => [
            ['dashboard', 'dashboard', 'Dashboard', 'M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25'],
            ['transactions.index', 'transactions.*', 'Transaksi', 'M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5'],
            ['categories.index', 'categories.*', 'Kategori', 'M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3zM6 6h.008v.008H6V6z'],
            ['wallets.index', 'wallets.*', 'Kantong', 'M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3'],
        ],
        'Perencanaan' => [
            ['budgets.index', 'budgets.*', 'Anggaran', 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z'],
            ['goals.index', 'goals.*', 'Target Tabungan', 'M3 3v1.5M3 21v-6m0 0l2.77-.693a9 9 0 016.208.682l.108.054a9 9 0 006.086.71l3.114-.732a48.524 48.524 0 01-.005-10.499l-3.11.732a9 9 0 01-6.085-.711l-.108-.054a9 9 0 00-6.208-.682L3 4.5M3 15V4.5'],
        ],
        'Analisis' => [
            ['checkup', 'checkup', 'Financial Check-up', 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z'],
            ['reports.index', 'reports.*', 'Laporan', 'M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941'],
        ],
    ];

    // ---- Menu untuk admin ----
    $adminGroups = [
        'Admin' => [
            ['admin.dashboard', 'admin.dashboard', 'Ringkasan', 'M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25'],
            ['admin.users.index', 'admin.users.*', 'Pengguna', 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z'],
            ['admin.payments.index', 'admin.payments.*', 'Pembayaran', 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z'],
        ],
    ];

    $user    = auth()->user();
    $isAdmin = $user->isAdmin();

    // Admin hanya melihat menu Ringkasan, Pengguna & Pembayaran
    $groups = $isAdmin ? $adminGroups : $userGroups;

    // Ambil ikon berdasarkan nama route (tidak bergantung urutan menu)
    $iconOf = fn ($r) => collect($userGroups + $adminGroups)->flatten(1)->firstWhere(0, $r)[3] ?? '';

    $initials = collect(explode(' ', trim($user->name)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->join('');
    $plus = 'M12 4.5v15m7.5-7.5h-15';

    // ---- Pembatasan paket ----
    $isPro    = $user->hasActivePlan();
    $locked   = ['categories.*', 'checkup', 'reports.*']; // pola menu yang hanya untuk Pro
    $lockIcon = 'M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z';

    // ---- Label paket di bawah nama: [teks, kelas sidebar (gelap), kelas dropdown (terang)] ----
    if ($isAdmin) {
        $planBadge = ['Admin', 'bg-amber-500/20 text-amber-300', 'bg-amber-100 text-amber-700'];
    } elseif ($isPro) {
        $planBadge = ['Pro', 'bg-indigo-500/20 text-indigo-300', 'bg-indigo-100 text-indigo-700'];
    } elseif ($user->is_plan_expired) {
        $planBadge = ['Free · Pro habis', 'bg-rose-500/20 text-rose-300', 'bg-rose-100 text-rose-700'];
    } else {
        $planBadge = ['Free', 'bg-slate-500/20 text-slate-300', 'bg-slate-100 text-slate-600'];
    }
@endphp
<body class="bg-slate-100 font-sans text-slate-800 antialiased" x-data="{ open: false }" @keydown.escape.window="open = false">

    {{-- Overlay (mobile) --}}
    <div x-show="open" x-cloak x-transition.opacity @click="open = false" class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm lg:hidden"></div>

    {{-- ============ SIDEBAR ============ --}}
    <aside class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full transform flex-col bg-slate-900 transition-transform duration-200 ease-out lg:w-64 lg:translate-x-0"
           :class="{ '!translate-x-0': open }">
        <div class="flex h-16 shrink-0 items-center justify-between px-5">
            <x-brand-logo dark />
            <button @click="open = false" class="rounded-lg p-1.5 text-slate-400 hover:bg-white/10 hover:text-white lg:hidden" aria-label="Tutup menu">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-4">
            @foreach ($groups as $title => $items)
                <div>
                    <p class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ $title }}</p>
                    <div class="space-y-1">
                        @foreach ($items as [$route, $match, $label, $icon])
                            @php
                                $active = request()->routeIs($match);
                                $lock   = ! $isPro && in_array($match, $locked);
                            @endphp
                            <a href="{{ $lock ? route('plan.upgrade') : route($route) }}" @click="open = false"
                               class="group relative flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition
                                      {{ $active ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-900/40' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                                <svg class="h-5 w-5 shrink-0 {{ $active ? '' : 'text-slate-400 group-hover:text-slate-200' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                                {{ $label }}
                                @if ($lock)
                                    <svg class="ml-auto h-4 w-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $lockIcon }}"/></svg>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach

            @unless ($isAdmin)
                <a href="{{ route('transactions.create') }}" class="mx-1 flex items-center justify-center gap-2 rounded-lg border border-dashed border-slate-600 py-2.5 text-sm font-medium text-slate-300 transition hover:border-indigo-400 hover:text-white">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $plus }}"/></svg>
                    Catat Transaksi
                </a>

                @unless ($isPro)
                    <a href="{{ route('plan.upgrade') }}" @click="open = false" class="mx-1 block rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 p-4 text-slate-900 shadow-lg transition hover:brightness-105">
                        <p class="text-sm font-bold">Upgrade ke Pro</p>
                        <p class="mt-0.5 text-xs text-slate-800/80">Buka kategori, Check-up & Laporan.</p>
                    </a>
                @endunless
            @endunless
        </nav>

        {{-- Profil --}}
        <div class="shrink-0 border-t border-white/10 p-3">
            <div class="flex items-center gap-3 rounded-lg p-2">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-500 text-sm font-semibold text-white">{{ $initials }}</span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium text-white">{{ $user->name }}</p>
                    <span class="mt-0.5 inline-block rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $planBadge[1] }}">{{ $planBadge[0] }}</span>
                    <p class="truncate text-xs text-slate-400">{{ $user->email }}</p>
                </div>
            </div>
            {{-- Tombol Profil & Keluar di sidebar dinonaktifkan; tersedia di dropdown akun pojok kanan atas.
            <div class="mt-1 grid grid-cols-2 gap-1 text-sm">
                <a href="{{ route('profile.edit') }}" class="rounded-lg px-3 py-2 text-center text-slate-300 hover:bg-white/5 hover:text-white">Profil</a>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="w-full rounded-lg px-3 py-2 text-slate-300 hover:bg-rose-500/10 hover:text-rose-300">Keluar</button>
                </form>
            </div>
            --}}
        </div>
    </aside>

    {{-- ============ KONTEN ============ --}}
    <div class="lg:pl-64">
        <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-slate-200 bg-white/85 px-4 backdrop-blur sm:px-6">
            <button @click="open = true" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Buka menu">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/></svg>
            </button>
            <div class="min-w-0">
                <h1 class="truncate text-base font-semibold text-slate-900 sm:text-lg">{{ $header ?? config('app.name') }}</h1>
                <p class="hidden text-xs text-slate-400 sm:block">{{ now()->translatedFormat('l, d F Y') }}</p>
            </div>

            <div class="ml-auto flex items-center gap-2">
                @unless ($isAdmin)
                    @unless ($isPro)
                        <a href="{{ route('plan.upgrade') }}" class="hidden items-center gap-1.5 rounded-lg bg-amber-100 px-3 py-2 text-sm font-semibold text-amber-800 hover:bg-amber-200 sm:inline-flex">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $lockIcon }}"/></svg>
                            Upgrade Pro
                        </a>
                    @endunless
                    <a href="{{ route('transactions.create') }}" class="hidden items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 sm:inline-flex">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $plus }}"/></svg>
                        Catat Transaksi
                    </a>
                @endunless
                {{-- Dropdown profil --}}
                <div class="relative" x-data="{ menu: false }" @click.outside="menu = false">
                    <button @click="menu = !menu" class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 text-sm font-semibold text-indigo-700 hover:bg-indigo-200" aria-label="Akun">{{ $initials }}</button>
                    <div x-show="menu" x-cloak x-transition class="absolute right-0 mt-2 w-52 overflow-hidden rounded-xl bg-white py-1 shadow-lg ring-1 ring-slate-200">
                        <div class="border-b border-slate-100 px-4 py-2.5">
                            <p class="truncate text-sm font-medium">{{ $user->name }}</p>
                            <span class="mt-0.5 inline-block rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $planBadge[2] }}">{{ $planBadge[0] }}</span>
                            <p class="truncate text-xs text-slate-400">{{ $user->email }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Pengaturan profil</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button class="block w-full px-4 py-2 text-left text-sm text-rose-600 hover:bg-rose-50">Keluar</button></form>
                    </div>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 pb-28 pt-5 sm:px-6 sm:pt-6 lg:pb-10">
            @php $flash = session('success') ?? session('status'); @endphp
            @if ($flash)
                <div x-data="{ s: true }" x-show="s" x-init="setTimeout(() => s = false, 5000)" x-transition class="mb-4 flex items-start justify-between gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    <span>{{ $flash }}</span><button @click="s = false" class="text-emerald-600">&times;</button>
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <ul class="list-inside list-disc space-y-0.5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>

    {{-- ============ NAVIGASI BAWAH (MOBILE) ============ --}}
    <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-slate-200 bg-white/95 pb-[env(safe-area-inset-bottom)] backdrop-blur lg:hidden">
        @php
            $tab = fn ($route, $match, $label, $icon) => compact('route', 'match', 'label', 'icon');
            $tabs = $isAdmin
                ? [
                    $tab('admin.dashboard', 'admin.dashboard', 'Ringkasan', $iconOf('admin.dashboard')),
                    $tab('admin.users.index', 'admin.users.*', 'Pengguna', $iconOf('admin.users.index')),
                    $tab('admin.payments.index', 'admin.payments.*', 'Pembayaran', $iconOf('admin.payments.index')),
                ]
                : [
                    $tab('dashboard', 'dashboard', 'Beranda', $iconOf('dashboard')),
                    $tab('transactions.index', 'transactions.*', 'Transaksi', $iconOf('transactions.index')),
                    null,
                    $tab('checkup', 'checkup', 'Check-up', $iconOf('checkup')),
                ];
        @endphp
        <div class="mx-auto grid max-w-lg {{ $isAdmin ? 'grid-cols-4' : 'grid-cols-5' }} items-end">
            @foreach ($tabs as $t)
                @if ($t === null)
                    <a href="{{ route('transactions.create') }}" class="-mt-5 flex flex-col items-center pb-2" aria-label="Catat transaksi">
                        <span class="flex h-14 w-14 items-center justify-center rounded-full bg-indigo-600 text-white shadow-lg shadow-indigo-600/40 ring-4 ring-white">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $plus }}"/></svg>
                        </span>
                    </a>
                @else
                    @php
                        $on   = request()->routeIs($t['match']);
                        $lock = ! $isPro && in_array($t['match'], $locked);
                    @endphp
                    <a href="{{ $lock ? route('plan.upgrade') : route($t['route']) }}" class="relative flex flex-col items-center gap-0.5 py-2 text-[11px] font-medium {{ $on ? 'text-indigo-600' : 'text-slate-500' }}">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $t['icon'] }}"/></svg>
                        {{ $t['label'] }}
                        @if ($lock)
                            <svg class="absolute right-5 top-1.5 h-3.5 w-3.5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $lockIcon }}"/></svg>
                        @endif
                    </a>
                @endif
            @endforeach
            <button @click="open = true" class="flex flex-col items-center gap-0.5 py-2 text-[11px] font-medium text-slate-500">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/></svg>
                Menu
            </button>
        </div>
    </nav>

    @stack('scripts')
</body>
</html>