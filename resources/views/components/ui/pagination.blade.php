@props(['label' => 'Showing demo records'])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-3 border-t border-[#E6EBE7] bg-white px-4 py-3 sm:flex-row sm:items-center sm:justify-between']) }}>
    <p class="text-sm text-[#64748B]">{{ __($label) }}</p>
    <div class="flex items-center gap-2">
        <button type="button" class="inline-flex min-h-11 items-center rounded-xl border border-[#D7E1DB] bg-white px-4 py-2 text-sm font-medium text-[#64748B]" disabled>{{ __('Previous') }}</button>
        <span class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-xl bg-[#064E3B] px-3 text-sm font-semibold text-white">1</span>
        <button type="button" class="inline-flex min-h-11 items-center rounded-xl border border-[#D7E1DB] bg-white px-4 py-2 text-sm font-medium text-[#64748B]" disabled>{{ __('Next') }}</button>
    </div>
</div>
