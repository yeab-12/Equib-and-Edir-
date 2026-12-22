<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="$group['name']" subtitle="Group details and activity.">
            <x-ui.button :href="route('demo.groups.edit', $group['id'])" variant="outline">{{ __('Edit') }}</x-ui.button>
            <x-ui.confirm-delete
                name="delete-group"
                :action="route('demo.groups.destroy', $group['id'])"
                title="Delete group"
                message="Are you sure you want to delete this group? This is a demo action and nothing will be removed."
            />
        </x-ui.page-header>
    </x-slot>

    <div x-data="{ tab: 'overview' }" class="space-y-6">
        <div class="overflow-x-auto">
            <div class="flex min-w-max gap-2 rounded-2xl border border-stone-200 bg-white p-2 shadow-sm">
                @foreach (['overview' => 'Overview', 'members' => 'Members', 'rounds' => 'Rounds', 'contributions' => 'Contributions', 'draws' => 'Draws', 'settings' => 'Settings'] as $key => $label)
                    <button type="button" @click="tab = '{{ $key }}'"
                        :class="tab === '{{ $key }}' ? 'bg-emerald-700 text-white' : 'text-stone-600 hover:bg-stone-50'"
                        class="rounded-xl px-4 py-2.5 text-sm font-semibold">
                        {{ __($label) }}
                    </button>
                @endforeach
            </div>
        </div>

        <div x-show="tab === 'overview'" class="space-y-6">
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <x-ui.stat-card label="Type" :value="__($group['type'])" :hint="$group['frequency']" tone="emerald" />
                <x-ui.stat-card label="Members" :value="(string) $group['members']" hint="Total group members" tone="amber" />
                <x-ui.stat-card label="Amount" :value="$group['amount']" hint="Contribution amount" tone="stone" />
                <x-ui.stat-card label="Status" :value="__(ucfirst($group['status']))" hint="Current group status" tone="emerald" />
            </div>

            <x-ui.card title="Group information" subtitle="Basic group details.">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <div class="text-sm text-stone-500">{{ __('Start date') }}</div>
                        <div class="mt-1"><x-ui.ethiopian-date :date="$group['start_date']" /></div>
                    </div>
                    <div>
                        <div class="text-sm text-stone-500">{{ __('Description') }}</div>
                        <p class="mt-1 text-sm text-stone-800">{{ $group['description'] }}</p>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <div x-show="tab === 'members'" style="display: none;">
            <x-ui.card title="Group members" subtitle="Members in this group.">
                <x-ui.table :headers="['Name', 'Phone', 'Slots', 'Status']">
                    @foreach ($groupMembers as $member)
                        <tr>
                            <td class="px-4 py-3 font-medium text-stone-900">{{ $member['name'] }}</td>
                            <td class="px-4 py-3 text-stone-600">{{ $member['phone'] }}</td>
                            <td class="px-4 py-3 text-stone-600">{{ $member['slots'] }}</td>
                            <td class="px-4 py-3"><x-ui.badge :status="$member['status']" /></td>
                        </tr>
                    @endforeach
                </x-ui.table>
            </x-ui.card>
        </div>

        <div x-show="tab === 'rounds'" style="display: none;">
            <x-ui.card title="Rounds" subtitle="Equb round schedule and winners.">
                <x-ui.table :headers="['Round', 'Date', 'Winner', 'Amount', 'Status']">
                    @foreach ($rounds as $round)
                        <tr>
                            <td class="px-4 py-3 font-medium text-stone-900">{{ __($round['round']) }}</td>
                            <td class="px-4 py-3"><x-ui.ethiopian-date :date="$round['date']" /></td>
                            <td class="px-4 py-3 text-stone-600">{{ $round['winner'] }}</td>
                            <td class="px-4 py-3"><x-ui.money :amount="$round['amount']" /></td>
                            <td class="px-4 py-3"><x-ui.badge :status="$round['status']" /></td>
                        </tr>
                    @endforeach
                </x-ui.table>
            </x-ui.card>
        </div>

        <div x-show="tab === 'contributions'" style="display: none;">
            <x-ui.card title="Contributions" subtitle="Recent contribution records.">
                <x-ui.table :headers="['Round', 'Member', 'Amount', 'Paid', 'Status']">
                    @foreach ($contributions as $row)
                        <tr>
                            <td class="px-4 py-3 font-medium text-stone-900">{{ __($row['round']) }}</td>
                            <td class="px-4 py-3 text-stone-600">{{ $row['member'] }}</td>
                            <td class="px-4 py-3"><x-ui.money :amount="$row['amount']" /></td>
                            <td class="px-4 py-3"><x-ui.money :amount="$row['paid']" /></td>
                            <td class="px-4 py-3"><x-ui.badge :status="$row['status']" /></td>
                        </tr>
                    @endforeach
                </x-ui.table>
            </x-ui.card>
        </div>

        <div x-show="tab === 'draws'" style="display: none;">
            <x-ui.card title="Draws" subtitle="Draw history for this group.">
                <x-ui.table :headers="['Round', 'Date', 'Winner', 'Amount', 'Status']">
                    @foreach (\App\Support\DemoData::draws() as $draw)
                        <tr>
                            <td class="px-4 py-3 font-medium text-stone-900">{{ __($draw['round']) }}</td>
                            <td class="px-4 py-3"><x-ui.ethiopian-date :date="$draw['date']" /></td>
                            <td class="px-4 py-3 text-stone-600">{{ $draw['winner'] }}</td>
                            <td class="px-4 py-3"><x-ui.money :amount="$draw['amount']" /></td>
                            <td class="px-4 py-3"><x-ui.badge :status="$draw['status']" /></td>
                        </tr>
                    @endforeach
                </x-ui.table>
            </x-ui.card>
        </div>

        <div x-show="tab === 'settings'" style="display: none;">
            <x-ui.card title="Settings" subtitle="Group rules and settings.">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl bg-stone-50 p-4">
                        <div class="text-sm text-stone-500">{{ __('Frequency') }}</div>
                        <div class="mt-1 font-semibold text-stone-900">{{ __($group['frequency']) }}</div>
                    </div>
                    <div class="rounded-xl bg-stone-50 p-4">
                        <div class="text-sm text-stone-500">{{ __('Amount') }}</div>
                        <div class="mt-1 font-semibold text-stone-900">{{ $group['amount'] }}</div>
                    </div>
                    <div class="rounded-xl bg-stone-50 p-4">
                        <div class="text-sm text-stone-500">{{ __('Late fee') }}</div>
                        <div class="mt-1 font-semibold text-stone-900">50.00 ETB</div>
                    </div>
                    <div class="rounded-xl bg-stone-50 p-4">
                        <div class="text-sm text-stone-500">{{ __('Reminder') }}</div>
                        <div class="mt-1 font-semibold text-stone-900">{{ __('3 days before due date') }}</div>
                    </div>
                </div>
            </x-ui.card>
        </div>
    </div>
</x-app-layout>
