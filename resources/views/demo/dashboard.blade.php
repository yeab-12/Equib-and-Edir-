<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Dashboard" subtitle="Overview of your Equb and Idir activities.">
            <form method="GET" action="{{ route('demo.dashboard') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div>
                    <label for="dashboard-group" class="block text-xs font-medium text-[#64748B]">{{ __('Group') }}</label>
                    <select id="dashboard-group" name="group" onchange="this.form.submit()" class="mt-1 min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-3 py-2 text-sm text-[#334155] shadow-sm focus:border-[#059669] focus:ring-[#059669] sm:w-48">
                        <option value="all" @selected(($selectedGroup ?? 'all') === 'all')>{{ __('All groups') }}</option>
                        @foreach (($groups ?? []) as $id => $name)
                            <option value="{{ $id }}" @selected(($selectedGroup ?? 'all') === $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="dashboard-period" class="block text-xs font-medium text-[#64748B]">{{ __('Period') }}</label>
                    <select id="dashboard-period" name="period" onchange="this.form.submit()" class="mt-1 min-h-11 w-full rounded-xl border-[#D7E1DB] bg-white px-3 py-2 text-sm text-[#334155] shadow-sm focus:border-[#059669] focus:ring-[#059669] sm:w-40">
                        @foreach (['1m' => 'This month', '3m' => 'Last 3 months', '6m' => 'Last 6 months', '12m' => 'Last 12 months'] as $key => $label)
                            <option value="{{ $key }}" @selected(($period ?? '6m') === $key)>{{ __($label) }}</option>
                        @endforeach
                    </select>
                </div>
                <x-ui.button :href="route('demo.members.create')" variant="secondary">{{ __('Add member') }}</x-ui.button>
            </form>
        </x-ui.page-header>
    </x-slot>

    <div class="space-y-6">
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($stats as $stat)
                <x-ui.stat-card :label="$stat['label']" :value="$stat['value']" :hint="$stat['hint']" :tone="$stat['tone']" />
            @endforeach
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <x-ui.card title="Collection per month" subtitle="Total money collected each month.">
                @if (count($collectionChart['values']) > 0)
                    <div class="relative h-72 w-full">
                        <canvas id="collectionChart" aria-label="{{ __('Collection per month') }}" role="img"></canvas>
                    </div>
                @else
                    <div class="flex h-72 items-center justify-center rounded-xl border border-dashed border-[#E6EBE7] bg-[#F7F9F7] text-sm text-[#64748B]">
                        {{ __('No chart data yet.') }}
                    </div>
                @endif
            </x-ui.card>

            <x-ui.card title="Paid vs unpaid" subtitle="Current round payment status.">
                @if (count($paidVsUnpaidChart['values']) > 0)
                    <div class="relative mx-auto h-72 w-full max-w-sm">
                        <canvas id="statusChart" aria-label="{{ __('Paid vs unpaid') }}" role="img"></canvas>
                    </div>
                @else
                    <div class="flex h-72 items-center justify-center rounded-xl border border-dashed border-[#E6EBE7] bg-[#F7F9F7] text-sm text-[#64748B]">
                        {{ __('No chart data yet.') }}
                    </div>
                @endif
            </x-ui.card>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <x-ui.card title="Collection by group" subtitle="Compare Equb and Idir collections.">
                <div class="relative h-72 w-full">
                    <canvas id="groupComparisonChart" aria-label="{{ __('Collection by group') }}" role="img"></canvas>
                </div>
            </x-ui.card>

            <x-ui.card title="Idir fund overview" subtitle="Mercy Idir income, expenses, benefits, and balance.">
                <div class="relative h-72 w-full">
                    <canvas id="financialOverviewChart" aria-label="{{ __('Financial overview') }}" role="img"></canvas>
                </div>
            </x-ui.card>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <x-ui.card title="Late members" subtitle="Members who still need to pay.">
                @if (count($lateMembers) > 0)
                    <x-ui.table :headers="['Member', 'Group', 'Amount due', 'Days late', 'Action']">
                        @foreach ($lateMembers as $member)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-[#17211D]">{{ $member['name'] }}</div>
                                    <div class="text-xs text-[#64748B]">{{ $member['phone'] }}</div>
                                </td>
                                <td class="px-4 py-3 text-[#334155]">{{ $member['group'] }}</td>
                                <td class="px-4 py-3 font-medium text-[#17211D]"><x-ui.money :amount="$member['amount']" /></td>
                                <td class="px-4 py-3"><span class="inline-flex rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700">{{ $member['days_late'] }} {{ __('days') }}</span></td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('demo.contributions.index') }}" class="inline-flex min-h-11 items-center text-sm font-semibold text-[#059669] hover:text-[#064E3B]">{{ __('Record payment') }}</a>
                                </td>
                            </tr>
                        @endforeach
                    </x-ui.table>
                @else
                    <div class="rounded-xl border border-dashed border-[#D7E1DB] bg-[#F7F9F7] px-4 py-8 text-center text-sm text-[#64748B]">{{ __('No late members for this filter.') }}</div>
                @endif
            </x-ui.card>

            <x-ui.card title="Upcoming draws" subtitle="Next Equb draw dates.">
                <div class="space-y-3">
                    @forelse ($upcomingDraws as $draw)
                        <div class="rounded-xl border border-[#E6EBE7] bg-[#F7F9F7] p-4">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <div class="font-semibold text-[#17211D]">{{ $draw['group'] }}</div>
                                    <div class="text-sm text-[#64748B]">{{ __($draw['round']) }}</div>
                                </div>
                                <x-ui.badge status="SCHEDULED" />
                            </div>
                            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                <div>
                                    <div class="text-xs uppercase tracking-wide text-[#64748B]">{{ __('Date') }}</div>
                                    <x-ui.ethiopian-date :date="$draw['date']" />
                                </div>
                                <div>
                                    <div class="text-xs uppercase tracking-wide text-[#64748B]">{{ __('Prize amount') }}</div>
                                    <div class="mt-1"><x-ui.money :amount="$draw['amount']" /></div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <a href="{{ route('demo.draws.index') }}" class="inline-flex min-h-11 items-center text-sm font-semibold text-[#059669] hover:text-[#064E3B]">{{ __('View details') }}</a>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-xl border border-dashed border-[#D7E1DB] bg-[#F7F9F7] px-4 py-8 text-center text-sm text-[#64748B]">{{ __('No upcoming draws for this filter.') }}</div>
                    @endforelse
                </div>
            </x-ui.card>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <x-ui.card title="Recent transactions" subtitle="Latest money activity in the demo.">
                <x-ui.table :headers="['Reference', 'Member', 'Type', 'Amount', 'Status']">
                    @foreach (($recentTransactions ?? []) as $tx)
                        <tr>
                            <td class="px-4 py-3 font-medium text-[#17211D]">{{ $tx['ref'] }}</td>
                            <td class="px-4 py-3">
                                <div class="text-[#17211D]">{{ $tx['member'] }}</div>
                                <div class="text-xs text-[#64748B]">{{ $tx['group'] }}</div>
                            </td>
                            <td class="px-4 py-3 text-[#334155]">{{ __($tx['type']) }}</td>
                            <td class="px-4 py-3 font-medium text-[#17211D]"><x-ui.money :amount="$tx['amount']" /></td>
                            <td class="px-4 py-3"><x-ui.badge :status="$tx['status']" /></td>
                        </tr>
                    @endforeach
                </x-ui.table>
            </x-ui.card>

            <x-ui.card title="Recent activities" subtitle="What changed recently in the system.">
                <div class="space-y-4">
                    @foreach (($recentActivities ?? []) as $activity)
                        <div class="flex gap-3">
                            <div class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full {{ ($activity['tone'] ?? '') === 'emerald' ? 'bg-emerald-500' : (($activity['tone'] ?? '') === 'amber' ? 'bg-[#F5B91B]' : (($activity['tone'] ?? '') === 'red' ? 'bg-red-500' : 'bg-stone-400')) }}"></div>
                            <div class="min-w-0">
                                <div class="text-sm font-medium text-[#17211D]">{{ __($activity['title']) }}</div>
                                <div class="text-sm text-[#64748B]">{{ __($activity['detail']) }}</div>
                                <div class="mt-1 text-xs text-[#64748B]">{{ $activity['date'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-ui.card>
        </div>
    </div>

    <script>
        function renderDemoCharts() {
            if (typeof window.Chart === 'undefined') {
                return;
            }

            const collection = document.getElementById('collectionChart');
            const collectionData = @json($collectionChart['values']);
            if (collection && collectionData.length > 0) {
                new window.Chart(collection, {
                    type: 'bar',
                    data: {
                        labels: @json($collectionChart['labels']),
                        datasets: [{
                            label: @json(__('Collected (ETB)')),
                            data: collectionData,
                            backgroundColor: '#059669',
                            borderRadius: 8,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true } }
                    }
                });
            }

            const status = document.getElementById('statusChart');
            const statusData = @json($paidVsUnpaidChart['values']);
            if (status && statusData.length > 0) {
                new window.Chart(status, {
                    type: 'doughnut',
                    data: {
                        labels: @json(array_map(fn ($label) => __($label), $paidVsUnpaidChart['labels'])),
                        datasets: [{
                            data: statusData,
                            backgroundColor: ['#059669', '#f59e0b', '#fb923c', '#ef4444'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom' } }
                    }
                });
            }

            const groupCtx = document.getElementById('groupComparisonChart');
            if (groupCtx) {
                new window.Chart(groupCtx, {
                    type: 'bar',
                    data: {
                        labels: @json($groupComparisonChart['labels'] ?? []),
                        datasets: [{
                            label: @json(__('Collected (ETB)')),
                            data: @json($groupComparisonChart['values'] ?? []),
                            backgroundColor: @json($groupChartColors),
                            borderRadius: 8,
                            borderSkipped: false
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
                });
            }

            const overviewCtx = document.getElementById('financialOverviewChart');
            if (overviewCtx) {
                new window.Chart(overviewCtx, {
                    type: 'bar',
                    data: {
                        labels: @json(array_map(fn ($l) => __($l), $financialOverviewChart['labels'] ?? [])),
                        datasets: [{
                            label: @json(__('Amount (ETB)')),
                            data: @json($financialOverviewChart['values'] ?? []),
                            backgroundColor: ['#059669', '#D9A112', '#064E3B', '#10B981'],
                            borderRadius: 8,
                            borderSkipped: false
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
                });
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', renderDemoCharts);
        } else {
            renderDemoCharts();
        }
        window.addEventListener('load', function () {
            if (typeof window.Chart !== 'undefined' && !window.__demoChartsRendered) {
                window.__demoChartsRendered = true;
            }
        });
    </script>
</x-app-layout>
