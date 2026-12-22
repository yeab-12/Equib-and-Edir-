@props([
    'type' => 'button',
    'variant' => 'primary',
    'href' => null,
])

@php
    $base = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60';
    $variants = [
        'primary' => 'bg-emerald-700 text-white hover:bg-emerald-600 focus:ring-emerald-600',
        'secondary' => 'bg-amber-400 text-emerald-950 hover:bg-amber-300 focus:ring-amber-500',
        'outline' => 'border border-stone-300 bg-white text-stone-700 hover:bg-stone-50 focus:ring-emerald-600',
        'danger' => 'bg-red-600 text-white hover:bg-red-500 focus:ring-red-500',
    ];
    $classes = $base.' '.($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
