<x-app-layout>
    <x-slot name="header">Admin · Pembayaran</x-slot>

    @php
        $badge = [
            'paid' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'pending' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'failed' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
            'refunded' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
        ];
    @endphp

    <div class="space-y-4">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <form method="GET">
                <select name="status" onchange="this.form.submit()"
                        class="rounded-lg border-slate-300 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Payment::STATUSES as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </form>
            <div class="rounded-xl bg-white px-5 py-3 shadow-sm ring-1 ring-slate-200">
                <span class="text-xs font-medium uppercase tracking-wider text-slate-400">Total lunas</span>
                <span class="ml-2 text-lg font-bold text-slate-900">Rp {{ number_format($paidTotal, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-4 py-3">Pengguna</th>
                        <th class="px-4 py-3">Langganan</th>
                        <th class="px-4 py-3">Nominal</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($payments as $p)
                        <tr>
                            <td class="whitespace-nowrap px-5 py-3.5">{{ ($p->paid_at ?? $p->created_at)->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-3.5">
                                <a href="{{ route('admin.users.show', $p->user_id) }}" class="font-medium text-indigo-600 hover:text-indigo-700">{{ $p->user->name }}</a>
                            </td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $p->subscription?->name ?? '—' }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $badge[$p->status] ?? $badge['refunded'] }}">{{ $p->status_label }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-slate-400">Tidak ada pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $payments->links() }}
    </div>
</x-app-layout>