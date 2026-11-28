<section>
    <header class="mb-5 pb-4 border-b border-white/[0.08]">
        <h2 class="text-[16px] font-medium text-[#ededed] tracking-[-0.01em]">
            {{ __('Profile & personal metrics') }}
        </h2>
        <p class="text-[13px] text-[#85858b] mt-1">
            {{ __('Update your name, email address, and biometric parameters used for BMI and TDEE.') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="name" :value="__('Full name')" />
                <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
            </div>

            <div>
                <x-input-label for="email" :value="__('Email address')" />
                <x-text-input id="email" name="email" type="email" class="mt-1.5 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
                <x-input-error class="mt-1.5" :messages="$errors->get('email')" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="mt-2">
                        <p class="text-[12px] text-[#a1a1a6]">
                            {{ __('Your email address is unverified.') }}

                            <button form="send-verification" class="underline text-[12px] text-[#f59e0b] hover:text-[#fbbf24]">
                                {{ __('Re-send verification email') }}
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-1.5 font-medium text-[12px] text-[#4cc38a]">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-1">
            <div>
                <x-input-label for="gender" :value="__('Gender')" />
                <select id="gender" name="gender" class="mt-1.5 block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 transition-colors duration-150">
                    <option value="" {{ old('gender', $user->gender) ? '' : 'selected' }}>Select gender</option>
                    <option value="Male" {{ old('gender', $user->gender) === 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender', $user->gender) === 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Other" {{ old('gender', $user->gender) === 'Other' ? 'selected' : '' }}>Other</option>
                    <option value="Prefer not to say" {{ old('gender', $user->gender) === 'Prefer not to say' ? 'selected' : '' }}>Prefer not to say</option>
                </select>
                <x-input-error class="mt-1.5" :messages="$errors->get('gender')" />
            </div>

            <div>
                <x-input-label for="age" :value="__('Age (years)')" />
                <x-text-input id="age" name="age" type="number" step="1" pattern="\d*" min="1" max="120" placeholder="25" class="mt-1.5 block w-full tabular-nums" :value="old('age', $user->age)" />
                <x-input-error class="mt-1.5" :messages="$errors->get('age')" />
            </div>

            <div>
                <x-input-label for="height_cm" :value="__('Height (cm)')" />
                <x-text-input id="height_cm" name="height_cm" type="number" step="any" min="50" max="300" placeholder="177.8" class="mt-1.5 block w-full tabular-nums" :value="old('height_cm', $user->height_cm)" />
                <x-input-error class="mt-1.5" :messages="$errors->get('height_cm')" />
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="weight_kg" :value="__('Body weight (kg)')" />
                <x-text-input id="weight_kg" name="weight_kg" type="number" step="any" min="1" max="500" placeholder="70.5" class="mt-1.5 block w-full tabular-nums" :value="old('weight_kg', $user->weight_kg)" />
                <x-input-error class="mt-1.5" :messages="$errors->get('weight_kg')" />
            </div>

            <div>
                <x-input-label for="activity_level" :value="__('Daily activity level')" />
                <select id="activity_level" name="activity_level" class="mt-1.5 block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 transition-colors duration-150">
                    <option value="sedentary" {{ old('activity_level', $user->activity_level ?? 'moderately_active') === 'sedentary' ? 'selected' : '' }}>Sedentary (Little or no exercise)</option>
                    <option value="lightly_active" {{ old('activity_level', $user->activity_level ?? 'moderately_active') === 'lightly_active' ? 'selected' : '' }}>Lightly Active (1-3 days/week)</option>
                    <option value="moderately_active" {{ old('activity_level', $user->activity_level ?? 'moderately_active') === 'moderately_active' ? 'selected' : '' }}>Moderately Active (3-5 days/week)</option>
                    <option value="very_active" {{ old('activity_level', $user->activity_level ?? 'moderately_active') === 'very_active' ? 'selected' : '' }}>Very Active (6-7 days/week)</option>
                    <option value="extra_active" {{ old('activity_level', $user->activity_level ?? 'moderately_active') === 'extra_active' ? 'selected' : '' }}>Extra Active (Hard physical job/training)</option>
                </select>
                <x-input-error class="mt-1.5" :messages="$errors->get('activity_level')" />
            </div>
        </div>

        <div class="flex items-center gap-4 pt-4 border-t border-white/[0.08]">
            <button type="submit" class="h-9 px-4 bg-[#ededed] hover:bg-white text-[#141415] font-medium text-[13px] rounded-lg shadow-[inset_0_1px_0_rgba(255,255,255,0.2)] active:scale-[0.98] transition-[background-color,transform] duration-150 cursor-pointer">
                {{ __('Save changes') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-[12px] font-medium text-[#4cc38a] flex items-center gap-1.5"
                >
                    <svg class="w-4 h-4 text-[#4cc38a]" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    {{ __('Profile details updated.') }}
                </p>
            @endif
        </div>
    </form>
</section>
