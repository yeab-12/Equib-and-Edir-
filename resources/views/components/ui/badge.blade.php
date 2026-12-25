@props(['status' => 'PAID'])

@php
    $key = strtoupper(trim((string) $status));
    $classes = match (true) {
        in_array($key, ['COMPLETED', 'ACTIVE', 'APPROVED', 'PAID', 'SENT', 'CONFIRMED'], true) => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
        in_array($key, ['PENDING', 'PARTIAL', 'SCHEDULED'], true) => 'bg-amber-100 text-amber-800 ring-amber-200',
        in_array($key, ['LATE'], true) => 'bg-orange-100 text-orange-800 ring-orange-200',
        in_array($key, ['UNPAID', 'REJECTED', 'CANCELLED', 'FAILED'], true) => 'bg-red-100 text-red-800 ring-red-200',
        in_array($key, ['DRAFT', 'CLOSED', 'INACTIVE'], true) => 'bg-stone-100 text-[#334155] ring-stone-200',
        default => 'bg-stone-100 text-[#334155] ring-stone-200',
    };

    $label = strtoupper($key) === $key ? ucfirst(strtolower($key)) : (string) $status;
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset '.$classes]) }}>
    {{ __($label) }}
</span>
