@props(['title', 'subtitle' => null])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between']) }}>
    <div class="min-w-0">
        <h1 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">{{ __($title) }}</h1>
        @if ($subtitle)
            <p class="mt-1 text-sm text-stone-500">{{ __($subtitle) }}</p>
        @endif
    </div>
    @if (trim($slot))
        <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:flex-wrap sm:items-center [&>*]:w-full sm:[&>*]:w-auto">
            {{ $slot }}
        </div>
    @endif
</div>
