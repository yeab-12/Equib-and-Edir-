<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="New claim" subtitle="Submit a new Idir benefit claim." />
    </x-slot>
    <x-ui.card>
        <form method="POST" action="{{ route('demo.claims.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid gap-4 md:grid-cols-2">
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-[#334155]">{{ __('Member') }} <span class="text-red-600">*</span></label>
                    <select name="member" required class="block min-h-11 w-full rounded-xl border-[#D7E1DB] px-4 py-3 text-sm"><option value="">{{ __('Select a member') }}</option>@foreach($members as $m)<option value="{{ $m['name'] }}">{{ $m['name'] }}</option>@endforeach</select>
                    <x-input-error :messages="$errors->get('member')" class="mt-1" />
                </div>
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-[#334155]">{{ __('Group') }} <span class="text-red-600">*</span></label>
                    <select name="group" required class="block min-h-11 w-full rounded-xl border-[#D7E1DB] px-4 py-3 text-sm"><option value="">{{ __('Select a group') }}</option>@foreach($groups as $g)<option value="{{ $g['name'] }}">{{ $g['name'] }}</option>@endforeach</select>
                </div>
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-[#334155]">{{ __('Claim type') }} <span class="text-red-600">*</span></label>
                    <select name="type" required class="block min-h-11 w-full rounded-xl border-[#D7E1DB] px-4 py-3 text-sm"><option value="Medical">{{ __('Medical') }}</option><option value="Funeral">{{ __('Funeral') }}</option><option value="Wedding">{{ __('Wedding') }}</option></select>
                </div>
                <x-ui.input label="Amount (ETB)" name="amount" type="number" min="1" step="0.01" placeholder="5000" required />
            </div>
            <div class="space-y-1.5">
                <label class="block text-sm font-medium text-[#334155]">{{ __('Description') }} <span class="text-red-600">*</span></label>
                <textarea name="description" rows="4" required class="block w-full rounded-xl border-[#D7E1DB] px-4 py-3 text-sm" placeholder="{{ __('Explain the claim') }}"></textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-1" />
            </div>
            <div class="space-y-1.5">
                <label class="block text-sm font-medium text-[#334155]">{{ __('Supporting document') }}</label>
                <input type="file" name="document" class="block w-full text-sm text-[#334155] file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-700 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-white">
            </div>
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <x-ui.button :href="route('demo.claims.index')" variant="outline">{{ __('Cancel') }}</x-ui.button>
                <x-ui.button type="submit" variant="primary">{{ __('Submit claim') }}</x-ui.button>
            </div>
        </form>
    </x-ui.card>
</x-app-layout>