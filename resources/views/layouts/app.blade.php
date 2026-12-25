<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'Equb & Idir Manager') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&family=noto-sans-ethiopic:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen overflow-x-hidden bg-[#F7F9F7] font-sans text-[#17211D] antialiased">
        @php
            $demoRole = $demoRole ?? session('demo_role', 'super_admin');
            $roleLabels = \App\Support\DemoData::roles();
            $menuItems = \App\Support\DemoData::menuItems($demoRole);
            $notifications = \App\Support\DemoData::notifications();
            $currentUserName = auth()->user()->name ?? __('Demo User');
            $currentUserEmail = auth()->user()->email ?? 'demo@equb.test';
            $menuSections = [
                __('Overview') => ['dashboard'],
                __('Group Management') => ['groups', 'members'],
                __('Financial Management') => ['contributions', 'draws', 'payouts', 'claims', 'expenses'],
                __('Communication') => ['sms', 'announcements'],
                __('Administration') => ['reports', 'audit', 'settings'],
            ];
            $grouped = [];
            $used = [];
            foreach ($menuSections as $section => $keys) {
                foreach ($menuItems as $item) {
                    if (in_array($item['key'], $keys, true)) {
                        $grouped[$section][] = $item;
                        $used[] = $item['key'];
                    }
                }
            }
            $other = array_values(array_filter($menuItems, fn ($i) => !in_array($i['key'], $used, true)));
            if ($other) { $grouped[__('More')] = $other; }
        @endphp

        <div x-data="{ sidebarOpen: false, sidebarCollapsed: false, openMenu: null, mobileRoleOpen: false, toggleMenu(name) { this.openMenu = this.openMenu === name ? null : name; }, closeMenus() { this.openMenu = null; this.mobileRoleOpen = false; } }" @keydown.escape.window="closeMenus(); sidebarOpen = false" class="min-h-screen overflow-x-hidden">
            <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-[#17211D]/40 lg:hidden" @click="sidebarOpen = false" style="display:none;"></div>

            <!-- Desktop sidebar -->
            <aside class="fixed inset-y-0 left-0 z-40 hidden border-r border-white/10 bg-[#064E3B] text-emerald-50 lg:flex lg:flex-col" :class="sidebarCollapsed ? 'w-20' : 'w-72'">
                <div class="flex h-16 shrink-0 items-center gap-3 border-b border-white/10 px-4" :class="sidebarCollapsed ? 'justify-center' : ''">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#F5B91B] text-sm font-extrabold text-[#064E3B]">EI</div>
                    <div class="min-w-0" x-show="!sidebarCollapsed">
                        <div class="truncate text-sm font-semibold text-[#F5B91B]">{{ __('Equb & Idir Manager') }}</div>
                        <div class="truncate text-[11px] text-emerald-100/70">{{ __($roleLabels[$demoRole] ?? 'Member') }}</div>
                    </div>
                </div>

                <nav class="flex-1 overflow-y-auto px-3 py-4">
                    @foreach ($grouped as $section => $items)
                        @if (count($items))
                            <div class="mb-4">
                                <div class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.16em] text-emerald-100/45" x-show="!sidebarCollapsed">{{ $section }}</div>
                                <div class="space-y-1">
                                    @foreach ($items as $item)
                                        @php $active = request()->routeIs($item['route']); @endphp
                                        <a href="{{ route($item['route']) }}"
                                           :title="sidebarCollapsed ? @js(__($item['label'])) : ''"
                                           class="@class([
                                               'group relative flex items-center gap-3 rounded-xl py-2.5 text-sm font-medium transition',
                                               'bg-white/10 text-white shadow-sm' => $active,
                                               'text-emerald-50/80 hover:bg-white/[0.07] hover:text-white' => ! $active,
                                               'px-4' => true,
                                           ])">
                                            @if ($active)
                                                <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-[#F5B91B]"></span>
                                            @endif
                                            <x-ui.icon :name="$item['icon']" class="h-5 w-5 shrink-0 {{ $active ? 'text-[#F5B91B]' : 'text-emerald-100/75 group-hover:text-[#F5B91B]' }}" />
                                            <span class="truncate" x-show="!sidebarCollapsed">{{ __($item['label']) }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </nav>

                <div class="shrink-0 border-t border-white/10 px-3 py-3 space-y-1">
                    <a href="{{ route('ui-kit') }}" :title="sidebarCollapsed ? @js(__('UI Kit')) : ''" class="@class([
                        'group relative flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-medium transition',
                        'bg-white/10 text-white' => request()->routeIs('ui-kit'),
                        'text-emerald-50/80 hover:bg-white/[0.07] hover:text-white' => ! request()->routeIs('ui-kit'),
                    ])">
                        @if (request()->routeIs('ui-kit'))
                            <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-[#F5B91B]"></span>
                        @endif
                        <x-ui.icon name="swatch" class="h-5 w-5 shrink-0 {{ request()->routeIs('ui-kit') ? 'text-[#F5B91B]' : 'text-emerald-100/75 group-hover:text-[#F5B91B]' }}" />
                        <span x-show="!sidebarCollapsed">{{ __('UI Kit') }}</span>
                    </a>
                    <button @click="sidebarCollapsed = !sidebarCollapsed" class="flex w-full items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-medium text-emerald-50/75 hover:bg-white/[0.07] hover:text-white" :aria-label="sidebarCollapsed ? @js(__('Expand sidebar')) : @js(__('Collapse sidebar'))">
                        <svg class="h-5 w-5 shrink-0 text-emerald-100/75" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14-7-7 7-7" x-show="!sidebarCollapsed"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" x-show="sidebarCollapsed" style="display:none;"></path>
                        </svg>
                        <span x-show="!sidebarCollapsed">{{ __('Collapse sidebar') }}</span>
                    </button>
                </div>
            </aside>

            <div class="min-w-0 transition-[padding] duration-200" :class="sidebarCollapsed ? 'lg:pl-20' : 'lg:pl-72'">
                <header class="sticky top-0 z-30 border-b border-[#E6EBE7] bg-white/95 backdrop-blur">
                    <div class="flex min-h-16 items-center justify-between gap-3 px-4 py-2 sm:px-6">
                        <div class="flex min-w-0 items-center gap-3">
                            <button @click="sidebarOpen = !sidebarOpen" class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#E6EBE7] text-[#334155] hover:bg-stone-50 lg:hidden" aria-label="{{ __('Open menu') }}">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                            </button>
                            <div class="min-w-0 lg:hidden">
                                <div class="truncate text-sm font-bold text-[#064E3B]">{{ __('Equb & Idir Manager') }}</div>
                                <div class="truncate text-[11px] text-[#64748B]">{{ __($roleLabels[$demoRole] ?? 'Member') }}</div>
                            </div>

                            <div class="hidden min-w-0 items-center gap-3 lg:flex">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 text-xs text-[#64748B]">
                                        <span>{{ __('Home') }}</span>
                                        <span class="text-stone-300">/</span>
                                        <span class="truncate font-medium text-[#334155]">{{ $title ?? __('Dashboard') }}</span>
                                    </div>
                                    <div class="mt-1 hidden xl:block">
                                        <form method="GET" action="{{ route('demo.dashboard') }}">
                                            <label for="group-select" class="sr-only">{{ __('Current group') }}</label>
                                            <select id="group-select" name="group" onchange="this.form.submit()" class="min-h-9 rounded-lg border-[#E6EBE7] bg-[#F7F9F7] py-1.5 pl-3 pr-8 text-xs font-medium text-[#334155] focus:border-[#059669] focus:ring-[#059669]">
                                                <option value="all" @selected(request('group','all') === 'all')>{{ __('All groups') }}</option>
                                                @foreach (collect(\App\Support\DemoData::groups())->pluck('name','id') as $key => $label)
                                                    <option value="{{ $key }}" @selected(request('group') === $key)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <div class="relative hidden md:block" x-data="{q:'',results:[],open:false,loading:false,async search(){ if(this.q.trim().length < 2){ this.results=[]; this.open=false; return; } this.loading=true; try { const res = await fetch('{{ route('demo.search') }}?q=' + encodeURIComponent(this.q)); const data = await res.json(); this.results = data.results || []; this.open = true; } catch(e) { this.results = []; this.open = true; } this.loading=false; }}" @click.outside="open=false">
                                <label for="global-search" class="sr-only">{{ __('Global search') }}</label>
                                <div class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-[#64748B]">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z"/></svg>
                                </div>
                                <input id="global-search" type="search" x-model="q" @input.debounce.250ms="search()" @focus="if(results.length) open=true" placeholder="{{ __('Search member, group, ID or ref') }}" class="min-h-11 w-56 rounded-xl border-[#E6EBE7] bg-[#F7F9F7] py-2 pl-9 pr-3 text-sm placeholder:text-stone-400 focus:border-[#059669] focus:ring-[#059669] lg:w-72">
                                <div x-show="open" x-transition class="absolute right-0 z-50 mt-2 max-h-96 w-80 max-w-[calc(100vw-2rem)] overflow-y-auto rounded-2xl border border-[#E6EBE7] bg-white p-2 shadow-lg" style="display:none;">
                                    <div class="flex items-center justify-between px-3 py-2">
                                        <span class="text-xs font-semibold uppercase tracking-wide text-[#64748B]">{{ __('Search results') }}</span>
                                        <span class="text-xs text-[#64748B]" x-text="loading ? '{{ __('Searching') }}…' : results.length + ' {{ __('results') }}'"></span>
                                    </div>
                                    <template x-if="!loading && results.length === 0">
                                        <div class="px-3 py-3 text-sm text-[#64748B]">{{ __('No matching records found. Try a member name, phone, ID, group, or transaction reference.') }}</div>
                                    </template>
                                    <template x-for="(item, index) in results" :key="item.type + '-' + item.url + '-' + index">
                                        <a :href="item.url" class="block rounded-xl px-3 py-2 hover:bg-[#F7F9F7]" @click="open=false">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="truncate text-sm font-medium text-[#17211D]" x-text="item.title"></span>
                                                <span class="shrink-0 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold uppercase text-[#064E3B]" x-text="item.type"></span>
                                            </div>
                                            <div class="truncate text-xs text-[#64748B]" x-text="item.meta"></div>
                                        </a>
                                    </template>
                                </div>
                            </div>

                            <div class="hidden items-center rounded-xl border border-[#E6EBE7] bg-[#F7F9F7] p-1 sm:flex">
                                @foreach (config('app.supported_locales') as $code => $name)
                                    <a href="{{ route('language.switch', $code) }}"
                                       class="@class([
                                           'inline-flex min-h-10 items-center rounded-lg px-3 text-xs font-semibold transition',
                                           'bg-[#064E3B] text-white shadow-sm' => app()->getLocale() === $code,
                                           'text-[#334155] hover:bg-white' => app()->getLocale() !== $code,
                                       ])">
                                        {{ $code === 'am' ? 'አማ' : 'EN' }}
                                    </a>
                                @endforeach
                            </div>

                            <div class="relative" @click.outside="if (openMenu === 'notif') openMenu = null">
                                <button @click="toggleMenu('notif')" class="relative inline-flex h-11 w-11 items-center justify-center rounded-xl border border-[#E6EBE7] bg-white text-[#334155] hover:bg-stone-50" aria-label="{{ __('Notifications') }}" aria-haspopup="true" :aria-expanded="openMenu === 'notif'">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 01-6 0"/></svg>
                                    <span class="absolute right-2 top-2 h-2.5 w-2.5 rounded-full bg-[#F5B91B] ring-2 ring-white"></span>
                                </button>
                                <div x-show="openMenu === 'notif'" x-transition class="absolute right-0 z-50 mt-2 w-80 max-w-[calc(100vw-2rem)] rounded-2xl border border-[#E6EBE7] bg-white p-2 shadow-lg" style="display: none;">
                                    <div class="flex items-center justify-between px-3 py-2">
                                        <div class="text-sm font-semibold text-[#17211D]">{{ __('Notifications') }}</div>
                                        <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-700">{{ count($notifications) }}</span>
                                    </div>
                                    <div class="space-y-1">
                                        @foreach ($notifications as $note)
                                            <div class="rounded-xl px-3 py-2 hover:bg-stone-50">
                                                <div class="text-sm font-medium text-[#17211D]">{{ __($note['title']) }}</div>
                                                <div class="text-xs text-[#64748B]">{{ __($note['message']) }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="relative" @click.outside="if (openMenu === 'user') openMenu = null">
                                <button @click="toggleMenu('user')" class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-[#E6EBE7] bg-white px-2.5 py-2 text-sm font-medium text-[#334155] hover:bg-stone-50" aria-haspopup="true" :aria-expanded="openMenu === 'user'">
                                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#064E3B] text-xs font-bold text-[#F5B91B]">{{ strtoupper(substr($currentUserName, 0, 1)) }}</span>
                                    <span class="hidden max-w-28 text-left leading-tight sm:block">
                                        <span class="block truncate text-sm font-semibold text-[#17211D]">{{ $currentUserName }}</span>
                                        <span class="block truncate text-[11px] font-normal text-[#64748B]">{{ __($roleLabels[$demoRole] ?? 'Member') }}</span>
                                    </span>
                                    <svg class="h-4 w-4 text-[#64748B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6"/></svg>
                                </button>
                                <div x-show="openMenu === 'user'" x-transition class="absolute right-0 z-50 mt-2 w-64 max-w-[calc(100vw-2rem)] rounded-2xl border border-[#E6EBE7] bg-white p-2 shadow-lg" style="display: none;">
                                    <div class="border-b border-stone-100 px-3 py-2">
                                        <div class="text-sm font-semibold text-[#17211D]">{{ $currentUserName }}</div>
                                        <div class="truncate text-xs text-[#64748B]">{{ $currentUserEmail }}</div>
                                        <div class="mt-2 inline-flex rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-800">{{ __($roleLabels[$demoRole] ?? 'Member') }}</div>
                                    </div>
                                    <div class="py-1 sm:hidden">
                                        <div class="px-3 py-2 text-[11px] font-semibold uppercase tracking-wide text-[#64748B]">{{ __('Language') }}</div>
                                        <div class="flex gap-2 px-3 pb-2">
                                            @foreach (config('app.supported_locales') as $code => $name)
                                                <a href="{{ route('language.switch', $code) }}" class="@class(['inline-flex min-h-10 items-center rounded-lg px-3 text-xs font-semibold','bg-[#064E3B] text-white' => app()->getLocale() === $code,'bg-stone-100 text-[#334155]' => app()->getLocale() !== $code])">{{ $code === 'am' ? 'አማርኛ' : 'English' }}</a>
                                            @endforeach
                                        </div>
                                    </div>
                                    @auth
                                        <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-3 text-sm text-[#334155] hover:bg-stone-50">{{ __('Profile') }}</a>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="block min-h-11 w-full rounded-lg px-3 py-3 text-left text-sm text-[#334155] hover:bg-stone-50">{{ __('Log Out') }}</button>
                                        </form>
                                    @else
                                        <a href="{{ route('login') }}" class="block rounded-lg px-3 py-3 text-sm text-[#334155] hover:bg-stone-50">{{ __('Login') }}</a>
                                        <a href="{{ route('register') }}" class="block rounded-lg px-3 py-3 text-sm text-[#334155] hover:bg-stone-50">{{ __('Register') }}</a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-[#E6EBE7] bg-[#F7F9F7] px-4 py-2 lg:hidden">
                        <div class="relative" @click.outside="mobileRoleOpen = false">
                            <button @click="mobileRoleOpen = !mobileRoleOpen; openMenu = null" class="flex min-h-11 w-full items-center justify-between rounded-xl border border-[#E6EBE7] bg-white px-4 py-2 text-sm font-medium text-[#334155]" aria-haspopup="true" :aria-expanded="mobileRoleOpen">
                                <span><span class="text-[#64748B]">{{ __('Demo role') }}:</span> <span class="font-semibold text-[#064E3B]">{{ __($roleLabels[$demoRole] ?? 'Member') }}</span></span>
                                <svg class="h-4 w-4 text-[#64748B] transition" :class="mobileRoleOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6"/></svg>
                            </button>
                            <div x-show="mobileRoleOpen" x-transition class="absolute left-0 right-0 z-50 mt-2 max-w-full rounded-2xl border border-[#E6EBE7] bg-white p-2 shadow-lg" style="display: none;">
                                @foreach ($roleLabels as $roleKey => $roleLabel)
                                    <a href="{{ route('demo.role.switch', $roleKey) }}" class="@class(['flex min-h-11 items-center rounded-xl px-3 py-2 text-sm font-medium','bg-[#064E3B] text-white' => $demoRole === $roleKey,'text-[#334155] hover:bg-stone-50' => $demoRole !== $roleKey])">
                                        {{ __($roleLabel) }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </header>

                @isset($header)
                    <div class="border-b border-[#E6EBE7] bg-white">
                        <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </div>
                @endisset

                <main class="mx-auto min-w-0 max-w-7xl overflow-x-hidden px-4 py-6 pb-28 sm:px-6 lg:px-8 lg:pb-8">
                    @if (session('success'))
                        <div class="mb-4">
                            <x-ui.alert type="success">{{ session('success') }}</x-ui.alert>
                        </div>
                    @endif
                    @if (isset($errors) && $errors->any())
                        <div class="mb-4">
                            <x-ui.alert type="error">
                                <ul class="list-disc space-y-1 pl-5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </x-ui.alert>
                        </div>
                    @endif

                    {{ $slot }}
                </main>

                <footer class="border-t border-[#E6EBE7] bg-white px-4 py-4 pb-24 text-center text-xs text-[#64748B] sm:px-6 lg:pb-4">
                    <span class="font-medium text-[#334155]">{{ __('Equb & Idir Manager - Demo version') }}</span>
                </footer>
            </div>

            <!-- Mobile bottom nav -->
            <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-[#E6EBE7] bg-white/95 px-2 pb-[calc(env(safe-area-inset-bottom)+0.5rem)] pt-2 backdrop-blur lg:hidden">
                <div class="mx-auto grid max-w-lg grid-cols-5 gap-1">
                    @foreach (array_slice($menuItems, 0, 4) as $item)
                        @php $active = request()->routeIs($item['route']); @endphp
                        <a href="{{ route($item['route']) }}"
                           class="@class([
                               'flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl px-1 text-[11px] font-medium',
                               'bg-emerald-50 text-[#064E3B]' => $active,
                               'text-[#64748B]' => ! $active,
                           ])">
                            <x-ui.icon :name="$item['icon']" class="h-5 w-5" />
                            <span class="truncate">{{ __($item['label']) }}</span>
                        </a>
                    @endforeach
                    <a href="{{ route('ui-kit') }}"
                       class="@class([
                           'flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl px-1 text-[11px] font-medium',
                           'bg-emerald-50 text-[#064E3B]' => request()->routeIs('ui-kit'),
                           'text-[#64748B]' => ! request()->routeIs('ui-kit'),
                       ])">
                        <x-ui.icon name="swatch" class="h-5 w-5" />
                        <span>{{ __('UI Kit') }}</span>
                    </a>
                </div>
            </nav>

            <!-- Mobile sidebar drawer -->
            <div x-show="sidebarOpen" x-transition class="fixed inset-y-0 left-0 z-50 w-72 overflow-y-auto border-r border-white/10 bg-[#064E3B] text-emerald-50 lg:hidden" style="display: none;">
                <div class="flex h-16 items-center justify-between px-4">
                    <div class="flex items-center gap-2">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#F5B91B] text-sm font-extrabold text-[#064E3B]">EI</div>
                        <span class="text-sm font-semibold text-[#F5B91B]">{{ __('Equb & Idir Manager') }}</span>
                    </div>
                    <button @click="sidebarOpen = false" class="inline-flex h-11 w-11 items-center justify-center rounded-lg text-emerald-100 hover:bg-white/10" aria-label="{{ __('Close menu') }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <nav class="space-y-4 px-3 py-3">
                    @foreach ($grouped as $section => $items)
                        @if (count($items))
                            <div>
                                <div class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.16em] text-emerald-100/45">{{ $section }}</div>
                                <div class="space-y-1">
                                    @foreach ($items as $item)
                                        @php $active = request()->routeIs($item['route']); @endphp
                                        <a href="{{ route($item['route']) }}" @click="sidebarOpen = false"
                                           class="@class([
                                               'group relative flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium',
                                               'bg-white/10 text-white' => $active,
                                               'text-emerald-50/85 hover:bg-white/10' => ! $active,
                                           ])">
                                            @if ($active)
                                                <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-[#F5B91B]"></span>
                                            @endif
                                            <x-ui.icon :name="$item['icon']" class="h-5 w-5 shrink-0 {{ $active ? 'text-[#F5B91B]' : 'text-emerald-100/80 group-hover:text-[#F5B91B]' }}" />
                                            <span>{{ __($item['label']) }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </nav>
            </div>
        </div>
    </body>
</html>
