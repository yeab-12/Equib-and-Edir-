<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="__('Page not found')" :subtitle="__('The page you are looking for does not exist.')" />
    </x-slot>

    <div class="mx-auto max-w-xl py-6">
        <x-ui.card>
            <div class="text-center">
                <p class="text-sm font-semibold uppercase tracking-wide text-amber-700">404</p>
                <h1 class="mt-2 text-2xl font-bold text-stone-900">{{ __('Page not found') }}</h1>
                <p class="mt-3 text-sm text-stone-600">{{ __('Check the address or go back to the dashboard.') }}</p>
                <div class="mt-6">
                    <x-ui.button href="{{ route('demo.dashboard') }}">{{ __('Go to dashboard') }}</x-ui.button>
                </div>
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
