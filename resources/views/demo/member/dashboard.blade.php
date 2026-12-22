<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="__('My dashboard')" :subtitle="__('See your Equb status and notices.')">
            <x-slot:actions>
                <x-ui.badge :status="$data['status']" />
            </x-slot>
        </x-ui.page-header>
    </x-slot>

<div class="space-y-6">
    <x-ui.page-header :title="__('My dashboard')" :subtitle="__('See your Equb status and notices.')">
        <x-slot:actions>
            <x-ui.badge :status="$data['status']" />
        </x-slot>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat-card :label="__('My status')" :value="__($data['status'])" hint="{{ $data['group'] }}" icon="user-group" />
        <x-ui.stat-card :label="__('Next due date')" :value="date('M j, Y', strtotime($data['next_due_date']))" hint="{{ __('Round 5') }}" icon="calendar" />
        <x-ui.stat-card :label="__('My balance')" :value="$data['balance']" hint="{{ __('All paid') }}" icon="banknotes" />
        <x-ui.stat-card :label="__('My wins')" :value="(string) $data['wins']" hint="{{ __('Completed rounds') }}" icon="gift" />
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <x-ui.card :title="__('Upcoming draws')" :subtitle="__('Next draw dates for your group.')">
            <div class="space-y-3">
                @foreach($upcomingDraws as $draw)
                    <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50 px-4 py-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900">{{ $draw['group'] }}</p>
                            <p class="text-xs text-slate-500">{{ $draw['round'] }} · {{ date('M j, Y', strtotime($draw['date'])) }}</p>
                        </div>
                        <p class="text-sm font-semibold text-emerald-800">{{ $draw['amount'] }}</p>
                    </div>
                @endforeach
            </div>
        </x-ui.card>

        <x-ui.card :title="__('Notices')" :subtitle="__('Latest messages for you.')">
            <div class="space-y-3">
                @forelse($data['notices'] as $notice)
                    <div class="rounded-xl border border-slate-100 bg-white px-4 py-3">
                        <div class="flex items-start justify-between gap-3">
                            <p class="text-sm font-semibold text-slate-900">{{ __($notice['title']) }}</p>
                            <p class="text-xs text-slate-500">{{ date('M j, Y', strtotime($notice['date'])) }}</p>
                        </div>
                        <p class="mt-1 text-sm text-slate-600">{{ __($notice['message']) }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">{{ __('No notices right now.') }}</p>
                @endforelse
            </div>
        </x-ui.card>
    </div>

    <x-ui.card :title="__('Announcements')" :subtitle="__('News from your group.')">
        <div class="space-y-3">
            @foreach($announcements as $a)
                <div class="rounded-xl border border-slate-100 bg-slate-50 px-4 py-3">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">{{ $a['title'] }}</p>
                            <p class="mt-1 text-sm text-slate-600">{{ $a['body'] }}</p>
                        </div>
                        <p class="text-xs text-slate-500">{{ date('M j, Y', strtotime($a['date'])) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </x-ui.card>
</div>
</x-app-layout>
