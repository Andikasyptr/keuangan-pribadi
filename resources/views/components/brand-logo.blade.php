@props(['dark' => false])
<div class="flex items-center gap-2.5">
    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-indigo-700 text-sm font-bold text-white shadow-lg shadow-indigo-500/30">Rp</span>
    <span class="text-lg font-bold tracking-tight {{ $dark ? 'text-white' : 'text-slate-900' }}">{{ config('app.name') }}</span>
</div>