@props(['title' => null, 'subtitle' => null])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-stone-200 bg-white p-5 shadow-sm']) }}>
    @if ($title || $subtitle)
        <div class="mb-4">
            @if ($title)
                <h3 class="text-base font-semibold text-stone-900">{{ __($title) }}</h3>
            @endif
            @if ($subtitle)
                <p class="mt-1 text-sm text-stone-500">{{ __($subtitle) }}</p>
            @endif
        </div>
    @endif
    {{ $slot }}
</div>
