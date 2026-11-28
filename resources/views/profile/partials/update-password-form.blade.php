<section>
    <header class="mb-5 pb-4 border-b border-white/[0.08]">
        <h2 class="text-[16px] font-medium text-[#ededed] tracking-[-0.01em]">
            {{ __('Update password') }}
        </h2>

        <p class="text-[13px] text-[#85858b] mt-1">
            {{ __('Use a strong, unique password for your account.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" :value="__('Current password')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1.5 block w-full" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1.5" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="update_password_password" :value="__('New password')" />
                <x-text-input id="update_password_password" name="password" type="password" class="mt-1.5 block w-full" autocomplete="new-password" />
                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1.5" />
            </div>

            <div>
                <x-input-label for="update_password_password_confirmation" :value="__('Confirm new password')" />
                <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1.5 block w-full" autocomplete="new-password" />
                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1.5" />
            </div>
        </div>

        <div class="flex items-center gap-4 pt-4 border-t border-white/[0.08]">
            <button type="submit" class="h-9 px-4 bg-[#232325] hover:bg-[#2c2c30] border border-white/[0.08] text-[#ededed] font-medium text-[13px] rounded-lg transition-colors duration-150 cursor-pointer">
                {{ __('Update password') }}
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-[12px] font-medium text-[#4cc38a] flex items-center gap-1.5"
                >
                    <svg class="w-4 h-4 text-[#4cc38a]" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    {{ __('Password updated.') }}
                </p>
            @endif
        </div>
    </form>
</section>
