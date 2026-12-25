@props(['name', 'title' => 'Modal', 'maxWidth' => 'max-w-lg'])

<div
    x-data="{ open: false }"
    x-on:open-modal.window="if ($event.detail === '{{ $name }}') open = true"
    x-on:close-modal.window="if ($event.detail === '{{ $name }}') open = false"
    x-on:keydown.escape.window="open = false"
    class="relative"
>
    <div x-show="open" x-transition.opacity class="fixed inset-0 z-40 bg-[#17211D]/45" @click="open = false" aria-hidden="true" style="display:none;"></div>

    <div x-show="open" x-transition class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center" style="display:none;">
        <div class="w-full {{ $maxWidth }} rounded-2xl border border-[#E6EBE7] bg-white p-6 shadow-xl" @click.outside="open = false" role="dialog" aria-modal="true">
            <div class="flex items-start justify-between gap-4">
                <h2 class="text-lg font-semibold text-[#17211D]">{{ __($title) }}</h2>
                <button type="button" @click="open = false" class="inline-flex h-11 w-11 items-center justify-center rounded-xl text-[#64748B] hover:bg-stone-100" aria-label="{{ __('Close') }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="mt-4 text-sm text-[#334155]">
                {{ $slot }}
            </div>

            @isset($footer)
                <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </div>
</div>
