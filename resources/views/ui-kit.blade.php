<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="UI Kit" subtitle="Reusable components for Equb & Idir Manager.">
            <x-ui.button variant="primary" href="{{ route('demo.dashboard') }}">{{ __('Dashboard') }}</x-ui.button>
        </x-ui.page-header>
    </x-slot>

    <div class="space-y-6">
        <x-ui.alert type="success" title="Success">
            {{ __('This is a sample success message.') }}
        </x-ui.alert>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-ui.stat-card label="Total members" value="32" hint="Active members in all groups" tone="emerald" />
            <x-ui.stat-card label="Collected this month" value="18,000.00 ETB" hint="December 2026" tone="amber" />
            <x-ui.stat-card label="Unpaid" value="3" hint="Members who did not pay yet" tone="red" />
            <x-ui.stat-card label="Fund balance" value="24,500.00 ETB" hint="Current idir fund" tone="stone" />
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <x-ui.card title="Buttons" subtitle="Use big clear buttons for phone users.">
                <div class="flex flex-wrap gap-3">
                    <x-ui.button variant="primary">{{ __('Save') }}</x-ui.button>
                    <x-ui.button variant="secondary">{{ __('Send reminder') }}</x-ui.button>
                    <x-ui.button variant="outline">{{ __('Cancel') }}</x-ui.button>
                    <x-ui.button variant="danger">{{ __('Delete') }}</x-ui.button>
                </div>
            </x-ui.card>

            <x-ui.card title="Badges" subtitle="Payment and status colors.">
                <div class="flex flex-wrap gap-3">
                    <x-ui.badge status="PAID" />
                    <x-ui.badge status="PARTIAL" />
                    <x-ui.badge status="LATE" />
                    <x-ui.badge status="UNPAID" />
                    <x-ui.badge status="APPROVED" />
                    <x-ui.badge status="PENDING" />
                </div>
            </x-ui.card>
        </div>

        <x-ui.card title="Form fields" subtitle="Simple form controls.">
            <div class="grid gap-4 md:grid-cols-2">
                <x-ui.input label="Full name" name="name" placeholder="Abebe Kebede" />
                <x-ui.input label="Phone" name="phone" placeholder="+251911223344" />
                <x-ui.select label="Group type" name="type" :options="['equb' => 'Equb', 'idir' => 'Idir']" selected="equb" />
                <x-ui.input label="Amount" name="amount" placeholder="1,500.00 ETB" />
            </div>
        </x-ui.card>

        <x-ui.card title="Money and Ethiopian date" subtitle="Show both calendar systems clearly.">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-xl bg-[#F7F9F7] p-4">
                    <div class="text-sm text-[#64748B]">{{ __('Amount') }}</div>
                    <div class="mt-1 text-lg"><x-ui.money amount="1,500.00 ETB" /></div>
                </div>
                <div class="rounded-xl bg-[#F7F9F7] p-4">
                    <div class="text-sm text-[#64748B]">{{ __('Date') }}</div>
                    <div class="mt-1">
                        <x-ui.ethiopian-date date="2026-12-19" />
                    </div>
                </div>
            </div>
        </x-ui.card>

        <x-ui.card title="Responsive table" subtitle="Scrolls on small phones.">
            <x-ui.table :headers="['Member', 'Group', 'Amount', 'Status', 'Date']">
                @foreach ($contributions as $row)
                    <tr>
                        <td class="px-4 py-3 font-medium text-[#17211D]">{{ $row['member'] }}</td>
                        <td class="px-4 py-3 text-[#334155]">{{ $row['group'] }}</td>
                        <td class="px-4 py-3"><x-ui.money :amount="$row['amount']" /></td>
                        <td class="px-4 py-3"><x-ui.badge :status="$row['status']" /></td>
                        <td class="px-4 py-3"><x-ui.ethiopian-date :date="$row['due_date']" /></td>
                    </tr>
                @endforeach
            </x-ui.table>
            <div class="mt-4">
                <x-ui.pagination label="Showing 1 to 4 of 4 results" />
            </div>
        </x-ui.card>

        <div class="grid gap-6 lg:grid-cols-2">
            <x-ui.card title="Modal" subtitle="Used for confirm and payment forms.">
                <div x-data>
                    <x-ui.button variant="primary" @click="$dispatch('open-modal', 'demo-modal')">{{ __('Open modal') }}</x-ui.button>
                </div>

                <x-ui.modal name="demo-modal" title="Record payment">
                    <p>{{ __('This is a sample modal. In Phase F, save actions only show a success message.') }}</p>
                    <x-slot name="footer">
                        <x-ui.button variant="outline" @click="$dispatch('close-modal', 'demo-modal')">{{ __('Cancel') }}</x-ui.button>
                        <x-ui.button variant="primary" @click="$dispatch('close-modal', 'demo-modal')">{{ __('Save') }}</x-ui.button>
                    </x-slot>
                </x-ui.modal>
            </x-ui.card>

            <x-ui.card title="Empty state" subtitle="Shown when there is no data.">
                <x-ui.empty-state
                    title="No members yet"
                    message="Add your first member to start tracking contributions."
                    action-label="Add member"
                    :action-href="route('demo.members.index')"
                />
            </x-ui.card>
        </div>
    </div>
</x-app-layout>
