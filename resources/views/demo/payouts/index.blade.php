<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Payouts" subtitle="Track Equb payouts to winners." />
    </x-slot>

    <div class="space-y-6">
        <x-ui.card title="Payout list" subtitle="Winner payouts and payment status.">
            <x-ui.table :headers="['Group', 'Round', 'Winner', 'Amount', 'Date', 'Status', 'Action']">
                @foreach ($payouts as $payout)
                    <tr x-data="{ open: false }">
                        <td class="px-4 py-3 font-medium text-stone-900">{{ $payout['group'] }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ __($payout['round']) }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ $payout['winner'] }}</td>
                        <td class="px-4 py-3"><x-ui.money :amount="$payout['amount']" /></td>
                        <td class="px-4 py-3"><x-ui.ethiopian-date :date="$payout['date']" /></td>
                        <td class="px-4 py-3"><x-ui.badge :status="$payout['status']" /></td>
                        <td class="px-4 py-3">
                            @if (strtolower($payout['status']) !== 'paid')
                                <button type="button" @click="open = true" class="inline-flex min-h-11 items-center rounded-xl bg-emerald-700 px-3 py-2 text-sm font-semibold text-white hover:bg-emerald-600">{{ __('Mark as paid') }}</button>
                            @else
                                <span class="text-sm text-stone-500">{{ __('Paid') }}</span>
                            @endif

                            <div x-show="open" x-transition.opacity class="fixed inset-0 z-40 bg-stone-900/50" style="display:none;"></div>
                            <div x-show="open" x-transition class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center" style="display:none;">
                                <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl ring-1 ring-stone-200" @click.outside="open = false">
                                    <h3 class="text-lg font-semibold text-stone-900">{{ __('Mark as paid') }}</h3>
                                    <p class="mt-1 text-sm text-stone-500">{{ $payout['winner'] }} - {{ $payout['amount'] }}</p>
                                    <form method="POST" action="{{ route('demo.payouts.mark-paid', $payout['id']) }}" class="mt-4 space-y-4">
                                        @csrf
                                        <div class="space-y-1.5">
                                            <label class="block text-sm font-medium text-stone-700">{{ __('Payment method') }} <span class="text-red-600">*</span></label>
                                            <select name="method" required class="block min-h-11 w-full rounded-xl border-stone-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                                                <option value="Cash">{{ __('Cash') }}</option>
                                                <option value="Bank">{{ __('Bank transfer') }}</option>
                                                <option value="Telebirr">{{ __('Telebirr') }}</option>
                                            </select>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="block text-sm font-medium text-stone-700">{{ __('Reference number') }}</label>
                                            <input name="reference" type="text" class="block min-h-11 w-full rounded-xl border-stone-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600" placeholder="TXN-98765">
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="block text-sm font-medium text-stone-700">{{ __('Payment date') }} <span class="text-red-600">*</span></label>
                                            <input name="paid_date" type="date" value="2026-12-20" required class="block min-h-11 w-full rounded-xl border-stone-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                                        </div>
                                        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                                            <button type="button" @click="open = false" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700">{{ __('Cancel') }}</button>
                                            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-600">{{ __('Confirm') }}</button>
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
