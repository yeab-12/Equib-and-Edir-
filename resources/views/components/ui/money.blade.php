@props(['amount'])

<span {{ $attributes->merge(['class' => 'font-semibold tabular-nums text-[#17211D]']) }}>
    {{ $amount }}
</span>
