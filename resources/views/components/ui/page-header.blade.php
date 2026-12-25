@props(['title', 'subtitle' => null])

@php
    $defaultActions = trim((string) $slot);
    $namedActions = isset($actions) ? trim((string) $actions) : '';
    $hasActions = $defaultActions !== '' || $namedActions !== '';
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between']) }}>
    <div class="min-w-0">
        <h1 class="text-2xl font-bold tracking-tight text-[#17211D] sm:text-3xl">{{ __($title) }}</h1>
        @if ($subtitle)
            <p class="mt-1.5 max-w-2xl text-sm text-[#64748B]">{{ __($subtitle) }}</p>
        @endif
    </div>
    @if ($hasActions)
        <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:flex-wrap sm:items-center [&>*]:w-full sm:[&>*]:w-auto">
            @if ($defaultActions !== '')
                {{ $slot }}
            @endif
            @if ($namedActions !== '')
                {{ $actions }}
            @endif
        </div>
    @endif
</div>
