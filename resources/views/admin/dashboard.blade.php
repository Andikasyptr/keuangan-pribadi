<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        {{-- Ringkasan Statistik --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="text-sm text-gray-500">Total Pengguna</div>
                <div class="text-2xl font-bold mt-1">{{ $totalUsers }}</div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="text-sm text-gray-500">Pengguna Pro</div>
                <div class="text-2xl font-bold text-indigo-600 mt-1">{{ $proUsers }}</div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="text-sm text-gray-500">Pendapatan Bulan Ini</div>
                <div class="text-2xl font-bold text-emerald-600 mt-1">
                    Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}
                </div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="text-sm text-gray-500">Total Pendapatan</div>
                <div class="text-2xl font-bold mt-1">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </div>
            </div>
        </div>

        {{-- Tabel Pembayaran Masuk Terbaru --}}
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-lg">Pembayaran Terbaru</h3>
                <a href="{{ route('admin.payments.index') }}" class="text-sm text-indigo-600 hover:underline">
                    Lihat Semua
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b text-sm text-gray-500">
                            <th class="py-2">Pengguna</th>
                            <th class="py-2">Jumlah</th>
                            <th class="py-2">Status</th>
                            <th class="py-2">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y text-sm">
                        @forelse ($recentPayments as $payment)
                            <tr>
                                <td class="py-2">{{ $payment->user->name ?? '-' }}</td>
                                <td class="py-2">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                <td class="py-2">{{ ucfirst($payment->status) }}</td>
                                <td class="py-2">{{ $payment->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center text-gray-400">Belum ada pembayaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>