<x-guest-layout>
    <div class="bg-[#19191b] border border-white/[0.08] p-6 sm:p-8 rounded-2xl">
        <div class="mb-6">
            <h2 class="text-[22px] font-medium text-[#ededed] tracking-[-0.015em]">Create account</h2>
            <p class="text-[13px] text-[#a1a1a6] mt-1">Start logging your indoor sessions with Fitness Tracker.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- Name -->
            <div>
                <label for="name" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Full name</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#85858b]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M20 21a8 8 0 0 0-16 0" />
                        </svg>
                    </div>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Alex Mercer" class="block w-full pl-9 pr-3 py-2.5 bg-[#0f0f10] border border-white/[0.08] rounded-lg text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] transition-colors duration-150" />
                </div>
                <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
            </div>

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Email address</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#85858b]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <rect x="2" y="4" width="20" height="16" rx="2" />
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>
                    </div>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="you@example.com" class="block w-full pl-9 pr-3 py-2.5 bg-[#0f0f10] border border-white/[0.08] rounded-lg text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] transition-colors duration-150" />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#85858b]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <rect x="3" y="11" width="18" height="11" rx="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                    </div>
                    <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Minimum 8 characters" class="block w-full pl-9 pr-3 py-2.5 bg-[#0f0f10] border border-white/[0.08] rounded-lg text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] transition-colors duration-150" />
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Confirm password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#85858b]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                    </div>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Re-enter password" class="block w-full pl-9 pr-3 py-2.5 bg-[#0f0f10] border border-white/[0.08] rounded-lg text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] transition-colors duration-150" />
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full h-10 px-4 bg-[#ededed] hover:bg-white text-[#141415] font-medium text-[14px] rounded-lg shadow-[inset_0_1px_0_rgba(255,255,255,0.2)] active:scale-[0.98] transition-[background-color,transform] duration-150 cursor-pointer">
                    Create account
                </button>
            </div>
        </form>

        <div class="mt-6 pt-5 border-t border-white/[0.08] text-center text-[13px] text-[#85858b]">
            Already registered?
            <a href="{{ route('login') }}" class="font-medium text-[#ededed] hover:text-[#f59e0b] ms-1 transition-colors duration-150">
                Log in
            </a>
        </div>
    </div>
</x-guest-layout>
