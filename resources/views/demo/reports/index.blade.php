<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Reports" subtitle="View and export sample reports.">
            <form method="POST" action="{{ route('demo.reports.export') }}" class="w-full sm:w-auto">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">
                <input type="hidden" name="format" value="PDF">
                <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 hover:bg-stone-50 sm:w-auto">{{ __('Export PDF') }}</button>
            </form>
            <form method="POST" action="{{ route('demo.reports.export') }}" class="w-full sm:w-auto">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">
                <input type="hidden" name="format" value="Excel">
                <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-600 sm:w-auto">{{ __('Export Excel') }}</button>
            </form>
        </x-ui.page-header>
    </x-slot>

    <div class="space-y-6">
        <x-ui.card title="Filter" subtitle="Choose a report type and filter.">
            <form method="GET" action="{{ route('demo.reports.index') }}" class="grid gap-4 md:grid-cols-4">
                <div class="space-y-1.5 md:col-span-2">
                    <label for="report-type" class="block text-sm font-medium text-stone-700">{{ __('Report type') }}</label>
                    <select id="report-type" name="type" class="block min-h-11 w-full rounded-xl border-stone-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                        @foreach (['collection' => 'Collection report', 'unpaid' => 'Unpaid / late report', 'penalty' => 'Penalty report', 'payout' => 'Payout report', 'statement' => 'Member statement', 'summary' => 'Group summary', 'fund' => 'Idir fund report', 'audit' => 'Audit log report'] as $key => $label)
                            <option value="{{ $key }}" @selected($type === $key)>{{ __($label) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-stone-700">{{ __('From') }}</label>
                    <input type="date" name="from" value="2026-12-01" class="block min-h-11 w-full rounded-xl border-stone-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                </div>
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-stone-700">{{ __('To') }}</label>
                    <input type="date" name="to" value="2026-12-20" class="block min-h-11 w-full rounded-xl border-stone-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                </div>
                <div class="md:col-span-4 flex flex-col gap-3 sm:flex-row sm:justify-end">
                    <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-600">{{ __('Apply filter') }}</button>
                </div>
            </form>
        </x-ui.card>

        <x-ui.card :title="__('Report result')" :subtitle="__('Sample data for the selected report.')">
            @if ($type === 'collection')
                <x-ui.table :headers="['Date', 'Group', 'Member', 'Amount', 'Method', 'Status']">
                    @foreach ($rows as $row)
                        <tr>
                            <td class="px-4 py-3"><x-ui.ethiopian-date :date="$row['date']" /></td>
                            <td class="px-4 py-3 text-stone-600">{{ $row['group'] }}</td>
                            <td class="px-4 py-3 font-medium text-stone-900">{{ $row['member'] }}</td>
                            <td class="px-4 py-3"><x-ui.money :amount="$row['amount']" /></td>
                            <td class="px-4 py-3 text-stone-600">{{ __($row['method']) }}</td>
                            <td class="px-4 py-3"><x-ui.badge :status="$row['status']" /></td>
                        </tr>
                    @endforeach
                </x-ui.table>
            @elseif ($type === 'unpaid')
                <x-ui.table :headers="['Member', 'Group', 'Due date', 'Amount', 'Days late', 'Status']">
                    @foreach ($rows as $row)
                        <tr>
                            <td class="px-4 py-3 font-medium text-stone-900">{{ $row['member'] }}</td>
                            <td class="px-4 py-3 text-stone-600">{{ $row['group'] }}</td>
                            <td class="px-4 py-3"><x-ui.ethiopian-date :date="$row['due_date']" /></td>
                            <td class="px-4 py-3"><x-ui.money :amount="$row['amount']" /></td>
                            <td class="px-4 py-3 text-stone-600">{{ $row['days_late'] }}</td>
                            <td class="px-4 py-3"><x-ui.badge :status="$row['status']" /></td>
                        </tr>
                    @endforeach
                </x-ui.table>
            @elseif ($type === 'penalty')
                <x-ui.table :headers="['Member', 'Group', 'Reason', 'Amount', 'Status']">
                    @foreach ($rows as $row)
                        <tr>
                            <td class="px-4 py-3 font-medium text-stone-900">{{ $row['member'] }}</td>
                            <td class="px-4 py-3 text-stone-600">{{ $row['group'] }}</td>
                            <td class="px-4 py-3 text-stone-600">{{ __($row['reason']) }}</td>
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
                            <td class="px-4 py-3 text-stone-600">{{ $row['group'] }}</td>
                            <td class="px-4 py-3 font-medium text-stone-900">{{ $row['winner'] }}</td>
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
                            <td class="px-4 py-3 text-stone-600">{{ __($row['description']) }}</td>
                            <td class="px-4 py-3 text-stone-700">{{ $row['in'] }}</td>
                            <td class="px-4 py-3 text-stone-700">{{ $row['out'] }}</td>
                            <td class="px-4 py-3 font-medium text-stone-900">{{ $row['balance'] }}</td>
                        </tr>
                    @endforeach
                </x-ui.table>
            @elseif ($type === 'summary')
                <x-ui.table :headers="['Group', 'Members', 'Collected', 'Unpaid', 'Status']">
                    @foreach ($rows as $row)
                        <tr>
                            <td class="px-4 py-3 font-medium text-stone-900">{{ $row['group'] }}</td>
                            <td class="px-4 py-3 text-stone-600">{{ $row['members'] }}</td>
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
                            <td class="px-4 py-3 text-stone-600">{{ __($row['type']) }}</td>
                            <td class="px-4 py-3 text-stone-600">{{ __($row['description']) }}</td>
                            <td class="px-4 py-3 font-medium {{ str_starts_with($row['amount'], '-') ? 'text-red-700' : 'text-emerald-700' }}">{{ $row['amount'] }}</td>
                            <td class="px-4 py-3 text-stone-900">{{ $row['balance'] }}</td>
                        </tr>
                    @endforeach
                </x-ui.table>
            @elseif ($type === 'audit')
                <x-ui.table :headers="['Date', 'User', 'Action', 'Old value', 'New value']">
                    @foreach ($rows as $row)
                        <tr>
                            <td class="px-4 py-3 text-stone-600">{{ $row['date'] }}</td>
                            <td class="px-4 py-3 font-medium text-stone-900">{{ $row['user'] }}</td>
                            <td class="px-4 py-3 text-stone-600">{{ __($row['action']) }}</td>
                            <td class="px-4 py-3"><x-ui.badge :status="$row['old']" /></td>
                            <td class="px-4 py-3"><x-ui.badge :status="$row['new']" /></td>
                        </tr>
                    @endforeach
                </x-ui.table>
            @endif
        </x-ui.card>
    </div>
</x-app-layout>
