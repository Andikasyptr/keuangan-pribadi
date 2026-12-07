<x-app-layout>
    <x-slot name="header">Dashboard Admin</x-slot>

    @php
        $arrow = fn (?float $g) => $g === null ? 'Belum ada pembanding' : ($g >= 0 ? '▲ ' : '▼ ') . abs($g) . '% vs bulan lalu';
        $statusLabel = ['paid' => 'Lunas', 'pending' => 'Menunggu', 'failed' => 'Gagal', 'expired' => 'Kedaluwarsa', 'cancelled' => 'Dibatalkan'];
        $statusBadge = fn ($s) => match ($s) {
            'paid' => 'bg-emerald-100 text-emerald-700',
            'pending' => 'bg-amber-100 text-amber-700',
            'failed', 'expired', 'cancelled' => 'bg-rose-100 text-rose-700',
            default => 'bg-slate-100 text-slate-600',
        };
        $planBadge = fn ($u) => $u->hasActivePlan()
            ? ['Pro', 'bg-indigo-100 text-indigo-700']
            : ($u->plan !== 'free' ? ['Pro habis', 'bg-rose-100 text-rose-700'] : ['Free', 'bg-slate-100 text-slate-600']);
        $hasShow = \Illuminate\Support\Facades\Route::has('admin.users.show');
    @endphp

    {{-- Kartu ringkasan --}}
    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        <x-stat-card label="Total Pengguna" :value="number_format($totalUsers, 0, ',', '.')" tone="slate"
                     :hint="'+' . $newThis . ' bulan ini · ' . $arrow($newGrowth)" />
        <x-stat-card label="Pengguna Pro Aktif" :value="number_format($proActive, 0, ',', '.')" tone="indigo"
                     :hint="$conversion . '% dari pengguna · ' . $proExpired . ' habis masa'" />
        <x-stat-card label="Pendapatan Bulan Ini" :value="rupiah($revThis)" tone="emerald"
                     :hint="$arrow($revGrowth)" />
        <x-stat-card label="Total Pendapatan" :value="rupiah($totalRevenue)" tone="emerald"
                     :hint="$paidCount . ' pembayaran lunas · ' . $payingUsers . ' pelanggan'" />
    </div>

    <div class="mt-3 grid grid-cols-2 gap-3 lg:grid-cols-4">
        @php
            $pend = $byStatus['pending'] ?? null;
            $fail = collect(['failed', 'expired', 'cancelled'])->map(fn ($s) => $byStatus[$s] ?? null)->filter();
        @endphp
        <x-stat-card label="Menunggu Pembayaran" :value="number_format($pend->c ?? 0, 0, ',', '.')" tone="amber"
                     :hint="'Senilai ' . rupiah($pend->total ?? 0)" />
        <x-stat-card label="Gagal / Kedaluwarsa" :value="number_format($fail->sum('c'), 0, ',', '.')" tone="rose"
                     :hint="'Senilai ' . rupiah($fail->sum('total'))" />
        <x-stat-card label="Rata-rata per Pelanggan" :value="rupiah($payingUsers > 0 ? $totalRevenue / $payingUsers : 0)" tone="slate"
                     hint="Total pendapatan ÷ pelanggan berbayar" />
        <x-stat-card label="Pro Segera Berakhir" :value="number_format($expiringSoon->count(), 0, ',', '.')" tone="amber"
                     hint="Dalam 7 hari ke depan" />
    </div>

    {{-- Grafik --}}
    <div class="mt-5 grid gap-5 lg:grid-cols-3">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200 lg:col-span-2">
            <div class="mb-3 flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold">Pendapatan & Pengguna Baru</h2>
                    <p class="text-xs text-slate-400">Batang: pendapatan (pembayaran lunas). Garis: pendaftar baru.</p>
                </div>
                <div id="rangeBtns" class="flex rounded-lg bg-slate-100 p-0.5 text-xs font-medium">
                    <button type="button" data-n="6" class="rounded-md px-3 py-1 text-slate-500">6 bln</button>
                    <button type="button" data-n="12" class="rounded-md bg-white px-3 py-1 text-slate-900 shadow-sm">12 bln</button>
                </div>
            </div>
            <div class="relative h-72"><canvas id="revChart"></canvas></div>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-sm font-semibold">Komposisi Paket</h2>
            <p class="mb-3 text-xs text-slate-400">Dari {{ number_format($totalUsers, 0, ',', '.') }} pengguna ({{ $adminCount }} admin tidak dihitung)</p>
            <div class="relative mx-auto h-52 max-w-[240px]"><canvas id="planChart"></canvas></div>
            <ul class="mt-4 space-y-1.5 text-sm">
                <li class="flex justify-between"><span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-indigo-500"></span>Pro aktif</span><b>{{ $proActive }}</b></li>
                <li class="flex justify-between"><span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-rose-400"></span>Pro habis masa</span><b>{{ $proExpired }}</b></li>
                <li class="flex justify-between"><span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span>Free</span><b>{{ $freeCount }}</b></li>
            </ul>
        </div>
    </div>

    {{-- Status pembayaran --}}
    @if ($byStatus->isNotEmpty())
        <div class="mt-5 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <h2 class="mb-3 text-sm font-semibold">Pembayaran per Status</h2>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach ($byStatus as $status => $row)
                    <div class="rounded-lg bg-slate-50 p-3">
                        <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $statusBadge($status) }}">{{ $statusLabel[$status] ?? ucfirst($status) }}</span>
                        <p class="mt-2 text-lg font-bold">{{ number_format($row->c, 0, ',', '.') }}</p>
                        <p class="text-xs text-slate-500">{{ rupiah($row->total) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Tabel --}}
    <div class="mt-5 grid gap-5 lg:grid-cols-3">
        <div class="rounded-xl bg-white shadow-sm ring-1 ring-slate-200 lg:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
                <h2 class="text-sm font-semibold">Pembayaran Terbaru</h2>
                <a href="{{ route('admin.payments.index') }}" class="text-xs font-medium text-indigo-600">Lihat semua</a>
            </div>
            <ul class="divide-y divide-slate-100">
                @forelse ($recentPayments as $p)
                    @php $u = $payUsers[$p->user_id] ?? null; @endphp
                    <li class="flex items-center gap-3 px-5 py-3 text-sm">
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium">{{ $u->name ?? 'Pengguna dihapus' }}</p>
                            <p class="truncate text-xs text-slate-400">{{ $u->email ?? '–' }} · {{ $p->created_at->translatedFormat('d M Y H:i') }}</p>
                        </div>
                        <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $statusBadge($p->status) }}">{{ $statusLabel[$p->status] ?? ucfirst($p->status) }}</span>
                        <span class="w-28 shrink-0 text-right font-semibold {{ $p->status === 'paid' ? 'text-emerald-600' : 'text-slate-500' }}">{{ rupiah($p->amount) }}</span>
                    </li>
                @empty
                    <li class="px-5 py-10 text-center text-sm text-slate-400">Belum ada pembayaran.</li>
                @endforelse
            </ul>
        </div>

        <div class="space-y-5">
            <div class="rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
                    <h2 class="text-sm font-semibold">Pengguna Terbaru</h2>
                    <a href="{{ route('admin.users.index') }}" class="text-xs font-medium text-indigo-600">Semua</a>
                </div>
                <ul class="divide-y divide-slate-100">
                    @forelse ($recentUsers as $u)
                        @php [$pl, $pc] = $planBadge($u); @endphp
                        <li class="flex items-center gap-3 px-5 py-2.5 text-sm">
                            <div class="min-w-0 flex-1">
                                @if ($hasShow)
                                    <a href="{{ route('admin.users.show', $u) }}" class="block truncate font-medium hover:text-indigo-600">{{ $u->name }}</a>
                                @else
                                    <p class="truncate font-medium">{{ $u->name }}</p>
                                @endif
                                <p class="truncate text-xs text-slate-400">{{ $u->created_at->diffForHumans() }}</p>
                            </div>
                            <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $pc }}">{{ $pl }}</span>
                        </li>
                    @empty
                        <li class="px-5 py-8 text-center text-sm text-slate-400">Belum ada pengguna.</li>
                    @endforelse
                </ul>
            </div>

            <div class="rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
                <h2 class="border-b border-slate-100 px-5 py-3 text-sm font-semibold">Pro Segera Berakhir (7 hari)</h2>
                <ul class="divide-y divide-slate-100">
                    @forelse ($expiringSoon as $u)
                        <li class="flex items-center justify-between gap-3 px-5 py-2.5 text-sm">
                            <span class="truncate font-medium">{{ $u->name }}</span>
                            <span class="shrink-0 text-xs text-amber-700">{{ $u->plan_expires_at->translatedFormat('d M') }} · {{ (int) ceil(now()->diffInDays($u->plan_expires_at, false)) }} hari</span>
                        </li>
                    @empty
                        <li class="px-5 py-6 text-center text-sm text-slate-400">Tidak ada yang akan berakhir.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <p class="mt-4 text-xs text-slate-400">Pendapatan dihitung dari pembayaran berstatus <b>paid</b>. Angka ini belum dikurangi biaya operasional, jadi bukan laba bersih.</p>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <script>
            (() => {
                const S = @js($series);
                const rp = n => 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(n));
                const short = n => {
                    const a = Math.abs(n);
                    if (a >= 1e9) return (n / 1e9).toFixed(1).replace('.0', '') + ' M';
                    if (a >= 1e6) return (n / 1e6).toFixed(1).replace('.0', '') + ' jt';
                    if (a >= 1e3) return Math.round(n / 1e3) + ' rb';
                    return n;
                };
                Chart.defaults.font.family = 'Inter, ui-sans-serif, system-ui, sans-serif';
                Chart.defaults.color = '#64748b';

                const chart = new Chart(document.getElementById('revChart'), {
                    type: 'bar',
                    data: {
                        labels: S.labels,
                        datasets: [
                            { label: 'Pendapatan', data: S.revenue, backgroundColor: '#10b981', borderRadius: 4, yAxisID: 'y', order: 2 },
                            { type: 'line', label: 'Pengguna baru', data: S.signups, borderColor: '#4f46e5', backgroundColor: '#4f46e5', tension: 0.3, yAxisID: 'y1', order: 1 }
                        ]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { position: 'bottom' },
                            tooltip: { callbacks: { label: c => ' ' + c.dataset.label + ': ' + (c.datasetIndex === 0 ? rp(c.parsed.y) : c.parsed.y + ' orang') } }
                        },
                        scales: {
                            y: { beginAtZero: true, ticks: { callback: v => short(v) }, grid: { color: '#e2e8f0' } },
                            y1: { beginAtZero: true, position: 'right', grid: { display: false }, ticks: { precision: 0 } },
                            x: { grid: { display: false } }
                        }
                    }
                });

                document.querySelectorAll('#rangeBtns [data-n]').forEach(b => b.addEventListener('click', () => {
                    const n = Number(b.dataset.n);
                    chart.data.labels = S.labels.slice(-n);
                    chart.data.datasets[0].data = S.revenue.slice(-n);
                    chart.data.datasets[1].data = S.signups.slice(-n);
                    chart.update();
                    document.querySelectorAll('#rangeBtns [data-n]').forEach(x => {
                        const on = x === b;
                        x.classList.toggle('bg-white', on);
                        x.classList.toggle('text-slate-900', on);
                        x.classList.toggle('shadow-sm', on);
                        x.classList.toggle('text-slate-500', !on);
                    });
                }));

                new Chart(document.getElementById('planChart'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Pro aktif', 'Pro habis masa', 'Free'],
                        datasets: [{ data: [{{ $proActive }}, {{ $proExpired }}, {{ $freeCount }}], backgroundColor: ['#6366f1', '#fb7185', '#cbd5e1'], borderWidth: 2, borderColor: '#fff' }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, cutout: '62%', plugins: { legend: { display: false } } }
                });
            })();
        </script>
    @endpush
</x-app-layout>