@props(['type' => 'info', 'title' => null])

@php
    $styles = [
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-900',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-900',
        'error' => 'border-red-200 bg-red-50 text-red-900',
        'info' => 'border-[#E6EBE7] bg-[#F7F9F7] text-[#17211D]',
    ];
    $style = $styles[$type] ?? $styles['info'];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl border px-4 py-3 text-sm shadow-sm '.$style]) }}>
    @if ($title)
        <div class="font-semibold">{{ __($title) }}</div>
    @endif
    <div class="{{ $title ? 'mt-1' : '' }}">{{ $slot }}</div>
</div>
