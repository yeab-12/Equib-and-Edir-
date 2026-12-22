<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="__('My receipts')" :subtitle="__('Your payment receipts (demo).')" />
    </x-slot>

<div class="space-y-6">
    <x-ui.page-header :title="__('My receipts')" :subtitle="__('Your payment receipts (demo).')" />

    <x-ui.card>
        <x-ui.table>
            <x-slot:head>
                <tr>
                    <th class="px-4 py-3">{{ __('Receipt') }}</th>
                    <th class="px-4 py-3">{{ __('Date') }}</th>
                    <th class="px-4 py-3">{{ __('Round') }}</th>
                    <th class="px-4 py-3">{{ __('Amount') }}</th>
                    <th class="px-4 py-3">{{ __('Status') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('Actions') }}</th>
                </tr>
            </x-slot:head>
            @foreach($receipts as $r)
                <tr>
                    <td class="px-4 py-3 font-medium text-slate-900">{{ $r['number'] }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ date('M j, Y', strtotime($r['date'])) }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $r['round'] }}</td>
                    <td class="px-4 py-3 font-medium text-slate-900">{{ $r['amount'] }}</td>
                    <td class="px-4 py-3"><x-ui.badge :status="$r['status']" /></td>
                    <td class="px-4 py-3 text-right">
                        <a class="inline-flex min-h-11 items-center text-sm font-medium text-emerald-700 hover:text-emerald-900" href="{{ route('demo.contributions.receipt', $r['id']) }}">{{ __('View') }}</a>
                    </td>
                </tr>
            @endforeach
        </x-ui.table>
        <div class="mt-4 grid grid-cols-1 gap-3 md:hidden">
            @foreach($receipts as $r)
                <div class="rounded-xl border border-slate-200 bg-white p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">{{ $r['number'] }}</p>
                            <p class="text-xs text-slate-500">{{ date('M j, Y', strtotime($r['date'])) }} · {{ $r['round'] }}</p>
                        </div>
                        <x-ui.badge :status="$r['status']" />
                    </div>
                    <div class="mt-3 flex items-center justify-between text-sm">
                        <span class="font-semibold text-slate-900">{{ $r['amount'] }}</span>
                        <a class="inline-flex min-h-11 items-center font-medium text-emerald-700" href="{{ route('demo.contributions.receipt', $r['id']) }}">{{ __('View') }}</a>
                    </div>
                </div>
            @endforeach
        </div>
    </x-ui.card>
</div>
</x-app-layout>
