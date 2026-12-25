<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="__('Lottery draw')" :subtitle="__('Round 5 · Addis Unity Equb · Fully paid members only.')">
            <x-slot:actions>
                <x-ui.button :href="route('demo.draws.history')" variant="secondary">{{ __('Winner history') }}</x-ui.button>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    @php
        $names = json_encode(array_column($eligible, 'name'), JSON_UNESCAPED_UNICODE);
        $isAdmin = in_array($role, ['super_admin', 'group_admin', 'treasurer'], true);
    @endphp

    <div class="space-y-6"
        x-data="{
            names: {{ $names }},
            display: '{{ __('Ready') }}',
            winner: '',
            running: false,
            revealed: false,
            reduced: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
            muted: true,
            confirmOpen: false,
            cancelOpen: false,
            cancelReason: '',
            timers: [],
            startDraw() {
                if (this.running || this.names.length === 0) return;
                this.running = true;
                this.revealed = false;
                this.winner = '';
                // TODO backend: replace JS random with PHP random_int on the server
                const chosen = this.names[Math.floor(Math.random() * this.names.length)];
                if (this.reduced) {
                    this.display = chosen;
                    this.winner = chosen;
                    this.running = false;
                    this.revealed = true;
                    return;
                }
                let delay = 70;
                for (let step = 0; step < 22; step++) {
                    this.timers.push(setTimeout(() => {
                        this.display = this.names[Math.floor(Math.random() * this.names.length)];
                    }, delay));
                    delay += step * 18;
                }
                this.timers.push(setTimeout(() => {
                    this.display = chosen;
                    this.winner = chosen;
                    this.running = false;
                    this.revealed = true;
                }, delay + 220));
            },
            resetDraw() {
                this.timers.forEach(clearTimeout);
                this.timers = [];
                this.display = '{{ __('Ready') }}';
                this.winner = '';
                this.running = false;
                this.revealed = false;
            }
        }"
        @keydown.escape.window="confirmOpen = false; cancelOpen = false"
    >
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
            <x-ui.stat-card :label="__('Round')" :value="$draw['round']" :hint="__('Live draw')" />
            <x-ui.stat-card :label="__('Prize amount')" :value="$draw['amount']" :hint="__('Group fund')" />
            <x-ui.stat-card :label="__('Eligible members')" :value="(string) count($eligible)" :hint="__('Paid, not won')" />
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <div class="relative flex min-h-[60vh] flex-col items-center justify-center overflow-hidden rounded-3xl border border-emerald-900 bg-emerald-950 px-4 py-10 text-center text-white shadow-sm sm:min-h-[70vh]">
                    <template x-if="revealed">
                        <div class="pointer-events-none absolute inset-0" aria-hidden="true">
                            <template x-for="i in 28" :key="i">
                                <span class="absolute block h-3 w-2 animate-bounce rounded-sm"
                                    :style="`left:${(i * 37) % 100}%;top:${(i * 23) % 70}%;background:${i % 2 ? '#fbbf24' : '#34d399'};animation-delay:${(i % 7) * 90}ms`"></span>
                            </template>
                        </div>
                    </template>

                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-300">{{ __('Lottery draw') }}</p>
                    <p class="mt-3 text-lg text-emerald-100">{{ $draw['round'] }} · {{ $draw['group'] }}</p>
                    <h2 class="mt-6 break-words text-4xl font-black tracking-tight text-amber-300 sm:text-6xl lg:text-7xl"
                        :class="running ? 'opacity-80' : 'opacity-100'"
                        x-text="display">{{ __('Ready') }}</h2>
                    <p class="mt-4 text-sm text-emerald-200" x-show="running">{{ __('Names are rolling...') }}</p>
                    <p class="mt-4 text-lg font-semibold text-amber-300" x-show="revealed" x-cloak>
                        {{ __('Winner') }}: <span x-text="winner"></span>
                    </p>

                    <div class="mt-8 flex w-full max-w-lg flex-col gap-3 sm:flex-row sm:justify-center">
                        <button type="button" class="inline-flex min-h-12 items-center justify-center rounded-xl bg-[#F5B91B] px-6 text-base font-bold text-emerald-950 hover:bg-amber-300 disabled:opacity-50"
                            @click="startDraw()" :disabled="running">
                            <span x-text="revealed ? '{{ __('Draw again') }}' : '{{ __('Start Draw') }}'">{{ __('Start Draw') }}</span>
                        </button>
                        <button type="button" class="inline-flex min-h-12 items-center justify-center rounded-xl border border-white/30 px-6 text-sm font-semibold text-white hover:bg-white/10"
                            @click="muted = !muted">
                            <span x-text="muted ? '{{ __('Sound off') }}' : '{{ __('Sound on') }}'">{{ __('Sound off') }}</span>
                        </button>
                    </div>
                    <p class="mt-4 text-xs text-emerald-300">{{ __('Sound is muted by default. Reduced motion shows the result at once.') }}</p>

                    @if ($isAdmin)
                        <div class="mt-6 flex w-full max-w-lg flex-col gap-3 sm:flex-row sm:justify-center" x-show="revealed" x-cloak>
                            <button type="button" class="inline-flex min-h-12 items-center justify-center rounded-xl bg-emerald-600 px-6 text-sm font-bold text-white hover:bg-emerald-500"
                                @click="confirmOpen = true">{{ __('Confirm winner') }}</button>
                            <button type="button" class="inline-flex min-h-12 items-center justify-center rounded-xl border border-white/30 px-6 text-sm font-semibold text-white hover:bg-white/10"
                                @click="cancelOpen = true">{{ __('Cancel with reason') }}</button>
                        </div>
                    @endif
                </div>
            </div>

            <x-ui.card :title="__('Eligible members')" :subtitle="__('Fully paid and not yet won.')">
                <ul class="divide-y divide-stone-100">
                    @foreach($eligible as $member)
                        <li class="flex items-center justify-between gap-3 py-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-[#17211D]">{{ $member['name'] }}</p>
                                <p class="truncate text-xs text-[#64748B]">{{ $member['phone'] }}</p>
                            </div>
                            <x-ui.badge :status="$member['status']" />
                        </li>
                    @endforeach
                </ul>
            </x-ui.card>
        </div>

        @if ($isAdmin)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-stone-950/50 p-4" x-show="confirmOpen" x-cloak>
                <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl" @click.outside="confirmOpen = false">
                    <h3 class="text-lg font-bold text-[#17211D]">{{ __('Confirm winner') }}</h3>
                    <p class="mt-2 text-sm text-[#334155]">{{ __('This is a demo action. Nothing will be saved.') }}</p>
                    <form method="POST" action="{{ route('demo.draws.confirm') }}" class="mt-4 space-y-4">
                        @csrf
                        <input type="hidden" name="winner" x-bind:value="winner">
                        <input type="hidden" name="round" value="{{ $draw['round'] }}">
                        <p class="rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800" x-text="winner"></p>
                        <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                            <x-ui.button type="button" variant="secondary" @click="confirmOpen = false">{{ __('Back') }}</x-ui.button>
                            <x-ui.button type="submit">{{ __('Confirm (demo)') }}</x-ui.button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="fixed inset-0 z-50 flex items-center justify-center bg-stone-950/50 p-4" x-show="cancelOpen" x-cloak>
                <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl" @click.outside="cancelOpen = false">
                    <h3 class="text-lg font-bold text-[#17211D]">{{ __('Cancel with reason') }}</h3>
                    <form method="POST" action="{{ route('demo.draws.cancel') }}" class="mt-4 space-y-4">
                        @csrf
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-[#334155]" for="cancel-reason">{{ __('Reason') }}</label>
                            <textarea id="cancel-reason" name="reason" x-model="cancelReason" rows="3" required minlength="5"
                                class="w-full rounded-xl border-[#D7E1DB] text-sm shadow-sm focus:border-emerald-700 focus:ring-emerald-700"
                                placeholder="{{ __('Write the reason for cancelling this draw.') }}"></textarea>
                            @error('reason')
                                <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                            <x-ui.button type="button" variant="secondary" @click="cancelOpen = false">{{ __('Back') }}</x-ui.button>
                            <x-ui.button type="submit">{{ __('Cancel draw (demo)') }}</x-ui.button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
