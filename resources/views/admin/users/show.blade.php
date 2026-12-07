<x-app-layout>
    <x-slot name="header">Kelola Pengguna</x-slot>

    @php
        $input = 'block w-full rounded-lg border-slate-300 py-2.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500';
        $label = 'mb-1.5 block text-sm font-medium text-slate-700';
        $btn = 'rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/30 transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2';
        $card = 'rounded-xl bg-white shadow-sm ring-1 ring-slate-200';
    @endphp

    <div class="space-y-6">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-700">← Kembali ke daftar pengguna</a>

        {{-- Paket Pro (aksi cepat) --}}
        <div class="{{ $card }} p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-base font-semibold text-slate-900">Paket Pro</h3>
                    <p class="mt-0.5 text-sm text-slate-500">
                        @if ($user->isAdmin())
                            Admin otomatis punya akses penuh.
                        @elseif ($user->hasActivePlan())
                            Aktif sampai {{ $user->plan_expires_at->translatedFormat('d F Y') }}
                        @elseif ($user->is_plan_expired)
                            Habis sejak {{ $user->plan_expires_at->translatedFormat('d F Y') }}
                        @else
                            Belum berlangganan (Free)
                        @endif
                    </p>
                </div>
                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $user->hasActivePlan() ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-100 text-slate-600' }}">
                    {{ $user->isAdmin() ? 'Admin' : ($user->hasActivePlan() ? 'Pro' : 'Free') }}
                </span>
            </div>

            <form method="POST" action="{{ route('admin.users.plan.grant', $user) }}" class="mt-4 flex flex-wrap items-end gap-3">
                @csrf
                <div>
                    <label for="months" class="{{ $label }}">Durasi</label>
                    <select id="months" name="months" class="{{ $input }}">
                        @foreach ([1 => '1 bulan', 3 => '3 bulan', 6 => '6 bulan', 12 => '12 bulan'] as $m => $text)
                            <option value="{{ $m }}">{{ $text }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="{{ $btn }}">{{ $user->hasActivePlan() ? 'Perpanjang Pro' : 'Aktifkan Pro' }}</button>
            </form>

            @if ($user->hasActivePlan() && ! $user->isAdmin())
                <form method="POST" action="{{ route('admin.users.plan.revoke', $user) }}" class="mt-3"
                      onsubmit="return confirm('Cabut paket Pro user ini?')">
                    @csrf @method('DELETE')
                    <button class="text-sm font-semibold text-rose-600 hover:text-rose-700">Cabut Pro</button>
                </form>
            @endif
        </div>

        {{-- Akun --}}
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="{{ $card }} p-6">
            @csrf @method('PATCH')
            <div class="mb-5">
                <h2 class="text-lg font-bold tracking-tight text-slate-900">{{ $user->name }}</h2>
                <p class="text-sm text-slate-500">{{ $user->email }}</p>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div>
                    <label for="role" class="{{ $label }}">Role</label>
                    <select id="role" name="role" class="{{ $input }} @error('role') border-rose-400 @enderror">
                        <option value="user" @selected(old('role', $user->role) === 'user')>User</option>
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                    </select>
                    @error('role')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="plan" class="{{ $label }}">Label paket</label>
                    <select id="plan" name="plan" class="{{ $input }}">
                        @foreach (\App\Models\User::PLANS as $value => $text)
                            <option value="{{ $value }}" @selected(old('plan', $user->plan) === $value)>{{ $text }}</option>
                        @endforeach
                    </select>
                    @error('plan')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="plan_expires_at" class="{{ $label }}">Paket berlaku s/d</label>
                    <input id="plan_expires_at" type="date" name="plan_expires_at"
                           value="{{ old('plan_expires_at', optional($user->plan_expires_at)->format('Y-m-d')) }}" class="{{ $input }}">
                    @error('plan_expires_at')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-5"><button class="{{ $btn }}">Simpan akun</button></div>
        </form>

        {{-- Catat pembayaran --}}
        <form method="POST" action="{{ route('admin.users.payments.store', $user) }}" class="{{ $card }} p-6">
            @csrf
            <h3 class="mb-5 text-base font-semibold text-slate-900">Catat pembayaran</h3>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div>
                    <label for="amount" class="{{ $label }}">Nominal (Rp)</label>
                    <input id="amount" name="amount" inputmode="numeric" value="{{ old('amount', config('app.pro_price', 49000)) }}" required placeholder="49000"
                           class="{{ $input }} @error('amount') border-rose-400 @enderror">
                    @error('amount')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="pay_status" class="{{ $label }}">Status</label>
                    <select id="pay_status" name="status" class="{{ $input }}">
                        @foreach (\App\Models\Payment::STATUSES as $value => $text)
                            <option value="{{ $value }}" @selected(old('status', 'paid') === $value)>{{ $text }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="method" class="{{ $label }}">Metode</label>
                    <input id="method" name="method" value="{{ old('method') }}" placeholder="Transfer, QRIS…" class="{{ $input }}">
                </div>
                <div>
                    <label for="reference" class="{{ $label }}">No. referensi</label>
                    <input id="reference" name="reference" value="{{ old('reference') }}" class="{{ $input }}">
                </div>
                <div>
                    <label for="paid_at" class="{{ $label }}">Tanggal bayar</label>
                    <input id="paid_at" type="date" name="paid_at" value="{{ old('paid_at') }}" class="{{ $input }}">
                </div>
            </div>

            <div class="mt-5"><button class="{{ $btn }}">Simpan pembayaran</button></div>
        </form>

        {{-- Riwayat pembayaran --}}
        <div class="{{ $card }} overflow-x-auto">
            <h3 class="px-6 pb-3 pt-5 text-base font-semibold text-slate-900">Riwayat pembayaran</h3>
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <tbody class="divide-y divide-slate-100">
                    @forelse ($payments as $p)
                        <tr>
                            <td class="whitespace-nowrap px-6 py-3.5">{{ ($p->paid_at ?? $p->created_at)->translatedFormat('d M Y') }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 font-medium text-slate-900">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3.5">
                                <p class="text-xs text-slate-400">{{ collect([$p->method, $p->reference])->filter()->join(' · ') ?: '—' }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <form method="POST" action="{{ route('admin.payments.update', $p) }}" class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <select name="status" class="rounded-lg border-slate-300 py-1.5 text-xs shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        @foreach (\App\Models\Payment::STATUSES as $value => $text)
                                            <option value="{{ $value }}" @selected($p->status === $value)>{{ $text }}</option>
                                        @endforeach
                                    </select>
                                    <button class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Simpan</button>
                                </form>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <form method="POST" action="{{ route('admin.payments.destroy', $p) }}" onsubmit="return confirm('Hapus catatan pembayaran ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-xs font-semibold text-rose-600 hover:text-rose-700">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="px-6 py-10 text-center text-sm text-slate-400">Belum ada pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>