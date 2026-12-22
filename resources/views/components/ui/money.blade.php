@props(['amount'])

<span {{ $attributes->merge(['class' => 'font-semibold tabular-nums text-stone-900']) }}>
    {{ $amount }}
</span>
