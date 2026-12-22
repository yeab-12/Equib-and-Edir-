<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="__('Claim details')" :subtitle="$claim['member'] . ' - ' . $claim['group']">
            <button type="button" @click="$dispatch('open-modal','approve-claim')" class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-600 sm:w-auto">{{ __('Approve') }}</button>
            <button type="button" @click="$dispatch('open-modal','reject-claim')" class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-500 sm:w-auto">{{ __('Reject') }}</button>
        </x-ui.page-header>
    </x-slot>
    <div class="grid gap-6 lg:grid-cols-2">
        <x-ui.card title="Claim information" subtitle="Details of this request.">
            <dl class="grid gap-4 sm:grid-cols-2">
                <div><dt class="text-sm text-stone-500">{{ __('Member') }}</dt><dd class="mt-1 font-medium text-stone-900">{{ $claim['member'] }}</dd></div>
                <div><dt class="text-sm text-stone-500">{{ __('Group') }}</dt><dd class="mt-1 font-medium text-stone-900">{{ $claim['group'] }}</dd></div>
                <div><dt class="text-sm text-stone-500">{{ __('Type') }}</dt><dd class="mt-1 font-medium text-stone-900">{{ __($claim['type']) }}</dd></div>
                <div><dt class="text-sm text-stone-500">{{ __('Amount') }}</dt><dd class="mt-1 font-medium text-stone-900">{{ $claim['amount'] }}</dd></div>
                <div><dt class="text-sm text-stone-500">{{ __('Date') }}</dt><dd class="mt-1"><x-ui.ethiopian-date :date="$claim['date']" /></dd></div>
                <div><dt class="text-sm text-stone-500">{{ __('Status') }}</dt><dd class="mt-1"><x-ui.badge :status="$claim['status']" /></dd></div>
                <div class="sm:col-span-2"><dt class="text-sm text-stone-500">{{ __('Description') }}</dt><dd class="mt-1 text-stone-800">{{ __($claim['description']) }}</dd></div>
            </dl>
        </x-ui.card>
        <x-ui.card title="Documents" subtitle="Uploaded supporting documents (preview).">
            <div class="space-y-3">
                @foreach ($claim['documents'] as $doc)
                    <div class="flex items-center justify-between gap-3 rounded-xl border border-stone-200 bg-stone-50 px-4 py-3">
                        <div class="min-w-0">
                            <div class="truncate text-sm font-medium text-stone-900">{{ $doc }}</div>
                            <div class="text-xs text-stone-500">{{ __('Preview only (demo)') }}</div>
                        </div>
                        <span class="rounded-lg bg-white px-3 py-2 text-xs font-semibold text-stone-600 ring-1 ring-stone-200">{{ __('Preview') }}</span>
                    </div>
                @endforeach
                <div class="rounded-xl border border-dashed border-stone-300 bg-white p-6 text-center text-sm text-stone-500">{{ __('Document image/PDF preview area (demo).') }}</div>
            </div>
        </x-ui.card>
    </div>

    <x-ui.modal name="approve-claim" title="Approve claim">
        <p>{{ __('Approve this claim? This is a demo action.') }}</p>
        <form method="POST" action="{{ route('demo.claims.approve', $claim['id']) }}" class="mt-4">
            @csrf
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <button type="button" @click="$dispatch('close-modal','approve-claim')" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700">{{ __('Cancel') }}</button>
                <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white">{{ __('Approve') }}</button>
            </div>
        </form>
    </x-ui.modal>

    <x-ui.modal name="reject-claim" title="Reject claim">
        <form method="POST" action="{{ route('demo.claims.reject', $claim['id']) }}" class="space-y-4">
            @csrf
            <p class="text-sm text-stone-600">{{ __('Please give a reason for rejection.') }}</p>
            <div class="space-y-1.5">
                <label class="block text-sm font-medium text-stone-700">{{ __('Reason') }} <span class="text-red-600">*</span></label>
                <textarea name="reason" rows="3" required class="block w-full rounded-xl border-stone-300 px-4 py-3 text-sm" placeholder="{{ __('Reason for rejection') }}"></textarea>
                <x-input-error :messages="$errors->get('reason')" class="mt-1" />
            </div>
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <button type="button" @click="$dispatch('close-modal','reject-claim')" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700">{{ __('Cancel') }}</button>
                <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white">{{ __('Reject') }}</button>
            </div>
        </form>
    </x-ui.modal>
</x-app-layout>