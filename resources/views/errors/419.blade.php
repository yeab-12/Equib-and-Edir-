<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="__('Page expired')" :subtitle="__('This form session has expired.')" />
    </x-slot>

    <div class="mx-auto max-w-xl py-6">
        <x-ui.card>
            <div class="text-center">
                <p class="text-sm font-semibold uppercase tracking-wide text-amber-700">419</p>
                <h1 class="mt-2 text-2xl font-bold text-[#17211D]">{{ __('Page expired') }}</h1>
                <p class="mt-3 text-sm text-[#334155]">{{ __('Please refresh the page and try again.') }}</p>
                <div class="mt-6">
                    <x-ui.button href="{{ url()->previous() }}">{{ __('Go back') }}</x-ui.button>
                </div>
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
