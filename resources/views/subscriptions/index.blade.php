<x-app-layout>
    <x-slot name="header">Langganan</x-slot>

    @php
        $badge = [
            'active' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'paused' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'cancelled' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
        ];
        $card = 'rounded-xl bg-white shadow-sm ring-1 ring-slate-200';
    @endphp

    <div class="space-y-6">
        <div class="flex items-center justify-between gap-3">
            <p class="text-sm text-slate-500">Pantau tagihan berulang agar tidak ada yang terlewat.</p>
            <a href="{{ route('subscriptions.create') }}"
               class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/30 transition hover:bg-indigo-700">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Tambah
            </a>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="{{ $card }} p-5">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Per bulan</p>
                <p class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Rp {{ number_format($monthlyTotal, 0, ',', '.') }}</p>
            </div>
            <div class="{{ $card }} p-5">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Per tahun</p>
                <p class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Rp {{ number_format($yearlyTotal, 0, ',', '.') }}</p>
            </div>
            <div class="{{ $card }} p-5">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Segera jatuh tempo</p>
                <p class="mt-1 text-2xl font-bold tracking-tight {{ $dueSoonCount ? 'text-amber-600' : 'text-slate-900' }}">{{ $dueSoonCount }}</p>
            </div>
        </div>

        <div class="{{ $card }} overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Nama</th>
                        <th class="px-4 py-3">Nominal</th>
                        <th class="px-4 py-3">Siklus</th>
                        <th class="px-4 py-3">Tagih berikutnya</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($subscriptions as $s)
                        <tr class="{{ $s->status !== 'active' ? 'text-slate-400' : '' }}">
                            <td class="px-5 py-3.5">
                                <p class="font-medium {{ $s->status === 'active' ? 'text-slate-900' : '' }}">{{ $s->name }}</p>
                                @if ($s->category)
                                    <p class="text-xs text-slate-400">{{ $s->category }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5">Rp {{ number_format($s->amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3.5">{{ $s->billing_cycle->label() }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5">
                                {{ $s->next_billing_date->translatedFormat('d M Y') }}
                                @if ($s->is_overdue)
                                    <span class="ml-1 rounded-full bg-rose-50 px-2 py-0.5 text-xs font-medium text-rose-700">terlambat</span>
                                @elseif ($s->is_due_soon)
                                    <span class="ml-1 rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700">segera</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $badge[$s->status] ?? $badge['cancelled'] }}">{{ $s->status_label }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    @if ($s->status === 'active')
                                        <form method="POST" action="{{ route('subscriptions.pay', $s) }}">
                                            @csrf
                                            <button class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">Tandai dibayar</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('subscriptions.edit', $s) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Ubah</a>
                                    <form method="POST" action="{{ route('subscriptions.destroy', $s) }}" onsubmit="return confirm('Hapus langganan ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-xs font-semibold text-rose-600 hover:text-rose-700">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-sm text-slate-400">Belum ada langganan. Klik “Tambah” untuk mulai mencatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>