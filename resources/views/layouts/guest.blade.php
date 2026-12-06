<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-slate-800 antialiased">
<div class="flex min-h-screen">

    {{-- Panel kiri: branding (desktop) --}}
    <aside class="relative hidden w-1/2 max-w-[640px] flex-col justify-between overflow-hidden bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 p-12 lg:flex">
        {{-- Pola buku besar --}}
        <div class="pointer-events-none absolute inset-0 opacity-[0.07]"
             style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(90deg, #fff 1px, transparent 1px); background-size: 40px 40px;"></div>
        <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-indigo-500/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-emerald-500/20 blur-3xl"></div>

        <div class="relative"><x-brand-logo dark /></div>

        <div class="relative">
            <h1 class="text-4xl font-extrabold leading-tight tracking-tight text-white">
                Kelola uang dengan<br>presisi seorang akuntan.
            </h1>
            <p class="mt-4 max-w-md text-slate-300">Catat arus kas, atur anggaran 50/30/20, kejar target tabungan, dan dapatkan skor kesehatan keuangan setiap bulan.</p>

            {{-- Kartu pratinjau --}}
            <div class="mt-8 max-w-sm rounded-2xl border border-white/10 bg-white/5 p-5 backdrop-blur">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-wider text-slate-400">Skor Kesehatan Keuangan</p>
                        <p class="mt-1 text-4xl font-bold text-white">82<span class="text-base font-medium text-slate-400"> /100</span></p>
                    </div>
                    <span class="rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-semibold text-emerald-300">Sehat</span>
                </div>
                <div class="mt-5 space-y-3">
                    @foreach ([['Tabungan', 85, 'bg-emerald-400'], ['Kebutuhan Pokok', 70, 'bg-indigo-400'], ['Dana Darurat', 55, 'bg-amber-400']] as [$l, $w, $c])
                        <div>
                            <div class="flex justify-between text-xs text-slate-300"><span>{{ $l }}</span><span>{{ $w }}%</span></div>
                            <div class="mt-1 h-1.5 rounded-full bg-white/10"><div class="h-1.5 rounded-full {{ $c }}" style="width: {{ $w }}%"></div></div>
                        </div>
                    @endforeach
                </div>
            </div>

            <ul class="mt-8 space-y-3 text-sm text-slate-300">
                @foreach (['Pencatatan pemasukan & pengeluaran per kategori', 'Anggaran bulanan dengan rekomendasi 50/30/20', 'Panduan setoran untuk mencapai target tabungan'] as $f)
                    <li class="flex items-center gap-3">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-400/20 text-emerald-300">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        </span>{{ $f }}
                    </li>
                @endforeach
            </ul>
        </div>

        <p class="relative text-xs text-slate-500">&copy; {{ date('Y') }} {{ config('app.name') }}. Data Anda bersifat pribadi.</p>
    </aside>

    {{-- Panel kanan: form --}}
    <main class="flex flex-1 flex-col justify-center bg-slate-50 px-5 py-10 sm:px-10">
        <div class="mx-auto w-full max-w-md">
            <div class="mb-8 lg:hidden"><x-brand-logo /></div>
            <div class="rounded-2xl bg-white p-6 shadow-xl shadow-slate-200/60 ring-1 ring-slate-200 sm:p-8">
                {{ $slot }}
            </div>
            <p class="mt-6 text-center text-xs text-slate-400 lg:hidden">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
        </div>
    </main>
</div>
</body>
</html>