<x-guest-layout>
    <div class="bg-[#19191b] border border-white/[0.08] p-6 sm:p-8 rounded-2xl">
        <div class="mb-5">
            <h2 class="text-[22px] font-medium text-[#ededed] tracking-[-0.015em]">Reset password</h2>
            <p class="text-[13px] text-[#a1a1a6] mt-1 leading-relaxed">
                {{ __('Enter your account email and we will send you a password reset link.') }}
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email address')" />
                <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
            </div>

            <div class="flex items-center justify-end pt-2">
                <x-primary-button class="w-full h-10">
                    {{ __('Email password reset link') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
