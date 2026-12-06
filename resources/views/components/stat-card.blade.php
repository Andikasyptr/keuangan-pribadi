@props(['label', 'value', 'tone' => 'slate', 'hint' => null])
@php
    $tones = ['slate' => 'text-slate-800', 'emerald' => 'text-emerald-600', 'rose' => 'text-rose-600', 'indigo' => 'text-indigo-600', 'amber' => 'text-amber-600'];
@endphp
<div class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">{{ $label }}</p>
    <p class="mt-1 truncate text-lg font-semibold sm:text-2xl {{ $tones[$tone] ?? $tones['slate'] }}">{{ $value }}</p>
    @if ($hint)<p class="mt-0.5 text-xs text-slate-400">{{ $hint }}</p>@endif
</div>