<x-guest-layout>
    <div class="mb-7">
        <h2 class="text-2xl font-bold tracking-tight text-slate-900">Lupa kata sandi?</h2>
        <p class="mt-1 text-sm text-slate-500">Masukkan email Anda. Kami akan mengirim tautan untuk mengatur ulang kata sandi.</p>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com"
                   class="block w-full rounded-lg border-slate-300 py-2.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500 @error('email') border-rose-400 @enderror">
            @error('email')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>
        <button class="w-full rounded-lg bg-indigo-600 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Kirim Tautan Reset</button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500"><a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">&larr; Kembali ke halaman masuk</a></p>
</x-guest-layout>