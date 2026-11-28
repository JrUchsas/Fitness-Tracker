@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-[13px] text-[#a1a1a6]']) }}>
    {{ $value ?? $slot }}
</label>
