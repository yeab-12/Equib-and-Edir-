@props([
    'type' => 'button',
    'variant' => 'primary',
    'href' => null,
])

@php
    $base = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60';
    $variants = [
        'primary' => 'bg-[#064E3B] text-white hover:bg-[#059669] focus:ring-[#059669]',
        'secondary' => 'bg-[#F5B91B] text-[#064E3B] hover:bg-[#E5A90F] focus:ring-[#D9A112]',
        'outline' => 'border border-[#D7E1DB] bg-white text-[#334155] hover:bg-stone-50 focus:ring-[#059669]',
        'danger' => 'bg-[#D64545] text-white hover:bg-red-600 focus:ring-red-500',
    ];
    $classes = $base.' '.($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
