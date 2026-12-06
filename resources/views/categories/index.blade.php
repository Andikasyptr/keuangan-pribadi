<x-app-layout>
    <x-slot name="header">Kategori</x-slot>
    @php $inp = 'w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500'; @endphp

    <div class="grid gap-5 lg:grid-cols-3">
        <form method="POST" action="{{ route('categories.store') }}" x-data="{ type: 'expense' }"
              class="h-fit space-y-3 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            @csrf
            <h2 class="text-sm font-semibold">Tambah Kategori</h2>
            <input name="name" placeholder="Nama kategori" class="{{ $inp }}" required maxlength="60">
            <select name="type" x-model="type" class="{{ $inp }}">
                <option value="expense">Pengeluaran</option><option value="income">Pemasukan</option>
            </select>
            <select name="bucket" x-show="type === 'expense'" class="{{ $inp }}">
                @foreach (\App\Models\Category::BUCKETS as $k => $label)<option value="{{ $k }}">{{ $label }}</option>@endforeach
            </select>
            <div class="flex items-center gap-3"><label class="text-sm">Warna</label><input type="color" name="color" value="#6366f1" class="h-9 w-14 rounded border-slate-300"></div>
            <button class="w-full rounded-lg bg-indigo-600 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">Simpan</button>
        </form>

        <div class="space-y-5 lg:col-span-2">
            @php
                $groups = ['Pemasukan' => $income] + collect(\App\Models\Category::BUCKETS)->mapWithKeys(fn ($l, $k) => [$l => $expenseByBucket[$k] ?? collect()])->all();
            @endphp
            @foreach ($groups as $title => $items)
                <div class="rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
                    <h3 class="border-b border-slate-100 px-5 py-3 text-sm font-semibold">{{ $title }}</h3>
                    <ul class="divide-y divide-slate-100">
                        @forelse ($items as $c)
                            <li class="flex items-center justify-between px-5 py-3 text-sm">
                                <span class="flex items-center gap-2"><span class="h-3 w-3 rounded-full" style="background: {{ $c->color }}"></span>{{ $c->name }}
                                    <span class="text-xs text-slate-400">({{ $c->transactions_count }} transaksi)</span></span>
                                <form method="POST" action="{{ route('categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori?')">
                                    @csrf @method('DELETE')<button class="text-xs text-rose-600">Hapus</button>
                                </form>
                            </li>
                        @empty
                            <li class="px-5 py-4 text-sm text-slate-400">Belum ada kategori.</li>
                        @endforelse
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>