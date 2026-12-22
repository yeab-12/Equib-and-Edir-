<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'Equb & Idir Manager') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen overflow-x-hidden bg-stone-50 font-sans text-stone-900 antialiased">
        @php
            $demoRole = $demoRole ?? session('demo_role', 'super_admin');
            $roleLabels = \App\Support\DemoData::roles();
            $menuItems = \App\Support\DemoData::menuItems($demoRole);
            $notifications = \App\Support\DemoData::notifications();
            $currentUserName = auth()->user()->name ?? __('Demo User');
            $currentUserEmail = auth()->user()->email ?? 'demo@equb.test';
        @endphp

        <div x-data="{ sidebarOpen: false, openMenu: null, mobileRoleOpen: false, toggleMenu(name) { this.openMenu = this.openMenu === name ? null : name; }, closeMenus() { this.openMenu = null; this.mobileRoleOpen = false; } }" @keydown.escape.window="closeMenus(); sidebarOpen = false" class="min-h-screen overflow-x-hidden">
            <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-stone-900/40 lg:hidden" @click="sidebarOpen = false"></div>

            <aside class="fixed inset-y-0 left-0 z-40 hidden w-72 border-r border-emerald-900/10 bg-emerald-950 text-emerald-50 lg:flex lg:flex-col">
                <div class="flex h-16 shrink-0 items-center gap-3 border-b border-white/10 px-5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-400 text-sm font-extrabold text-emerald-950">EI</div>
                    <div class="min-w-0">
                        <div class="truncate text-sm font-semibold text-amber-300">{{ __('Equb & Idir Manager') }}</div>
                        <div class="truncate text-xs text-emerald-100/70">{{ __($roleLabels[$demoRole] ?? 'Member') }}</div>
                    </div>
                </div>

                <nav class="flex-1 overflow-y-auto px-3 py-3">
                    <div class="space-y-1">
                        @foreach ($menuItems as $item)
                            @php $active = request()->routeIs($item['route']); @endphp
                            <a href="{{ route($item['route']) }}"
                               class="@class([
                                   'group relative flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-medium transition',
                                   'bg-white/10 text-white' => $active,
                                   'text-emerald-50/85 hover:bg-white/10 hover:text-white' => ! $active,
                               ])">
                                @if ($active)
                                    <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-amber-400"></span>
                                @endif
                                <x-ui.icon :name="$item['icon']" class="h-5 w-5 shrink-0 {{ $active ? 'text-amber-300' : 'text-emerald-100/80 group-hover:text-amber-200' }}" />
                                <span class="truncate">{{ __($item['label']) }}</span>
                            </a>
                        @endforeach
                    </div>
                </nav>

                <div class="shrink-0 border-t border-white/10 px-3 py-3">
                    <a href="{{ route('ui-kit') }}" class="@class([
                        'group relative flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-medium transition',
                        'bg-white/10 text-white' => request()->routeIs('ui-kit'),
                        'text-emerald-50/85 hover:bg-white/10 hover:text-white' => ! request()->routeIs('ui-kit'),
                    ])">
                        @if (request()->routeIs('ui-kit'))
                            <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-amber-400"></span>
                        @endif
                        <x-ui.icon name="swatch" class="h-5 w-5 shrink-0 {{ request()->routeIs('ui-kit') ? 'text-amber-300' : 'text-emerald-100/80 group-hover:text-amber-200' }}" />
                        <span>{{ __('UI Kit') }}</span>
                    </a>
                </div>
            </aside>

            <div class="min-w-0 lg:pl-72">
                <header class="sticky top-0 z-30 border-b border-stone-200 bg-white/95 backdrop-blur">
                    <div class="flex min-h-16 items-center justify-between gap-3 px-4 py-2 sm:px-6">
                        <div class="flex min-w-0 items-center gap-3">
                            <button @click="sidebarOpen = !sidebarOpen" class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-stone-200 text-stone-600 hover:bg-stone-50 lg:hidden" aria-label="{{ __('Open menu') }}">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                            </button>
                            <div class="min-w-0 lg:hidden">
                                <div class="truncate text-sm font-bold text-emerald-800">{{ __('Equb & Idir Manager') }}</div>
                                <div class="truncate text-[11px] text-stone-500">{{ __($roleLabels[$demoRole] ?? 'Member') }}</div>
                            </div>

                            <div class="hidden lg:block">
                                <div class="inline-flex items-center gap-2 rounded-2xl border border-stone-200 bg-stone-50 p-1">
                                    <span class="px-2 text-[11px] font-semibold uppercase tracking-wide text-stone-500">{{ __('Demo role') }}</span>
                                    @foreach ($roleLabels as $roleKey => $roleLabel)
                                        <a href="{{ route('demo.role.switch', $roleKey) }}"
                                           class="@class([
                                               'inline-flex min-h-10 items-center rounded-xl px-3 text-xs font-semibold transition',
                                               'bg-emerald-700 text-white shadow-sm' => $demoRole === $roleKey,
                                               'text-stone-600 hover:bg-white hover:text-stone-900' => $demoRole !== $roleKey,
                                           ])">
                                            {{ __($roleLabel) }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <div class="relative hidden md:block" x-data="{q:'',results:[],open:false,loading:false,async search(){ if(this.q.trim().length < 2){ this.results=[]; this.open=false; return; } this.loading=true; try { const res = await fetch('{{ route('demo.search') }}?q=' + encodeURIComponent(this.q)); const data = await res.json(); this.results = data.results || []; this.open = true; } catch(e) { this.results = []; this.open = true; } this.loading=false; }}" @click.outside="open=false">
                                <label for="global-search" class="sr-only">{{ __('Search members') }}</label>
                                <input id="global-search" type="search" x-model="q" @input.debounce.300ms="search()" @focus="if(results.length) open=true" placeholder="{{ __('Search member or phone') }}" class="min-h-11 w-56 rounded-xl border-stone-200 bg-stone-50 px-3 py-2 text-sm focus:border-emerald-600 focus:ring-emerald-600 lg:w-72">
                                <div x-show="open" x-transition class="absolute right-0 z-50 mt-2 w-80 max-w-[calc(100vw-2rem)] rounded-2xl border border-stone-200 bg-white p-2 shadow-lg" style="display:none;">
                                    <div class="px-3 py-2 text-xs font-semibold uppercase tracking-wide text-stone-500">{{ __('Search results') }}</div>
                                    <template x-if="results.length === 0">
                                        <div class="px-3 py-3 text-sm text-stone-500">{{ __('No member found.') }}</div>
                                    </template>
                                    <template x-for="item in results" :key="item.phone + item.name">
                                        <a :href="item.url" class="block rounded-xl px-3 py-2 hover:bg-stone-50">
                                            <div class="text-sm font-medium text-stone-900" x-text="item.name"></div>
                                            <div class="text-xs text-stone-500"><span x-text="item.phone"></span> · <span x-text="item.group"></span></div>
                                        </a>
                                    </template>
                                </div>
                            </div>
                            <div class="hidden items-center rounded-xl border border-stone-200 bg-stone-50 p-1 sm:flex">
                                @foreach (config('app.supported_locales') as $code => $name)
                                    <a href="{{ route('language.switch', $code) }}"
                                       class="@class([
                                           'inline-flex min-h-10 items-center rounded-lg px-3 text-xs font-semibold transition',
                                           'bg-emerald-700 text-white shadow-sm' => app()->getLocale() === $code,
                                           'text-stone-600 hover:bg-white' => app()->getLocale() !== $code,
                                       ])">
                                        {{ $code === 'am' ? 'አማ' : 'EN' }}
                                    </a>
                                @endforeach
                            </div>

                            <div class="relative" @click.outside="if (openMenu === 'notif') openMenu = null">
                                <button @click="toggleMenu('notif')" class="relative inline-flex h-11 w-11 items-center justify-center rounded-xl border border-stone-200 bg-white text-stone-600 hover:bg-stone-50" aria-label="{{ __('Notifications') }}" aria-haspopup="true" :aria-expanded="openMenu === 'notif'">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 01-6 0"/></svg>
                                    <span class="absolute right-2 top-2 h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                                </button>
                                <div x-show="openMenu === 'notif'" x-transition class="absolute right-0 z-50 mt-2 w-80 max-w-[calc(100vw-2rem)] rounded-2xl border border-stone-200 bg-white p-2 shadow-lg" style="display: none;">
                                    <div class="px-3 py-2 text-sm font-semibold text-stone-900">{{ __('Notifications') }}</div>
                                    <div class="space-y-1">
                                        @foreach ($notifications as $note)
                                            <div class="rounded-xl px-3 py-2 hover:bg-stone-50">
                                                <div class="text-sm font-medium text-stone-800">{{ __($note['title']) }}</div>
                                                <div class="text-xs text-stone-500">{{ __($note['message']) }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="relative" @click.outside="if (openMenu === 'user') openMenu = null">
                                <button @click="toggleMenu('user')" class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-stone-200 bg-white px-3 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50" aria-haspopup="true" :aria-expanded="openMenu === 'user'">
                                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-800">{{ strtoupper(substr($currentUserName, 0, 1)) }}</span>
                                    <span class="hidden max-w-24 truncate sm:block">{{ $currentUserName }}</span>
                                    <svg class="h-4 w-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6"/></svg>
                                </button>
                                <div x-show="openMenu === 'user'" x-transition class="absolute right-0 z-50 mt-2 w-64 max-w-[calc(100vw-2rem)] rounded-2xl border border-stone-200 bg-white p-2 shadow-lg" style="display: none;">
                                    <div class="border-b border-stone-100 px-3 py-2">
                                        <div class="text-sm font-semibold text-stone-900">{{ $currentUserName }}</div>
                                        <div class="truncate text-xs text-stone-500">{{ $currentUserEmail }}</div>
                                    </div>
                                    <div class="py-1 sm:hidden">
                                        <div class="px-3 py-2 text-[11px] font-semibold uppercase tracking-wide text-stone-500">{{ __('Language') }}</div>
                                        <div class="flex gap-2 px-3 pb-2">
                                            @foreach (config('app.supported_locales') as $code => $name)
                                                <a href="{{ route('language.switch', $code) }}" class="@class(['inline-flex min-h-10 items-center rounded-lg px-3 text-xs font-semibold','bg-emerald-700 text-white' => app()->getLocale() === $code,'bg-stone-100 text-stone-700' => app()->getLocale() !== $code])">{{ $code === 'am' ? 'አማርኛ' : 'English' }}</a>
                                            @endforeach
                                        </div>
                                    </div>
                                    @auth
                                        <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-3 text-sm text-stone-700 hover:bg-stone-50">{{ __('Profile') }}</a>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="block min-h-11 w-full rounded-lg px-3 py-3 text-left text-sm text-stone-700 hover:bg-stone-50">{{ __('Log Out') }}</button>
                                        </form>
                                    @else
                                        <a href="{{ route('login') }}" class="block rounded-lg px-3 py-3 text-sm text-stone-700 hover:bg-stone-50">{{ __('Login') }}</a>
                                        <a href="{{ route('register') }}" class="block rounded-lg px-3 py-3 text-sm text-stone-700 hover:bg-stone-50">{{ __('Register') }}</a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-stone-200 bg-stone-50 px-4 py-2 lg:hidden">
                        <div class="relative" @click.outside="mobileRoleOpen = false">
                            <button @click="mobileRoleOpen = !mobileRoleOpen; openMenu = null" class="flex min-h-11 w-full items-center justify-between rounded-xl border border-stone-200 bg-white px-4 py-2 text-sm font-medium text-stone-700" aria-haspopup="true" :aria-expanded="mobileRoleOpen">
                                <span><span class="text-stone-500">{{ __('Demo role') }}:</span> <span class="font-semibold text-emerald-800">{{ __($roleLabels[$demoRole] ?? 'Member') }}</span></span>
                                <svg class="h-4 w-4 text-stone-400 transition" :class="mobileRoleOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6"/></svg>
                            </button>
                            <div x-show="mobileRoleOpen" x-transition class="absolute left-0 right-0 z-50 mt-2 max-w-full rounded-2xl border border-stone-200 bg-white p-2 shadow-lg" style="display: none;">
                                @foreach ($roleLabels as $roleKey => $roleLabel)
                                    <a href="{{ route('demo.role.switch', $roleKey) }}" class="@class(['flex min-h-11 items-center rounded-xl px-3 py-2 text-sm font-medium','bg-emerald-700 text-white' => $demoRole === $roleKey,'text-stone-700 hover:bg-stone-50' => $demoRole !== $roleKey])">
                                        {{ __($roleLabel) }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </header>

                @isset($header)
                    <div class="border-b border-stone-200 bg-white">
                        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </div>
                @endisset

                <main class="mx-auto min-w-0 max-w-7xl overflow-x-hidden px-4 py-5 pb-28 sm:px-6 lg:px-8 lg:pb-8">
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

                <footer class="border-t border-stone-200 bg-white px-4 py-4 pb-24 text-center text-xs text-stone-500 sm:px-6 lg:pb-4">
                    {{ __('Equb & Idir Manager - Demo version') }}
                </footer>
            </div>

            <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-stone-200 bg-white/95 px-2 pb-[calc(env(safe-area-inset-bottom)+0.5rem)] pt-2 backdrop-blur lg:hidden">
                <div class="mx-auto grid max-w-lg grid-cols-5 gap-1">
                    @foreach (array_slice($menuItems, 0, 4) as $item)
                        @php $active = request()->routeIs($item['route']); @endphp
                        <a href="{{ route($item['route']) }}"
                           class="@class([
                               'flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl px-1 text-[11px] font-medium',
                               'bg-emerald-50 text-emerald-800' => $active,
                               'text-stone-500' => ! $active,
                           ])">
                            <x-ui.icon :name="$item['icon']" class="h-5 w-5" />
                            <span class="truncate">{{ __($item['label']) }}</span>
                        </a>
                    @endforeach
                    <a href="{{ route('ui-kit') }}"
                       class="@class([
                           'flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl px-1 text-[11px] font-medium',
                           'bg-emerald-50 text-emerald-800' => request()->routeIs('ui-kit'),
                           'text-stone-500' => ! request()->routeIs('ui-kit'),
                       ])">
                        <x-ui.icon name="swatch" class="h-5 w-5" />
                        <span>{{ __('UI Kit') }}</span>
                    </a>
                </div>
            </nav>

            <div x-show="sidebarOpen" x-transition class="fixed inset-y-0 left-0 z-50 w-72 overflow-y-auto border-r border-emerald-900/10 bg-emerald-950 text-emerald-50 lg:hidden" style="display: none;">
                <div class="flex h-16 items-center justify-between px-4">
                    <div class="flex items-center gap-2">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-400 text-sm font-extrabold text-emerald-950">EI</div>
                        <span class="text-sm font-semibold text-amber-300">{{ __('Equb & Idir Manager') }}</span>
                    </div>
                    <button @click="sidebarOpen = false" class="rounded-lg p-2 text-emerald-100 hover:bg-white/10" aria-label="{{ __('Close menu') }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <nav class="space-y-1 px-3 py-3">
                    @foreach ($menuItems as $item)
                        @php $active = request()->routeIs($item['route']); @endphp
                        <a href="{{ route($item['route']) }}" @click="sidebarOpen = false"
                           class="@class([
                               'group relative flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium',
                               'bg-white/10 text-white' => $active,
                               'text-emerald-50/85 hover:bg-white/10' => ! $active,
                           ])">
                            @if ($active)
                                <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-amber-400"></span>
                            @endif
                            <x-ui.icon :name="$item['icon']" class="h-5 w-5 shrink-0 {{ $active ? 'text-amber-300' : 'text-emerald-100/80' }}" />
                            <span>{{ __($item['label']) }}</span>
                        </a>
                    @endforeach
                    <a href="{{ route('ui-kit') }}" @click="sidebarOpen = false" class="group relative flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-emerald-50/85 hover:bg-white/10">
                        <x-ui.icon name="swatch" class="h-5 w-5 shrink-0 text-emerald-100/80" />
                        <span>{{ __('UI Kit') }}</span>
                    </a>
                </nav>
            </div>
        </div>
    </body>
</html>
