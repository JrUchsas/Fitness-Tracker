<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center h-9 px-4 bg-[#232325] hover:bg-[#2c2c30] border border-white/[0.08] rounded-lg font-medium text-[13px] text-[#ededed] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f59e0b]/60 disabled:opacity-40 transition-colors duration-150 cursor-pointer']) }}>
    {{ $slot }}
</button>
