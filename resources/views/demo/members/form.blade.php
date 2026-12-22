<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="$isEdit ? 'Edit member' : 'Add member'" subtitle="Fill in member details." />
    </x-slot>

    <x-ui.card>
        <form method="POST" action="{{ $isEdit ? route('demo.members.update', $member['id']) : route('demo.members.store') }}" enctype="multipart/form-data" x-data="{ photoName: '', photoUrl: '' }" class="space-y-6">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 space-y-6">
                    <div class="grid gap-4 md:grid-cols-2">
                        <x-ui.input label="Full name" name="name" :value="$member['name'] ?? ''" placeholder="Abebe Kebede" />
                        <x-ui.input label="Phone" name="phone" :value="$member['phone'] ?? ''" placeholder="+251911223344" />
                        <x-ui.input label="Email" name="email" type="email" :value="$member['email'] ?? ''" placeholder="name@equb.test" />
                        <div class="space-y-1.5">
                            <label for="group" class="block text-sm font-medium text-stone-700">{{ __('Group') }}</label>
                            <select id="group" name="group" class="block w-full rounded-xl border-stone-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                                @foreach ($groups as $group)
                                    <option value="{{ $group['name'] }}" @selected(($member['group'] ?? '') === $group['name'])>{{ $group['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <x-ui.input label="Extra slots" name="slots" type="number" min="1" :value="(string) ($member['slots'] ?? 1)" />
                        <x-ui.select label="Status" name="status" :options="['active' => 'Active', 'inactive' => 'Inactive']" :selected="$member['status'] ?? 'active'" />
                    </div>

                    <div class="rounded-2xl border border-amber-100 bg-amber-50 p-4">
                        <h3 class="text-sm font-semibold text-amber-900">{{ __('Guarantor (zemed)') }}</h3>
                        <div class="mt-4 grid gap-4 md:grid-cols-2">
                            <x-ui.input label="Guarantor name" name="guarantor" :value="$member['guarantor'] ?? ''" placeholder="Bekele Teshome" />
                            <x-ui.input label="Guarantor phone" name="guarantor_phone" :value="$member['guarantor_phone'] ?? ''" placeholder="+251977889900" />
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="address" class="block text-sm font-medium text-stone-700">{{ __('Address') }}</label>
                        <textarea id="address" name="address" rows="3" class="block w-full rounded-xl border-stone-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600" placeholder="{{ __('Addis Ababa, Ethiopia') }}">{{ $member['address'] ?? '' }}</textarea>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="rounded-2xl border border-stone-200 bg-stone-50 p-4">
                        <label for="photo" class="block text-sm font-medium text-stone-700">{{ __('Photo') }}</label>
                        <div class="mt-3 flex h-44 items-center justify-center overflow-hidden rounded-xl border border-dashed border-stone-300 bg-white">
                            <template x-if="photoUrl">
                                <img :src="photoUrl" alt="{{ __('Photo preview') }}" class="h-full w-full object-cover">
                            </template>
                            <template x-if="!photoUrl">
                                <div class="px-4 text-center text-sm text-stone-500">{{ __('Photo preview will appear here.') }}</div>
                            </template>
                        </div>
                        <input id="photo" name="photo" type="file" accept="image/*" class="mt-3 block w-full text-sm text-stone-600 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-700 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-emerald-600"
                            @change="const file = $event.target.files[0]; photoName = file ? file.name : ''; photoUrl = file ? URL.createObjectURL(file) : '';">
                        <p class="mt-2 text-xs text-stone-500" x-text="photoName || @js(__('No photo selected.'))"></p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <x-ui.button href="{{ route('demo.members.index') }}" variant="outline">{{ __('Cancel') }}</x-ui.button>
                <x-ui.button type="submit" variant="primary">{{ $isEdit ? __('Update member') : __('Save member') }}</x-ui.button>
            </div>
        </form>
    </x-ui.card>
</x-app-layout>
