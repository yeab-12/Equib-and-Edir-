@props(['title' => 'No data yet', 'message' => 'There is nothing to show right now.', 'actionLabel' => null, 'actionHref' => null])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-10 text-center']) }}>
    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-amber-100 text-amber-700">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 13V7a2 2 0 00-2-2h-3M4 7v10a2 2 0 002 2h8m-10-8h8m-8 4h5M9 3l2 2 4-4"/></svg>
    </div>
    <h3 class="mt-4 text-base font-semibold text-stone-900">{{ __($title) }}</h3>
    <p class="mt-2 text-sm text-stone-500">{{ __($message) }}</p>
    @if ($actionLabel && $actionHref)
        <div class="mt-5">
            <x-ui.button :href="$actionHref">{{ __($actionLabel) }}</x-ui.button>
        </div>
    @endif
</div>
