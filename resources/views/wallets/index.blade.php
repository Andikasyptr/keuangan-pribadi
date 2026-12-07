<x-app-layout>
    <x-slot name="header">Kantong</x-slot>
    @php
        $inp = 'w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500';
        $badge = ['bank' => 'bg-indigo-100 text-indigo-700', 'cash' => 'bg-amber-100 text-amber-700', 'ewallet' => 'bg-sky-100 text-sky-700'];
    @endphp

    {{-- Total --}}
    <div class="rounded-xl bg-gradient-to-br from-slate-900 to-indigo-900 p-5 text-white shadow-sm">
        <p class="text-xs uppercase tracking-wider text-slate-300">Total Saldo Semua Kantong</p>
        <p class="mt-1 text-3xl font-bold">{{ rupiah($wallets->sum('balance')) }}</p>
    </div>

    {{-- Kartu kantong --}}
    <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($wallets as $w)
            <div x-data="{ edit: false }" class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="flex items-center gap-2 truncate font-semibold"><span class="h-3 w-3 shrink-0 rounded-full" style="background: {{ $w->color }}"></span>{{ $w->name }}</p>
                        <span class="mt-1 inline-block rounded-full px-2 py-0.5 text-xs font-medium {{ $badge[$w->type] }}">{{ \App\Models\Wallet::TYPES[$w->type] }}</span>
                    </div>
                    <button @click="edit = !edit" class="text-xs text-indigo-600" x-text="edit ? 'Tutup' : 'Ubah'"></button>
                </div>
                <p class="mt-4 text-2xl font-bold {{ $w->balance < 0 ? 'text-rose-600' : '' }}">{{ rupiah($w->balance) }}</p>
                <p class="text-xs text-slate-400">Saldo awal {{ rupiah($w->opening_balance) }}</p>

                <form x-show="edit" x-cloak method="POST" action="{{ route('wallets.update', $w) }}" class="mt-3 space-y-2 border-t border-slate-100 pt-3">
                    @csrf @method('PATCH')
                    <input name="name" value="{{ $w->name }}" class="{{ $inp }}" required maxlength="60">
                    <input type="number" name="opening_balance" min="0" step="1" value="{{ (int) $w->opening_balance }}" class="{{ $inp }}" required>
                    <p class="text-xs text-slate-400">Saldo awal = isi kantong sebelum Anda mulai mencatat.</p>
                    <div class="flex items-center justify-between">
                        <button class="rounded-lg bg-indigo-600 px-4 py-2 text-xs font-medium text-white">Simpan</button>
                    </div>
                </form>
                <form x-show="edit" x-cloak method="POST" action="{{ route('wallets.destroy', $w) }}" onsubmit="return confirm('Hapus kantong ini?')" class="mt-2">
                    @csrf @method('DELETE')<button class="text-xs text-rose-600">Hapus kantong</button>
                </form>
            </div>
        @endforeach
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        {{-- Pindah saldo / tarik tunai --}}
        <form method="POST" action="{{ route('transfers.store') }}" class="space-y-3 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            @csrf
            <div>
                <h2 class="text-sm font-semibold">Pindah Saldo / Tarik Tunai / Setor Tunai</h2>
                <p class="text-xs text-slate-500">Pilih tujuan <strong>Cash</strong> untuk tarik tunai. Perpindahan bukan pemasukan atau pengeluaran.</p>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-medium">Dari</label>
                    <select name="from_wallet_id" class="{{ $inp }}" required>
                        @foreach ($wallets as $w)<option value="{{ $w->id }}" @selected(old('from_wallet_id') == $w->id)>{{ $w->name }} ({{ rupiah($w->balance) }})</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium">Ke</label>
                    <select name="to_wallet_id" class="{{ $inp }}" required>
                        @foreach ($wallets as $w)<option value="{{ $w->id }}" @selected(old('to_wallet_id', $wallets->firstWhere('type', 'cash')?->id) == $w->id)>{{ $w->name }}</option>@endforeach
                    </select>
                </div>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <input type="number" name="amount" min="1" placeholder="Jumlah (Rp)" value="{{ old('amount') }}" class="{{ $inp }}" required>
                <input type="number" name="fee" min="0" placeholder="Biaya admin (opsional)" value="{{ old('fee') }}" class="{{ $inp }}">
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <input type="date" name="transfer_date" value="{{ old('transfer_date', now()->toDateString()) }}" class="{{ $inp }}" required>
                <input name="note" placeholder="Catatan (opsional)" value="{{ old('note') }}" class="{{ $inp }}">
            </div>
            <button class="w-full rounded-lg bg-indigo-600 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">Pindahkan Saldo</button>
        </form>

        {{-- Tambah kantong --}}
        <form method="POST" action="{{ route('wallets.store') }}" class="h-fit space-y-3 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            @csrf
            <h2 class="text-sm font-semibold">Tambah Kantong Baru</h2>
            <input name="name" placeholder="Nama (mis. BCA, Mandiri, GoPay)" class="{{ $inp }}" required maxlength="60">
            <div class="grid gap-3 sm:grid-cols-2">
                <select name="type" class="{{ $inp }}">
                    @foreach (\App\Models\Wallet::TYPES as $k => $label)<option value="{{ $k }}">{{ $label }}</option>@endforeach
                </select>
                <input type="number" name="opening_balance" min="0" placeholder="Saldo awal (Rp)" class="{{ $inp }}">
            </div>
            <div class="flex items-center gap-3"><label class="text-sm">Warna</label><input type="color" name="color" value="#6366f1" class="h-9 w-14 rounded border-slate-300"></div>
            <button class="w-full rounded-lg bg-slate-800 py-2.5 text-sm font-medium text-white hover:bg-slate-900">Tambah Kantong</button>
        </form>
    </div>

    {{-- Riwayat perpindahan --}}
    <div class="mt-5 rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <h2 class="border-b border-slate-100 px-5 py-3 text-sm font-semibold">Riwayat Perpindahan Saldo</h2>
        <ul class="divide-y divide-slate-100">
            @forelse ($transfers as $tr)
                <li class="flex items-center gap-3 p-4 text-sm">
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-medium">
                            {{ $tr->from->name }} → {{ $tr->to->name }}
                            @if ($tr->kind === 'withdrawal')<span class="ml-1 rounded bg-amber-100 px-1.5 py-0.5 text-xs text-amber-700">Tarik tunai</span>@endif
                        </p>
                        <p class="truncate text-xs text-slate-400">{{ $tr->transfer_date->translatedFormat('d M Y') }}@if ($tr->note) · {{ $tr->note }}@endif @if ($tr->fee > 0) · biaya admin {{ rupiah($tr->fee) }}@endif</p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold">{{ rupiah($tr->amount) }}</p>
                        <form method="POST" action="{{ route('transfers.destroy', $tr) }}" onsubmit="return confirm('Batalkan perpindahan ini?')">
                            @csrf @method('DELETE')<button class="text-xs text-rose-600">Batalkan</button>
                        </form>
                    </div>
                </li>
            @empty
                <li class="p-8 text-center text-sm text-slate-400">Belum ada perpindahan saldo.</li>
            @endforelse
        </ul>
    </div>
</x-app-layout>