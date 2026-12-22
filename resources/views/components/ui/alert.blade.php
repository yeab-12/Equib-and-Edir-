@props(['type' => 'info', 'title' => null])

@php
    $styles = [
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
        'error' => 'border-red-200 bg-red-50 text-red-800',
        'info' => 'border-stone-200 bg-stone-50 text-stone-700',
    ];
    $style = $styles[$type] ?? $styles['info'];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl border px-4 py-3 text-sm '.$style]) }} role="status">
    @if ($title)
        <div class="font-semibold">{{ __($title) }}</div>
    @endif
    <div class="{{ $title ? 'mt-1' : '' }}">{{ $slot }}</div>
</div>
