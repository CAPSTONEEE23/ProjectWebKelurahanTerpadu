@props([
    'label',
    'value',
    'hint' => null,
    'tone' => 'navy', // navy | gold | emerald | amber | rose
])

@php
    $bar = [
        'navy' => 'bg-navy-700',
        'gold' => 'bg-gold-500',
        'emerald' => 'bg-emerald-600',
        'amber' => 'bg-amber-500',
        'rose' => 'bg-rose-600',
    ][$tone] ?? 'bg-navy-700';
@endphp

<div {{ $attributes->merge(['class' => 'card relative overflow-hidden p-5']) }}>
    <span class="absolute inset-y-0 left-0 w-1 {{ $bar }}" aria-hidden="true"></span>
    <p class="text-sm font-semibold text-slate-600">{{ $label }}</p>
    <p class="mt-1 text-3xl font-extrabold text-navy-900 tabular-nums">{{ $value }}</p>
    @if ($hint)
        <p class="mt-1 text-sm text-slate-500">{{ $hint }}</p>
    @endif
</div>
