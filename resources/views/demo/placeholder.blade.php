<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="$pageTitle" :subtitle="__('This demo screen is ready.')">
            <x-ui.button variant="secondary" href="{{ route('ui-kit') }}">{{ __('Open UI Kit') }}</x-ui.button>
        </x-ui.page-header>
    </x-slot>

    <div class="grid gap-6">
        <x-ui.card :title="$pageTitle" :subtitle="__('This screen uses the shared layout and demo data.')">
            <p class="text-sm text-stone-600">
                {{ __('This page uses the new layout, demo role switcher, and shared components.') }}
            </p>
        </x-ui.card>

        <x-ui.empty-state
            title="Page ready"
            message="This demo screen uses the shared layout and components."
            action-label="Open UI Kit"
            :action-href="route('ui-kit')"
        />
    </div>
</x-app-layout>
