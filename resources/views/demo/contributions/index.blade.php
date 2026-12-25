<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Contributions" subtitle="Track payments by round and member.">
            <button type="button" @click="$dispatch('open-modal', 'record-payment')" class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-[#064E3B] px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#059669] sm:w-auto">{{ __('Record payment') }}</button>
        </x-ui.page-header>
    </x-slot>

    <div x-data="{
        group: 'all',
        member: 'all',
        round: 'all',
        status: 'all',
        query: '',
        from: '',
        to: '',
        minAmount: '',
        maxAmount: '',
        photoName: '',
        photoUrl: '',
        amount: '',
        payMember: '',
        requiredAmount: 1500,
        rows: @js(collect($contributions)->map(fn ($r) => ['group' => $r['group'], 'member' => $r['member'], 'round' => $r['round'], 'status' => $r['status'], 'date' => $r['due_date'], 'paid' => $r['paid'], 'ref' => 'TXN-'.(1042 - $r['id'])])),
        get visibleRows() { return this.rows.filter((r) => this.showRow(r)).length; },
        memberLimits: @js(collect($groups)->mapWithKeys(fn ($g) => [$g['name'] => (float) str_replace([',', ' ETB'], '', $g['amount'])])),
        memberGroups: @js(collect($members)->mapWithKeys(fn ($m) => [$m['name'] => $m['group']])),
        get partialHint() {
            const a = parseFloat(this.amount || 0);
            if (!a || a <= 0) return '';
            if (a < this.requiredAmount) return '{{ __('This is a partial payment. The remaining balance will stay unpaid.') }}';
            if (a === this.requiredAmount) return '{{ __('This is a full payment.') }}';
            return '{{ __('This amount is more than the required amount.') }}';
        },
        updateRequired() {
            const g = this.memberGroups[this.payMember];
            this.requiredAmount = (g && this.memberLimits[g]) || 1500;
        },
        clearFilters() {
            this.group = 'all'; this.member = 'all'; this.round = 'all'; this.status = 'all';
            this.query = ''; this.from = ''; this.to = ''; this.minAmount = ''; this.maxAmount = '';
        },
        amountOf(value) { return parseFloat(String(value || '').replace(/[^0-9.]/g, '')) || 0; },
        showRow(row) {
            if (this.group !== 'all' && row.group !== this.group) return false;
            if (this.member !== 'all' && row.member !== this.member) return false;
            if (this.round !== 'all' && row.round !== this.round) return false;
            if (this.status !== 'all' && row.status !== this.status) return false;
            const q = this.query.trim().toLowerCase();
            if (q && !(row.member + ' ' + row.group + ' ' + row.round + ' ' + row.status + ' ' + row.ref).toLowerCase().includes(q)) return false;
            if (this.from && row.date < this.from) return false;
            if (this.to && row.date > this.to) return false;
            const paid = this.amountOf(row.paid);
            if (this.minAmount !== '' && paid < parseFloat(this.minAmount)) return false;
            if (this.maxAmount !== '' && paid > parseFloat(this.maxAmount)) return false;
            return true;
        }
    }" class="space-y-6">
        <x-ui.card title="Filter" subtitle="Search and filter contributions by member, group, status, date, and amount.">
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <div class="space-y-1.5">
                    <label for="filter-group" class="block text-sm font-medium text-[#334155]">{{ __('Group') }}</label>
                    <select id="filter-group" x-model="group" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                        <option value="all">{{ __('All groups') }}</option>
                        @foreach ($groups as $group)
                            <option value="{{ $group['name'] }}">{{ $group['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label for="filter-member" class="block text-sm font-medium text-[#334155]">{{ __('Member') }}</label>
                    <select id="filter-member" x-model="member" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                        <option value="all">{{ __('All members') }}</option>
                        @foreach ($members as $m)
                            <option value="{{ $m['name'] }}">{{ $m['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label for="filter-round" class="block text-sm font-medium text-[#334155]">{{ __('Round') }}</label>
                    <select id="filter-round" x-model="round" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                        <option value="all">{{ __('All rounds') }}</option>
                        @foreach (collect($contributions)->pluck('round')->unique() as $r)
                            <option value="{{ $r }}">{{ __($r) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label for="filter-status" class="block text-sm font-medium text-[#334155]">{{ __('Payment status') }}</label>
                    <select id="filter-status" x-model="status" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                        <option value="all">{{ __('All statuses') }}</option>
                        @foreach (['PAID', 'PARTIAL', 'LATE', 'UNPAID'] as $s)
                            <option value="{{ $s }}">{{ __($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label for="filter-query" class="block text-sm font-medium text-[#334155]">{{ __('Transaction reference or name') }}</label>
                    <input id="filter-query" type="search" x-model="query" placeholder="TXN-1042 or member" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                </div>
                <div class="space-y-1.5">
                    <label for="filter-from" class="block text-sm font-medium text-[#334155]">{{ __('From') }}</label>
                    <input id="filter-from" type="date" x-model="from" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                </div>
                <div class="space-y-1.5">
                    <label for="filter-to" class="block text-sm font-medium text-[#334155]">{{ __('To') }}</label>
                    <input id="filter-to" type="date" x-model="to" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div class="space-y-1.5">
                        <label for="filter-min" class="block text-sm font-medium text-[#334155]">{{ __('Min paid') }}</label>
                        <input id="filter-min" type="number" min="0" x-model="minAmount" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-3 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                    </div>
                    <div class="space-y-1.5">
                        <label for="filter-max" class="block text-sm font-medium text-[#334155]">{{ __('Max paid') }}</label>
                        <input id="filter-max" type="number" min="0" x-model="maxAmount" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-3 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                    </div>
                </div>
                <div class="flex items-end lg:col-span-4">
                    <button type="button" @click="clearFilters()" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-[#D7E1DB] bg-white px-4 py-2.5 text-sm font-semibold text-[#334155] hover:bg-[#F7F9F7]">{{ __('Clear filter') }}</button>
                </div>
            </div>
        </x-ui.card>

        <x-ui.card title="Contributions" subtitle="Round-by-round payment records.">
            <x-ui.table :headers="['Round', 'Member', 'Group', 'Amount', 'Paid', 'Status', 'Date', 'Action']">
                @foreach ($contributions as $row)
                    @php $row['ref'] = 'TXN-'.(1042 - $row['id']); @endphp
                    <tr x-show="showRow(@js($row))">
                        <td class="px-4 py-3 font-medium text-[#17211D]">{{ __($row['round']) }}</td>
                        <td class="px-4 py-3 text-[#334155]">{{ $row['member'] }}</td>
                        <td class="px-4 py-3 text-[#334155]">{{ $row['group'] }}</td>
                        <td class="px-4 py-3"><x-ui.money :amount="$row['amount']" /></td>
                        <td class="px-4 py-3"><x-ui.money :amount="$row['paid']" /></td>
                        <td class="px-4 py-3"><x-ui.badge :status="$row['status']" /></td>
                        <td class="px-4 py-3"><x-ui.ethiopian-date :date="$row['due_date']" /></td>
                        <td class="px-4 py-3">
                            <a href="{{ route('demo.contributions.receipt', $row['id']) }}" class="text-sm font-semibold text-[#059669] hover:text-[#064E3B]">{{ __('Receipt') }}</a>
                        </td>
                    </tr>
                @endforeach
            </x-ui.table>
            <p x-show="visibleRows === 0" x-cloak class="mt-3 rounded-xl border border-dashed border-[#D7E1DB] bg-[#F7F9F7] px-4 py-6 text-center text-sm text-[#64748B]">{{ __('No matching contributions. Try clearing the filters.') }}</p>
        </x-ui.card>

        <x-ui.card title="Penalties" subtitle="Late payment penalties (filtered by the selected group).">
            <x-ui.table :headers="['Member', 'Group', 'Reason', 'Amount', 'Date', 'Status', 'Action']">
                @foreach ($penalties as $penalty)
                    <tr x-show="group === 'all' || group === @js($penalty['group'])">
                        <td class="px-4 py-3 font-medium text-[#17211D]">{{ $penalty['member'] }}</td>
                        <td class="px-4 py-3 text-[#334155]">{{ $penalty['group'] }}</td>
                        <td class="px-4 py-3 text-[#334155]">{{ __($penalty['reason']) }}</td>
                        <td class="px-4 py-3"><x-ui.money :amount="$penalty['amount']" /></td>
                        <td class="px-4 py-3"><x-ui.ethiopian-date :date="$penalty['date']" /></td>
                        <td class="px-4 py-3"><x-ui.badge :status="$penalty['status']" /></td>
                        <td class="px-4 py-3">
                            <div x-data="{ open: false }">
                                <button type="button" @click="open = true" class="inline-flex min-h-11 items-center rounded-xl border border-amber-300 bg-amber-50 px-3 py-2 text-sm font-semibold text-amber-800 hover:bg-amber-100">{{ __('Waive') }}</button>
                                <div x-show="open" x-transition.opacity class="fixed inset-0 z-40 bg-stone-900/50" style="display:none;"></div>
                                <div x-show="open" x-transition class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center" style="display:none;">
                                    <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl ring-1 ring-stone-200" @click.outside="open = false">
                                        <h3 class="text-lg font-semibold text-[#17211D]">{{ __('Waive penalty') }}</h3>
                                        <p class="mt-1 text-sm text-[#64748B]">{{ $penalty['member'] }} - {{ $penalty['amount'] }}</p>
                                        <form method="POST" action="{{ route('demo.contributions.penalties.waive', $penalty['id']) }}" class="mt-4 space-y-4">
                                            @csrf
                                            <div class="space-y-1.5">
                                                <label class="block text-sm font-medium text-[#334155]" for="waive-reason-{{ $penalty['id'] }}">{{ __('Reason') }} <span class="text-red-600">*</span></label>
                                                <textarea id="waive-reason-{{ $penalty['id'] }}" name="reason" rows="3" required class="block w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]" placeholder="{{ __('Why is this penalty waived?') }}"></textarea>
                                                <x-input-error :messages="$errors->get('reason')" class="mt-1" />
                                            </div>
                                            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                                                <button type="button" @click="open = false" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-[#D7E1DB] bg-white px-4 py-2.5 text-sm font-semibold text-[#334155]">{{ __('Cancel') }}</button>
                                                <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#F5B91B] px-4 py-2.5 text-sm font-semibold text-emerald-950">{{ __('Waive penalty') }}</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-ui.card>

        <x-ui.modal name="record-payment" title="Record payment" maxWidth="max-w-2xl">
            <form method="POST" action="{{ route('demo.contributions.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid gap-4 md:grid-cols-2">
                    <div class="space-y-1.5">
                        <label for="pay-member" class="block text-sm font-medium text-[#334155]">{{ __('Member') }} <span class="text-red-600">*</span></label>
                        <select id="pay-member" name="member" x-model="payMember" @change="updateRequired()" required class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                            <option value="">{{ __('Select a member') }}</option>
                            @foreach ($members as $member)
                                <option value="{{ $member['name'] }}">{{ $member['name'] }} ({{ $member['group'] }})</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('member')" class="mt-1" />
                    </div>
                    <div class="space-y-1.5">
                        <label for="pay-amount" class="block text-sm font-medium text-[#334155]">{{ __('Amount (ETB)') }} <span class="text-red-600">*</span></label>
                        <input id="pay-amount" name="amount" type="number" min="1" step="0.01" x-model="amount" required class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]" placeholder="1500">
                        <p class="text-xs text-[#64748B]">{{ __('Required amount for the selected member') }}: <span x-text="requiredAmount.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' ETB'"></span></p>
                        <p x-show="partialHint" x-text="partialHint" class="text-xs font-medium text-amber-700"></p>
                        <x-input-error :messages="$errors->get('amount')" class="mt-1" />
                    </div>
                    <div class="space-y-1.5">
                        <label for="pay-method" class="block text-sm font-medium text-[#334155]">{{ __('Payment method') }} <span class="text-red-600">*</span></label>
                        <select id="pay-method" name="method" required class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                            <option value="">{{ __('Select method') }}</option>
                            <option value="Cash">{{ __('Cash') }}</option>
                            <option value="Telebirr">{{ __('Telebirr') }}</option>
                            <option value="Bank">{{ __('Bank transfer') }}</option>
                            <option value="Other">{{ __('Other') }}</option>
                        </select>
                        <x-input-error :messages="$errors->get('method')" class="mt-1" />
                    </div>
                    <div class="space-y-1.5">
                        <label for="pay-reference" class="block text-sm font-medium text-[#334155]">{{ __('Reference number') }}</label>
                        <input id="pay-reference" name="reference" type="text" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]" placeholder="TXN-12345">
                    </div>
                    <div class="space-y-1.5">
                        <label for="pay-date" class="block text-sm font-medium text-[#334155]">{{ __('Payment date') }} <span class="text-red-600">*</span></label>
                        <input id="pay-date" name="date" type="date" value="2026-12-20" required class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                        <x-input-error :messages="$errors->get('date')" class="mt-1" />
                    </div>
                    <div class="space-y-1.5">
                        <label for="pay-photo" class="block text-sm font-medium text-[#334155]">{{ __('Receipt photo') }}</label>
                        <input id="pay-photo" name="receipt_photo" type="file" accept="image/*" @change="const f=$event.target.files[0]; photoName=f?f.name:''; photoUrl=f?URL.createObjectURL(f):'';" class="block w-full text-sm text-[#334155] file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-700 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-white">
                        <p class="text-xs text-[#64748B]" x-text="photoName || @js(__('No photo selected.'))"></p>
                    </div>
                </div>
                <div x-show="photoUrl" class="rounded-xl border border-[#E6EBE7] bg-[#F7F9F7] p-3" style="display:none;">
                    <p class="mb-2 text-xs font-medium text-[#334155]">{{ __('Receipt photo preview') }}</p>
                    <img :src="photoUrl" alt="{{ __('Receipt photo preview') }}" class="max-h-48 rounded-lg object-contain">
                </div>
                <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                    <button type="button" @click="$dispatch('close-modal', 'record-payment')" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-[#D7E1DB] bg-white px-4 py-2.5 text-sm font-semibold text-[#334155]">{{ __('Cancel') }}</button>
                    <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#064E3B] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#059669]">{{ __('Save payment') }}</button>
                </div>
            </form>
        </x-ui.modal>
    </div>
</x-app-layout>
