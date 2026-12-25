<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Groups" subtitle="Manage Equb and Idir groups.">
            <x-ui.button :href="route('demo.groups.create')" variant="primary">{{ __('Create group') }}</x-ui.button>
        </x-ui.page-header>
    </x-slot>

    <div x-data="{ search: '', type: 'all', status: 'all', matches(name, groupType, groupStatus) { const s = this.search.toLowerCase(); return (name.toLowerCase().includes(s) || s === '') && (this.type === 'all' || this.type === groupType) && (this.status === 'all' || this.status === groupStatus); } }" class="space-y-6">
        <x-ui.card title="Search and filter" subtitle="Find a group quickly.">
            <div class="grid gap-4 md:grid-cols-3">
                <div class="space-y-1.5">
                    <label for="group-search" class="block text-sm font-medium text-[#334155]">{{ __('Search') }}</label>
                    <input id="group-search" type="text" x-model="search" placeholder="{{ __('Search by group name') }}" class="block w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                </div>
                <div class="space-y-1.5">
                    <label for="group-type" class="block text-sm font-medium text-[#334155]">{{ __('Type') }}</label>
                    <select id="group-type" x-model="type" class="block w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                        <option value="all">{{ __('All types') }}</option>
                        <option value="Equb">{{ __('Equb') }}</option>
                        <option value="Idir">{{ __('Idir') }}</option>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label for="group-status" class="block text-sm font-medium text-[#334155]">{{ __('Status') }}</label>
                    <select id="group-status" x-model="status" class="block w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                        <option value="all">{{ __('All statuses') }}</option>
                        <option value="active">{{ __('Active') }}</option>
                        <option value="draft">{{ __('Draft') }}</option>
                        <option value="closed">{{ __('Closed') }}</option>
                    </select>
                </div>
            </div>
        </x-ui.card>

        <x-ui.card title="Group list" subtitle="All Equb and Idir groups.">
            <x-ui.table :headers="['Group', 'Type', 'Members', 'Amount', 'Status', 'Action']">
                @foreach ($groups as $group)
                    <tr x-show="matches(@js($group['name']), @js($group['type']), @js($group['status']))">
                        <td class="px-4 py-3">
                            <div class="font-medium text-[#17211D]">{{ $group['name'] }}</div>
                            <div class="text-xs text-[#64748B]">{{ __($group['frequency']) }}</div>
                        </td>
                        <td class="px-4 py-3 text-[#334155]">{{ __($group['type']) }}</td>
                        <td class="px-4 py-3 text-[#334155]">{{ $group['members'] }}</td>
                        <td class="px-4 py-3"><x-ui.money :amount="$group['amount']" /></td>
                        <td class="px-4 py-3"><x-ui.badge :status="$group['status']" /></td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('demo.groups.show', $group['id']) }}" class="text-sm font-semibold text-[#059669] hover:text-[#064E3B]">{{ __('View') }}</a>
                                <a href="{{ route('demo.groups.edit', $group['id']) }}" class="text-sm font-semibold text-[#334155] hover:text-stone-800">{{ __('Edit') }}</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-ui.card>
    </div>
</x-app-layout>
