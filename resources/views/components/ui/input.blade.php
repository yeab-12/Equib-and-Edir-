@props(['label' => null, 'name' => null, 'type' => 'text', 'value' => '', 'placeholder' => '', 'error' => null])

<div {{ $attributes->only('class')->merge(['class' => 'space-y-1.5']) }}>
    @if ($label)
        <label @if($name) for="{{ $name }}" @endif class="block text-sm font-medium text-[#334155]">{{ __($label) }}</label>
    @endif
    <input
        @if($name) id="{{ $name }}" name="{{ $name }}" @endif
        type="{{ $type }}"
        value="{{ $value }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->except('class')->merge(['class' => 'block w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm text-[#17211D] shadow-sm placeholder:text-stone-400 focus:border-[#059669] focus:ring-[#059669]']) }}
    >
    @if ($error)
        <p class="text-sm text-red-600">{{ $error }}</p>
    @endif
</div>
