<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="__('Winner history')" :subtitle="__('Confirmed draw winners (demo data).')">
            <x-slot:actions>
                <x-ui.button :href="route('demo.draws.index')" variant="secondary">{{ __('Back to draw') }}</x-ui.button>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    <div x-data="{
        group: 'all', round: 'all', query: '',
        clearFilters() { this.group = 'all'; this.round = 'all'; this.query = ''; },
        showRow(row) {
            if (this.group !== 'all' && row.group !== this.group) return false;
            if (this.round !== 'all' && row.round !== this.round) return false;
            const q = this.query.trim().toLowerCase();
            if (q && !(row.name + ' ' + row.group + ' ' + row.round + ' ' + row.date).toLowerCase().includes(q)) return false;
            return true;
        }
    }" class="space-y-6">
        <x-ui.card title="Filter" subtitle="Filter winners by group, round, or name.">
            <div class="grid gap-4 md:grid-cols-4">
                <div class="space-y-1.5">
                    <label for="winner-group" class="block text-sm font-medium text-[#334155]">{{ __('Group') }}</label>
                    <select id="winner-group" x-model="group" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-3 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                        <option value="all">{{ __('All groups') }}</option>
                        @foreach (collect($winners)->pluck('group')->unique() as $g)
                            <option value="{{ $g }}">{{ $g }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label for="winner-round" class="block text-sm font-medium text-[#334155]">{{ __('Round') }}</label>
                    <select id="winner-round" x-model="round" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-3 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                        <option value="all">{{ __('All rounds') }}</option>
                        @foreach (collect($winners)->pluck('round')->unique() as $r)
                            <option value="{{ $r }}">{{ $r }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label for="winner-query" class="block text-sm font-medium text-[#334155]">{{ __('Winner or date') }}</label>
                    <input id="winner-query" type="search" x-model="query" placeholder="{{ __('Search winner') }}" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-3 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                </div>
                <div class="flex items-end">
                    <button type="button" @click="clearFilters()" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-[#D7E1DB] bg-white px-4 py-2.5 text-sm font-semibold text-[#334155] hover:bg-[#F7F9F7]">{{ __('Clear filter') }}</button>
                </div>
            </div>
        </x-ui.card>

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
                <tr x-show="showRow(@js($item))">
                    <td class="px-4 py-3 font-medium text-[#17211D]">{{ $item['name'] }}</td>
                    <td class="px-4 py-3 text-[#334155]">{{ $item['group'] }}</td>
                    <td class="px-4 py-3 text-[#334155]">{{ $item['round'] }}</td>
                    <td class="px-4 py-3"><x-ui.ethiopian-date :date="$item['date']" /></td>
                    <td class="px-4 py-3 font-medium text-[#17211D]">{{ $item['prize'] }}</td>
                    <td class="px-4 py-3 text-right">
                        <a class="inline-flex min-h-11 items-center text-sm font-medium text-[#059669]" href="{{ route('demo.draws.certificate', $item['id']) }}">{{ __('Certificate') }}</a>
                    </td>
                </tr>
            @endforeach
        </x-ui.table>
        <div class="mt-4 grid grid-cols-1 gap-3 md:hidden">
            @foreach($winners as $item)
                <div class="rounded-xl border border-[#E6EBE7] bg-white p-4" x-show="showRow(@js($item))">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-[#17211D]">{{ $item['name'] }}</p>
                            <p class="text-xs text-[#64748B]">{{ $item['group'] }} · {{ $item['round'] }}</p>
                        </div>
                        <x-ui.badge :status="$item['status']" />
                    </div>
                    <div class="mt-3 flex items-center justify-between text-sm">
                        <span class="font-semibold text-[#17211D]">{{ $item['prize'] }}</span>
                        <a class="inline-flex min-h-11 items-center font-medium text-[#059669]" href="{{ route('demo.draws.certificate', $item['id']) }}">{{ __('Certificate') }}</a>
                    </div>
                    <p class="mt-1 text-xs text-[#64748B]"><x-ui.ethiopian-date :date="$item['date']" /></p>
                </div>
            @endforeach
        </div>
        </x-ui.card>
    </div>
</x-app-layout>
