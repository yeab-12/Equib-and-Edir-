@props(['label' => null, 'name' => null, 'options' => [], 'selected' => null])

<div {{ $attributes->only('class')->merge(['class' => 'space-y-1.5']) }}>
    @if ($label)
        <label @if($name) for="{{ $name }}" @endif class="block text-sm font-medium text-[#334155]">{{ __($label) }}</label>
    @endif
    <select
        @if($name) id="{{ $name }}" name="{{ $name }}" @endif
        {{ $attributes->except('class')->merge(['class' => 'block w-full rounded-xl border-[#D7E1DB] bg-white px-4 py-3 text-sm text-[#17211D] shadow-sm focus:border-[#059669] focus:ring-[#059669]']) }}
    >
        @foreach ($options as $value => $optionLabel)
            <option value="{{ $value }}" @selected((string) $selected === (string) $value)>{{ __($optionLabel) }}</option>
        @endforeach
    </select>
</div>
