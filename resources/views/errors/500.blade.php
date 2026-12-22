<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="__('Something went wrong')" :subtitle="__('We could not complete your request.')" />
    </x-slot>

    <div class="mx-auto max-w-xl py-6">
        <x-ui.card>
            <div class="text-center">
                <p class="text-sm font-semibold uppercase tracking-wide text-amber-700">500</p>
                <h1 class="mt-2 text-2xl font-bold text-stone-900">{{ __('Something went wrong') }}</h1>
                <p class="mt-3 text-sm text-stone-600">{{ __('Please try again. In demo mode no data is saved.') }}</p>
                <div class="mt-6">
                    <x-ui.button href="{{ route('demo.dashboard') }}">{{ __('Go to dashboard') }}</x-ui.button>
                </div>
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
