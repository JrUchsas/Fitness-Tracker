<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center h-9 px-4 bg-[#ededed] hover:bg-white text-[#141415] rounded-lg font-medium text-[13px] shadow-[inset_0_1px_0_rgba(255,255,255,0.2)] active:scale-[0.98] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f59e0b]/60 transition-[background-color,transform] duration-150 cursor-pointer']) }}>
    {{ $slot }}
</button>
