<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="__('My profile')" :subtitle="__('Your details and language (demo).')" />
    </x-slot>

<div class="space-y-6">
    <x-ui.page-header :title="__('My profile')" :subtitle="__('Your details and language (demo).')" />

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <x-ui.card :title="__('Profile details')" :subtitle="__('Update your name and phone (demo only).')">
            <form method="POST" action="{{ route('demo.member.profile.update') }}" class="space-y-4">
                @csrf
                <x-ui.input name="name" :label="__('Full name')" :value="$member['name']" required />
                <x-ui.input name="phone" :label="__('Phone number')" :value="$member['phone']" placeholder="+2519..." required />
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">{{ __('Language') }}</label>
                    <div class="flex gap-3">
                        <a href="{{ route('language.switch', 'en') }}" class="inline-flex min-h-11 items-center rounded-xl border px-4 text-sm font-semibold {{ app()->getLocale() === 'en' ? 'border-emerald-700 bg-emerald-700 text-white' : 'border-slate-300 bg-white text-slate-700' }}">English</a>
                        <a href="{{ route('language.switch', 'am') }}" class="inline-flex min-h-11 items-center rounded-xl border px-4 text-sm font-semibold {{ app()->getLocale() === 'am' ? 'border-emerald-700 bg-emerald-700 text-white' : 'border-slate-300 bg-white text-slate-700' }}">{{ __('Amharic') }}</a>
                    </div>
                    <p class="mt-2 text-xs text-slate-500">{{ __('This changes the language for this demo session.') }}</p>
                </div>
                <div class="flex justify-end">
                    <x-ui.button type="submit">{{ __('Save (demo)') }}</x-ui.button>
                </div>
            </form>
        </x-ui.card>

        <x-ui.card :title="__('My account')" :subtitle="__('Read only information.')">
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between gap-3"><dt class="text-slate-500">{{ __('Role') }}</dt><dd class="font-medium text-slate-900">{{ __('Member') }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-slate-500">{{ __('Group') }}</dt><dd class="font-medium text-slate-900">{{ $member['group'] }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-slate-500">{{ __('Status') }}</dt><dd><x-ui.badge :status="$member['status']" /></dd></div>
                <div class="flex justify-between gap-3"><dt class="text-slate-500">{{ __('Joined') }}</dt><dd class="font-medium text-slate-900">{{ date('M j, Y', strtotime($member['joined_date'])) }}</dd></div>
            </dl>
            <p class="mt-4 rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-800">{{ __('Demo mode: password and SMS settings are not active yet.') }}</p>
        </x-ui.card>
    </div>
</div>
</x-app-layout>
