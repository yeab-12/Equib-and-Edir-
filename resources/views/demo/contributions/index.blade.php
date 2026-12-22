<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Contributions" subtitle="Track payments by round and member.">
            <button type="button" @click="$dispatch('open-modal', 'record-payment')" class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-600 sm:w-auto">{{ __('Record payment') }}</button>
        </x-ui.page-header>
    </x-slot>

    <div x-data="{
        group: 'all',
        round: 'all',
        photoName: '',
        photoUrl: '',
        amount: '',
        requiredAmount: 1500,
        get partialHint() {
            const a = parseFloat(this.amount || 0);
            if (!a || a <= 0) return '';
            if (a < this.requiredAmount) return '{{ __('This is a partial payment. The remaining balance will stay unpaid.') }}';
            if (a === this.requiredAmount) return '{{ __('This is a full payment.') }}';
            return '{{ __('This amount is more than the required amount.') }}';
        },
        showRow(group, round) {
            return (this.group === 'all' || this.group === group) && (this.round === 'all' || this.round === round);
        }
    }" class="space-y-6">
        <x-ui.card title="Filter" subtitle="Find contributions by group and round.">
            <div class="grid gap-4 md:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="filter-group" class="block text-sm font-medium text-stone-700">{{ __('Group') }}</label>
                    <select id="filter-group" x-model="group" class="block min-h-11 w-full rounded-xl border-stone-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                        <option value="all">{{ __('All groups') }}</option>
                        @foreach ($groups as $group)
                            <option value="{{ $group['name'] }}">{{ $group['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label for="filter-round" class="block text-sm font-medium text-stone-700">{{ __('Round') }}</label>
                    <select id="filter-round" x-model="round" class="block min-h-11 w-full rounded-xl border-stone-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                        <option value="all">{{ __('All rounds') }}</option>
                        @foreach (['Round 4', 'Round 5'] as $r)
                            <option value="{{ $r }}">{{ __($r) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </x-ui.card>

        <x-ui.card title="Contributions" subtitle="Round-by-round payment records.">
            <x-ui.table :headers="['Round', 'Member', 'Group', 'Amount', 'Paid', 'Status', 'Date', 'Action']">
                @foreach ($contributions as $row)
                    <tr x-show="showRow(@js($row['group']), @js($row['round']))">
                        <td class="px-4 py-3 font-medium text-stone-900">{{ __($row['round']) }}</td>
                        <td class="px-4 py-3 text-stone-700">{{ $row['member'] }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ $row['group'] }}</td>
                        <td class="px-4 py-3"><x-ui.money :amount="$row['amount']" /></td>
                        <td class="px-4 py-3"><x-ui.money :amount="$row['paid']" /></td>
                        <td class="px-4 py-3"><x-ui.badge :status="$row['status']" /></td>
                        <td class="px-4 py-3"><x-ui.ethiopian-date :date="$row['due_date']" /></td>
                        <td class="px-4 py-3">
                            <a href="{{ route('demo.contributions.receipt', $row['id']) }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-600">{{ __('Receipt') }}</a>
                        </td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-ui.card>

        <x-ui.card title="Penalties" subtitle="Late payment penalties.">
            <x-ui.table :headers="['Member', 'Group', 'Reason', 'Amount', 'Date', 'Status', 'Action']">
                @foreach ($penalties as $penalty)
                    <tr>
                        <td class="px-4 py-3 font-medium text-stone-900">{{ $penalty['member'] }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ $penalty['group'] }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ __($penalty['reason']) }}</td>
                        <td class="px-4 py-3"><x-ui.money :amount="$penalty['amount']" /></td>
                        <td class="px-4 py-3"><x-ui.ethiopian-date :date="$penalty['date']" /></td>
                        <td class="px-4 py-3"><x-ui.badge :status="$penalty['status']" /></td>
                        <td class="px-4 py-3">
                            <div x-data="{ open: false }">
                                <button type="button" @click="open = true" class="inline-flex min-h-11 items-center rounded-xl border border-amber-300 bg-amber-50 px-3 py-2 text-sm font-semibold text-amber-800 hover:bg-amber-100">{{ __('Waive') }}</button>
                                <div x-show="open" x-transition.opacity class="fixed inset-0 z-40 bg-stone-900/50" style="display:none;"></div>
                                <div x-show="open" x-transition class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center" style="display:none;">
                                    <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl ring-1 ring-stone-200" @click.outside="open = false">
                                        <h3 class="text-lg font-semibold text-stone-900">{{ __('Waive penalty') }}</h3>
                                        <p class="mt-1 text-sm text-stone-500">{{ $penalty['member'] }} - {{ $penalty['amount'] }}</p>
                                        <form method="POST" action="{{ route('demo.contributions.penalties.waive', $penalty['id']) }}" class="mt-4 space-y-4">
                                            @csrf
                                            <div class="space-y-1.5">
                                                <label class="block text-sm font-medium text-stone-700" for="waive-reason-{{ $penalty['id'] }}">{{ __('Reason') }} <span class="text-red-600">*</span></label>
                                                <textarea id="waive-reason-{{ $penalty['id'] }}" name="reason" rows="3" required class="block w-full rounded-xl border-stone-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600" placeholder="{{ __('Why is this penalty waived?') }}"></textarea>
                                                <x-input-error :messages="$errors->get('reason')" class="mt-1" />
                                            </div>
                                            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                                                <button type="button" @click="open = false" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700">{{ __('Cancel') }}</button>
                                                <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-semibold text-emerald-950">{{ __('Waive penalty') }}</button>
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
                        <label for="pay-member" class="block text-sm font-medium text-stone-700">{{ __('Member') }} <span class="text-red-600">*</span></label>
                        <select id="pay-member" name="member" required class="block min-h-11 w-full rounded-xl border-stone-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                            <option value="">{{ __('Select a member') }}</option>
                            @foreach ($members as $member)
                                <option value="{{ $member['name'] }}">{{ $member['name'] }} ({{ $member['group'] }})</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('member')" class="mt-1" />
                    </div>
                    <div class="space-y-1.5">
                        <label for="pay-amount" class="block text-sm font-medium text-stone-700">{{ __('Amount (ETB)') }} <span class="text-red-600">*</span></label>
                        <input id="pay-amount" name="amount" type="number" min="1" step="0.01" x-model="amount" required class="block min-h-11 w-full rounded-xl border-stone-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600" placeholder="1500">
                        <p class="text-xs text-stone-500">{{ __('Required amount for this round: 1,500.00 ETB') }}</p>
                        <p x-show="partialHint" x-text="partialHint" class="text-xs font-medium text-amber-700"></p>
                        <x-input-error :messages="$errors->get('amount')" class="mt-1" />
                    </div>
                    <div class="space-y-1.5">
                        <label for="pay-method" class="block text-sm font-medium text-stone-700">{{ __('Payment method') }} <span class="text-red-600">*</span></label>
                        <select id="pay-method" name="method" required class="block min-h-11 w-full rounded-xl border-stone-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                            <option value="">{{ __('Select method') }}</option>
                            <option value="Cash">{{ __('Cash') }}</option>
                            <option value="Telebirr">{{ __('Telebirr') }}</option>
                            <option value="Bank">{{ __('Bank transfer') }}</option>
                            <option value="Other">{{ __('Other') }}</option>
                        </select>
                        <x-input-error :messages="$errors->get('method')" class="mt-1" />
                    </div>
                    <div class="space-y-1.5">
                        <label for="pay-reference" class="block text-sm font-medium text-stone-700">{{ __('Reference number') }}</label>
                        <input id="pay-reference" name="reference" type="text" class="block min-h-11 w-full rounded-xl border-stone-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600" placeholder="TXN-12345">
                    </div>
                    <div class="space-y-1.5">
                        <label for="pay-date" class="block text-sm font-medium text-stone-700">{{ __('Payment date') }} <span class="text-red-600">*</span></label>
                        <input id="pay-date" name="date" type="date" value="2026-12-20" required class="block min-h-11 w-full rounded-xl border-stone-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                        <x-input-error :messages="$errors->get('date')" class="mt-1" />
                    </div>
                    <div class="space-y-1.5">
                        <label for="pay-photo" class="block text-sm font-medium text-stone-700">{{ __('Receipt photo') }}</label>
                        <input id="pay-photo" name="receipt_photo" type="file" accept="image/*" @change="const f=$event.target.files[0]; photoName=f?f.name:''; photoUrl=f?URL.createObjectURL(f):'';" class="block w-full text-sm text-stone-600 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-700 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-white">
                        <p class="text-xs text-stone-500" x-text="photoName || @js(__('No photo selected.'))"></p>
                    </div>
                </div>
                <div x-show="photoUrl" class="rounded-xl border border-stone-200 bg-stone-50 p-3" style="display:none;">
                    <p class="mb-2 text-xs font-medium text-stone-600">{{ __('Receipt photo preview') }}</p>
                    <img :src="photoUrl" alt="{{ __('Receipt photo preview') }}" class="max-h-48 rounded-lg object-contain">
                </div>
                <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                    <button type="button" @click="$dispatch('close-modal', 'record-payment')" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700">{{ __('Cancel') }}</button>
                    <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-600">{{ __('Save payment') }}</button>
                </div>
            </form>
        </x-ui.modal>
    </div>
</x-app-layout>
