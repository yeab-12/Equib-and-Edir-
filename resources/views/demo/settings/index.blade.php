<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Settings" subtitle="Profile, language, notifications, and admin setup." />
    </x-slot>
    <div class="space-y-6">
        <div class="grid gap-6 xl:grid-cols-2">
            <x-ui.card title="Profile" subtitle="Your basic information.">
                <form method="POST" action="{{ route('demo.settings.update') }}" class="space-y-4">
                    @csrf
                    <x-ui.input label="Full name" name="name" value="Demo User" />
                    <x-ui.input label="Phone" name="phone" value="+251900000001" />
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-[#334155]">{{ __('Language') }}</label>
                        <select name="language" onchange="if(this.value) window.location.href='{{ url('language') }}/'+this.value" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] px-4 py-3 text-sm">
                            <option value="en" @selected(app()->getLocale()==='en')>English</option>
                            <option value="am" @selected(app()->getLocale()==='am')>አማርኛ</option>
                        </select>
                    </div>
                    <p class="text-xs text-[#64748B]">{{ __('Choosing a language switches the demo interface immediately.') }}</p>
                    <div class="flex justify-end"><x-ui.button type="submit" variant="primary">{{ __('Save settings') }}</x-ui.button></div>
                </form>
            </x-ui.card>

            <x-ui.card title="Notifications" subtitle="Choose what you want to receive (demo preview).">
                <form method="POST" action="{{ route('demo.settings.update') }}" x-data="{ prefs: @js(array_fill_keys(['Payment reminders','Late payment alerts','Draw announcements','Claim updates'], true)) }" class="space-y-4">
                    @csrf
                    @foreach (['Payment reminders','Late payment alerts','Draw announcements','Claim updates'] as $option)
                        <label class="flex min-h-11 cursor-pointer items-center gap-3 rounded-xl border border-[#E6EBE7] px-4 py-3 text-sm text-[#334155] hover:bg-[#F7F9F7]">
                            <input type="checkbox" x-model="prefs[@js($option)]" class="rounded border-[#D7E1DB] text-[#059669] focus:ring-[#059669]">
                            <span>{{ __($option) }}</span>
                        </label>
                    @endforeach
                    <p class="text-xs text-[#64748B]">{{ __('Notification preferences are preview-only in this frontend demo and are not saved.') }}</p>
                    <div class="flex justify-end"><x-ui.button type="submit" variant="outline">{{ __('Save notifications') }}</x-ui.button></div>
                </form>
            </x-ui.card>
        </div>

        <x-ui.card title="SMS provider" subtitle="Connection settings (display-only in this demo; no credentials are stored or sent).">
            <form method="POST" action="{{ route('demo.settings.update') }}" class="grid gap-4 md:grid-cols-2">
                @csrf
                <x-ui.input label="Provider name" name="sms_provider" value="" placeholder="e.g. AfroMessage" />
                <x-ui.input label="API key" name="sms_api_key" value="" placeholder="{{ __('Leave empty') }}" />
                <x-ui.input label="Sender ID" name="sms_sender" value="" placeholder="EQUBIDIR" />
                <x-ui.input label="Base URL" name="sms_base_url" value="" placeholder="https://" />
                <div class="md:col-span-2 flex justify-end"><x-ui.button type="submit" variant="outline">{{ __('Save SMS settings') }}</x-ui.button></div>
            </form>
        </x-ui.card>

        <x-ui.card title="All groups" subtitle="Super admin view (demo).">
            <x-ui.table :headers="['Group','Type','Members','Status']">
                @foreach ($groups as $group)
                    <tr>
                        <td class="px-4 py-3 font-medium text-[#17211D]">{{ $group['name'] }}</td>
                        <td class="px-4 py-3 text-[#334155]">{{ __($group['type']) }}</td>
                        <td class="px-4 py-3 text-[#334155]">{{ $group['members'] }}</td>
                        <td class="px-4 py-3"><x-ui.badge :status="$group['status']" /></td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-ui.card>

        <div class="grid gap-6 xl:grid-cols-2">
            <x-ui.card title="Subscriptions" subtitle="Plan, expiry, and status.">
                <x-ui.table :headers="['Group','Plan','Expiry','Status']">
                    @foreach ($subscriptions as $sub)
                        <tr>
                            <td class="px-4 py-3 font-medium text-[#17211D]">{{ $sub['group'] }}</td>
                            <td class="px-4 py-3 text-[#334155]">{{ __($sub['plan']) }}</td>
                            <td class="px-4 py-3"><x-ui.ethiopian-date :date="$sub['expiry']" /></td>
                            <td class="px-4 py-3"><x-ui.badge :status="$sub['status']" /></td>
                        </tr>
                    @endforeach
                </x-ui.table>
            </x-ui.card>

            <x-ui.card title="Users and roles" subtitle="Demo users list.">
                <x-ui.table :headers="['Name','Phone','Role','Status']">
                    @foreach ($users as $user)
                        <tr>
                            <td class="px-4 py-3 font-medium text-[#17211D]">{{ $user['name'] }}<div class="text-xs font-normal text-[#64748B]">{{ $user['email'] }}</div></td>
                            <td class="px-4 py-3 text-[#334155]">{{ $user['phone'] }}</td>
                            <td class="px-4 py-3 text-[#334155]">{{ __($user['role']) }}</td>
                            <td class="px-4 py-3"><x-ui.badge :status="$user['status']" /></td>
                        </tr>
                    @endforeach
                </x-ui.table>
            </x-ui.card>
        </div>
    </div>
</x-app-layout>