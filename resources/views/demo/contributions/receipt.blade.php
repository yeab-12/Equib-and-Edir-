<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Receipt" subtitle="Printable payment receipt.">
            <button type="button" onclick="window.print()" class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-600 sm:w-auto">{{ __('Print') }}</button>
            <x-ui.button :href="route('demo.contributions.index')" variant="outline">{{ __('Back') }}</x-ui.button>
        </x-ui.page-header>
    </x-slot>

    <div class="mx-auto max-w-3xl">
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm print:border-0 print:shadow-none sm:p-8">
            <div class="flex flex-col gap-4 border-b border-stone-200 pb-6 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-700 text-sm font-extrabold text-white">EI</div>
                        <div>
                            <div class="text-lg font-bold text-stone-900">{{ __('Equb & Idir Manager') }}</div>
                            <div class="text-sm text-stone-500">{{ __('Payment receipt') }}</div>
                        </div>
                    </div>
                </div>
                <div class="text-left sm:text-right">
                    <div class="text-sm text-stone-500">{{ __('Receipt number') }}</div>
                    <div class="text-lg font-bold text-stone-900">{{ $receipt['number'] }}</div>
                    <div class="mt-2"><x-ui.badge status="PAID" /></div>
                </div>
            </div>

            <div class="mt-6 grid gap-6 sm:grid-cols-2">
                <div class="space-y-3">
                    <div>
                        <div class="text-xs uppercase tracking-wide text-stone-500">{{ __('Member') }}</div>
                        <div class="mt-1 font-semibold text-stone-900">{{ $receipt['member'] }}</div>
                    </div>
                    <div>
                        <div class="text-xs uppercase tracking-wide text-stone-500">{{ __('Group') }}</div>
                        <div class="mt-1 text-stone-800">{{ $receipt['group'] }}</div>
                    </div>
                    <div>
                        <div class="text-xs uppercase tracking-wide text-stone-500">{{ __('Round') }}</div>
                        <div class="mt-1 text-stone-800">{{ __($receipt['round']) }}</div>
                    </div>
                </div>
                <div class="space-y-3">
                    <div>
                        <div class="text-xs uppercase tracking-wide text-stone-500">{{ __('Payment date') }}</div>
                        <div class="mt-1"><x-ui.ethiopian-date :date="$receipt['date']" /></div>
                    </div>
                    <div>
                        <div class="text-xs uppercase tracking-wide text-stone-500">{{ __('Payment method') }}</div>
                        <div class="mt-1 text-stone-800">{{ __($receipt['method']) }}</div>
                    </div>
                    <div>
                        <div class="text-xs uppercase tracking-wide text-stone-500">{{ __('Reference number') }}</div>
                        <div class="mt-1 text-stone-800">{{ $receipt['reference'] }}</div>
                    </div>
                </div>
            </div>

            <div class="mt-8 rounded-2xl bg-emerald-50 p-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="text-sm text-emerald-800">{{ __('Amount paid') }}</div>
                        <div class="mt-1 text-3xl font-bold text-emerald-900">{{ $receipt['amount'] }}</div>
                    </div>
                    <div class="text-sm text-emerald-800">
                        <div>{{ __('Received by') }}: <span class="font-semibold">{{ $receipt['received_by'] }}</span></div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex flex-col items-start justify-between gap-6 border-t border-stone-200 pt-6 sm:flex-row sm:items-end">
                <div class="text-sm text-stone-500">
                    <p>{{ __('Thank you for your payment.') }}</p>
                    <p class="mt-1">{{ __('This is a demo receipt.') }}</p>
                </div>
                <div class="text-center">
                    <div class="flex h-28 w-28 items-center justify-center rounded-xl border-2 border-dashed border-stone-300 bg-stone-50 text-xs font-medium text-stone-500">
                        {{ __('QR code') }}
                    </div>
                    <div class="mt-2 text-[11px] text-stone-500">{{ __('Scan to verify') }}</div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            aside, header, footer, nav, .no-print { display: none !important; }
            main { padding: 0 !important; margin: 0 !important; max-width: 100% !important; }
            body { background: white !important; }
        }
    </style>
</x-app-layout>
