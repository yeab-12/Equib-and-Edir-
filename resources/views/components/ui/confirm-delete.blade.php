@props([
    'name',
    'title' => 'Confirm delete',
    'message' => 'Are you sure you want to delete this item? This is a demo action.',
    'action',
    'buttonLabel' => 'Delete',
])

<div x-data="{ open: false }" x-on:open-modal.window="if ($event.detail === '{{ $name }}') open = true" x-on:close-modal.window="if ($event.detail === '{{ $name }}') open = false" x-on:keydown.escape.window="open = false">
    <button type="button" @click="open = true" class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-500 sm:w-auto">
        {{ __($buttonLabel) }}
    </button>

    <div x-show="open" x-transition.opacity class="fixed inset-0 z-40 bg-stone-900/50" style="display: none;"></div>
    <div x-show="open" x-transition class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center" style="display: none;">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl ring-1 ring-stone-200" @click.outside="open = false">
            <div class="flex items-start gap-4">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-700">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 4h.01M10.29 3.86l-7.5 13A1 1 0 003.67 18h16.66a1 1 0 00.88-1.5l-7.5-13a1 1 0 00-1.74 0Z"/></svg>
                </div>
                <div class="min-w-0">
                    <h2 class="text-lg font-semibold text-stone-900">{{ __($title) }}</h2>
                    <p class="mt-2 text-sm text-stone-600">{{ __($message) }}</p>
                </div>
            </div>
            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <button type="button" @click="open = false" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 hover:bg-stone-50">{{ __('Cancel') }}</button>
                <form method="POST" action="{{ $action }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-500 sm:w-auto">{{ __($buttonLabel) }}</button>
                </form>
            </div>
        </div>
    </div>
</div>
