<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="__('My contributions')" :subtitle="__('Your payment history (demo data).')" />
    </x-slot>

    <div class="space-y-6">
        <x-ui.card>
            <x-ui.table>
                <x-slot:head>
                    <tr>
                        <th class="px-4 py-3">{{ __('Date') }}</th>
                        <th class="px-4 py-3">{{ __('Type') }}</th>
                        <th class="px-4 py-3">{{ __('Amount') }}</th>
                        <th class="px-4 py-3">{{ __('Status') }}</th>
                        <th class="px-4 py-3">{{ __('Note') }}</th>
                    </tr>
                </x-slot:head>
                @foreach($rows as $row)
                    <tr>
                        <td class="px-4 py-3 text-[#334155]"><x-ui.ethiopian-date :date="$row['date']" /></td>
                        <td class="px-4 py-3 font-medium text-[#17211D]">{{ __($row['type']) }}</td>
                        <td class="px-4 py-3 font-medium text-[#17211D]">{{ $row['amount'] }}</td>
                        <td class="px-4 py-3"><x-ui.badge :status="$row['status']" /></td>
                        <td class="px-4 py-3 text-[#334155]">{{ __($row['note']) }}</td>
                    </tr>
                @endforeach
            </x-ui.table>
            <div class="mt-4 grid grid-cols-1 gap-3 md:hidden">
                @foreach($rows as $row)
                    <div class="rounded-xl border border-[#E6EBE7] bg-white p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-[#17211D]">{{ __($row['type']) }} · {{ $row['amount'] }}</p>
                                <p class="mt-1 text-xs text-[#64748B]"><x-ui.ethiopian-date :date="$row['date']" /></p>
                            </div>
                            <x-ui.badge :status="$row['status']" />
                        </div>
                        <p class="mt-2 text-sm text-[#334155]">{{ __($row['note']) }}</p>
                    </div>
                @endforeach
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
