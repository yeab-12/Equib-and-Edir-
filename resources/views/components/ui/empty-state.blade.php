@props(['title' => null, 'description' => null, 'message' => null, 'actionLabel' => null, 'actionHref' => null])

@php
    $heading = $title ?? 'Nothing here yet';
    $body = $description ?? $message ?? 'When there is data, it will show here.';
    $label = $actionLabel ?? $attributes->get('action-label');
    $href = $actionHref ?? $attributes->get('action-href');
@endphp

<div {{ $attributes->except(['action-label', 'action-href'])->merge(['class' => 'rounded-2xl border border-dashed border-[#D7E1DB] bg-white px-6 py-12 text-center shadow-sm']) }}>
    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-[#064E3B]">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 13V7a2 2 0 00-2-2h-3M4 7v10a2 2 0 002 2h12a2 2 0 002-2v-1M4 7l4-4m0 0h7m-7 0v4m8 4 2 2 4-4"/></svg>
    </div>
    <h3 class="mt-4 text-base font-semibold text-[#17211D]">{{ __($heading) }}</h3>
    <p class="mx-auto mt-2 max-w-md text-sm text-[#64748B]">{{ __($body) }}</p>
    @if ($label && $href)
        <div class="mt-5">
            <x-ui.button :href="$href">{{ __($label) }}</x-ui.button>
        </div>
    @endif
</div>
