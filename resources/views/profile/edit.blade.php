<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-[24px] sm:text-[28px] font-medium text-[#ededed] tracking-[-0.02em] leading-[1.15]">
                {{ __('Profile') }}
            </h1>
            <p class="text-[13px] text-[#a1a1a6] mt-1">
                Account information, biometric baseline, database backup, and security
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="bg-[#19191b] rounded-2xl border border-white/[0.08] p-6">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="bg-[#19191b] rounded-2xl border border-white/[0.08] p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-[16px] font-medium text-[#ededed]">Database backup</h2>
                        <p class="text-[13px] text-[#85858b] mt-1">Download your SQLite database file to back up or sync workouts locally.</p>
                    </div>
                    <a href="{{ route('export-db') }}" class="h-9 px-4 bg-[#232325] hover:bg-[#2c2c30] border border-white/[0.08] text-[#ededed] font-medium text-[13px] rounded-lg transition-colors duration-150 inline-flex items-center gap-2 shrink-0 self-start sm:self-auto">
                        <svg class="w-4 h-4 text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="7 10 12 15 17 10" />
                            <line x1="12" y1="15" x2="12" y2="3" />
                        </svg>
                        Download backup (.sqlite)
                    </a>
                </div>
            </div>

            <div class="bg-[#19191b] rounded-2xl border border-white/[0.08] p-6">
                @include('profile.partials.update-password-form')
            </div>

            <div class="bg-[#19191b] rounded-2xl border border-white/[0.08] p-6">
                @include('profile.partials.delete-user-form')
            </div>

        </div>
    </div>
</x-app-layout>
