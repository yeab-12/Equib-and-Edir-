<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Idir Claims" subtitle="Review and manage Idir benefit claims.">
            <x-ui.button :href="route('demo.claims.create')" variant="primary">{{ __('New claim') }}</x-ui.button>
        </x-ui.page-header>
    </x-slot>
    <div class="space-y-6">
        <x-ui.card title="Claims list" subtitle="All submitted claims.">
            <x-ui.table :headers="['Member','Group','Type','Amount','Date','Status','Action']">
                @foreach ($claims as $claim)
                    <tr>
                        <td class="px-4 py-3 font-medium text-stone-900">{{ $claim['member'] }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ $claim['group'] }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ __($claim['type']) }}</td>
                        <td class="px-4 py-3"><x-ui.money :amount="$claim['amount']" /></td>
                        <td class="px-4 py-3"><x-ui.ethiopian-date :date="$claim['date']" /></td>
                        <td class="px-4 py-3"><x-ui.badge :status="$claim['status']" /></td>
                        <td class="px-4 py-3"><a href="{{ route('demo.claims.show', $claim['id']) }}" class="text-sm font-semibold text-emerald-700">{{ __('View') }}</a></td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-ui.card>

        <x-ui.card title="Benefit rules" subtitle="How much each claim type can receive.">
            <x-ui.table :headers="['Claim type','Benefit amount','Waiting time','Notes']">
                <tr><td class="px-4 py-3 font-medium text-stone-900">{{ __('Funeral') }}</td><td class="px-4 py-3">10,000.00 ETB</td><td class="px-4 py-3 text-stone-600">{{ __('3 months') }}</td><td class="px-4 py-3 text-stone-600">{{ __('For close family member') }}</td></tr>
                <tr><td class="px-4 py-3 font-medium text-stone-900">{{ __('Medical') }}</td><td class="px-4 py-3">5,000.00 ETB</td><td class="px-4 py-3 text-stone-600">{{ __('1 month') }}</td><td class="px-4 py-3 text-stone-600">{{ __('Medical receipt required') }}</td></tr>
                <tr><td class="px-4 py-3 font-medium text-stone-900">{{ __('Wedding') }}</td><td class="px-4 py-3">3,000.00 ETB</td><td class="px-4 py-3 text-stone-600">{{ __('6 months') }}</td><td class="px-4 py-3 text-stone-600">{{ __('One time benefit') }}</td></tr>
            </x-ui.table>
        </x-ui.card>
    </div>
</x-app-layout>