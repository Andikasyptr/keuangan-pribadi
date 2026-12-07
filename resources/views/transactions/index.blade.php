<x-app-layout>
    <x-slot name="header">Transaksi</x-slot>

    <form method="GET" class="mb-4 grid grid-cols-2 gap-2 sm:flex sm:items-center">
        <input type="month" name="month" value="{{ $month->format('Y-m') }}" class="col-span-2 rounded-lg border-slate-300 text-sm">
        <select name="type" class="rounded-lg border-slate-300 text-sm">
            <option value="">Semua jenis</option>
            <option value="income" @selected(request('type') === 'income')>Pemasukan</option>
            <option value="expense" @selected(request('type') === 'expense')>Pengeluaran</option>
        </select>
        <select name="category_id" class="rounded-lg border-slate-300 text-sm">
            <option value="">Semua kategori</option>
            @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>@endforeach
        </select>
            <select name="wallet_id" class="rounded-lg border-slate-300 text-sm">
        <option value="">Semua kantong</option>
        @foreach ($wallets as $w)<option value="{{ $w->id }}" @selected(request('wallet_id') == $w->id)>{{ $w->name }}</option>@endforeach
    </select>
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white">Filter</button>
    </form>

    <div class="mb-4 grid grid-cols-3 gap-3">
        <x-stat-card label="Masuk" :value="rupiah($income)" tone="emerald" />
        <x-stat-card label="Keluar" :value="rupiah($expense)" tone="rose" />
        <x-stat-card label="Selisih" :value="rupiah($income - $expense)" :tone="$income >= $expense ? 'slate' : 'rose'" />
    </div>

    <div class="rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <ul class="divide-y divide-slate-100">
            @forelse ($transactions as $t)
                <li class="flex items-center gap-3 p-4">
                    <span class="h-10 w-1.5 shrink-0 rounded-full" style="background: {{ $t->category->color }}"></span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium">{{ $t->description ?: $t->category->name }}</p>
                        <p class="truncate text-xs text-slate-400">
                            {{ $t->transaction_date->translatedFormat('d M Y') }} · {{ $t->category->name }}
                            @if ($t->category->bucket) · {{ \App\Models\Category::BUCKETS[$t->category->bucket] }} @endif
                           @if ($t->wallet) · {{ $t->wallet->name }} @endif
                            @if ($t->payment_method) · {{ $t->payment_method }} @endif
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold {{ $t->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">{{ $t->type === 'income' ? '+' : '-' }}{{ rupiah($t->amount) }}</p>
                        <div class="mt-1 flex justify-end gap-3 text-xs">
                            <a href="{{ route('transactions.edit', $t) }}" class="text-indigo-600">Ubah</a>
                            <form method="POST" action="{{ route('transactions.destroy', $t) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                                @csrf @method('DELETE')<button class="text-rose-600">Hapus</button>
                            </form>
                        </div>
                    </div>
                </li>
            @empty
                <li class="p-10 text-center text-sm text-slate-400">Belum ada transaksi di periode ini.</li>
            @endforelse
        </ul>
    </div>
    <div class="mt-4">{{ $transactions->links() }}</div>
</x-app-layout>