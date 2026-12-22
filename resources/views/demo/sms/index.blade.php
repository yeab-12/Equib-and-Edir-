<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="SMS" subtitle="Manage templates, logs, and announcements." />
    </x-slot>
    <div class="space-y-6">
        <div class="grid gap-6 xl:grid-cols-2">
            <x-ui.card title="SMS templates" subtitle="Edit templates in English and Amharic.">
                <div x-data="{tab:'en', name:@js($templates[0]['name'] ?? ''), en:@js($templates[0]['en'] ?? ''), am:@js($templates[0]['am'] ?? ''), insert(token){ const el = this.tab==='en' ? $refs.en : $refs.am; const start = el.selectionStart ?? el.value.length; const end = el.selectionEnd ?? el.value.length; const val = el.value; el.value = val.slice(0,start) + token + val.slice(end); if(this.tab==='en') this.en = el.value; else this.am = el.value; el.focus(); }}" class="space-y-4">
                    <form method="POST" action="{{ route('demo.sms.templates.store') }}" class="space-y-4">
                        @csrf
                        <x-ui.input label="Template name" name="name" x-model="name" required />
                        <div class="flex gap-2">
                            <button type="button" @click="tab='en'" :class="tab==='en' ? 'bg-emerald-700 text-white' : 'bg-stone-100 text-stone-700'" class="min-h-11 rounded-xl px-4 py-2 text-sm font-semibold">English</button>
                            <button type="button" @click="tab='am'" :class="tab==='am' ? 'bg-emerald-700 text-white' : 'bg-stone-100 text-stone-700'" class="min-h-11 rounded-xl px-4 py-2 text-sm font-semibold">አማርኛ</button>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach (['{name}','{amount}','{date}','{group}'] as $token)
                                <button type="button" @click="insert('{{ $token }}')" class="min-h-11 rounded-lg border border-stone-200 bg-white px-3 py-2 text-xs font-semibold text-stone-700 hover:bg-stone-50">{{ $token }}</button>
                            @endforeach
                        </div>
                        <div x-show="tab==='en'">
                            <label class="block text-sm font-medium text-stone-700">{{ __('English message') }}</label>
                            <textarea x-ref="en" name="message_en" rows="4" x-model="en" class="mt-1 block w-full rounded-xl border-stone-300 px-4 py-3 text-sm"></textarea>
                        </div>
                        <div x-show="tab==='am'" style="display:none;">
                            <label class="block text-sm font-medium text-stone-700">{{ __('Amharic message') }}</label>
                            <textarea x-ref="am" name="message_am" rows="4" x-model="am" class="mt-1 block w-full rounded-xl border-stone-300 px-4 py-3 text-sm"></textarea>
                        </div>
                        <div class="rounded-xl bg-stone-50 p-4">
                            <div class="text-xs font-semibold uppercase tracking-wide text-stone-500">{{ __('Live preview') }}</div>
                            <p class="mt-2 whitespace-pre-wrap text-sm text-stone-800" x-text="(tab==='en' ? en : am).replace('{name}','Abebe').replace('{amount}','1,500.00 ETB').replace('{date}','2026-12-21').replace('{group}','Addis Unity Equb')"></p>
                        </div>
                        <div class="flex justify-end"><x-ui.button type="submit" variant="primary">{{ __('Save template') }}</x-ui.button></div>
                    </form>
                </div>
            </x-ui.card>

            <x-ui.card title="Send announcement" subtitle="Send an SMS announcement (demo only).">
                <form method="POST" action="{{ route('demo.sms.send') }}" class="space-y-4">
                    @csrf
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-stone-700">{{ __('Audience') }}</label>
                        <select name="audience" class="block min-h-11 w-full rounded-xl border-stone-300 px-4 py-3 text-sm">
                            <option value="all">{{ __('All members') }}</option>
                            <option value="equb">{{ __('Addis Unity Equb') }}</option>
                            <option value="idir">{{ __('Mercy Idir') }}</option>
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-stone-700">{{ __('Message') }} <span class="text-red-600">*</span></label>
                        <textarea name="message" rows="4" required class="block w-full rounded-xl border-stone-300 px-4 py-3 text-sm" placeholder="{{ __('Write your announcement message') }}"></textarea>
                        <x-input-error :messages="$errors->get('message')" class="mt-1" />
                    </div>
                    <div class="flex justify-end"><x-ui.button type="submit" variant="secondary">{{ __('Send SMS') }}</x-ui.button></div>
                </form>
            </x-ui.card>
        </div>

        <x-ui.card title="SMS log" subtitle="Sent messages and delivery status.">
            <x-ui.table :headers="['To','Member','Type','Message','Status','Retries','Date']">
                @foreach ($logs as $log)
                    <tr>
                        <td class="px-4 py-3 text-stone-600">{{ $log['to'] }}</td>
                        <td class="px-4 py-3 font-medium text-stone-900">{{ $log['member'] }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ __($log['type']) }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ $log['message'] }}</td>
                        <td class="px-4 py-3"><x-ui.badge :status="$log['status']" /></td>
                        <td class="px-4 py-3 text-stone-600">{{ $log['status'] === 'failed' ? '2' : '0' }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ $log['date'] }}</td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-ui.card>
    </div>
</x-app-layout>