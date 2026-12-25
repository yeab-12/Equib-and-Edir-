<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Payouts" subtitle="Track Equb payouts to winners." />
    </x-slot>

    <div class="space-y-6">
        <x-ui.card title="Payout list" subtitle="Winner payouts and payment status.">
            <x-ui.table :headers="['Group', 'Round', 'Winner', 'Amount', 'Date', 'Status', 'Action']">
                @foreach ($payouts as $payout)
                    <tr x-data="{ open: false }">
                        <td class="px-4 py-3 font-medium text-[#17211D]">{{ $payout['group'] }}</td>
                        <td class="px-4 py-3 text-[#334155]">{{ __($payout['round']) }}</td>
                        <td class="px-4 py-3 text-[#334155]">{{ $payout['winner'] }}</td>
                        <td class="px-4 py-3"><x-ui.money :amount="$payout['amount']" /></td>
                        <td class="px-4 py-3"><x-ui.ethiopian-date :date="$payout['date']" /></td>
                        <td class="px-4 py-3"><x-ui.badge :status="$payout['status']" /></td>
                        <td class="px-4 py-3">
                            @if (strtolower($payout['status']) !== 'paid')
                                <button type="button" @click="open = true" class="inline-flex min-h-11 items-center rounded-xl bg-[#064E3B] px-3 py-2 text-sm font-semibold text-white hover:bg-[#059669]">{{ __('Mark as paid') }}</button>
                            @else
                                <span class="text-sm text-[#64748B]">{{ __('Paid') }}</span>
                            @endif

                            <div x-show="open" x-transition.opacity class="fixed inset-0 z-40 bg-stone-900/50" style="display:none;"></div>
                            <div x-show="open" x-transition class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center" style="display:none;">
                                <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl ring-1 ring-stone-200" @click.outside="open = false">
                                    <h3 class="text-lg font-semibold text-[#17211D]">{{ __('Mark as paid') }}</h3>
                                    <p class="mt-1 text-sm text-[#64748B]">{{ $payout['winner'] }} - {{ $payout['amount'] }}</p>
                                    <form method="POST" action="{{ route('demo.payouts.mark-paid', $payout['id']) }}" class="mt-4 space-y-4">
                                        @csrf
                                        <div class="space-y-1.5">
                                            <label class="block text-sm font-medium text-[#334155]">{{ __('Payment method') }} <span class="text-red-600">*</span></label>
                                            <select name="method" required class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                                                <option value="Cash">{{ __('Cash') }}</option>
                                                <option value="Bank">{{ __('Bank transfer') }}</option>
                                                <option value="Telebirr">{{ __('Telebirr') }}</option>
                                            </select>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="block text-sm font-medium text-[#334155]">{{ __('Reference number') }}</label>
                                            <input name="reference" type="text" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]" placeholder="TXN-98765">
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="block text-sm font-medium text-[#334155]">{{ __('Payment date') }} <span class="text-red-600">*</span></label>
                                            <input name="paid_date" type="date" value="2026-12-20" required class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                                        </div>
                                        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                                            <button type="button" @click="open = false" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-[#D7E1DB] bg-white px-4 py-2.5 text-sm font-semibold text-[#334155]">{{ __('Cancel') }}</button>
                                            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#064E3B] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#059669]">{{ __('Confirm') }}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-ui.card>
    </div>
</x-app-layout>
