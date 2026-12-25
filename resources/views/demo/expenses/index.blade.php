<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Expenses & Fund" subtitle="Track Idir fund balance and expenses." />
    </x-slot>
    <div class="space-y-6">
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <x-ui.stat-card label="Fees collected" :value="$fund['fees']" hint="Member fees" tone="emerald" />
            <x-ui.stat-card label="Donations" :value="$fund['donations']" hint="Extra support" tone="amber" />
            <x-ui.stat-card label="Benefits paid" :value="$fund['benefits']" hint="Claims paid" tone="red" />
            <x-ui.stat-card label="Expenses" :value="$fund['expenses']" hint="Other costs" tone="stone" />
            <x-ui.stat-card label="Fund balance" :value="$fund['balance']" hint="Current balance" tone="emerald" />
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <x-ui.card title="Fund summary" subtitle="Fees + donations - benefits - expenses.">
                @if (count($chart['values']) > 0)
                    <div class="relative h-72 w-full"><canvas id="fundChart"></canvas></div>
                @else
                    <div class="flex h-72 items-center justify-center rounded-xl border border-dashed border-[#E6EBE7] bg-[#F7F9F7] text-sm text-[#64748B]">{{ __('No chart data yet.') }}</div>
                @endif
            </x-ui.card>

            <x-ui.card title="Add expense" subtitle="Record a new expense (demo only).">
                <form method="POST" action="{{ route('demo.expenses.store') }}" enctype="multipart/form-data" x-data="{photoName:'',photoUrl:''}" class="space-y-4">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-ui.input label="Category" name="category" placeholder="Office supplies" required />
                        <x-ui.input label="Amount (ETB)" name="amount" type="number" min="1" step="0.01" placeholder="450" required />
                        <x-ui.input label="Date" name="date" type="date" value="2026-12-20" required />
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-[#334155]">{{ __('Approval status') }}</label>
                            <select name="status" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] px-4 py-3 text-sm"><option value="pending">{{ __('Pending') }}</option><option value="approved">{{ __('Approved') }}</option></select>
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-[#334155]">{{ __('Description') }}</label>
                        <textarea name="description" rows="2" class="block w-full rounded-xl border-[#D7E1DB] px-4 py-3 text-sm"></textarea>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-[#334155]">{{ __('Receipt photo') }}</label>
                        <input type="file" name="receipt_photo" accept="image/*" @change="const f=$event.target.files[0]; photoName=f?f.name:''; photoUrl=f?URL.createObjectURL(f):'';" class="block w-full text-sm text-[#334155] file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-700 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-white">
                        <p class="text-xs text-[#64748B]" x-text="photoName || @js(__('No photo selected.'))"></p>
                        <div x-show="photoUrl" style="display:none;" class="mt-2"><img :src="photoUrl" alt="{{ __('Receipt photo preview') }}" class="max-h-40 rounded-lg border border-[#E6EBE7] object-contain"></div>
                    </div>
                    <div class="flex justify-end"><x-ui.button type="submit" variant="primary">{{ __('Save expense') }}</x-ui.button></div>
                </form>
            </x-ui.card>
        </div>

        <x-ui.card title="Expenses list" subtitle="Recent expenses.">
            <x-ui.table :headers="['Group','Category','Amount','Date','Status','Recorded by']">
                @foreach ($expenses as $expense)
                    <tr>
                        <td class="px-4 py-3 text-[#334155]">{{ $expense['group'] }}</td>
                        <td class="px-4 py-3 font-medium text-[#17211D]">{{ __($expense['category']) }}</td>
                        <td class="px-4 py-3"><x-ui.money :amount="$expense['amount']" /></td>
                        <td class="px-4 py-3"><x-ui.ethiopian-date :date="$expense['date']" /></td>
                        <td class="px-4 py-3"><x-ui.badge :status="$expense['status']" /></td>
                        <td class="px-4 py-3 text-[#334155]">{{ $expense['by'] }}</td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-ui.card>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.Chart === 'undefined') return;
            const el = document.getElementById('fundChart');
            if (!el) return;
            new window.Chart(el, { type: 'bar', data: { labels: @json(array_map(fn($l)=>__($l), $chart['labels'])), datasets: [{ label: @json(__('Amount (ETB)')), data: @json($chart['values']), backgroundColor: ['#059669','#f59e0b','#ef4444','#78716c'], borderRadius: 8 }] }, options: { responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}} } });
        });
    </script>
</x-app-layout>