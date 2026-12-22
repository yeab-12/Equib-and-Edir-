<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Audit log" subtitle="See who changed what and when." />
    </x-slot>
    <div class="space-y-6" x-data="{user:'all', action:'all', matches(user, action){ return (this.user==='all' || this.user===user) && (this.action==='all' || action.toLowerCase().includes(this.action.toLowerCase())); }}">
        <x-ui.card title="Filter" subtitle="Filter audit records.">
            <div class="grid gap-4 md:grid-cols-2">
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-stone-700">{{ __('User') }}</label>
                    <select x-model="user" class="block min-h-11 w-full rounded-xl border-stone-300 px-4 py-3 text-sm">
                        <option value="all">{{ __('All users') }}</option>
                        @foreach (collect($logs)->pluck('user')->unique() as $user)
                            <option value="{{ $user }}">{{ $user }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-stone-700">{{ __('Action') }}</label>
                    <select x-model="action" class="block min-h-11 w-full rounded-xl border-stone-300 px-4 py-3 text-sm">
                        <option value="all">{{ __('All actions') }}</option>
                        <option value="payment">{{ __('Payment') }}</option>
                        <option value="claim">{{ __('Claim') }}</option>
                        <option value="draw">{{ __('Draw') }}</option>
                        <option value="member">{{ __('Member') }}</option>
                    </select>
                </div>
            </div>
        </x-ui.card>
        <x-ui.card title="Audit records" subtitle="Recent changes.">
            <x-ui.table :headers="['Date','User','Action','Old value','New value']">
                @foreach ($logs as $log)
                    <tr x-show="matches(@js($log['user']), @js($log['action']))">
                        <td class="px-4 py-3 text-stone-600">{{ $log['date'] }}</td>
                        <td class="px-4 py-3 font-medium text-stone-900">{{ $log['user'] }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ __($log['action']) }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ $log['old'] }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ $log['new'] }}</td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-ui.card>
    </div>
</x-app-layout>