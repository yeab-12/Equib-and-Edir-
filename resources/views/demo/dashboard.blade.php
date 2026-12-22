<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Dashboard" subtitle="Overview of your Equb and Idir groups.">
            <x-ui.button :href="route('demo.members.create')" variant="secondary">{{ __('Add member') }}</x-ui.button>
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
                    <div class="flex h-72 items-center justify-center rounded-xl border border-dashed border-stone-200 bg-stone-50 text-sm text-stone-500">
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
                    <div class="flex h-72 items-center justify-center rounded-xl border border-dashed border-stone-200 bg-stone-50 text-sm text-stone-500">
                        {{ __('No chart data yet.') }}
                    </div>
                @endif
            </x-ui.card>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <x-ui.card title="Late members" subtitle="Members who need follow up.">
                <x-ui.table :headers="['Member', 'Group', 'Amount', 'Due date', 'Days late']">
                    @foreach ($lateMembers as $row)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-medium text-stone-900">{{ $row['name'] }}</div>
                                <div class="text-xs text-stone-500">{{ $row['phone'] }}</div>
                            </td>
                            <td class="px-4 py-3 text-stone-600">{{ $row['group'] }}</td>
                            <td class="px-4 py-3"><x-ui.money :amount="$row['amount']" /></td>
                            <td class="px-4 py-3"><x-ui.ethiopian-date :date="$row['due_date']" /></td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-800">{{ $row['days_late'] }} {{ __('days') }}</span>
                            </td>
                        </tr>
                    @endforeach
                </x-ui.table>
            </x-ui.card>

            <x-ui.card title="Upcoming draws" subtitle="Next Equb draw dates.">
                <div class="space-y-3">
                    @foreach ($upcomingDraws as $draw)
                        <div class="rounded-xl border border-stone-200 bg-stone-50 p-4">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <div class="font-semibold text-stone-900">{{ $draw['group'] }}</div>
                                    <div class="text-sm text-stone-500">{{ __($draw['round']) }}</div>
                                </div>
                                <x-ui.badge status="SCHEDULED" />
                            </div>
                            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                <div>
                                    <div class="text-xs uppercase tracking-wide text-stone-500">{{ __('Date') }}</div>
                                    <x-ui.ethiopian-date :date="$draw['date']" />
                                </div>
                                <div>
                                    <div class="text-xs uppercase tracking-wide text-stone-500">{{ __('Prize amount') }}</div>
                                    <div class="mt-1"><x-ui.money :amount="$draw['amount']" /></div>
                                </div>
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
                            backgroundColor: '#047857',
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
