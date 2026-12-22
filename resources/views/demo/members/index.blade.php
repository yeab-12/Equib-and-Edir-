<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Members" subtitle="Manage group members and their details.">
            <x-ui.button :href="route('demo.members.import')" variant="outline">{{ __('Import CSV') }}</x-ui.button>
            <x-ui.button :href="route('demo.members.create')" variant="primary">{{ __('Add member') }}</x-ui.button>
        </x-ui.page-header>
    </x-slot>

    <div x-data="{ search: '', group: 'all', status: 'all', matches(name, phone, memberGroup, memberStatus) { const s = this.search.toLowerCase(); const hit = name.toLowerCase().includes(s) || phone.toLowerCase().includes(s) || s === ''; return hit && (this.group === 'all' || this.group === memberGroup) && (this.status === 'all' || this.status === memberStatus); } }" class="space-y-6">
        <x-ui.card title="Search and filter" subtitle="Search by name or phone.">
            <div class="grid gap-4 md:grid-cols-3">
                <div class="space-y-1.5">
                    <label for="member-search" class="block text-sm font-medium text-stone-700">{{ __('Search') }}</label>
                    <input id="member-search" type="text" x-model="search" placeholder="{{ __('Name or phone') }}" class="block w-full rounded-xl border-stone-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                </div>
                <div class="space-y-1.5">
                    <label for="member-group" class="block text-sm font-medium text-stone-700">{{ __('Group') }}</label>
                    <select id="member-group" x-model="group" class="block w-full rounded-xl border-stone-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                        <option value="all">{{ __('All groups') }}</option>
                        @foreach ($groups as $group)
                            <option value="{{ $group['name'] }}">{{ $group['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label for="member-status" class="block text-sm font-medium text-stone-700">{{ __('Status') }}</label>
                    <select id="member-status" x-model="status" class="block w-full rounded-xl border-stone-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                        <option value="all">{{ __('All statuses') }}</option>
                        <option value="active">{{ __('Active') }}</option>
                        <option value="inactive">{{ __('Inactive') }}</option>
                    </select>
                </div>
            </div>
        </x-ui.card>

        <x-ui.card title="Member list" subtitle="All members across groups.">
            <x-ui.table :headers="['Member', 'Group', 'Phone', 'Slots', 'Balance', 'Status', 'Action']">
                @foreach ($members as $member)
                    <tr x-show="matches(@js($member['name']), @js($member['phone']), @js($member['group']), @js($member['status']))">
                        <td class="px-4 py-3">
                            <div class="font-medium text-stone-900">{{ $member['name'] }}</div>
                            <div class="text-xs text-stone-500">{{ __($member['role']) }}</div>
                        </td>
                        <td class="px-4 py-3 text-stone-600">{{ $member['group'] }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ $member['phone'] }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ $member['slots'] }}</td>
                        <td class="px-4 py-3"><x-ui.money :amount="$member['balance']" /></td>
                        <td class="px-4 py-3"><x-ui.badge :status="$member['status']" /></td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('demo.members.show', $member['id']) }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-600">{{ __('View') }}</a>
                                <a href="{{ route('demo.members.edit', $member['id']) }}" class="text-sm font-semibold text-stone-600 hover:text-stone-800">{{ __('Edit') }}</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-ui.card>
    </div>
</x-app-layout>
