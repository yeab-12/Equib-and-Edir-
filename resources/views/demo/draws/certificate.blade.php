<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="__('Winner certificate')" :subtitle="__('Printable demo certificate.')">
            <x-slot:actions>
                <x-ui.button :href="route('demo.draws.history')" variant="secondary">{{ __('Back to history') }}</x-ui.button>
                <x-ui.button onclick="window.print()">{{ __('Print') }}</x-ui.button>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    <div class="mx-auto max-w-3xl">
        <div class="rounded-3xl border-4 border-double border-emerald-800 bg-white p-6 text-center shadow-sm sm:p-12 print:border-0 print:shadow-none">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">{{ __('Equb & Idir Manager') }}</p>
            <h1 class="mt-4 text-3xl font-black text-emerald-950 sm:text-4xl">{{ __('Certificate of Winning') }}</h1>
            <p class="mt-6 text-sm text-stone-600">{{ __('This certificate confirms that') }}</p>
            <p class="mt-3 break-words text-3xl font-bold text-emerald-800 sm:text-4xl">{{ $winner['name'] }}</p>
            <p class="mt-4 text-sm text-stone-600">{{ __('won the lottery draw for') }}</p>
            <p class="mt-2 text-lg font-semibold text-stone-900">{{ $winner['group'] }} · {{ $winner['round'] }}</p>
            <p class="mt-3 text-xl font-bold text-amber-700">{{ $winner['prize'] }}</p>

            <div class="mt-10 grid grid-cols-1 gap-6 text-left sm:grid-cols-2">
                <div>
                    <p class="text-xs uppercase tracking-wide text-stone-500">{{ __('Draw date') }}</p>
                    <p class="mt-1 text-sm font-medium text-stone-900"><x-ui.ethiopian-date :date="$winner['date']" /></p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-stone-500">{{ __('Certificate number') }}</p>
                    <p class="mt-1 text-sm font-medium text-stone-900">CERT-{{ str_pad((string) $winner['id'], 4, '0', STR_PAD_LEFT) }}</p>
                </div>
            </div>

            <div class="mt-12 flex flex-col gap-8 text-center sm:flex-row sm:justify-between">
                <div>
                    <div class="border-t border-stone-400 pt-2 text-sm font-medium text-stone-800">{{ __('Group admin') }}</div>
                </div>
                <div>
                    <div class="border-t border-stone-400 pt-2 text-sm font-medium text-stone-800">{{ __('Treasurer') }}</div>
                </div>
            </div>
            <p class="mt-8 text-xs text-stone-500">{{ __('Demo certificate. Not an official document.') }}</p>
        </div>
    </div>
</x-app-layout>
