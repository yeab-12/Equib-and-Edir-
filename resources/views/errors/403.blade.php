<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="__('Access denied')" :subtitle="__('You do not have access to this page.')" />
    </x-slot>

    <div class="mx-auto max-w-xl py-6">
        <x-ui.card>
            <div class="text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-100 text-amber-700">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3h.008v.008H12v-.008zM4.5 19.5h15l-7.5-15-7.5 15z" />
                    </svg>
                </div>
                <p class="mt-4 text-sm font-semibold uppercase tracking-wide text-amber-700">403</p>
                <h1 class="mt-2 text-2xl font-bold text-stone-900">{{ __('Access denied') }}</h1>
                <p class="mt-3 text-sm text-stone-600">{{ __('You do not have access to this page.') }}</p>
                <p class="mt-1 text-sm text-stone-500">{{ __('If you are using the demo, switch to an admin role to see this page.') }}</p>
                <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-center">
                    <x-ui.button href="{{ route('demo.dashboard') }}">{{ __('Go to dashboard') }}</x-ui.button>
                    <x-ui.button href="{{ url('/') }}" variant="secondary">{{ __('Home') }}</x-ui.button>
                </div>
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
