@props(['label' => 'Showing 1 to 5 of 20 results'])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-3 rounded-2xl border border-stone-200 bg-white px-4 py-3 sm:flex-row sm:items-center sm:justify-between']) }}>
    <p class="text-sm text-stone-500">{{ __($label) }}</p>
    <div class="flex items-center gap-2">
        <button type="button" class="inline-flex min-h-10 items-center rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">{{ __('Previous') }}</button>
        <span class="rounded-xl bg-emerald-700 px-3 py-2 text-sm font-semibold text-white">1</span>
        <button type="button" class="inline-flex min-h-10 items-center rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">2</button>
        <button type="button" class="inline-flex min-h-10 items-center rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">{{ __('Next') }}</button>
    </div>
</div>
