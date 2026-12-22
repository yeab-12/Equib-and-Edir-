@props(['label' => null, 'name' => null, 'type' => 'text', 'value' => '', 'placeholder' => '', 'error' => null])

<div {{ $attributes->only('class')->merge(['class' => 'space-y-1.5']) }}>
    @if ($label)
        <label @if($name) for="{{ $name }}" @endif class="block text-sm font-medium text-stone-700">{{ __($label) }}</label>
    @endif
    <input
        @if($name) id="{{ $name }}" name="{{ $name }}" @endif
        type="{{ $type }}"
        value="{{ $value }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->except('class')->merge(['class' => 'block w-full rounded-xl border-stone-300 bg-white px-4 py-3 text-sm text-stone-900 shadow-sm placeholder:text-stone-400 focus:border-emerald-600 focus:ring-emerald-600']) }}
    >
    @if ($error)
        <p class="text-sm text-red-600">{{ $error }}</p>
    @endif
</div>
