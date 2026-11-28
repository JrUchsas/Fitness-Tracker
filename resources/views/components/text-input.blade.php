@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 transition-colors duration-150']) }}>
