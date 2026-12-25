<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Reports" subtitle="View and export sample reports.">
            <form method="POST" action="{{ route('demo.reports.export') }}" class="w-full sm:w-auto">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">
                <input type="hidden" name="period" value="{{ $period }}">
                <input type="hidden" name="group" value="{{ $group }}">
                <input type="hidden" name="from" value="{{ $from }}">
                <input type="hidden" name="to" value="{{ $to }}">
                <input type="hidden" name="format" value="PDF">
                <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center rounded-xl border border-[#D7E1DB] bg-white px-4 py-2.5 text-sm font-semibold text-[#334155] hover:bg-stone-50 sm:w-auto">{{ __('Export PDF') }}</button>
            </form>
            <form method="POST" action="{{ route('demo.reports.export') }}" class="w-full sm:w-auto">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">
                <input type="hidden" name="period" value="{{ $period }}">
                <input type="hidden" name="group" value="{{ $group }}">
                <input type="hidden" name="from" value="{{ $from }}">
                <input type="hidden" name="to" value="{{ $to }}">
                <input type="hidden" name="format" value="Excel">
                <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-[#064E3B] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#059669] sm:w-auto">{{ __('Export Excel') }}</button>
            </form>
        </x-ui.page-header>
    </x-slot>

    <div class="space-y-6">
        <x-ui.card title="Filter" subtitle="Choose a report type and filter.">
            <form method="GET" action="{{ route('demo.reports.index') }}" class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <div class="space-y-1.5">
                    <label for="report-type" class="block text-sm font-medium text-[#334155]">{{ __('Report type') }}</label>
                    <select id="report-type" name="type" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                        @foreach (['collection' => 'Collection report', 'unpaid' => 'Unpaid / late report', 'penalty' => 'Penalty report', 'payout' => 'Payout report', 'statement' => 'Member statement', 'summary' => 'Group summary', 'fund' => 'Idir fund report', 'audit' => 'Audit log report'] as $key => $label)
                            <option value="{{ $key }}" @selected($type === $key)>{{ __($label) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label for="report-period" class="block text-sm font-medium text-[#334155]">{{ __('Period') }}</label>
                    <select id="report-period" name="period" onchange="this.form.submit()" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                        @foreach (['weekly' => 'Weekly', 'monthly' => 'Monthly', 'quarterly' => 'Quarterly', 'yearly' => 'Yearly', 'custom' => 'Custom range'] as $key => $label)
                            <option value="{{ $key }}" @selected($period === $key)>{{ __($label) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label for="report-group" class="block text-sm font-medium text-[#334155]">{{ __('Group') }}</label>
                    <select id="report-group" name="group" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                        <option value="all" @selected($group === 'all')>{{ __('All groups') }}</option>
                        @foreach ($groups as $g)
                            <option value="{{ $g['name'] }}" @selected($group === $g['name'])>{{ $g['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-[#334155]">{{ __('Transaction type') }}</label>
                    <div class="inline-flex min-h-11 w-full items-center rounded-xl border border-[#E6EBE7] bg-[#F7F9F7] px-4 text-sm text-[#64748B]">{{ __('Driven by report type') }}</div>
                </div>
                @if ($period === 'custom')
                    <div class="space-y-1.5">
                        <label for="report-from" class="block text-sm font-medium text-[#334155]">{{ __('From') }}</label>
                        <input id="report-from" type="date" name="from" value="{{ $from }}" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                    </div>
                    <div class="space-y-1.5">
                        <label for="report-to" class="block text-sm font-medium text-[#334155]">{{ __('To') }}</label>
                        <input id="report-to" type="date" name="to" value="{{ $to }}" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                    </div>
                @endif
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end lg:col-span-4 lg:justify-end">
                    <a href="{{ route('demo.reports.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-[#D7E1DB] bg-white px-4 py-2.5 text-sm font-semibold text-[#334155] hover:bg-[#F7F9F7]">{{ __('Clear filter') }}</a>
                    <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#059669] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#064E3B]">{{ __('Apply filter') }}</button>
                </div>
            </form>
        </x-ui.card>

        <x-ui.card :title="__('Report result')" :subtitle="__('Showing').' '.count($rows).' '.__('demo records').' · '.$from.' → '.$to">
            @if (count($rows) === 0)
                <x-ui.empty-state :title="__('No matching records')" :description="__('Try a different report type, period, date range, or group.')" />
            @elseif ($type === 'collection')
                <x-ui.table :headers="['Date', 'Group', 'Member', 'Amount', 'Method', 'Status']">
                    @foreach ($rows as $row)
                        <tr>
                            <td class="px-4 py-3"><x-ui.ethiopian-date :date="$row['date']" /></td>
                            <td class="px-4 py-3 text-[#334155]">{{ $row['group'] }}</td>
                            <td class="px-4 py-3 font-medium text-[#17211D]">{{ $row['member'] }}</td>
                            <td class="px-4 py-3"><x-ui.money :amount="$row['amount']" /></td>
                            <td class="px-4 py-3 text-[#334155]">{{ __($row['method']) }}</td>
                            <td class="px-4 py-3"><x-ui.badge :status="$row['status']" /></td>
                        </tr>
                    @endforeach
                </x-ui.table>
            @elseif ($type === 'unpaid')
                <x-ui.table :headers="['Member', 'Group', 'Due date', 'Amount', 'Days late', 'Status']">
                    @foreach ($rows as $row)
                        <tr>
                            <td class="px-4 py-3 font-medium text-[#17211D]">{{ $row['member'] }}</td>
                            <td class="px-4 py-3 text-[#334155]">{{ $row['group'] }}</td>
                            <td class="px-4 py-3"><x-ui.ethiopian-date :date="$row['due_date']" /></td>
                            <td class="px-4 py-3"><x-ui.money :amount="$row['amount']" /></td>
                            <td class="px-4 py-3 text-[#334155]">{{ $row['days_late'] }}</td>
                            <td class="px-4 py-3"><x-ui.badge :status="$row['status']" /></td>
                        </tr>
                    @endforeach
                </x-ui.table>
            @elseif ($type === 'penalty')
                <x-ui.table :headers="['Member', 'Group', 'Reason', 'Amount', 'Status']">
                    @foreach ($rows as $row)
                        <tr>
                            <td class="px-4 py-3 font-medium text-[#17211D]">{{ $row['member'] }}</td>
                            <td class="px-4 py-3 text-[#334155]">{{ $row['group'] }}</td>
                            <td class="px-4 py-3 text-[#334155]">{{ __($row['reason']) }}</td>
                            <td class="px-4 py-3"><x-ui.money :amount="$row['amount']" /></td>
                            <td class="px-4 py-3"><x-ui.badge :status="$row['status']" /></td>
                        </tr>
                    @endforeach
                </x-ui.table>
            @elseif ($type === 'payout')
                <x-ui.table :headers="['Date', 'Group', 'Winner', 'Amount', 'Status']">
                    @foreach ($rows as $row)
                        <tr>
                            <td class="px-4 py-3"><x-ui.ethiopian-date :date="$row['date']" /></td>
                            <td class="px-4 py-3 text-[#334155]">{{ $row['group'] }}</td>
                            <td class="px-4 py-3 font-medium text-[#17211D]">{{ $row['winner'] }}</td>
                            <td class="px-4 py-3"><x-ui.money :amount="$row['amount']" /></td>
                            <td class="px-4 py-3"><x-ui.badge :status="$row['status']" /></td>
                        </tr>
                    @endforeach
                </x-ui.table>
            @elseif ($type === 'statement')
                <x-ui.table :headers="['Date', 'Description', 'Money in', 'Money out', 'Balance']">
                    @foreach ($rows as $row)
                        <tr>
                            <td class="px-4 py-3"><x-ui.ethiopian-date :date="$row['date']" /></td>
                            <td class="px-4 py-3 text-[#334155]">{{ __($row['description']) }}</td>
                            <td class="px-4 py-3 text-[#334155]">{{ $row['in'] }}</td>
                            <td class="px-4 py-3 text-[#334155]">{{ $row['out'] }}</td>
                            <td class="px-4 py-3 font-medium text-[#17211D]">{{ $row['balance'] }}</td>
                        </tr>
                    @endforeach
                </x-ui.table>
            @elseif ($type === 'summary')
                <x-ui.table :headers="['Group', 'Members', 'Collected', 'Unpaid', 'Status']">
                    @foreach ($rows as $row)
                        <tr>
                            <td class="px-4 py-3 font-medium text-[#17211D]">{{ $row['group'] }}</td>
                            <td class="px-4 py-3 text-[#334155]">{{ $row['members'] }}</td>
                            <td class="px-4 py-3"><x-ui.money :amount="$row['collected']" /></td>
                            <td class="px-4 py-3"><x-ui.money :amount="$row['unpaid']" /></td>
                            <td class="px-4 py-3"><x-ui.badge :status="$row['status']" /></td>
                        </tr>
                    @endforeach
                </x-ui.table>
            @elseif ($type === 'fund')
                <x-ui.table :headers="['Date', 'Type', 'Description', 'Amount', 'Balance']">
                    @foreach ($rows as $row)
                        <tr>
                            <td class="px-4 py-3"><x-ui.ethiopian-date :date="$row['date']" /></td>
                            <td class="px-4 py-3 text-[#334155]">{{ __($row['type']) }}</td>
                            <td class="px-4 py-3 text-[#334155]">{{ __($row['description']) }}</td>
                            <td class="px-4 py-3 font-medium {{ str_starts_with($row['amount'], '-') ? 'text-red-700' : 'text-[#059669]' }}">{{ $row['amount'] }}</td>
                            <td class="px-4 py-3 text-[#17211D]">{{ $row['balance'] }}</td>
                        </tr>
                    @endforeach
                </x-ui.table>
            @elseif ($type === 'audit')
                <x-ui.table :headers="['Date', 'User', 'Action', 'Old value', 'New value']">
                    @foreach ($rows as $row)
                        <tr>
                            <td class="px-4 py-3 text-[#334155]">{{ $row['date'] }}</td>
                            <td class="px-4 py-3 font-medium text-[#17211D]">{{ $row['user'] }}</td>
                            <td class="px-4 py-3 text-[#334155]">{{ __($row['action']) }}</td>
                            <td class="px-4 py-3"><x-ui.badge :status="$row['old']" /></td>
                            <td class="px-4 py-3"><x-ui.badge :status="$row['new']" /></td>
                        </tr>
                    @endforeach
                </x-ui.table>
            @endif
        </x-ui.card>
    </div>
</x-app-layout>
