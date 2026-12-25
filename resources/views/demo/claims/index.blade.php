<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Idir Claims" subtitle="Review and manage Idir benefit claims.">
            <x-ui.button :href="route('demo.claims.create')" variant="primary">{{ __('New claim') }}</x-ui.button>
        </x-ui.page-header>
    </x-slot>
    <div x-data="{
        type: 'all', member: 'all', group: 'all', status: 'all', date: '',
        clearFilters() { this.type='all'; this.member='all'; this.group='all'; this.status='all'; this.date=''; },
        showRow(row) {
            if (this.type !== 'all' && row.type !== this.type) return false;
            if (this.member !== 'all' && row.member !== this.member) return false;
            if (this.group !== 'all' && row.group !== this.group) return false;
            if (this.status !== 'all' && row.status !== this.status) return false;
            if (this.date && row.date !== this.date) return false;
            return true;
        }
    }" class="space-y-6">
        <x-ui.card title="Filter" subtitle="Filter claims by category, member, group, status, and submission date.">
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-5">
                <div class="space-y-1.5">
                    <label for="claim-type" class="block text-sm font-medium text-[#334155]">{{ __('Claim category') }}</label>
                    <select id="claim-type" x-model="type" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-3 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                        <option value="all">{{ __('All categories') }}</option>
                        @foreach (collect($claims)->pluck('type')->unique() as $t)
                            <option value="{{ $t }}">{{ __($t) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label for="claim-member" class="block text-sm font-medium text-[#334155]">{{ __('Member') }}</label>
                    <select id="claim-member" x-model="member" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-3 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                        <option value="all">{{ __('All members') }}</option>
                        @foreach (collect($claims)->pluck('member')->unique() as $m)
                            <option value="{{ $m }}">{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label for="claim-group" class="block text-sm font-medium text-[#334155]">{{ __('Group') }}</label>
                    <select id="claim-group" x-model="group" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-3 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                        <option value="all">{{ __('All groups') }}</option>
                        @foreach (collect($claims)->pluck('group')->unique() as $g)
                            <option value="{{ $g }}">{{ $g }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label for="claim-status" class="block text-sm font-medium text-[#334155]">{{ __('Approval status') }}</label>
                    <select id="claim-status" x-model="status" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-3 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                        <option value="all">{{ __('All statuses') }}</option>
                        @foreach (['pending', 'approved', 'rejected'] as $s)
                            <option value="{{ $s }}">{{ __(ucfirst($s)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label for="claim-date" class="block text-sm font-medium text-[#334155]">{{ __('Submission date') }}</label>
                    <input id="claim-date" type="date" x-model="date" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-3 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                </div>
                <div class="flex items-end lg:col-span-5">
                    <button type="button" @click="clearFilters()" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-[#D7E1DB] bg-white px-4 py-2.5 text-sm font-semibold text-[#334155] hover:bg-[#F7F9F7]">{{ __('Clear filter') }}</button>
                </div>
            </div>
        </x-ui.card>

        <x-ui.card title="Claims list" :subtitle="__('Showing').' '.count($claims).' '.__('demo claims')">
            <x-ui.table :headers="['Member','Group','Type','Amount','Date','Status','Action']">
                @foreach ($claims as $claim)
                    <tr x-show="showRow(@js($claim))">
                        <td class="px-4 py-3 font-medium text-[#17211D]">{{ $claim['member'] }}</td>
                        <td class="px-4 py-3 text-[#334155]">{{ $claim['group'] }}</td>
                        <td class="px-4 py-3 text-[#334155]">{{ __($claim['type']) }}</td>
                        <td class="px-4 py-3"><x-ui.money :amount="$claim['amount']" /></td>
                        <td class="px-4 py-3"><x-ui.ethiopian-date :date="$claim['date']" /></td>
                        <td class="px-4 py-3"><x-ui.badge :status="$claim['status']" /></td>
                        <td class="px-4 py-3"><a href="{{ route('demo.claims.show', $claim['id']) }}" class="inline-flex min-h-11 items-center text-sm font-semibold text-[#059669]">{{ __('View') }}</a></td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-ui.card>

        <x-ui.card title="Benefit rules" subtitle="Sample Mercy Idir policy. Rules vary by group and are configurable in Phase B.">
            <x-ui.table :headers="['Claim type','Benefit amount','Waiting time','Notes']">
                <tr><td class="px-4 py-3 font-medium text-[#17211D]">{{ __('Funeral') }}</td><td class="px-4 py-3">10,000.00 ETB</td><td class="px-4 py-3 text-[#334155]">{{ __('3 months') }}</td><td class="px-4 py-3 text-[#334155]">{{ __('For close family member') }}</td></tr>
                <tr><td class="px-4 py-3 font-medium text-[#17211D]">{{ __('Medical') }}</td><td class="px-4 py-3">5,000.00 ETB</td><td class="px-4 py-3 text-[#334155]">{{ __('1 month') }}</td><td class="px-4 py-3 text-[#334155]">{{ __('Medical receipt required') }}</td></tr>
                <tr><td class="px-4 py-3 font-medium text-[#17211D]">{{ __('Wedding') }}</td><td class="px-4 py-3">3,000.00 ETB</td><td class="px-4 py-3 text-[#334155]">{{ __('6 months') }}</td><td class="px-4 py-3 text-[#334155]">{{ __('One time benefit') }}</td></tr>
            </x-ui.table>
        </x-ui.card>
    </div>
</x-app-layout>
