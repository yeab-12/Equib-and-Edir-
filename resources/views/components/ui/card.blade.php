@props(['title' => null, 'subtitle' => null])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-[#E6EBE7] bg-white p-5 shadow-card sm:p-6']) }}>
    @if ($title || $subtitle)
        <div class="mb-4">
            @if ($title)
                <h3 class="text-base font-semibold text-[#17211D]">{{ __($title) }}</h3>
            @endif
            @if ($subtitle)
                <p class="mt-1 text-sm text-[#64748B]">{{ __($subtitle) }}</p>
            @endif
        </div>
    @endif
    {{ $slot }}
</div>
