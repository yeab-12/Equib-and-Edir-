@props(['label' => null, 'name' => null, 'options' => [], 'selected' => null])

<div {{ $attributes->only('class')->merge(['class' => 'space-y-1.5']) }}>
    @if ($label)
        <label @if($name) for="{{ $name }}" @endif class="block text-sm font-medium text-stone-700">{{ __($label) }}</label>
    @endif
    <select
        @if($name) id="{{ $name }}" name="{{ $name }}" @endif
        {{ $attributes->except('class')->merge(['class' => 'block w-full rounded-xl border-stone-300 bg-white px-4 py-3 text-sm text-stone-900 shadow-sm focus:border-emerald-600 focus:ring-emerald-600']) }}
    >
        @foreach ($options as $value => $optionLabel)
            <option value="{{ $value }}" @selected((string) $selected === (string) $value)>{{ __($optionLabel) }}</option>
        @endforeach
    </select>
</div>
