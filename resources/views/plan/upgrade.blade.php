<x-app-layout>
    <x-slot name="header">Paket Pro</x-slot>

    @php
        $waNumber = '628978475687';
        $waText   = rawurlencode(
            "Halo, saya ingin berlangganan paket Pro.\n"
            . "Nama: {$user->name}\n"
            . "Email: {$user->email}\n"
            . "Saya sudah transfer, berikut bukti pembayarannya."
        );
        $waLink = "https://wa.me/{$waNumber}?text={$waText}";
    @endphp

    <div class="mx-auto max-w-xl">
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
            <div class="bg-gradient-to-br from-indigo-600 to-indigo-800 px-6 py-8 text-center text-white">
                <p class="text-sm font-medium text-indigo-200">Paket Pro</p>
                <p class="mt-2 text-4xl font-extrabold">Rp {{ number_format($price, 0, ',', '.') }}<span class="text-base font-medium text-indigo-200"> / bulan</span></p>
            </div>

            <div class="space-y-5 p-6">
                @if ($user->hasActivePlan() && ! $user->isAdmin())
                    <div class="rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        Paket Pro kamu aktif sampai <strong>{{ $user->plan_expires_at->translatedFormat('d F Y') }}</strong>.
                    </div>
                @elseif ($user->is_plan_expired)
                    <div class="rounded-lg bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        Paket Pro kamu berakhir pada {{ $user->plan_expires_at->translatedFormat('d F Y') }}. Perpanjang untuk membuka kembali fitur Pro.
                    </div>
                @endif

                <ul class="space-y-3 text-sm text-slate-700">
                    @foreach ([
                        'Atur & kelola kategori sendiri',
                        'Financial Check-up lengkap',
                        'Laporan keuangan terperinci',
                    ] as $feature)
                        <li class="flex items-start gap-3">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            {{ $feature }}
                        </li>
                    @endforeach
                </ul>

                <div class="rounded-lg bg-slate-50 p-4 text-sm text-slate-600">
                    <p class="font-semibold text-slate-800">Cara berlangganan</p>
                    <ol class="mt-2 list-inside list-decimal space-y-1">
                        <li>Transfer ke rekening di bawah ini.</li>
                        <li>Kirim bukti transfer lewat WhatsApp.</li>
                        <li>Paket Pro aktif setelah dikonfirmasi admin.</li>
                    </ol>
                    <p class="mt-3 font-mono text-slate-900">Bank Jago 503949291247<br>a.n. Muhammad Andika Anjas Syaputra</p>
                </div>

                <a href="{{ $waLink }}" target="_blank" rel="noopener"
                   class="flex w-full items-center justify-center gap-2 rounded-lg bg-emerald-500 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-600">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.7.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35zM12.04 21.8a9.9 9.9 0 01-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 01-1.51-5.26c0-5.45 4.44-9.88 9.89-9.88a9.82 9.82 0 016.99 2.9 9.82 9.82 0 012.89 6.99c0 5.45-4.44 9.88-9.89 9.88zM12.04 0C5.46 0 .1 5.35.1 11.93c0 2.1.55 4.15 1.59 5.96L0 24l6.3-1.65a11.9 11.9 0 005.74 1.46c6.58 0 11.94-5.35 11.94-11.93 0-3.19-1.24-6.19-3.5-8.44A11.86 11.86 0 0012.04 0z"/></svg>
                    Konfirmasi via WhatsApp
                </a>
                <p class="text-center text-xs text-slate-400">WhatsApp: 0897-8475-687</p>
            </div>
        </div>
    </div>
</x-app-layout>