<x-app-layout>
    <x-slot name="header">Target Tabungan</x-slot>
    @php $inp = 'w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500'; @endphp

    <div class="grid gap-5 lg:grid-cols-3">
        <form method="POST" action="{{ route('goals.store') }}" class="h-fit space-y-3 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            @csrf
            <h2 class="text-sm font-semibold">Buat Target Baru</h2>
            <input name="name" placeholder="Contoh: Dana Darurat, DP Rumah, Umroh" class="{{ $inp }}" required>
            <input type="number" name="target_amount" min="1" placeholder="Nominal target (Rp)" class="{{ $inp }}" required>
            <input type="date" name="target_date" min="{{ now()->addDay()->toDateString() }}" class="{{ $inp }}" required>
            <textarea name="notes" rows="2" placeholder="Catatan (opsional)" class="{{ $inp }}"></textarea>
            <label class="flex items-start gap-2 text-sm"><input type="checkbox" name="is_emergency_fund" value="1" class="mt-0.5 rounded border-slate-300 text-indigo-600">
                <span>Ini <strong>Dana Darurat</strong><br><span class="text-xs text-slate-400">Dipakai menghitung skor check-up</span></span></label>
            <button class="w-full rounded-lg bg-indigo-600 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">Buat Target</button>
        </form>

        <div class="space-y-4 lg:col-span-2">
            @forelse ($goals as $g)
                @php $late = $g->months_left === 0 && $g->remaining > 0; @endphp
                <div x-data="{ show: false }" class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h3 class="truncate font-semibold">{{ $g->name }} @if ($g->is_emergency_fund)<span class="ml-1 rounded bg-emerald-100 px-1.5 py-0.5 text-xs text-emerald-700">Dana Darurat</span>@endif</h3>
                            <p class="text-xs text-slate-400">Target {{ $g->target_date->translatedFormat('d M Y') }} · {{ $g->months_left }} bulan lagi</p>
                        </div>
                        <form method="POST" action="{{ route('goals.destroy', $g) }}" onsubmit="return confirm('Hapus target? Riwayat transaksi tetap ada.')">
                            @csrf @method('DELETE')<button class="text-xs text-rose-600">Hapus</button>
                        </form>
                    </div>

                    <div class="mt-4 flex items-end justify-between text-sm">
                        <span class="text-lg font-semibold text-indigo-600">{{ rupiah($g->saved_amount) }}</span>
                        <span class="text-slate-500">dari {{ rupiah($g->target_amount) }} ({{ $g->percent }}%)</span>
                    </div>
                    <div class="mt-1 h-3 rounded-full bg-slate-100"><div class="h-3 rounded-full bg-indigo-500" style="width: {{ $g->percent }}%"></div></div>

                    <div class="mt-3 rounded-lg px-3 py-2 text-sm {{ $g->remaining <= 0 ? 'bg-emerald-50 text-emerald-800' : ($late ? 'bg-rose-50 text-rose-800' : 'bg-slate-50 text-slate-700') }}">
                        @if ($g->remaining <= 0)
                            🎉 Target tercapai!
                        @elseif ($late)
                            Tenggat sudah lewat. Sisa {{ rupiah($g->remaining) }} — perpanjang tenggat atau naikkan setoran.
                        @else
                            Agar tepat waktu, sisihkan <strong>{{ rupiah($g->required_monthly) }}/bulan</strong> (≈ {{ rupiah(ceil($g->required_monthly / 4.345)) }}/minggu).
                        @endif
                    </div>

                    @if ($g->remaining > 0)
                        <button @click="show = !show" class="mt-3 text-sm font-medium text-indigo-600" x-text="show ? 'Tutup' : '+ Setor Tabungan'"></button>
                        <form x-show="show" x-cloak method="POST" action="{{ route('goals.contribute', $g) }}" class="mt-3 grid gap-2 sm:grid-cols-4">
                            @csrf
                            <input type="number" name="amount" min="1" value="{{ (int) $g->required_monthly }}" class="{{ $inp }} sm:col-span-1" required>
                            <input type="date" name="contributed_at" value="{{ now()->toDateString() }}" class="{{ $inp }}" required>
                            <input name="note" placeholder="Catatan" class="{{ $inp }}">
                            <button class="rounded-lg bg-indigo-600 py-2 text-sm font-medium text-white">Simpan</button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="rounded-xl bg-white p-10 text-center text-sm text-slate-400 shadow-sm ring-1 ring-slate-200">Belum ada target. Mulai dengan <strong>Dana Darurat</strong>.</div>
            @endforelse
        </div>
    </div>
</x-app-layout>