@php
    $t = $transaction ?? null;
    $inp = 'w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500';
@endphp
<div x-data="{
        type: '{{ old('type', $t->type ?? 'expense') }}',
        cat: '{{ old('category_id', $t->category_id ?? '') }}',
        cats: @js($categories->map(fn ($c) => ['id' => $c->id, 'name' => $c->name, 'type' => $c->type])->values())
    }" class="space-y-4">

    <div class="grid grid-cols-2 gap-2 rounded-lg bg-slate-100 p-1 text-sm font-medium">
        <label class="cursor-pointer rounded-md py-2 text-center" :class="type === 'expense' ? 'bg-white text-rose-600 shadow-sm' : 'text-slate-500'">
            <input type="radio" name="type" value="expense" x-model="type" @change="cat = ''" class="sr-only"> Pengeluaran
        </label>
        <label class="cursor-pointer rounded-md py-2 text-center" :class="type === 'income' ? 'bg-white text-emerald-600 shadow-sm' : 'text-slate-500'">
            <input type="radio" name="type" value="income" x-model="type" @change="cat = ''" class="sr-only"> Pemasukan
        </label>
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium">Kategori</label>
        <select name="category_id" x-model="cat" class="{{ $inp }}" required>
            <option value="">Pilih kategori…</option>
            <template x-for="c in cats.filter(c => c.type === type)" :key="c.id">
                <option :value="c.id" x-text="c.name" :selected="c.id == cat"></option>
            </template>
        </select>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Jumlah (Rp)</label>
            <input type="number" name="amount" min="1" step="1" inputmode="numeric" value="{{ old('amount', isset($t) ? (int) $t->amount : '') }}" class="{{ $inp }}" required>
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Tanggal</label>
            <input type="date" name="transaction_date" value="{{ old('transaction_date', isset($t) ? $t->transaction_date->toDateString() : now()->toDateString()) }}" class="{{ $inp }}" required>
        </div>
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium">Keterangan</label>
        <input type="text" name="description" value="{{ old('description', $t->description ?? '') }}" maxlength="255" class="{{ $inp }}" placeholder="Contoh: Belanja bulanan">
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium">Metode pembayaran</label>
        <input list="methods" name="payment_method" value="{{ old('payment_method', $t->payment_method ?? '') }}" class="{{ $inp }}">
        <datalist id="methods"><option>Tunai</option><option>Transfer</option><option>QRIS</option><option>Kartu Debit</option><option>Kartu Kredit</option><option>E-Wallet</option></datalist>
    </div>

    <div class="flex gap-2 pt-2">
        <button class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">Simpan</button>
        <a href="{{ route('transactions.index') }}" class="rounded-lg px-5 py-2.5 text-sm text-slate-600 hover:bg-slate-100">Batal</a>
    </div>
</div>