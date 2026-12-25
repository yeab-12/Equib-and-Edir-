<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Announcements" subtitle="Share news and meeting notes." />
    </x-slot>
    <div class="space-y-6">
        <div class="grid gap-6 xl:grid-cols-2">
            <x-ui.card title="Announcements board" subtitle="Latest announcements.">
                <div class="space-y-3">
                    @foreach ($announcements as $item)
                        <article class="rounded-xl border border-[#E6EBE7] bg-[#F7F9F7] p-4">
                            <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <h3 class="font-semibold text-[#17211D]">{{ __($item['title']) }}</h3>
                                    <p class="mt-1 text-sm text-[#334155]">{{ __($item['body']) }}</p>
                                </div>
                                <span class="shrink-0 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800">{{ $item['group'] }}</span>
                            </div>
                            <div class="mt-3 text-xs text-[#64748B]"><x-ui.ethiopian-date :date="$item['date']" /></div>
                        </article>
                    @endforeach
                </div>
            </x-ui.card>

            <x-ui.card title="Create announcement" subtitle="Post a new announcement (demo only).">
                <form method="POST" action="{{ route('demo.announcements.store') }}" class="space-y-4">
                    @csrf
                    <x-ui.input label="Title" name="title" required />
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-[#334155]">{{ __('Group') }}</label>
                        <select name="group" class="block min-h-11 w-full rounded-xl border-[#D7E1DB] px-4 py-3 text-sm">
                            <option value="All groups">{{ __('All groups') }}</option>
                            @foreach ($groups as $group)
                                <option value="{{ $group['name'] }}">{{ $group['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-[#334155]">{{ __('Message') }} <span class="text-red-600">*</span></label>
                        <textarea name="body" rows="4" required class="block w-full rounded-xl border-[#D7E1DB] px-4 py-3 text-sm"></textarea>
                        <x-input-error :messages="$errors->get('body')" class="mt-1" />
                    </div>
                    <div class="flex justify-end"><x-ui.button type="submit" variant="primary">{{ __('Post announcement') }}</x-ui.button></div>
                </form>
            </x-ui.card>
        </div>

        <x-ui.card title="Meeting minutes" subtitle="Idir meeting notes.">
            <div class="space-y-3">
                @foreach ($minutes as $minute)
                    <div class="rounded-xl border border-[#E6EBE7] p-4">
                        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                            <div class="font-semibold text-[#17211D]">{{ __($minute['title']) }}</div>
                            <div class="text-sm text-[#64748B]"><x-ui.ethiopian-date :date="$minute['date']" /></div>
                        </div>
                        <div class="mt-1 text-sm text-[#64748B]">{{ $minute['group'] }}</div>
                        <p class="mt-2 text-sm text-[#334155]">{{ __($minute['summary']) }}</p>
                    </div>
                @endforeach
            </div>
        </x-ui.card>
    </div>
</x-app-layout>