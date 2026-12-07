<x-app-layout>
    <x-slot name="header">Dashboard</x-slot>

    <form method="GET" class="mb-5 flex items-center gap-2">
        <label class="text-sm text-slate-500">Periode</label>
        <input type="month" name="month" value="{{ $month->format('Y-m') }}" onchange="this.form.submit()"
               class="rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
    </form>

    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        <x-stat-card label="Pemasukan" :value="rupiah($income)" tone="emerald" />
        <x-stat-card label="Pengeluaran" :value="rupiah($expense)" tone="rose" />
        <x-stat-card label="Tabungan" :value="rupiah($savings)" tone="indigo" :hint="$income > 0 ? number_format($savings / $income * 100, 1, ',', '.') . '% dari pemasukan' : null" />
        <x-stat-card label="Sisa Kas" :value="rupiah($balance)" :tone="$balance >= 0 ? 'slate' : 'rose'" />
    </div>

    <div class="mt-5 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
    <div class="mb-2 flex items-center justify-between">
        <h2 class="text-sm font-semibold">Saldo Kantong</h2>
        <a href="{{ route('wallets.index') }}" class="text-xs text-indigo-600">Kelola</a>
    </div>
    <p class="text-2xl font-bold">{{ rupiah($wallets->sum('balance')) }}</p>
    <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4">
        @foreach ($wallets as $w)
            <div class="rounded-lg bg-slate-50 p-3">
                <p class="flex items-center gap-1.5 text-xs text-slate-500"><span class="h-2 w-2 rounded-full" style="background: {{ $w->color }}"></span>{{ $w->name }}</p>
                <p class="mt-0.5 truncate text-sm font-semibold {{ $w->balance < 0 ? 'text-rose-600' : '' }}">{{ rupiah($w->balance) }}</p>
            </div>
        @endforeach
    </div>
</div>

    <div class="mt-5 grid gap-5 lg:grid-cols-3">
        {{-- Skor check-up --}}
        @php $tones = ['emerald' => 'text-emerald-600', 'amber' => 'text-amber-600', 'orange' => 'text-orange-600', 'rose' => 'text-rose-600', 'slate' => 'text-slate-500']; @endphp
        <a href="{{ route('checkup', ['month' => $month->format('Y-m')]) }}" class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200 transition hover:ring-indigo-300">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Skor Kesehatan Keuangan</p>
            <p class="mt-2 text-5xl font-bold {{ $tones[$checkup['grade']['tone']] }}">{{ $checkup['has_data'] ? $checkup['score'] : '–' }}<span class="text-lg font-medium text-slate-400"> /100</span></p>
            <p class="mt-1 text-sm font-medium {{ $tones[$checkup['grade']['tone']] }}">{{ $checkup['grade']['label'] }}</p>
            <p class="mt-3 text-xs text-indigo-600">Lihat analisis & rekomendasi →</p>
        </a>

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200 lg:col-span-2">
            <h2 class="mb-3 text-sm font-semibold">Pemasukan vs Pengeluaran (6 bulan)</h2>
            <div class="relative h-60"><canvas id="trend"></canvas></div>
        </div>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <h2 class="mb-3 text-sm font-semibold">Pengeluaran per Kategori</h2>
            @if ($byCategory->isEmpty())
                <p class="py-8 text-center text-sm text-slate-400">Belum ada pengeluaran di periode ini.</p>
            @else
                <div class="relative mx-auto h-56"><canvas id="donut"></canvas></div>
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach ($byCategory->take(6) as $c)
                        <li class="flex items-center justify-between gap-2">
                            <span class="flex items-center gap-2 truncate"><span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background: {{ $c['color'] }}"></span>{{ $c['name'] }}</span>
                            <span class="shrink-0 font-medium">{{ rupiah($c['total']) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="space-y-5">
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-sm font-semibold">Transaksi Terbaru</h2>
                    <a href="{{ route('transactions.index') }}" class="text-xs text-indigo-600">Semua</a>
                </div>
                <ul class="divide-y divide-slate-100">
                    @forelse ($recent as $t)
                        <li class="flex items-center justify-between gap-3 py-2.5 text-sm">
                            <div class="min-w-0">
                                <p class="truncate font-medium">{{ $t->description ?: $t->category->name }}</p>
                                <p class="text-xs text-slate-400">{{ $t->transaction_date->translatedFormat('d M Y') }} · {{ $t->category->name }}</p>
                            </div>
                            <span class="shrink-0 font-semibold {{ $t->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">{{ $t->type === 'income' ? '+' : '-' }}{{ rupiah($t->amount) }}</span>
                        </li>
                    @empty
                        <li class="py-6 text-center text-sm text-slate-400">Belum ada transaksi.</li>
                    @endforelse
                </ul>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-sm font-semibold">Progres Target</h2>
                    <a href="{{ route('goals.index') }}" class="text-xs text-indigo-600">Kelola</a>
                </div>
                @forelse ($goals as $g)
                    <div class="mb-3 last:mb-0">
                        <div class="flex justify-between text-sm"><span class="truncate font-medium">{{ $g->name }}</span><span class="text-slate-500">{{ $g->percent }}%</span></div>
                        <div class="mt-1 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-indigo-500" style="width: {{ $g->percent }}%"></div></div>
                    </div>
                @empty
                    <p class="text-sm text-slate-400">Belum ada target. <a href="{{ route('goals.index') }}" class="text-indigo-600">Buat sekarang</a></p>
                @endforelse
            </div>
        </div>
        
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <script>
            new Chart(document.getElementById('trend'), {
                type: 'bar',
                data: {
                    labels: @js($trend->pluck('label')),
                    datasets: [
                        { label: 'Pemasukan', data: @js($trend->pluck('income')), backgroundColor: '#10b981', borderRadius: 4 },
                        { label: 'Pengeluaran', data: @js($trend->pluck('expense')), backgroundColor: '#f43f5e', borderRadius: 4 }
                    ]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } },
                    scales: { y: { ticks: { callback: v => 'Rp ' + (v / 1000000).toLocaleString('id-ID') + ' jt' } } } }
            });
            @if ($byCategory->isNotEmpty())
            new Chart(document.getElementById('donut'), {
                type: 'doughnut',
                data: { labels: @js($byCategory->pluck('name')), datasets: [{ data: @js($byCategory->pluck('total')), backgroundColor: @js($byCategory->pluck('color')), borderWidth: 0 }] },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, cutout: '65%' }
            });
            @endif
        </script>
    @endpush
</x-app-layout>