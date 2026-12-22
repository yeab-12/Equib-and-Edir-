<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="__('Winner history')" :subtitle="__('Confirmed draw winners (demo data).')">
            <x-slot:actions>
                <x-ui.button :href="route('demo.draws.index')" variant="secondary">{{ __('Back to draw') }}</x-ui.button>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    <x-ui.card>
        <x-ui.table>
            <x-slot:head>
                <tr>
                    <th class="px-4 py-3">{{ __('Winner') }}</th>
                    <th class="px-4 py-3">{{ __('Group') }}</th>
                    <th class="px-4 py-3">{{ __('Round') }}</th>
                    <th class="px-4 py-3">{{ __('Date') }}</th>
                    <th class="px-4 py-3">{{ __('Prize') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('Actions') }}</th>
                </tr>
            </x-slot:head>
            @foreach($winners as $item)
                <tr>
                    <td class="px-4 py-3 font-medium text-stone-900">{{ $item['name'] }}</td>
                    <td class="px-4 py-3 text-stone-600">{{ $item['group'] }}</td>
                    <td class="px-4 py-3 text-stone-600">{{ $item['round'] }}</td>
                    <td class="px-4 py-3"><x-ui.ethiopian-date :date="$item['date']" /></td>
                    <td class="px-4 py-3 font-medium text-stone-900">{{ $item['prize'] }}</td>
                    <td class="px-4 py-3 text-right">
                        <a class="inline-flex min-h-11 items-center text-sm font-medium text-emerald-700" href="{{ route('demo.draws.certificate', $item['id']) }}">{{ __('Certificate') }}</a>
                    </td>
                </tr>
            @endforeach
        </x-ui.table>
        <div class="mt-4 grid grid-cols-1 gap-3 md:hidden">
            @foreach($winners as $item)
                <div class="rounded-xl border border-stone-200 bg-white p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-stone-900">{{ $item['name'] }}</p>
                            <p class="text-xs text-stone-500">{{ $item['group'] }} · {{ $item['round'] }}</p>
                        </div>
                        <x-ui.badge :status="$item['status']" />
                    </div>
                    <div class="mt-3 flex items-center justify-between text-sm">
                        <span class="font-semibold text-stone-900">{{ $item['prize'] }}</span>
                        <a class="inline-flex min-h-11 items-center font-medium text-emerald-700" href="{{ route('demo.draws.certificate', $item['id']) }}">{{ __('Certificate') }}</a>
                    </div>
                    <p class="mt-1 text-xs text-stone-500"><x-ui.ethiopian-date :date="$item['date']" /></p>
                </div>
            @endforeach
        </div>
    </x-ui.card>
</x-app-layout>
