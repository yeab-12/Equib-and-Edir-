<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Import members" subtitle="Upload an Excel or CSV file." />
    </x-slot>

    <div class="space-y-6">
        <x-ui.card title="Upload file" subtitle="Use CSV or Excel. This is a demo import screen.">
            <form method="POST" action="{{ route('demo.members.import.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label for="file" class="block text-sm font-medium text-stone-700">{{ __('Excel/CSV file') }}</label>
                    <input id="file" name="file" type="file" accept=".csv,.xlsx,.xls" class="block w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm text-stone-700 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-700 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white">
                    <p class="text-xs text-stone-500">{{ __('Example columns: name, phone, group, slots, guarantor_name, guarantor_phone') }}</p>
                </div>
                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <x-ui.button href="{{ route('demo.members.index') }}" variant="outline">{{ __('Cancel') }}</x-ui.button>
                    <x-ui.button type="submit" variant="primary">{{ __('Upload and check') }}</x-ui.button>
                </div>
            </form>
        </x-ui.card>

        <x-ui.card title="Example error report" subtitle="These rows would need fixing before import.">
            <x-ui.table :headers="['Row', 'Name', 'Phone', 'Error']">
                @foreach ($importErrors as $error)
                    <tr>
                        <td class="px-4 py-3 font-medium text-stone-900">{{ $error['row'] }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ $error['name'] ?: __('(missing)') }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ $error['phone'] }}</td>
                        <td class="px-4 py-3 text-red-700">{{ __($error['error']) }}</td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-ui.card>
    </div>
</x-app-layout>
