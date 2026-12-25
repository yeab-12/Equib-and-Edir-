@props(['headers' => []])

@php
    $customHead = isset($head) ? trim((string) $head) : '';
@endphp

<div {{ $attributes->merge(['class' => 'w-full max-w-full overflow-hidden rounded-2xl border border-[#E6EBE7] bg-white shadow-card']) }}>
    <div class="max-w-full overflow-x-auto overscroll-x-contain">
        <table class="min-w-full divide-y divide-[#E6EBE7] text-sm">
            @if ($customHead !== '')
                <thead class="bg-[#F7F9F7] text-[11px] font-semibold uppercase tracking-[0.08em] text-[#64748B]">
                    {{ $head }}
                </thead>
            @elseif (! empty($headers))
                <thead class="bg-[#F7F9F7]">
                    <tr>
                        @foreach ($headers as $header)
                            <th scope="col" class="whitespace-nowrap px-4 py-3.5 text-left text-[11px] font-semibold uppercase tracking-[0.08em] text-[#64748B]">
                                {{ __($header) }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
            @endif
            <tbody class="divide-y divide-stone-100 bg-white [&>tr:hover]:bg-stone-50/70 [&>tr>td]:whitespace-nowrap sm:[&>tr>td]:whitespace-normal">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>
