@props(['date'])

@php
    $ethiopian = null;
    try {
        $ethiopian = \App\Support\EthiopianDate::fromGregorian($date)->format(app()->getLocale());
    } catch (\Throwable $e) {
        $ethiopian = null;
    }
@endphp

<div {{ $attributes->merge(['class' => 'text-sm']) }}>
    <div class="font-medium text-stone-800">{{ $date }}</div>
    @if ($ethiopian)
        <div class="text-xs text-stone-500">{{ $ethiopian }}</div>
    @endif
</div>
