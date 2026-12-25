<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="$member['name']" subtitle="Member balance and history.">
            <x-ui.button :href="route('demo.members.edit', $member['id'])" variant="outline">{{ __('Edit') }}</x-ui.button>
            <x-ui.confirm-delete
                name="delete-member"
                :action="route('demo.members.destroy', $member['id'])"
                title="Delete member"
                message="Are you sure you want to delete this member? This is a demo action and nothing will be removed."
            />
        </x-ui.page-header>
    </x-slot>

    <div class="space-y-6">
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-ui.stat-card label="Balance" :value="$member['balance']" hint="Current balance" tone="amber" />
            <x-ui.stat-card label="Group" :value="$member['group']" hint="Member group" tone="emerald" />
            <x-ui.stat-card label="Slots" :value="(string) $member['slots']" hint="Extra slots" tone="stone" />
            <x-ui.stat-card label="Status" :value="__(ucfirst($member['status']))" hint="Membership status" tone="emerald" />
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <x-ui.card title="Member details" subtitle="Contact and group information.">
                <dl class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm text-[#64748B]">{{ __('Phone') }}</dt>
                        <dd class="mt-1 font-medium text-[#17211D]">{{ $member['phone'] }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-[#64748B]">{{ __('Email') }}</dt>
                        <dd class="mt-1 font-medium text-[#17211D]">{{ $member['email'] }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-[#64748B]">{{ __('Joined date') }}</dt>
                        <dd class="mt-1"><x-ui.ethiopian-date :date="$member['joined_date']" /></dd>
                    </div>
                    <div>
                        <dt class="text-sm text-[#64748B]">{{ __('Guarantor (zemed)') }}</dt>
                        <dd class="mt-1 font-medium text-[#17211D]">{{ $member['guarantor'] }}</dd>
                        <dd class="text-sm text-[#64748B]">{{ $member['guarantor_phone'] }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-sm text-[#64748B]">{{ __('Address') }}</dt>
                        <dd class="mt-1 font-medium text-[#17211D]">{{ $member['address'] }}</dd>
                    </div>
                </dl>
            </x-ui.card>

            <x-ui.card title="Quick actions" subtitle="Common actions for this member.">
                <div class="flex flex-col gap-3">
                    <x-ui.button :href="route('demo.contributions.index')" variant="primary">{{ __('Record payment') }}</x-ui.button>
                    <x-ui.button :href="route('demo.members.import')" variant="outline">{{ __('Import CSV') }}</x-ui.button>
                    <x-ui.button :href="route('demo.members.index')" variant="secondary">{{ __('Back to members') }}</x-ui.button>
                </div>
            </x-ui.card>
        </div>

        <x-ui.card title="Payment history" subtitle="Recent contributions and payouts.">
            <x-ui.table :headers="['Date', 'Type', 'Amount', 'Status', 'Note']">
                @foreach ($history as $row)
                    <tr>
                        <td class="px-4 py-3"><x-ui.ethiopian-date :date="$row['date']" /></td>
                        <td class="px-4 py-3 text-[#334155]">{{ __($row['type']) }}</td>
                        <td class="px-4 py-3"><x-ui.money :amount="$row['amount']" /></td>
                        <td class="px-4 py-3"><x-ui.badge :status="$row['status']" /></td>
                        <td class="px-4 py-3 text-[#334155]">{{ __($row['note']) }}</td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-ui.card>
    </div>
</x-app-layout>
