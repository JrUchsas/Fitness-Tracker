@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-[13px] text-[#4cc38a]']) }}>
        {{ $status }}
    </div>
@endif
