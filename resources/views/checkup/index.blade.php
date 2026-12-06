<x-app-layout>
    <x-slot name="header">Financial Check-up</x-slot>

    @php
        $tone = ['emerald' => 'text-emerald-600', 'amber' => 'text-amber-600', 'orange' => 'text-orange-600', 'rose' => 'text-rose-600', 'slate' => 'text-slate-500'];
        $stroke = ['emerald' => '#10b981', 'amber' => '#f59e0b', 'orange' => '#f97316', 'rose' => '#f43f5e', 'slate' => '#94a3b8'];
        $badge = ['good' => 'bg-emerald-100 text-emerald-700', 'warn' => 'bg-amber-100 text-amber-700', 'bad' => 'bg-rose-100 text-rose-700'];
        $bar = ['good' => 'bg-emerald-500', 'warn' => 'bg-amber-500', 'bad' => 'bg-rose-500'];
        $statusLabel = ['good' => 'Baik', 'warn' => 'Waspada', 'bad' => 'Perlu Perbaikan'];
        $circ = 2 * pi() * 54;
    @endphp

    <form method="GET" class="mb-5"><input type="month" name="month" value="{{ $r['month']->format('Y-m') }}" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-sm"></form>

    @if (!$r['has_data'])
        <div class="rounded-xl bg-white p-10 text-center shadow-sm ring-1 ring-slate-200">
            <p class="font-medium">Belum ada pemasukan tercatat di {{ $r['month']->translatedFormat('F Y') }}.</p>
            <p class="mt-1 text-sm text-slate-500">Catat pemasukan dan pengeluaran Anda agar analisis dapat dibuat.</p>
            <a href="{{ route('transactions.create') }}" class="mt-4 inline-block rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white">Catat Transaksi</a>
        </div>
    @else
        {{-- Skor --}}
        <div class="grid gap-5 lg:grid-cols-3">
            <div class="flex flex-col items-center rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <div class="relative h-36 w-36">
                    <svg viewBox="0 0 120 120" class="-rotate-90">
                        <circle cx="60" cy="60" r="54" fill="none" stroke="#e2e8f0" stroke-width="10"/>
                        <circle cx="60" cy="60" r="54" fill="none" stroke="{{ $stroke[$r['grade']['tone']] }}" stroke-width="10" stroke-linecap="round"
                                stroke-dasharray="{{ $circ }}" stroke-dashoffset="{{ $circ * (1 - $r['score'] / 100) }}"/>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-4xl font-bold {{ $tone[$r['grade']['tone']] }}">{{ $r['score'] }}</span><span class="text-xs text-slate-400">dari 100</span>
                    </div>
                </div>
                <p class="mt-3 text-lg font-semibold {{ $tone[$r['grade']['tone']] }}">{{ $r['grade']['label'] }}</p>
                <p class="text-xs text-slate-400">{{ $r['month']->translatedFormat('F Y') }}</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200 lg:col-span-2">
                <h2 class="mb-3 text-sm font-semibold">Ringkasan Arus Kas</h2>
                <dl class="grid grid-cols-2 gap-3 text-sm sm:grid-cols-3">
                    <div><dt class="text-xs text-slate-500">Pemasukan</dt><dd class="font-semibold text-emerald-600">{{ rupiah($r['income']) }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Pengeluaran</dt><dd class="font-semibold text-rose-600">{{ rupiah($r['expense']) }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Sisa kas</dt><dd class="font-semibold {{ $r['balance'] >= 0 ? '' : 'text-rose-600' }}">{{ rupiah($r['balance']) }}</dd></div>
                </dl>

                <h3 class="mb-2 mt-5 text-xs font-semibold uppercase tracking-wide text-slate-500">Realisasi vs Target</h3>
                @foreach (['needs' => '≤', 'wants' => '≤', 'savings' => '≥', 'debt' => '≤'] as $k => $sign)
                    @php
                        $actual = $r['buckets'][$k]; $target = $r['targets'][$k];
                        $ok = $sign === '≥' ? $actual >= $target : $actual <= $target;
                        $w = $target > 0 ? min(100, $actual / $target * 100) : 0;
                    @endphp
                    <div class="mb-3">
                        <div class="flex justify-between text-xs"><span class="font-medium">{{ \App\Models\Category::BUCKETS[$k] }}</span>
                            <span class="text-slate-500">{{ rupiah($actual) }} / {{ $sign }} {{ rupiah($target) }}</span></div>
                        <div class="mt-1 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full {{ $ok ? 'bg-emerald-500' : 'bg-rose-500' }}" style="width: {{ $w }}%"></div></div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Indikator --}}
        <h2 class="mb-3 mt-8 text-sm font-semibold">Hasil Pemeriksaan per Indikator</h2>
        <div class="grid gap-4 md:grid-cols-2">
            @foreach ($r['indicators'] as $i)
                <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                    <div class="flex items-start justify-between gap-2">
                        <h3 class="text-sm font-semibold">{{ $i['label'] }}</h3>
                        <span class="shrink-0 rounded-full px-2 py-0.5 text-xs font-medium {{ $badge[$i['status']] }}">{{ $statusLabel[$i['status']] }}</span>
                    </div>
                    <p class="mt-2 text-2xl font-bold">{{ $i['value'] }} <span class="text-xs font-normal text-slate-400">target {{ $i['target'] }}</span></p>
                    <div class="mt-2 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full {{ $bar[$i['status']] }}" style="width: {{ $i['ratio'] * 100 }}%"></div></div>
                    <p class="mt-1 text-xs text-slate-400">Skor {{ $i['points'] }} / {{ $i['weight'] }}</p>
                    <p class="mt-3 rounded-lg bg-slate-50 p-3 text-sm text-slate-700">💡 {{ $i['advice'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Roadmap --}}
        <div class="mt-8 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <h2 class="mb-4 text-sm font-semibold">Peta Jalan Keuangan (urutan prioritas)</h2>
            @php
                $steps = [
                    ['Catat semua transaksi', 'Tanpa data, tidak ada yang bisa diperbaiki. Catat setiap hari, maksimal 1 menit.', true],
                    ['Dana darurat awal 3× pengeluaran wajib', 'Perisai pertama saat PHK, sakit, atau musibah.', $r['ef_months'] >= 3],
                    ['Lunasi utang konsumtif berbunga tinggi', 'Kartu kredit/paylater/pinjol: bunga biasanya lebih tinggi dari imbal hasil investasi.', $r['buckets']['debt'] == 0],
                    ['Lengkapi dana darurat jadi 6×', 'Karyawan tetap 6×; freelancer/pengusaha 9–12×.', $r['ef_months'] >= 6],
                    ['Asuransi kesehatan & jiwa dasar', 'Lindungi tabungan dari biaya medis besar.', false],
                    ['Target jangka menengah (DP rumah, pendidikan, nikah)', 'Pakai instrumen konservatif sesuai tenggat.', false],
                    ['Investasi jangka panjang & dana pensiun', 'Rutin dan bertahap; semakin awal semakin besar efek bunga berbunga.', false],
                ];
            @endphp
            <ol class="space-y-3">
                @foreach ($steps as $n => [$title, $desc, $done])
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $done ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-600' }}">{{ $done ? '✓' : $n + 1 }}</span>
                        <div><p class="text-sm font-medium">{{ $title }}</p><p class="text-xs text-slate-500">{{ $desc }}</p></div>
                    </li>
                @endforeach
            </ol>
            <p class="mt-4 text-xs text-slate-400">Centang langkah 5–7 hanya Anda yang bisa menilai. Ini panduan umum, bukan nasihat keuangan profesional.</p>
        </div>

        {{-- Panduan target --}}
        <div class="mt-8 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <div class="mb-3 flex items-center justify-between"><h2 class="text-sm font-semibold">Panduan Mencapai Target Tabungan</h2><a href="{{ route('goals.index') }}" class="text-xs text-indigo-600">Kelola target</a></div>
            @php $totalNeed = $goals->sum(fn ($g) => $g->remaining > 0 ? $g->required_monthly : 0); $free = max($r['income'] - $r['buckets']['needs'] - $r['buckets']['debt'], 0); @endphp
            @forelse ($goals as $g)
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 py-3 text-sm last:border-0">
                    <div class="min-w-0"><p class="truncate font-medium">{{ $g->name }}</p><p class="text-xs text-slate-400">{{ $g->percent }}% · sisa {{ $g->months_left }} bulan</p></div>
                    <p class="shrink-0 font-semibold text-indigo-600">{{ $g->remaining > 0 ? rupiah($g->required_monthly) . '/bln' : 'Selesai ✓' }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-400">Belum ada target.</p>
            @endforelse
            @if ($goals->isNotEmpty() && $totalNeed > 0)
                <div class="mt-3 rounded-lg p-3 text-sm {{ $totalNeed <= $free ? 'bg-emerald-50 text-emerald-800' : 'bg-amber-50 text-amber-800' }}">
                    Total setoran dibutuhkan <strong>{{ rupiah($totalNeed) }}/bulan</strong>. Dana tersisa setelah kebutuhan & cicilan bulan ini: <strong>{{ rupiah($free) }}</strong>.
                    {{ $totalNeed <= $free ? 'Realistis — otomatiskan transfer di tanggal gajian.' : 'Belum cukup. Kurangi keinginan, perpanjang tenggat, atau tambah penghasilan.' }}
                </div>
            @endif
        </div>
    @endif
</x-app-layout>