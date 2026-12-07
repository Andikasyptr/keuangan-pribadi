@php
    $t = $transaction ?? null;
    $inp = 'w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500';
@endphp
<div x-data="{
        type: '{{ old('type', $t->type ?? 'expense') }}',
        cat: '{{ old('category_id', $t->category_id ?? '') }}',
        wallet: '{{ old('wallet_id', $t->wallet_id ?? $defaultWalletId) }}',
        withdraw: {{ old('is_withdrawal') ? 'true' : 'false' }},
        cats: @js($categories->map(fn ($c) => ['id' => $c->id, 'name' => $c->name, 'type' => $c->type])->values()),
        wallets: @js($wallets->map(fn ($w) => ['id' => $w->id, 'name' => $w->name, 'type' => $w->type, 'balance' => (float) $w->balance])->values()),
        fmt(n) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(n); }
    }" class="space-y-4">

    {{-- Jenis --}}
    <div class="grid grid-cols-2 gap-2 rounded-lg bg-slate-100 p-1 text-sm font-medium">
        <label class="cursor-pointer rounded-md py-2 text-center" :class="type === 'expense' ? 'bg-white text-rose-600 shadow-sm' : 'text-slate-500'">
            <input type="radio" name="type" value="expense" x-model="type" @change="cat = ''" class="sr-only"> Pengeluaran
        </label>
        <label class="cursor-pointer rounded-md py-2 text-center" :class="type === 'income' ? 'bg-white text-emerald-600 shadow-sm' : 'text-slate-500'">
            <input type="radio" name="type" value="income" x-model="type" @change="cat = ''; withdraw = false" class="sr-only"> Pemasukan
        </label>
    </div>

    {{-- Pilihan tarik tunai (hanya saat membuat pengeluaran baru) --}}
    @unless ($t)
        <label x-show="type === 'expense'" class="flex cursor-pointer items-start gap-3 rounded-lg border border-amber-200 bg-amber-50 p-3">
            <input type="checkbox" name="is_withdrawal" value="1" x-model="withdraw" @change="wallet = ''" class="mt-0.5 rounded border-slate-300 text-amber-600 focus:ring-amber-500">
            <span class="text-sm">
                <span class="font-semibold text-amber-900">Tarik tunai</span>
                <span class="block text-xs text-amber-800">Pindahkan saldo rekening ke kantong Cash. Bukan pengeluaran.</span>
            </span>
        </label>
    @endunless

    {{-- Kantong --}}
    <div>
        <label class="mb-1 block text-sm font-medium" x-text="withdraw ? 'Tarik dari rekening' : 'Kantong'"></label>
        <select name="wallet_id" x-model="wallet" class="{{ $inp }}" required>
            <option value="">Pilih kantong…</option>
            <template x-for="w in wallets.filter(w => !withdraw || w.type !== 'cash')" :key="w.id">
                <option :value="w.id" x-text="w.name + ' — ' + fmt(w.balance)" :selected="w.id == wallet"></option>
            </template>
        </select>
        <p x-show="withdraw" x-cloak class="mt-1 text-xs text-slate-500">Tujuan: kantong <strong>Cash</strong> (otomatis).</p>
    </div>

    {{-- Kategori (disembunyikan saat tarik tunai) --}}
    <div x-show="!withdraw">
        <label class="mb-1 block text-sm font-medium">Kategori</label>
        <select name="category_id" x-model="cat" class="{{ $inp }}" :required="!withdraw" :disabled="withdraw">
            <option value="">Pilih kategori…</option>
            <template x-for="c in cats.filter(c => c.type === type)" :key="c.id">
                <option :value="c.id" x-text="c.name" :selected="c.id == cat"></option>
            </template>
        </select>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium" x-text="withdraw ? 'Jumlah ditarik (Rp)' : 'Jumlah (Rp)'"></label>
            <input type="number" name="amount" min="1" step="1" inputmode="numeric" value="{{ old('amount', isset($t) ? (int) $t->amount : '') }}" class="{{ $inp }}" required>
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Tanggal</label>
            <input type="date" name="transaction_date" value="{{ old('transaction_date', isset($t) ? $t->transaction_date->toDateString() : now()->toDateString()) }}" class="{{ $inp }}" required>
        </div>
    </div>

    {{-- Biaya admin (hanya tarik tunai) --}}
    <div x-show="withdraw" x-cloak>
        <label class="mb-1 block text-sm font-medium">Biaya admin (opsional)</label>
        <input type="number" name="fee" min="0" step="1" inputmode="numeric" value="{{ old('fee') }}" placeholder="0" class="{{ $inp }}" :disabled="!withdraw">
        <p class="mt-1 text-xs text-slate-500">Dicatat sebagai pengeluaran "Biaya Admin & Bank" dan memotong saldo rekening.</p>
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium">Keterangan</label>
        <input type="text" name="description" value="{{ old('description', $t->description ?? '') }}" maxlength="255" class="{{ $inp }}" placeholder="Contoh: Belanja bulanan">
    </div>

    <div x-show="!withdraw">
        <label class="mb-1 block text-sm font-medium">Metode pembayaran</label>
        <input list="methods" name="payment_method" value="{{ old('payment_method', $t->payment_method ?? '') }}" class="{{ $inp }}" :disabled="withdraw">
        <datalist id="methods"><option>Tunai</option><option>Transfer</option><option>QRIS</option><option>Kartu Debit</option><option>Kartu Kredit</option><option>E-Wallet</option></datalist>
    </div>

    <div class="flex gap-2 pt-2">
        <button class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700" x-text="withdraw ? 'Tarik Tunai' : 'Simpan'">Simpan</button>
        <a href="{{ route('transactions.index') }}" class="rounded-lg px-5 py-2.5 text-sm text-slate-600 hover:bg-slate-100">Batal</a>
    </div>
</div>