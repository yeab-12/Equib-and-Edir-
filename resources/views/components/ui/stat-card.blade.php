@props(['label', 'value', 'hint' => null, 'tone' => 'emerald', 'icon' => null])

@php
    $tones = [
        'emerald' => ['badge' => 'bg-emerald-50 text-[#059669] ring-emerald-100', 'icon' => 'bg-emerald-100 text-[#059669]', 'bar' => 'bg-emerald-600'],
        'amber' => ['badge' => 'bg-amber-50 text-amber-700 ring-amber-100', 'icon' => 'bg-amber-100 text-amber-700', 'bar' => 'bg-[#F5B91B]'],
        'red' => ['badge' => 'bg-red-50 text-red-700 ring-red-100', 'icon' => 'bg-red-100 text-red-700', 'bar' => 'bg-red-500'],
        'stone' => ['badge' => 'bg-stone-100 text-[#334155] ring-stone-200', 'icon' => 'bg-stone-100 text-[#334155]', 'bar' => 'bg-stone-500'],
    ];
    $t = $tones[$tone] ?? $tones['emerald'];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-[#E6EBE7] bg-white p-5 shadow-card']) }}>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-sm font-medium text-[#64748B]">{{ __($label) }}</p>
            <p class="mt-3 text-2xl font-bold tracking-tight text-[#17211D] break-words tabular-nums">{{ $value }}</p>
        </div>
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $t['icon'] }}">
            @if ($icon)
                <x-ui.icon :name="$icon" class="h-5 w-5" />
            @else
                <span class="h-2.5 w-2.5 rounded-full {{ $t['bar'] }}"></span>
            @endif
        </div>
    </div>
    @if ($hint)
        <div class="mt-4">
            <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 {{ $t['badge'] }}">{{ __($hint) }}</span>
        </div>
    @endif
</div>
