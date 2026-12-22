@props(['label', 'value', 'hint' => null, 'tone' => 'emerald'])

@php
    $tones = [
        'emerald' => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
        'amber' => 'bg-amber-50 text-amber-700 ring-amber-100',
        'red' => 'bg-red-50 text-red-700 ring-red-100',
        'stone' => 'bg-stone-100 text-stone-700 ring-stone-200',
    ];
    $toneClass = $tones[$tone] ?? $tones['emerald'];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-stone-200 bg-white p-5 shadow-sm']) }}>
    <div class="flex items-start justify-between gap-3">
        <p class="text-sm font-medium text-stone-500">{{ __($label) }}</p>
        @if ($hint)
            <span class="inline-flex shrink-0 rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 {{ $toneClass }}">{{ __($hint) }}</span>
        @endif
    </div>
    <p class="mt-3 text-2xl font-bold tracking-tight text-stone-900 break-words">{{ $value }}</p>
</div>
