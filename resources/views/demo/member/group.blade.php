<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="__('My group')" :subtitle="__('Group details (read only).')" />
    </x-slot>

<div class="space-y-6">
    <x-ui.page-header :title="__('My group')" :subtitle="__('Group details (read only).')" />

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <x-ui.card :title="__('Group details')" class="lg:col-span-1">
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between gap-3"><dt class="text-slate-500">{{ __('Name') }}</dt><dd class="font-medium text-slate-900">{{ $group['name'] }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-slate-500">{{ __('Type') }}</dt><dd class="font-medium text-slate-900">{{ __($group['type']) }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-slate-500">{{ __('Amount') }}</dt><dd class="font-medium text-slate-900">{{ $group['amount'] }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-slate-500">{{ __('Frequency') }}</dt><dd class="font-medium text-slate-900">{{ __($group['frequency']) }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-slate-500">{{ __('Members') }}</dt><dd class="font-medium text-slate-900">{{ $group['members'] }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-slate-500">{{ __('Status') }}</dt><dd><x-ui.badge :status="$group['status']" /></dd></div>
            </dl>
        </x-ui.card>

        <x-ui.card :title="__('Members')" :subtitle="__('People in your group.')" class="lg:col-span-2">
            <x-ui.table>
                <x-slot:head>
                    <tr>
                        <th class="px-4 py-3">{{ __('Name') }}</th>
                        <th class="px-4 py-3">{{ __('Role') }}</th>
                        <th class="px-4 py-3">{{ __('Status') }}</th>
                    </tr>
                </x-slot:head>
                @foreach($members as $m)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $m['name'] }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ __($m['role'] ?? 'Member') }}</td>
                        <td class="px-4 py-3"><x-ui.badge :status="$m['status']" /></td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-ui.card>
    </div>

    <x-ui.card :title="__('Rounds')" :subtitle="__('Round schedule (read only).')">
        <x-ui.table>
            <x-slot:head>
                <tr>
                    <th class="px-4 py-3">{{ __('Round') }}</th>
                    <th class="px-4 py-3">{{ __('Due date') }}</th>
                    <th class="px-4 py-3">{{ __('Winner') }}</th>
                    <th class="px-4 py-3">{{ __('Status') }}</th>
                </tr>
            </x-slot:head>
            @foreach($rounds as $r)
                <tr>
                    <td class="px-4 py-3 font-medium text-slate-900">{{ $r['round'] }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ date('M j, Y', strtotime($r['date'])) }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $r['winner'] ?? '—' }}</td>
                    <td class="px-4 py-3"><x-ui.badge :status="$r['status']" /></td>
                </tr>
            @endforeach
        </x-ui.table>
    </x-ui.card>
</div>
</x-app-layout>
