<x-app-layout>
    <x-slot name="header">Anggaran Bulanan</x-slot>

    <form method="GET" class="mb-4"><input type="month" name="month" value="{{ $month->format('Y-m') }}" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-sm"></form>

    <div class="mb-5 rounded-xl bg-indigo-50 p-5 ring-1 ring-indigo-100">
        <h2 class="text-sm font-semibold text-indigo-900">Rekomendasi alokasi 50/30/20 dari pemasukan {{ rupiah($income) }}</h2>
        @if ($income > 0)
            <div class="mt-3 grid grid-cols-3 gap-3 text-center">
                <div class="rounded-lg bg-white p-3"><p class="text-xs text-slate-500">Kebutuhan 50%</p><p class="text-sm font-semibold sm:text-base">{{ rupiah($income * .5) }}</p></div>
                <div class="rounded-lg bg-white p-3"><p class="text-xs text-slate-500">Keinginan 30%</p><p class="text-sm font-semibold sm:text-base">{{ rupiah($income * .3) }}</p></div>
                <div class="rounded-lg bg-white p-3"><p class="text-xs text-slate-500">Tabungan 20%</p><p class="text-sm font-semibold sm:text-base">{{ rupiah($income * .2) }}</p></div>
            </div>
            <p class="mt-3 text-xs text-indigo-800">Bagi angka di atas ke kategori-kategori di bawah. Jika punya cicilan, usahakan total cicilan ≤ 30% pemasukan.</p>
        @else
            <p class="mt-1 text-sm text-indigo-800">Catat pemasukan bulan ini agar rekomendasi muncul.</p>
        @endif
    </div>

    <form method="POST" action="{{ route('budgets.store', ['month' => $month->format('Y-m')]) }}">
        @csrf
        <div class="space-y-5">
            @foreach (\App\Models\Category::BUCKETS as $bucket => $label)
                @continue(empty($categories[$bucket]))
                @php $sumBudget = $categories[$bucket]->sum(fn ($c) => $budgets[$c->id] ?? 0); @endphp
                <div class="rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
                        <h3 class="text-sm font-semibold">{{ $label }}</h3>
                        <span class="text-xs text-slate-500">Total anggaran: {{ rupiah($sumBudget) }}</span>
                    </div>
                    <ul class="divide-y divide-slate-100">
                        @foreach ($categories[$bucket] as $c)
                            @php
                                $b = (float) ($budgets[$c->id] ?? 0);
                                $s = (float) ($spent[$c->id] ?? 0);
                                $p = $b > 0 ? min(100, $s / $b * 100) : 0;
                                $bar = $b <= 0 ? 'bg-slate-300' : ($s > $b ? 'bg-rose-500' : ($p >= 80 ? 'bg-amber-500' : 'bg-emerald-500'));
                            @endphp
                            <li class="p-4">
                                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                    <span class="flex items-center gap-2 text-sm font-medium"><span class="h-3 w-3 rounded-full" style="background: {{ $c->color }}"></span>{{ $c->name }}</span>
                                    <input type="number" min="0" step="1000" name="budgets[{{ $c->id }}]" value="{{ $b > 0 ? (int) $b : '' }}" placeholder="Anggaran (Rp)"
                                           class="w-full rounded-lg border-slate-300 text-sm sm:w-48">
                                </div>
                                <div class="mt-2 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full {{ $bar }}" style="width: {{ $p }}%"></div></div>
                                <p class="mt-1 text-xs {{ $b > 0 && $s > $b ? 'text-rose-600' : 'text-slate-400' }}">
                                    Terpakai {{ rupiah($s) }}@if ($b > 0) dari {{ rupiah($b) }} · {{ $s > $b ? 'melebihi ' . rupiah($s - $b) : 'sisa ' . rupiah($b - $s) }}@endif
                                </p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
        <button class="mt-5 w-full rounded-lg bg-indigo-600 py-3 text-sm font-medium text-white hover:bg-indigo-700 sm:w-auto sm:px-8">Simpan Anggaran</button>
    </form>
</x-app-layout>