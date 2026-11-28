<x-guest-layout>
    <div class="bg-[#19191b] border border-white/[0.08] p-6 sm:p-8 rounded-2xl">
        <div class="mb-5">
            <h2 class="text-[22px] font-medium text-[#ededed] tracking-[-0.015em]">Verify email</h2>
            <p class="text-[13px] text-[#a1a1a6] mt-1 leading-relaxed">
                {{ __('Check your inbox and open the verification link we emailed you. If it did not arrive, request another link below.') }}
            </p>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-4 font-medium text-[13px] text-[#4cc38a]">
                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
            </div>
        @endif

        <div class="mt-4 flex items-center justify-between gap-4">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <x-primary-button>
                    {{ __('Resend verification email') }}
                </x-primary-button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-[13px] text-[#a1a1a6] hover:text-[#ededed] transition-colors duration-150 cursor-pointer">
                    {{ __('Log out') }}
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
