<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="$isEdit ? 'Edit group' : 'Create group'" subtitle="Use this form to set up an Equb or Idir group." />
    </x-slot>

    <x-ui.card>
        <form method="POST" action="{{ $isEdit ? route('demo.groups.update', $group['id']) : route('demo.groups.store') }}" x-data="{ type: @js(old('type', $group['type'] ?? 'Equb')) }" class="space-y-6">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="grid gap-4 md:grid-cols-2">
                <x-ui.input label="Group name" name="name" :value="$group['name'] ?? ''" placeholder="Addis Unity Equb" />
                <div class="space-y-1.5">
                    <label for="type" class="block text-sm font-medium text-[#334155]">{{ __('Group type') }}</label>
                    <select id="type" name="type" x-model="type" class="block w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]">
                        <option value="Equb">{{ __('Equb') }}</option>
                        <option value="Idir">{{ __('Idir') }}</option>
                    </select>
                </div>
                <x-ui.input label="Amount (ETB)" name="amount" type="number" min="1" step="0.01" :value="old('amount', isset($group['amount']) ? (float) str_replace([',', ' ETB'], '', $group['amount']) : '1500')" placeholder="1500" />
                <x-ui.select label="Frequency" name="frequency" :options="['Weekly' => 'Weekly', 'Monthly' => 'Monthly']" :selected="old('frequency', $group['frequency'] ?? 'Weekly')" />
                <x-ui.input label="Start date" name="start_date" type="date" :value="old('start_date', $group['start_date'] ?? '2026-12-21')" />
                <x-ui.select label="Status" name="status" :options="['draft' => 'Draft', 'active' => 'Active', 'closed' => 'Closed']" :selected="old('status', $group['status'] ?? 'draft')" />
            </div>

            <div class="rounded-2xl border border-emerald-100 bg-emerald-50 p-4" x-show="type === 'Equb'" x-cloak>
                <h3 class="text-sm font-semibold text-emerald-900">{{ __('Equb settings') }}</h3>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <x-ui.input label="Total rounds" name="total_rounds" type="number" min="1" :value="old('total_rounds', '12')" />
                    <x-ui.input label="Draw day" name="draw_day" :value="old('draw_day', 'Sunday')" />
                    <x-ui.select label="Draw order" name="draw_order" :options="['random' => 'Random lottery', 'fixed' => 'Fixed order']" :selected="old('draw_order', 'random')" />
                    <x-ui.input label="Late fee (ETB)" name="late_fee" type="number" min="0" step="0.01" :value="old('late_fee', '50')" />
                </div>
            </div>

            <div class="rounded-2xl border border-amber-100 bg-amber-50 p-4" x-show="type === 'Idir'" x-cloak>
                <h3 class="text-sm font-semibold text-amber-900">{{ __('Idir settings') }}</h3>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <x-ui.input label="Monthly fee (ETB)" name="monthly_fee" type="number" min="0" step="0.01" :value="old('monthly_fee', '300')" />
                    <x-ui.input label="Funeral benefit (ETB)" name="funeral_benefit" type="number" min="0" step="0.01" :value="old('funeral_benefit', '10000')" />
                    <x-ui.input label="Medical benefit (ETB)" name="medical_benefit" type="number" min="0" step="0.01" :value="old('medical_benefit', '5000')" />
                    <x-ui.input label="Wedding benefit (ETB)" name="wedding_benefit" type="number" min="0" step="0.01" :value="old('wedding_benefit', '3000')" />
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="description" class="block text-sm font-medium text-[#334155]">{{ __('Description') }}</label>
                <textarea id="description" name="description" rows="4" class="block w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#059669] focus:ring-[#059669]" placeholder="{{ __('Write a short description') }}">{{ $group['description'] ?? '' }}</textarea>
            </div>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <x-ui.button href="{{ route('demo.groups.index') }}" variant="outline">{{ __('Cancel') }}</x-ui.button>
                <x-ui.button type="submit" variant="primary">{{ $isEdit ? __('Update group') : __('Save group') }}</x-ui.button>
            </div>
        </form>
    </x-ui.card>
</x-app-layout>
