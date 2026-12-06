<x-guest-layout>
    @php
        $base = 'block w-full rounded-lg border-slate-300 py-2.5 pl-10 text-sm shadow-sm placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500';
        $ico = 'pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400';
    @endphp

    <div class="mb-7">
        <h2 class="text-2xl font-bold tracking-tight text-slate-900">Buat akun baru</h2>
        <p class="mt-1 text-sm text-slate-500">Mulai kelola keuangan Anda dalam hitungan menit.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5"
          x-data="{
              show: false, pw: '',
              get score() {
                  let s = 0;
                  if (this.pw.length >= 8) s++;
                  if (/[A-Z]/.test(this.pw) && /[a-z]/.test(this.pw)) s++;
                  if (/\d/.test(this.pw)) s++;
                  if (/[^A-Za-z0-9]/.test(this.pw)) s++;
                  return s;
              },
              get label() { return ['Terlalu lemah', 'Lemah', 'Cukup', 'Kuat', 'Sangat kuat'][this.score]; },
              get color() { return ['bg-slate-200', 'bg-rose-500', 'bg-amber-500', 'bg-emerald-500', 'bg-emerald-600'][this.score]; }
          }">
        @csrf

        {{-- Nama --}}
        <div>
            <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama lengkap</label>
            <div class="relative">
                <svg class="{{ $ico }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                       placeholder="Nama Anda" class="{{ $base }} @error('name') border-rose-400 @enderror">
            </div>
            @error('name')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
            <div class="relative">
                <svg class="{{ $ico }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                       placeholder="nama@email.com" class="{{ $base }} @error('email') border-rose-400 @enderror">
            </div>
            @error('email')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Kata sandi</label>
            <div class="relative">
                <svg class="{{ $ico }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                <input id="password" :type="show ? 'text' : 'password'" name="password" x-model="pw" required autocomplete="new-password"
                       placeholder="Minimal 8 karakter" class="{{ $base }} pr-16 @error('password') border-rose-400 @enderror">
                <button type="button" @click="show = !show" class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-medium text-slate-400 hover:text-slate-600" x-text="show ? 'Sembunyi' : 'Lihat'"></button>
            </div>
            <div class="mt-2" x-show="pw.length" x-cloak>
                <div class="flex gap-1">
                    <template x-for="i in 4"><div class="h-1.5 flex-1 rounded-full transition-colors" :class="i <= score ? color : 'bg-slate-200'"></div></template>
                </div>
                <p class="mt-1 text-xs text-slate-500">Kekuatan: <span class="font-medium" x-text="label"></span></p>
            </div>
            @error('password')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>

        {{-- Konfirmasi --}}
        <div>
            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-slate-700">Ulangi kata sandi</label>
            <div class="relative">
                <svg class="{{ $ico }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                <input id="password_confirmation" :type="show ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password"
                       placeholder="Ketik ulang kata sandi" class="{{ $base }} @error('password_confirmation') border-rose-400 @enderror">
            </div>
            @error('password_confirmation')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>

        <button type="submit" class="w-full rounded-lg bg-indigo-600 py-3 text-sm font-semibold text-white shadow-sm shadow-indigo-600/30 transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            Buat Akun
        </button>

        <p class="text-center text-xs text-slate-400">Kategori keuangan standar akan dibuat otomatis untuk Anda.</p>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Masuk</a>
    </p>
</x-guest-layout>