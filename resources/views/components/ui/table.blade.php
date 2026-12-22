@props(['headers' => []])

<div {{ $attributes->merge(['class' => 'w-full max-w-full overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm']) }}>
    <div class="max-w-full overflow-x-auto overscroll-x-contain">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            @if (! empty($headers))
                <thead class="bg-stone-50">
                    <tr>
                        @foreach ($headers as $header)
                            <th scope="col" class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                                {{ __($header) }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
            @endif
            <tbody class="divide-y divide-stone-100 bg-white [&>tr>td]:whitespace-nowrap sm:[&>tr>td]:whitespace-normal">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>
