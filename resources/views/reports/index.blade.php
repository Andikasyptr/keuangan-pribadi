<x-app-layout>
    <x-slot name="header">Laporan Tahunan {{ $year }}</x-slot>

    {{-- Kontrol --}}
    <div class="mb-3 flex flex-wrap items-center gap-2">
        <a href="{{ route('reports.index', ['year' => $year - 1]) }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-600 hover:bg-slate-50" aria-label="Tahun sebelumnya">&larr;</a>
        <form method="GET">
            <select name="year" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-sm font-medium focus:border-indigo-500 focus:ring-indigo-500">
                @foreach ($years as $y)
                    <option value="{{ $y }}" @selected($y == $year)>{{ $y }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('reports.index', ['year' => $year + 1]) }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-600 hover:bg-slate-50" aria-label="Tahun berikutnya">&rarr;</a>

        <span id="selLabel" class="ml-1 rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700"></span>
        <button id="btnReset" type="button" class="hidden rounded-lg px-3 py-2 text-xs font-medium text-indigo-600 hover:bg-indigo-50">Tampilkan setahun</button>
        <button id="btnCsv" type="button" class="ml-auto rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50">Unduh CSV</button>
    </div>
    <p class="mb-4 text-xs text-slate-500">Klik batang/titik bulan pada grafik, atau baris pada tabel, untuk melihat detail satu bulan. Klik lagi untuk kembali ke setahun penuh.</p>

    @unless ($hasData)
        <div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            Belum ada transaksi di tahun {{ $year }}. Pilih tahun lain atau <a href="{{ route('transactions.create') }}" class="font-semibold underline">catat transaksi</a>.
        </div>
    @endunless

    {{-- Kartu ringkasan (diisi JS, mengikuti pilihan bulan) --}}
    <div id="cards" class="grid grid-cols-2 gap-3 lg:grid-cols-4"></div>

    {{-- Arus kas bulanan + alokasi --}}
    <div class="mt-5 grid gap-5 lg:grid-cols-3">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200 lg:col-span-2">
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-sm font-semibold">Arus Kas Bulanan</h2>
                <div id="flowToggles" class="flex flex-wrap gap-1.5 text-xs">
                    <button type="button" data-ds="0" class="rounded-full border border-emerald-300 bg-emerald-50 px-3 py-1 font-medium text-emerald-700">Pemasukan</button>
                    <button type="button" data-ds="1" class="rounded-full border border-rose-300 bg-rose-50 px-3 py-1 font-medium text-rose-700">Pengeluaran</button>
                    <button type="button" data-ds="2" class="rounded-full border border-indigo-300 bg-indigo-50 px-3 py-1 font-medium text-indigo-700">Sisa kas</button>
                    <button type="button" data-ds="3,4" class="rounded-full border border-slate-300 bg-slate-50 px-3 py-1 font-medium text-slate-600 opacity-40">Bandingkan {{ $year - 1 }}</button>
                </div>
            </div>
            <div class="relative h-72"><canvas id="flow"></canvas></div>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-sm font-semibold">Kesehatan Alokasi (50/30/20)</h2>
            <p class="mb-3 text-xs text-slate-400">Porsi tiap pos terhadap pemasukan</p>
            <div id="alloc" class="space-y-4"></div>
        </div>
    </div>

    {{-- Komposisi kategori + akumulasi --}}
    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-sm font-semibold">Komposisi per Kategori</h2>
                <div id="modeBtns" class="flex rounded-lg bg-slate-100 p-0.5 text-xs font-medium">
                    <button type="button" data-mode="expense" class="rounded-md bg-white px-3 py-1 text-slate-900 shadow-sm">Pengeluaran</button>
                    <button type="button" data-mode="income" class="rounded-md px-3 py-1 text-slate-500">Pemasukan</button>
                </div>
            </div>
            <div class="grid items-center gap-4 sm:grid-cols-2">
                <div class="relative mx-auto h-52 w-full max-w-[220px]">
                    <canvas id="donut"></canvas>
                    <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center">
                        <span class="text-[11px] text-slate-400">Total</span>
                        <span id="donutTotal" class="text-sm font-bold"></span>
                    </div>
                </div>
                <ul id="catList" class="divide-y divide-slate-100"></ul>
            </div>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-sm font-semibold">Akumulasi Sisa Kas</h2>
            <p class="mb-3 text-xs text-slate-400">Total sisa kas yang menumpuk dari Januari sampai tiap bulan</p>
            <div class="relative h-64"><canvas id="cum"></canvas></div>
        </div>
    </div>

    {{-- Pengeluaran per bucket --}}
    <div class="mt-5 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
        <h2 class="text-sm font-semibold">Pengeluaran per Kelompok</h2>
        <p class="mb-3 text-xs text-slate-400">Klik nama kelompok di legenda untuk menyembunyikan/menampilkan</p>
        <div class="relative h-72"><canvas id="bkt"></canvas></div>
    </div>

    {{-- Sorotan + tabel --}}
    <div class="mt-5 grid gap-5 lg:grid-cols-3">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <h2 class="mb-3 text-sm font-semibold">Sorotan Tahun {{ $year }}</h2>
            <ul id="insights" class="space-y-3 text-sm text-slate-700"></ul>
        </div>

        <div class="rounded-xl bg-white shadow-sm ring-1 ring-slate-200 lg:col-span-2">
            <h2 class="border-b border-slate-100 px-5 py-3 text-sm font-semibold">Rekap Bulanan</h2>
            <div class="overflow-x-auto">
                <table id="tbl" class="w-full min-w-[620px] text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-2.5 text-left">Bulan</th>
                            <th class="px-4 py-2.5 text-right">Pemasukan</th>
                            <th class="px-4 py-2.5 text-right">Pengeluaran</th>
                            <th class="px-4 py-2.5 text-right">Sisa Kas</th>
                            <th class="px-4 py-2.5 text-right">Tabungan</th>
                            <th class="px-4 py-2.5 text-right">Rasio Tab.</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($data['full'] as $i => $name)
                            @php
                                $inc = $data['income'][$i]; $exp = $data['expense'][$i];
                                $net = $inc - $exp; $sav = $data['savings'][$i];
                            @endphp
                            <tr data-m="{{ $i }}" class="cursor-pointer hover:bg-slate-50">
                                <td class="px-4 py-2.5 font-medium">{{ $name }}</td>
                                <td class="px-4 py-2.5 text-right text-emerald-600">{{ rupiah($inc) }}</td>
                                <td class="px-4 py-2.5 text-right text-rose-600">{{ rupiah($exp) }}</td>
                                <td class="px-4 py-2.5 text-right font-semibold {{ $net < 0 ? 'text-rose-600' : '' }}">{{ rupiah($net) }}</td>
                                <td class="px-4 py-2.5 text-right">{{ rupiah($sav) }}</td>
                                <td class="px-4 py-2.5 text-right text-slate-500">{{ $inc > 0 ? number_format($sav / $inc * 100, 1, ',', '.') . '%' : '–' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    @php
                        $tInc = array_sum($data['income']); $tExp = array_sum($data['expense']); $tSav = array_sum($data['savings']);
                    @endphp
                    <tfoot class="border-t-2 border-slate-200 bg-slate-50 font-semibold">
                        <tr>
                            <td class="px-4 py-2.5">Total</td>
                            <td class="px-4 py-2.5 text-right text-emerald-600">{{ rupiah($tInc) }}</td>
                            <td class="px-4 py-2.5 text-right text-rose-600">{{ rupiah($tExp) }}</td>
                            <td class="px-4 py-2.5 text-right {{ $tInc - $tExp < 0 ? 'text-rose-600' : '' }}">{{ rupiah($tInc - $tExp) }}</td>
                            <td class="px-4 py-2.5 text-right">{{ rupiah($tSav) }}</td>
                            <td class="px-4 py-2.5 text-right text-slate-500">{{ $tInc > 0 ? number_format($tSav / $tInc * 100, 1, ',', '.') . '%' : '–' }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <p class="mt-4 text-xs text-slate-400">Sisa kas = pemasukan − pengeluaran (sudah termasuk setoran tabungan). Tarik tunai dan perpindahan antar kantong tidak dihitung.</p>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <script>
            (() => {
                const D = @js($data);
                const P = D.prev;
                const $ = id => document.getElementById(id);
                const rp = n => 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(n));
                const short = n => {
                    const a = Math.abs(n), s = n < 0 ? '-' : '';
                    if (a >= 1e9) return s + (a / 1e9).toFixed(1).replace('.0', '') + ' M';
                    if (a >= 1e6) return s + (a / 1e6).toFixed(1).replace('.0', '') + ' jt';
                    if (a >= 1e3) return s + Math.round(a / 1e3) + ' rb';
                    return s + a;
                };
                const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
                const ALL = [...Array(12).keys()];
                const sum = (arr, ix) => ix.reduce((s, i) => s + (arr[i] || 0), 0);

                const net = D.income.map((v, i) => v - D.expense[i]);
                let run = 0;
                const cumNet = net.map(v => (run += v));

                let sel = null;
                let mode = 'expense';
                const idx = () => (sel === null ? ALL : [sel]);
                const fade = (hex, i) => (sel === null || sel === i ? hex : hex + '4d');

                Chart.defaults.font.family = 'Inter, ui-sans-serif, system-ui, sans-serif';
                Chart.defaults.color = '#64748b';

                const choose = i => { sel = sel === i ? null : i; refresh(); };
                const pick = (e, _els, chart) => {
                    const p = chart.getElementsAtEventForMode(e, 'index', { intersect: false }, true);
                    if (p.length) choose(p[0].index);
                };
                const base = () => ({
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    onClick: pick,
                    plugins: {
                        legend: { display: false },
                        tooltip: { callbacks: { label: c => ' ' + c.dataset.label + ': ' + rp(c.parsed.y) } }
                    },
                    scales: {
                        y: { ticks: { callback: v => short(v) }, grid: { color: '#e2e8f0' } },
                        x: { grid: { display: false } }
                    }
                });

                // 1. Arus kas
                const flow = new Chart($('flow'), {
                    type: 'bar',
                    data: {
                        labels: D.labels,
                        datasets: [
                            { label: 'Pemasukan', data: D.income, backgroundColor: c => fade('#10b981', c.dataIndex), borderRadius: 4, order: 2 },
                            { label: 'Pengeluaran', data: D.expense, backgroundColor: c => fade('#f43f5e', c.dataIndex), borderRadius: 4, order: 2 },
                            { type: 'line', label: 'Sisa kas', data: net, borderColor: '#4f46e5', backgroundColor: '#4f46e5', tension: 0.3, pointRadius: c => (sel === c.dataIndex ? 7 : 3), order: 1 },
                            { type: 'line', label: 'Pemasukan ' + P.year, data: P.income, borderColor: '#6ee7b7', borderDash: [5, 4], pointRadius: 0, hidden: true, order: 3 },
                            { type: 'line', label: 'Pengeluaran ' + P.year, data: P.expense, borderColor: '#fda4af', borderDash: [5, 4], pointRadius: 0, hidden: true, order: 3 }
                        ]
                    },
                    options: base()
                });

                // 2. Akumulasi
                const cum = new Chart($('cum'), {
                    type: 'line',
                    data: {
                        labels: D.labels,
                        datasets: [{
                            label: 'Akumulasi sisa kas', data: cumNet, borderColor: '#4f46e5',
                            backgroundColor: 'rgba(79,70,229,.12)', fill: true, tension: 0.3,
                            pointRadius: c => (sel === c.dataIndex ? 7 : 3)
                        }]
                    },
                    options: base()
                });

                // 3. Bucket
                const BK = [
                    ['needs', 'Kebutuhan Pokok', '#f59e0b'],
                    ['wants', 'Keinginan', '#ec4899'],
                    ['savings', 'Tabungan & Investasi', '#10b981'],
                    ['debt', 'Cicilan & Utang', '#64748b']
                ];
                const bo = base();
                bo.scales.x.stacked = true;
                bo.scales.y.stacked = true;
                bo.plugins.legend = { display: true, position: 'bottom' };
                bo.plugins.tooltip.callbacks.footer = items => 'Total: ' + rp(items.reduce((s, i) => s + i.parsed.y, 0));
                const bkt = new Chart($('bkt'), {
                    type: 'bar',
                    data: {
                        labels: D.labels,
                        datasets: BK.map(([k, label, color]) => ({
                            label, data: D.buckets[k], backgroundColor: c => fade(color, c.dataIndex)
                        }))
                    },
                    options: bo
                });

                // 4. Donat kategori
                const donut = new Chart($('donut'), {
                    type: 'doughnut',
                    data: { labels: [], datasets: [{ data: [], backgroundColor: [], borderWidth: 2, borderColor: '#fff' }] },
                    options: {
                        responsive: true, maintainAspectRatio: false, cutout: '64%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: c => {
                                        const t = c.dataset.data.reduce((a, b) => a + b, 0);
                                        return ' ' + c.label + ': ' + rp(c.parsed) + ' (' + (c.parsed / t * 100).toFixed(1) + '%)';
                                    }
                                }
                            }
                        }
                    }
                });

                // ---- Render bagian dinamis ----
                const TONE = { slate: 'text-slate-800', emerald: 'text-emerald-600', rose: 'text-rose-600', indigo: 'text-indigo-600' };
                const card = (label, value, tone, hint) =>
                    '<div class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-200">' +
                    '<p class="text-xs font-medium uppercase tracking-wide text-slate-500">' + label + '</p>' +
                    '<p class="mt-1 truncate text-lg font-semibold sm:text-2xl ' + TONE[tone] + '">' + value + '</p>' +
                    '<p class="mt-0.5 text-xs text-slate-400">' + hint + '</p></div>';

                function updateCards() {
                    const ix = idx();
                    const inc = sum(D.income, ix), exp = sum(D.expense, ix), sav = sum(D.savings, ix), nt = inc - exp;
                    const active = ALL.filter(i => D.income[i] + D.expense[i] > 0).length || 1;
                    const avgInc = sum(D.income, ALL) / active, avgExp = sum(D.expense, ALL) / active;
                    const vs = (v, a) => (a > 0 ? (v >= a ? '▲ ' : '▼ ') + Math.abs((v - a) / a * 100).toFixed(0) + '% vs rata-rata bulanan' : '–');
                    const hint = (v, a) => (sel === null ? 'Rata-rata ' + rp(a) + ' / bulan' : vs(v, a));

                    $('cards').innerHTML =
                        card('Pemasukan', rp(inc), 'emerald', hint(inc, avgInc)) +
                        card('Pengeluaran', rp(exp), 'rose', hint(exp, avgExp)) +
                        card('Sisa Kas', rp(nt), nt >= 0 ? 'slate' : 'rose', inc > 0 ? (nt / inc * 100).toFixed(1) + '% dari pemasukan' : '–') +
                        card('Tabungan', rp(sav), 'indigo', inc > 0 ? (sav / inc * 100).toFixed(1) + '% dari pemasukan (target 20%)' : '–');
                }

                function updateAlloc() {
                    const ix = idx(), inc = sum(D.income, ix);
                    const rows = [
                        ['needs', 'Kebutuhan Pokok', 0.5, 'max', '≤ 50%'],
                        ['wants', 'Keinginan', 0.3, 'max', '≤ 30%'],
                        ['savings', 'Tabungan & Investasi', 0.2, 'min', '≥ 20%'],
                        ['debt', 'Cicilan & Utang', 0.3, 'max', '≤ 30%']
                    ];
                    if (inc <= 0) {
                        $('alloc').innerHTML = '<p class="py-6 text-center text-sm text-slate-400">Belum ada pemasukan di periode ini.</p>';
                        return;
                    }
                    $('alloc').innerHTML = rows.map(([k, label, t, kind, txt]) => {
                        const v = sum(D.buckets[k], ix), p = v / inc;
                        const ok = kind === 'max' ? p <= t : p >= t;
                        const w = Math.min(100, p / t * 100);
                        return '<div><div class="flex justify-between text-xs"><span class="font-medium text-slate-700">' + label + '</span>' +
                            '<span class="' + (ok ? 'text-emerald-600' : 'text-rose-600') + ' font-semibold">' + (p * 100).toFixed(1) + '%</span></div>' +
                            '<div class="mt-1 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full ' + (ok ? 'bg-emerald-500' : 'bg-rose-500') + '" style="width:' + w + '%"></div></div>' +
                            '<p class="mt-0.5 text-[11px] text-slate-400">' + rp(v) + ' · target ' + txt + '</p></div>';
                    }).join('');
                }

                function updateDonut() {
                    const ix = idx();
                    const items = D.categories[mode]
                        .map(c => ({ name: c.name, color: c.color, v: sum(c.monthly, ix) }))
                        .filter(c => c.v > 0)
                        .sort((a, b) => b.v - a.v);
                    const top = items.slice(0, 8);
                    const rest = items.slice(8).reduce((s, c) => s + c.v, 0);
                    if (rest > 0) top.push({ name: 'Lainnya', color: '#94a3b8', v: rest });
                    const total = items.reduce((s, c) => s + c.v, 0);

                    donut.data.labels = top.map(c => c.name);
                    donut.data.datasets[0].data = top.map(c => c.v);
                    donut.data.datasets[0].backgroundColor = top.map(c => c.color);
                    donut.update();

                    $('donutTotal').textContent = rp(total);
                    $('catList').innerHTML = total > 0
                        ? top.map(c =>
                            '<li class="flex items-center justify-between gap-2 py-1.5 text-sm">' +
                            '<span class="flex min-w-0 items-center gap-2"><span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background:' + esc(c.color) + '"></span>' +
                            '<span class="truncate">' + esc(c.name) + '</span></span>' +
                            '<span class="shrink-0 text-right"><span class="font-medium">' + short(c.v) + '</span> ' +
                            '<span class="text-xs text-slate-400">' + (c.v / total * 100).toFixed(0) + '%</span></span></li>').join('')
                        : '<li class="py-8 text-center text-sm text-slate-400">Belum ada data di periode ini.</li>';
                }

                function updateTable() {
                    document.querySelectorAll('#tbl tbody tr[data-m]').forEach(tr => {
                        tr.classList.toggle('bg-indigo-50', Number(tr.dataset.m) === sel);
                    });
                }

                function refresh() {
                    [flow, cum, bkt].forEach(c => c.update('none'));
                    updateCards(); updateAlloc(); updateDonut(); updateTable();
                    $('selLabel').textContent = sel === null ? 'Setahun penuh ' + D.year : D.full[sel] + ' ' + D.year;
                    $('btnReset').classList.toggle('hidden', sel === null);
                }

                // ---- Sorotan (setahun) ----
                function buildInsights() {
                    const li = t => '<li class="flex gap-2"><span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-indigo-400"></span><span>' + t + '</span></li>';
                    const out = [];
                    const totInc = sum(D.income, ALL), totExp = sum(D.expense, ALL);
                    if (totInc + totExp === 0) {
                        $('insights').innerHTML = '<li class="text-slate-400">Belum ada data untuk disorot.</li>';
                        return;
                    }
                    const maxIdx = arr => arr.indexOf(Math.max(...arr));
                    const minIdx = arr => arr.indexOf(Math.min(...arr));
                    const mE = maxIdx(D.expense);
                    if (D.expense[mE] > 0) out.push(li('Pengeluaran tertinggi di <b>' + D.full[mE] + '</b>: ' + rp(D.expense[mE]) + '.'));
                    const mB = maxIdx(net);
                    if (net[mB] > 0) out.push(li('Sisa kas terbaik di <b>' + D.full[mB] + '</b>: ' + rp(net[mB]) + '.'));
                    const mW = minIdx(net);
                    if (net[mW] < 0) out.push(li('Bulan terberat: <b>' + D.full[mW] + '</b>, defisit ' + rp(-net[mW]) + '.'));
                    const deficit = net.filter((n, i) => n < 0 && D.income[i] + D.expense[i] > 0).length;
                    out.push(li(deficit === 0 ? 'Tidak ada bulan defisit. Pertahankan!' : '<b>' + deficit + ' bulan</b> mengalami defisit (pengeluaran > pemasukan).'));
                    const cats = D.categories.expense.map(c => ({ name: c.name, v: sum(c.monthly, ALL) })).sort((a, b) => b.v - a.v);
                    if (cats.length && totExp > 0) out.push(li('Kategori terbesar: <b>' + esc(cats[0].name) + '</b> (' + (cats[0].v / totExp * 100).toFixed(0) + '% dari pengeluaran, ' + rp(cats[0].v) + ').'));
                    const sr = totInc > 0 ? sum(D.savings, ALL) / totInc * 100 : 0;
                    out.push(li('Rasio tabungan setahun <b>' + sr.toFixed(1) + '%</b> ' + (sr >= 20 ? '(memenuhi target 20%).' : '(di bawah target 20%).')));
                    if (sum(P.income, ALL) + sum(P.expense, ALL) > 0) {
                        const pe = sum(P.expense, ALL), d = (totExp - pe) / pe * 100;
                        out.push(li('Pengeluaran ' + (d >= 0 ? 'naik ' : 'turun ') + '<b>' + Math.abs(d).toFixed(0) + '%</b> dibanding ' + P.year + '.'));
                    }
                    $('insights').innerHTML = out.join('');
                }

                // ---- Interaksi ----
                document.querySelectorAll('#flowToggles [data-ds]').forEach(b => b.addEventListener('click', () => {
                    const ids = b.dataset.ds.split(',').map(Number);
                    const show = !flow.isDatasetVisible(ids[0]);
                    ids.forEach(i => flow.setDatasetVisibility(i, show));
                    b.classList.toggle('opacity-40', !show);
                    flow.update();
                }));

                document.querySelectorAll('#modeBtns [data-mode]').forEach(b => b.addEventListener('click', () => {
                    mode = b.dataset.mode;
                    document.querySelectorAll('#modeBtns [data-mode]').forEach(x => {
                        const on = x === b;
                        x.classList.toggle('bg-white', on);
                        x.classList.toggle('text-slate-900', on);
                        x.classList.toggle('shadow-sm', on);
                        x.classList.toggle('text-slate-500', !on);
                    });
                    updateDonut();
                }));

                document.querySelectorAll('#tbl tbody tr[data-m]').forEach(tr =>
                    tr.addEventListener('click', () => choose(Number(tr.dataset.m))));
                $('btnReset').addEventListener('click', () => { sel = null; refresh(); });

                $('btnCsv').addEventListener('click', () => {
                    const lines = [['Bulan', 'Pemasukan', 'Pengeluaran', 'Sisa Kas', 'Tabungan']];
                    ALL.forEach(i => lines.push([D.full[i], Math.round(D.income[i]), Math.round(D.expense[i]), Math.round(net[i]), Math.round(D.savings[i])]));
                    lines.push(['Total', Math.round(sum(D.income, ALL)), Math.round(sum(D.expense, ALL)), Math.round(sum(net, ALL)), Math.round(sum(D.savings, ALL))]);
                    const csv = '\ufeff' + lines.map(r => r.join(';')).join('\r\n');
                    const a = document.createElement('a');
                    a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
                    a.download = 'laporan-keuangan-' + D.year + '.csv';
                    a.click();
                    URL.revokeObjectURL(a.href);
                });

                buildInsights();
                refresh();
            })();
        </script>
    @endpush
</x-app-layout>