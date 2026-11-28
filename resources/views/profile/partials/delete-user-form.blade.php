<section class="space-y-4" x-data="{ openDeleteModal: @js($errors->userDeletion->isNotEmpty()) }">
    <header class="pb-4 border-b border-white/[0.08]">
        <h2 class="text-[16px] font-medium text-[#e5484d] tracking-[-0.01em] flex items-center gap-2">
            <svg class="w-4 h-4 text-[#e5484d]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M3 6h18" />
                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
            </svg>
            {{ __('Delete account') }}
        </h2>

        <p class="text-[13px] text-[#85858b] mt-1">
            {{ __('Permanently remove your account, workout sessions, weight logs, and biometric settings.') }}
        </p>
    </header>

    <button
        type="button"
        @click="openDeleteModal = true"
        class="h-9 px-4 bg-[#e5484d]/10 hover:bg-[#e5484d] text-[#e5484d] hover:text-white border border-[#e5484d]/30 font-medium text-[13px] rounded-lg transition-colors duration-150 cursor-pointer"
    >
        {{ __('Delete account') }}
    </button>

    {{-- Delete Account Confirmation Modal Teleported to Body --}}
    <template x-teleport="body">
        <div
            x-show="openDeleteModal"
            x-cloak
            @click.self="openDeleteModal = false"
            @keydown.escape.window="openDeleteModal = false"
            class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6 bg-[#0f0f10]/85 backdrop-blur-sm overflow-y-auto"
            x-transition:enter="transition-opacity ease-[cubic-bezier(0.22,1,0.36,1)] duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
        >
            <div
                @click.stop
                class="bg-[#19191b] border border-white/[0.08] rounded-2xl p-6 max-w-lg w-full shadow-[0_16px_48px_rgba(0,0,0,0.55)] space-y-5 relative z-10 text-left my-auto"
            >
                <div class="flex items-center justify-between pb-3 border-b border-white/[0.08]">
                    <div class="flex items-center gap-2.5 text-[#e5484d] font-medium text-[16px]">
                        <svg class="w-5 h-5 text-[#e5484d] shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                            <line x1="12" y1="9" x2="12" y2="13" />
                            <line x1="12" y1="17" x2="12.01" y2="17" />
                        </svg>
                        <span>{{ __('Confirm account deletion') }}</span>
                    </div>
                    <button type="button" @click="openDeleteModal = false" class="text-[#85858b] hover:text-[#ededed] p-1 rounded-md transition-colors duration-150 cursor-pointer" aria-label="Close">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </button>
                </div>

                <p class="text-[13px] text-[#a1a1a6] leading-relaxed">
                    {{ __('This action is permanent and cannot be undone. Enter your current password to confirm deleting all workout records and biometric data.') }}
                </p>

                <form method="post" action="{{ route('profile.destroy') }}" class="space-y-4">
                    @csrf
                    @method('delete')

                    <div>
                        <label for="delete_password" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">
                            {{ __('Current password') }}
                        </label>

                        <input
                            id="delete_password"
                            name="password"
                            type="password"
                            class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#e5484d] focus:ring-1 focus:ring-[#e5484d] text-[14px] py-2.5 px-3 transition-colors duration-150"
                            placeholder="{{ __('Enter current password') }}"
                            required
                            autocomplete="current-password"
                        />

                        <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1.5" />
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-white/[0.08]">
                        <button
                            type="button"
                            @click="openDeleteModal = false"
                            class="h-9 px-4 bg-[#232325] hover:bg-[#2c2c30] border border-white/[0.08] text-[#ededed] text-[13px] font-medium rounded-lg cursor-pointer transition-colors duration-150"
                        >
                            {{ __('Cancel') }}
                        </button>

                        <button
                            type="submit"
                            class="h-9 px-4 bg-[#e5484d] hover:bg-[#dc3b40] text-white text-[13px] font-medium rounded-lg transition-colors duration-150 cursor-pointer"
                        >
                            {{ __('Delete account') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</section>
