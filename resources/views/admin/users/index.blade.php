<x-app-layout>
    <x-slot name="header">Admin · Pengguna</x-slot>

    <div class="space-y-4">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" class="flex gap-2">
                <input name="q" value="{{ request('q') }}" placeholder="Cari nama atau email"
                       class="block w-full rounded-lg border-slate-300 py-2.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500 sm:w-72">
                <button class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/30 hover:bg-indigo-700">Cari</button>
            </form>
            <a href="{{ route('admin.payments.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">Semua pembayaran →</a>
        </div>

        <div class="overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Pengguna</th>
                        <th class="px-4 py-3">Role</th>
                        <th class="px-4 py-3">Paket</th>
                        <th class="px-4 py-3">Langganan</th>
                        <th class="px-4 py-3">Total dibayar</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $u)
                        <tr>
                            <td class="px-5 py-3.5">
                                <p class="font-medium text-slate-900">{{ $u->name }}</p>
                                <p class="text-xs text-slate-400">{{ $u->email }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                @if ($u->role === 'admin')
                                    <span class="inline-flex rounded-full bg-indigo-50 px-2 py-0.5 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-600/20">Admin</span>
                                @else
                                    <span class="text-slate-500">User</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="font-medium">{{ $u->plan_label }}</span>
                                @if ($u->plan_expires_at)
                                    <p class="text-xs {{ $u->is_plan_expired ? 'text-rose-600' : 'text-slate-400' }}">
                                        s/d {{ $u->plan_expires_at->translatedFormat('d M Y') }}{{ $u->is_plan_expired ? ' (habis)' : '' }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">{{ $u->subscriptions_count }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5">Rp {{ number_format($u->paid_total ?? 0, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('admin.users.show', $u) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Kelola</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-sm text-slate-400">Tidak ada pengguna ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $users->links() }}
    </div>
</x-app-layout>