<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center h-9 px-4 bg-[#e5484d] hover:bg-[#dc3b40] text-white rounded-lg font-medium text-[13px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#e5484d]/60 transition-colors duration-150 cursor-pointer']) }}>
    {{ $slot }}
</button>
