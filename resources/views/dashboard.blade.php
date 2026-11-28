<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-[24px] sm:text-[28px] font-medium text-[#ededed] tracking-[-0.02em] leading-[1.15]">
                    {{ __('Dashboard') }}
                </h1>
                <p class="text-[13px] text-[#a1a1a6] mt-1">
                    Weekly volume, biometric benchmarks, and indoor session log
                </p>
            </div>

            {{-- Active Week Selector & Streak --}}
            <div class="flex flex-wrap items-center gap-3">
                <div class="h-9 px-3 rounded-lg bg-[#19191b] border border-white/[0.08] text-[13px] font-mono tabular-nums text-[#ededed] inline-flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#f59e0b]"></span>
                    <span>{{ $streakDays }} Day Streak</span>
                </div>

                <form method="GET" action="{{ route('dashboard') }}" class="inline-flex items-center">
                    <select name="week_offset" onchange="this.form.submit()" aria-label="Select week" class="h-9 pl-3 pr-8 bg-[#19191b] border border-white/[0.08] rounded-lg text-[13px] font-medium text-[#ededed] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 cursor-pointer transition-colors duration-150">
                        @foreach($weekOptions as $offset => $label)
                            <option value="{{ $offset }}" {{ $selectedWeekOffset == $offset ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="bg-[#19191b] border border-[#4cc38a]/30 text-[#ededed] px-4 py-3 rounded-xl flex items-center gap-3" role="alert">
                    <svg class="w-4 h-4 text-[#4cc38a] shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                    <span class="text-[13px] font-medium">{{ session('success') }}</span>
                </div>
            @endif

            {{-- Summary Telemetry Row --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">

                {{-- Card 1: Active Time --}}
                <div class="bg-[#19191b] p-5 rounded-2xl border border-white/[0.08] flex flex-col justify-between gap-4">
                    <div class="flex items-center justify-between">
                        <p class="text-[13px] text-[#a1a1a6]">Active time</p>
                        <svg class="w-4 h-4 text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <polyline points="12 7 12 12 15 14" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-[28px] font-medium leading-none text-[#ededed] tabular-nums">
                            @php
                                $hours = floor($weeklyTimeMinutes / 60);
                                $mins = $weeklyTimeMinutes % 60;
                            @endphp
                            @if($hours > 0)
                                {{ $hours }}<span class="text-[14px] font-mono text-[#85858b] ms-0.5">h</span> {{ $mins }}<span class="text-[14px] font-mono text-[#85858b] ms-0.5">m</span>
                            @else
                                {{ $mins }} <span class="text-[14px] font-mono text-[#85858b]">min</span>
                            @endif
                        </p>
                        <p class="mt-2 text-[12px] text-[#85858b]">Selected week total</p>
                    </div>
                </div>

                {{-- Card 2: Distance --}}
                <div class="bg-[#19191b] p-5 rounded-2xl border border-white/[0.08] flex flex-col justify-between gap-4">
                    <div class="flex items-center justify-between">
                        <p class="text-[13px] text-[#a1a1a6]">Distance logged</p>
                        <svg class="w-4 h-4 text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M3 17l6-6 4 4 8-8" />
                            <path d="M17 7h4v4" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-[28px] font-medium leading-none text-[#ededed] tabular-nums">
                            {{ number_format($weeklyDistanceKm, 2) }} <span class="text-[14px] font-mono text-[#85858b]">km</span>
                        </p>
                        <p class="mt-2 text-[12px] text-[#85858b]">Cycling and treadmill</p>
                    </div>
                </div>

                {{-- Card 3: Calories --}}
                <div class="bg-[#19191b] p-5 rounded-2xl border border-white/[0.08] flex flex-col justify-between gap-4">
                    <div class="flex items-center justify-between">
                        <p class="text-[13px] text-[#a1a1a6]">Calories burned</p>
                        <svg class="w-4 h-4 text-[#f59e0b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M12 3c.5 3.5 3 5.5 3 9a4.5 4.5 0 1 1-9 0c0-2 1-4 3-6 0 2 1.5 3 3 3V3z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-[28px] font-medium leading-none text-[#ededed] tabular-nums">
                            {{ number_format($weeklyCalories) }} <span class="text-[14px] font-mono text-[#85858b]">kcal</span>
                        </p>
                        <p class="mt-2 text-[12px] text-[#85858b]">Active energy output</p>
                    </div>
                </div>

                {{-- Card 4: Total Sessions --}}
                <div class="bg-[#19191b] p-5 rounded-2xl border border-white/[0.08] flex flex-col justify-between gap-4">
                    <div class="flex items-center justify-between">
                        <p class="text-[13px] text-[#a1a1a6]">Total workouts</p>
                        <svg class="w-4 h-4 text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M6 7v10M18 7v10M3 9v6M21 9v6M6 12h12" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-[28px] font-medium leading-none text-[#ededed] tabular-nums">
                            {{ $weeklyCount }} <span class="text-[14px] font-mono text-[#85858b]">{{ \Illuminate\Support\Str::plural('session', $weeklyCount) }}</span>
                        </p>
                        <p class="mt-2 text-[12px] text-[#85858b]">Completed this week</p>
                    </div>
                </div>

                {{-- Card 5: Body Weight --}}
                <div class="bg-[#19191b] p-5 rounded-2xl border border-white/[0.08] flex flex-col justify-between gap-4" x-data="{ openWeightModal: false }">
                    <div class="flex items-center justify-between">
                        <p class="text-[13px] text-[#a1a1a6]">Body weight</p>
                        <button type="button" @click="openWeightModal = true" class="w-7 h-7 bg-[#232325] hover:bg-[#2c2c30] border border-white/[0.08] rounded-md flex items-center justify-center text-[#ededed] cursor-pointer transition-colors duration-150" title="Log body weight">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M12 5v14M5 12h14" />
                            </svg>
                        </button>
                    </div>
                    <div>
                        <p class="text-[28px] font-medium leading-none text-[#ededed] tabular-nums">
                            {{ Auth::user()->weight_kg ? number_format(Auth::user()->weight_kg, 1) : '--' }} <span class="text-[14px] font-mono text-[#85858b]">kg</span>
                        </p>
                        <button type="button" @click="openWeightModal = true" class="mt-2 text-[12px] font-medium text-[#f59e0b] hover:text-[#fbbf24] cursor-pointer transition-colors duration-150">
                            Log weigh-in
                        </button>
                    </div>

                    {{-- Log Weight Modal --}}
                    <div x-show="openWeightModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0f0f10]/80 backdrop-blur-sm">
                        <div @click.away="openWeightModal = false" class="bg-[#19191b] border border-white/[0.08] rounded-2xl p-6 max-w-md w-full shadow-[0_16px_48px_rgba(0,0,0,0.55)] space-y-5">
                            <div class="flex items-center justify-between pb-3 border-b border-white/[0.08]">
                                <h3 class="text-[16px] font-medium text-[#ededed]">Log body weight</h3>
                                <button type="button" @click="openWeightModal = false" class="text-[#85858b] hover:text-[#ededed] p-1 rounded-md transition-colors duration-150 cursor-pointer" aria-label="Close">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>
                                </button>
                            </div>

                            <form action="{{ route('weight-logs.store') }}" method="POST" class="space-y-4">
                                @csrf
                                <div>
                                    <label class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Body weight (kg)</label>
                                    <input type="number" step="0.1" min="1" max="500" name="weight_kg" value="{{ Auth::user()->weight_kg }}" placeholder="72.5" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums" required />
                                </div>
                                <div>
                                    <label class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Date</label>
                                    <div class="relative flex items-center">
                                        <input id="weight_logged_date" type="text" name="logged_date" value="{{ date('d/m/Y') }}" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 pl-3 pr-10 cursor-pointer tabular-nums" required />
                                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-[#85858b]">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                                <line x1="16" y1="2" x2="16" y2="6" />
                                                <line x1="8" y1="2" x2="8" y2="6" />
                                                <line x1="3" y1="10" x2="21" y2="10" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Notes (optional)</label>
                                    <input type="text" name="notes" placeholder="Morning weigh-in" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3" />
                                </div>
                                <div class="flex justify-end gap-2 pt-3 border-t border-white/[0.08]">
                                    <button type="button" @click="openWeightModal = false" class="h-9 px-4 bg-[#232325] hover:bg-[#2c2c30] border border-white/[0.08] text-[#ededed] text-[13px] font-medium rounded-lg cursor-pointer transition-colors duration-150">Cancel</button>
                                    <button type="submit" class="h-9 px-4 bg-[#ededed] hover:bg-white text-[#141415] text-[13px] font-medium rounded-lg cursor-pointer transition-colors duration-150">Save entry</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Health & Biometric Metrics Card --}}
            <div class="bg-[#19191b] rounded-2xl border border-white/[0.08] p-6" x-data="{ openHealthModal: false }">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-5 border-b border-white/[0.08] gap-4">
                    <div>
                        <h2 class="text-[16px] font-medium text-[#ededed] tracking-[-0.01em]">
                            Health and biometric benchmarks
                        </h2>
                        <p class="text-[13px] text-[#85858b] mt-0.5">Calculated BMI, resting BMR, maintenance TDEE, and healthy weight span</p>
                    </div>
                    <button type="button" @click="openHealthModal = true" class="h-9 px-3.5 bg-[#232325] hover:bg-[#2c2c30] border border-white/[0.08] text-[#ededed] rounded-lg text-[13px] font-medium transition-colors duration-150 inline-flex items-center gap-2 cursor-pointer self-start sm:self-auto">
                        <svg class="w-4 h-4 text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M12 20h9" />
                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
                        </svg>
                        Update biometrics
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-5">
                    {{-- 1. BMI --}}
                    <div class="bg-[#141415] p-5 rounded-xl border border-white/[0.08] flex flex-col justify-between gap-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[13px] text-[#a1a1a6]">Body mass index</span>
                            @php $bmiCat = Auth::user()->bmi_category; @endphp
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-medium border {{ $bmiCat['class'] }}">
                                {{ $bmiCat['label'] }}
                            </span>
                        </div>
                        <div>
                            <p class="text-[28px] font-medium leading-none text-[#ededed] tabular-nums">
                                {{ Auth::user()->bmi ? number_format(Auth::user()->bmi, 1) : '--' }}
                                <span class="text-[13px] font-mono text-[#85858b]">kg/m²</span>
                            </p>
                            <p class="text-[12px] font-mono tabular-nums text-[#85858b] mt-2">
                                Height {{ Auth::user()->height_cm ? (Auth::user()->height_cm == round(Auth::user()->height_cm) ? number_format(Auth::user()->height_cm) : number_format(Auth::user()->height_cm, 1)).' cm' : 'Not set' }}
                            </p>
                        </div>
                        <div class="w-full bg-[#232325] h-1.5 rounded-full overflow-hidden flex">
                            <div class="bg-[#60a5fa] h-full w-[25%]" title="Underweight (<18.5)"></div>
                            <div class="bg-[#4cc38a] h-full w-[35%]" title="Normal (18.5-24.9)"></div>
                            <div class="bg-[#f59e0b] h-full w-[25%]" title="Overweight (25-29.9)"></div>
                            <div class="bg-[#e5484d] h-full w-[15%]" title="Obese (>=30)"></div>
                        </div>
                    </div>

                    {{-- 2. Resting BMR --}}
                    <div class="bg-[#141415] p-5 rounded-xl border border-white/[0.08] flex flex-col justify-between gap-4">
                        <span class="text-[13px] text-[#a1a1a6]">Resting BMR</span>
                        <div>
                            <p class="text-[28px] font-medium leading-none text-[#ededed] tabular-nums">
                                {{ Auth::user()->bmr ? number_format(Auth::user()->bmr) : '--' }}
                                <span class="text-[13px] font-mono text-[#85858b]">kcal/day</span>
                            </p>
                            <p class="text-[12px] text-[#85858b] mt-2">Baseline energy at rest</p>
                        </div>
                        <p class="text-[12px] font-mono text-[#85858b]">Mifflin-St Jeor equation</p>
                    </div>

                    {{-- 3. Maintenance TDEE --}}
                    <div class="bg-[#141415] p-5 rounded-xl border border-white/[0.08] flex flex-col justify-between gap-4">
                        <span class="text-[13px] text-[#a1a1a6]">Maintenance TDEE</span>
                        <div>
                            <p class="text-[28px] font-medium leading-none text-[#f59e0b] tabular-nums">
                                {{ Auth::user()->tdee ? number_format(Auth::user()->tdee) : '--' }}
                                <span class="text-[13px] font-mono text-[#85858b]">kcal/day</span>
                            </p>
                            <p class="text-[12px] text-[#85858b] mt-2">
                                Activity: <span class="text-[#a1a1a6]">{{ ucwords(str_replace('_', ' ', Auth::user()->activity_level ?? 'moderately_active')) }}</span>
                            </p>
                        </div>
                        <p class="text-[12px] font-mono text-[#85858b]">Daily maintenance target</p>
                    </div>

                    {{-- 4. Ideal Target Weight --}}
                    <div class="bg-[#141415] p-5 rounded-xl border border-white/[0.08] flex flex-col justify-between gap-4">
                        <span class="text-[13px] text-[#a1a1a6]">Target weight span</span>
                        @php $ideal = Auth::user()->ideal_weight_range; @endphp
                        <div>
                            <p class="text-[24px] font-medium leading-none text-[#ededed] tabular-nums">
                                @if($ideal)
                                    {{ $ideal['min'] }} – {{ $ideal['max'] }} <span class="text-[13px] font-mono text-[#85858b]">kg</span>
                                @else
                                    -- <span class="text-[13px] font-mono text-[#85858b]">kg</span>
                                @endif
                            </p>
                            <p class="text-[12px] text-[#85858b] mt-2">
                                Optimal midpoint: <span class="text-[#ededed] font-mono tabular-nums">{{ $ideal ? $ideal['ideal'].' kg' : 'Set height first' }}</span>
                            </p>
                        </div>
                        <p class="text-[12px] font-mono text-[#85858b]">BMI 18.5 – 24.9 span</p>
                    </div>
                </div>

                {{-- Update Health Profile Modal --}}
                <div x-show="openHealthModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0f0f10]/80 backdrop-blur-sm" x-transition:enter="transition-opacity ease-[cubic-bezier(0.22,1,0.36,1)] duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
                    <div @click.away="openHealthModal = false" class="bg-[#19191b] border border-white/[0.08] rounded-2xl p-6 max-w-lg w-full shadow-[0_16px_48px_rgba(0,0,0,0.55)] space-y-5">
                        <div class="flex items-center justify-between pb-3 border-b border-white/[0.08]">
                            <div>
                                <h3 class="text-[16px] font-medium text-[#ededed]">Update biometric profile</h3>
                                <p class="text-[12px] text-[#85858b] mt-0.5">Used to calculate BMI, BMR, and daily maintenance</p>
                            </div>
                            <button type="button" @click="openHealthModal = false" class="text-[#85858b] hover:text-[#ededed] p-1 rounded-md transition-colors duration-150 cursor-pointer" aria-label="Close">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <form action="{{ route('health-profile.update') }}" method="POST" class="space-y-4">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Height (cm)</label>
                                    <input type="number" step="any" name="height_cm" value="{{ Auth::user()->height_cm }}" min="50" max="300" placeholder="177.8" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums" required />
                                </div>
                                <div>
                                    <label class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Current weight (kg)</label>
                                    <input type="number" step="any" name="weight_kg" value="{{ Auth::user()->weight_kg }}" min="1" max="500" placeholder="72.5" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums" required />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Age (years)</label>
                                    <input type="number" step="1" pattern="\d*" name="age" value="{{ Auth::user()->age ?? 25 }}" min="1" max="120" placeholder="28" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums" required />
                                </div>
                                <div>
                                    <label class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Gender</label>
                                    <select name="gender" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3">
                                        <option value="Male" {{ Auth::user()->gender === 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ Auth::user()->gender === 'Female' ? 'selected' : '' }}>Female</option>
                                        <option value="Other" {{ Auth::user()->gender === 'Other' ? 'selected' : '' }}>Other</option>
                                        <option value="Prefer not to say" {{ Auth::user()->gender === 'Prefer not to say' ? 'selected' : '' }}>Prefer not to say</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Daily activity level</label>
                                <select name="activity_level" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3">
                                    <option value="sedentary" {{ (Auth::user()->activity_level ?? 'moderately_active') === 'sedentary' ? 'selected' : '' }}>Sedentary (Little or no exercise)</option>
                                    <option value="lightly_active" {{ (Auth::user()->activity_level ?? 'moderately_active') === 'lightly_active' ? 'selected' : '' }}>Lightly Active (1-3 days/week)</option>
                                    <option value="moderately_active" {{ (Auth::user()->activity_level ?? 'moderately_active') === 'moderately_active' ? 'selected' : '' }}>Moderately Active (3-5 days/week)</option>
                                    <option value="very_active" {{ (Auth::user()->activity_level ?? 'moderately_active') === 'very_active' ? 'selected' : '' }}>Very Active (6-7 days/week)</option>
                                    <option value="extra_active" {{ (Auth::user()->activity_level ?? 'moderately_active') === 'extra_active' ? 'selected' : '' }}>Extra Active (Hard physical job/training)</option>
                                </select>
                            </div>

                            <div class="flex justify-end gap-2 pt-3 border-t border-white/[0.08]">
                                <button type="button" @click="openHealthModal = false" class="h-9 px-4 bg-[#232325] hover:bg-[#2c2c30] border border-white/[0.08] text-[#ededed] text-[13px] font-medium rounded-lg cursor-pointer transition-colors duration-150">Cancel</button>
                                <button type="submit" class="h-9 px-4 bg-[#ededed] hover:bg-white text-[#141415] text-[13px] font-medium rounded-lg cursor-pointer transition-colors duration-150">Save biometrics</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Weekly Goals & Personal Records --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch" x-data="{ openGoalsModal: false }">

                {{-- Weekly Fitness Goals (7 Cols) --}}
                <div class="lg:col-span-7 bg-[#19191b] rounded-2xl border border-white/[0.08] p-6 h-full flex flex-col">
                    <div class="flex items-center justify-between mb-5 pb-4 border-b border-white/[0.08]">
                        <div>
                            <h2 class="text-[16px] font-medium text-[#ededed] tracking-[-0.01em]">Weekly targets</h2>
                            <p class="text-[13px] text-[#85858b] mt-0.5">Progress against your weekly training quotas</p>
                        </div>
                        <button type="button" @click="openGoalsModal = true" class="h-8 px-3 bg-[#232325] hover:bg-[#2c2c30] border border-white/[0.08] text-[#ededed] rounded-lg text-[12px] font-medium transition-colors duration-150 inline-flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M12 20h9" />
                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
                            </svg>
                            Edit goals
                        </button>
                    </div>

                    <div class="flex-1 flex flex-col justify-between gap-5">
                        @php
                            $minutesGoal = Auth::user()->weekly_minutes_goal ?? 150;
                            $minutesPercent = min(100, round(($weeklyTimeMinutes / $minutesGoal) * 100));
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-[13px] mb-2">
                                <span class="text-[#a1a1a6] font-medium">Active time</span>
                                <span class="font-mono tabular-nums text-[#ededed]">{{ $weeklyTimeMinutes }} / {{ $minutesGoal }} min <span class="text-[#85858b] ms-1">({{ $minutesPercent }}%)</span></span>
                            </div>
                            <div class="w-full bg-[#0f0f10] h-2 rounded-full overflow-hidden border border-white/[0.06]">
                                <div class="bg-[#ededed] h-full rounded-full transition-[width] duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]" style="width: {{ $minutesPercent }}%"></div>
                            </div>
                        </div>

                        @php
                            $caloriesGoal = Auth::user()->weekly_calories_goal ?? 2000;
                            $caloriesPercent = min(100, round(($weeklyCalories / $caloriesGoal) * 100));
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-[13px] mb-2">
                                <span class="text-[#a1a1a6] font-medium">Energy burned</span>
                                <span class="font-mono tabular-nums text-[#f59e0b]">{{ number_format($weeklyCalories) }} / {{ number_format($caloriesGoal) }} kcal <span class="text-[#85858b] ms-1">({{ $caloriesPercent }}%)</span></span>
                            </div>
                            <div class="w-full bg-[#0f0f10] h-2 rounded-full overflow-hidden border border-white/[0.06]">
                                <div class="bg-[#f59e0b] h-full rounded-full transition-[width] duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]" style="width: {{ $caloriesPercent }}%"></div>
                            </div>
                        </div>

                        @php
                            $workoutsGoal = Auth::user()->weekly_workouts_goal ?? 4;
                            $workoutsPercent = min(100, round(($weeklyCount / $workoutsGoal) * 100));
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-[13px] mb-2">
                                <span class="text-[#a1a1a6] font-medium">Workout sessions</span>
                                <span class="font-mono tabular-nums text-[#ededed]">{{ $weeklyCount }} / {{ $workoutsGoal }} sessions <span class="text-[#85858b] ms-1">({{ $workoutsPercent }}%)</span></span>
                            </div>
                            <div class="w-full bg-[#0f0f10] h-2 rounded-full overflow-hidden border border-white/[0.06]">
                                <div class="bg-[#4cc38a] h-full rounded-full transition-[width] duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]" style="width: {{ $workoutsPercent }}%"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Goals Edit Modal --}}
                    <div x-show="openGoalsModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0f0f10]/80 backdrop-blur-sm">
                        <div @click.away="openGoalsModal = false" class="bg-[#19191b] border border-white/[0.08] rounded-2xl p-6 max-w-md w-full shadow-[0_16px_48px_rgba(0,0,0,0.55)] space-y-5">
                            <div class="flex items-center justify-between pb-3 border-b border-white/[0.08]">
                                <h3 class="text-[16px] font-medium text-[#ededed]">Edit weekly goals</h3>
                                <button type="button" @click="openGoalsModal = false" class="text-[#85858b] hover:text-[#ededed] p-1 rounded-md transition-colors duration-150 cursor-pointer" aria-label="Close">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>
                                </button>
                            </div>

                            <form action="{{ route('goals.update') }}" method="POST" class="space-y-4">
                                @csrf
                                <div>
                                    <label class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Weekly active minutes goal</label>
                                    <input type="number" name="weekly_minutes_goal" value="{{ Auth::user()->weekly_minutes_goal ?? 150 }}" min="10" max="10000" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums" required />
                                </div>
                                <div>
                                    <label class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Weekly calories goal (kcal)</label>
                                    <input type="number" name="weekly_calories_goal" value="{{ Auth::user()->weekly_calories_goal ?? 2000 }}" min="100" max="100000" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums" required />
                                </div>
                                <div>
                                    <label class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Weekly sessions goal</label>
                                    <input type="number" name="weekly_workouts_goal" value="{{ Auth::user()->weekly_workouts_goal ?? 4 }}" min="1" max="100" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums" required />
                                </div>
                                <div class="flex justify-end gap-2 pt-3 border-t border-white/[0.08]">
                                    <button type="button" @click="openGoalsModal = false" class="h-9 px-4 bg-[#232325] hover:bg-[#2c2c30] border border-white/[0.08] text-[#ededed] text-[13px] font-medium rounded-lg cursor-pointer transition-colors duration-150">Cancel</button>
                                    <button type="submit" class="h-9 px-4 bg-[#ededed] hover:bg-white text-[#141415] text-[13px] font-medium rounded-lg cursor-pointer transition-colors duration-150">Save goals</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Personal Records (5 Cols) --}}
                <div class="lg:col-span-5 bg-[#19191b] rounded-2xl border border-white/[0.08] p-6 h-full flex flex-col">
                    <div class="mb-5 pb-4 border-b border-white/[0.08]">
                        <h2 class="text-[16px] font-medium text-[#ededed] tracking-[-0.01em]">Personal records</h2>
                        <p class="text-[13px] text-[#85858b] mt-0.5">All-time peak marks across logged sessions</p>
                    </div>

                    <div class="flex-1 grid grid-cols-2 gap-3">
                        <div class="bg-[#141415] p-4 rounded-xl border border-white/[0.08] space-y-1.5">
                            <span class="text-[12px] text-[#85858b] block">Max weight</span>
                            <p class="text-[20px] font-medium text-[#ededed] font-mono tabular-nums">
                                {{ number_format($personalRecords['maxWeight'], 1) }} <span class="text-[12px] text-[#85858b]">kg</span>
                            </p>
                        </div>

                        <div class="bg-[#141415] p-4 rounded-xl border border-white/[0.08] space-y-1.5">
                            <span class="text-[12px] text-[#85858b] block">Max distance</span>
                            <p class="text-[20px] font-medium text-[#ededed] font-mono tabular-nums">
                                {{ number_format($personalRecords['maxDistance'], 2) }} <span class="text-[12px] text-[#85858b]">km</span>
                            </p>
                        </div>

                        <div class="bg-[#141415] p-4 rounded-xl border border-white/[0.08] space-y-1.5">
                            <span class="text-[12px] text-[#85858b] block">Max calories</span>
                            <p class="text-[20px] font-medium text-[#f59e0b] font-mono tabular-nums">
                                {{ number_format($personalRecords['maxCalories']) }} <span class="text-[12px] text-[#85858b]">kcal</span>
                            </p>
                        </div>

                        <div class="bg-[#141415] p-4 rounded-xl border border-white/[0.08] space-y-1.5">
                            <span class="text-[12px] text-[#85858b] block">Max duration</span>
                            <p class="text-[20px] font-medium text-[#ededed] font-mono tabular-nums">
                                {{ $personalRecords['maxDuration'] }} <span class="text-[12px] text-[#85858b]">min</span>
                            </p>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Main Content Grid: Log Form + Recent Sessions --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch" x-data="workoutForm('{{ old('type', 'Indoor Cycling') }}', {{ old('duration_minutes', 30) }}, '{{ old('distance_km', '') }}', '{{ old('speed_kmh', '') }}', '{{ old('calories_burned', '') }}')">

                {{-- Form Section (5 Columns) --}}
                <div class="lg:col-span-5 bg-[#19191b] rounded-2xl border border-white/[0.08] p-6 h-full">
                    <div class="mb-5 pb-4 border-b border-white/[0.08]">
                        <h2 class="text-[16px] font-medium text-[#ededed] tracking-[-0.01em]">Log workout session</h2>
                        <p class="text-[13px] text-[#85858b] mt-0.5">Record your completed indoor activity</p>
                    </div>

                    <form action="{{ route('workouts.store') }}" method="POST" class="space-y-4">
                        @csrf

                        {{-- Exercise Type --}}
                        <div>
                            <label for="type" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Exercise type</label>
                            <select id="type" name="type" x-model="type" @change="onTypeChange()" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 transition-colors duration-150" required>
                                <option value="Indoor Cycling">Indoor Cycling</option>
                                <option value="Treadmill">Treadmill</option>
                                <option value="Heavyweight Training">Heavyweight Training</option>
                                <option value="Jump Rope">Jump Rope</option>
                                <option value="Yoga">Yoga</option>
                                <option value="Other">Other</option>
                            </select>
                            <x-input-error :messages="$errors->get('type')" class="mt-1.5" />
                        </div>

                        {{-- Duration & Date (2 cols) --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="duration_minutes" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Duration (min)</label>
                                <input id="duration_minutes" type="number" name="duration_minutes" x-model="duration" min="1" max="1440" placeholder="30" required class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums transition-colors duration-150" />
                                <x-input-error :messages="$errors->get('duration_minutes')" class="mt-1.5" />
                            </div>

                            <div>
                                <label for="workout_date" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Date &amp; time</label>
                                <div class="relative flex items-center">
                                    <input id="workout_date" type="text" name="workout_date" value="{{ old('workout_date', now()->format('d/m/Y H:i')) }}" required class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 pl-3 pr-9 transition-colors duration-150 cursor-pointer tabular-nums" />
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-[#85858b]">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                            <rect x="3" y="4" width="18" height="18" rx="2" />
                                            <line x1="16" y1="2" x2="16" y2="6" />
                                            <line x1="8" y1="2" x2="8" y2="6" />
                                            <line x1="3" y1="10" x2="21" y2="10" />
                                        </svg>
                                    </div>
                                </div>
                                <x-input-error :messages="$errors->get('workout_date')" class="mt-1.5" />
                            </div>
                        </div>

                        {{-- Conditional Cardio Fields: Indoor Cycling & Treadmill --}}
                        <template x-if="isCardio">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="distance_km" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Distance (km)</label>
                                    <input id="distance_km" type="number" step="0.01" min="0" max="999.99" name="distance_km" x-model="distance" placeholder="12.5" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums transition-colors duration-150" />
                                    <x-input-error :messages="$errors->get('distance_km')" class="mt-1.5" />
                                </div>

                                <div>
                                    <label for="speed_kmh" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Speed (km/h)</label>
                                    <input id="speed_kmh" type="number" step="0.1" min="0" max="200" name="speed_kmh" x-model="speed" placeholder="25.0" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums transition-colors duration-150" />
                                    <x-input-error :messages="$errors->get('speed_kmh')" class="mt-1.5" />
                                </div>
                            </div>
                        </template>

                        {{-- Conditional Heavyweight Training Fields --}}
                        <template x-if="type === 'Heavyweight Training'">
                            <div class="space-y-4">
                                <div>
                                    <label for="weight_kg" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Load (kg)</label>
                                    <input id="weight_kg" type="number" step="0.5" min="0" max="1000" name="weight_kg" value="{{ old('weight_kg') }}" placeholder="80.0" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums transition-colors duration-150" />
                                    <x-input-error :messages="$errors->get('weight_kg')" class="mt-1.5" />
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="sets" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Sets</label>
                                        <input id="sets" type="number" min="1" max="500" name="sets" value="{{ old('sets', 4) }}" placeholder="4" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums transition-colors duration-150" />
                                        <x-input-error :messages="$errors->get('sets')" class="mt-1.5" />
                                    </div>

                                    <div>
                                        <label for="reps" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Reps per set</label>
                                        <input id="reps" type="number" min="1" max="5000" name="reps" value="{{ old('reps', 12) }}" placeholder="12" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums transition-colors duration-150" />
                                        <x-input-error :messages="$errors->get('reps')" class="mt-1.5" />
                                    </div>
                                </div>
                            </div>
                        </template>

                        {{-- Conditional Jump Rope Fields --}}
                        <template x-if="type === 'Jump Rope'">
                            <div>
                                <label for="jumps_count" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Total jumps</label>
                                <input id="jumps_count" type="number" min="1" max="50000" name="jumps_count" value="{{ old('jumps_count') }}" placeholder="1200" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums transition-colors duration-150" />
                                <x-input-error :messages="$errors->get('jumps_count')" class="mt-1.5" />
                            </div>
                        </template>

                        {{-- Calories Input --}}
                        <div>
                            <label for="calories_burned" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Calories (kcal)</label>
                            <input id="calories_burned" type="number" min="0" max="20000" name="calories_burned" value="{{ old('calories_burned') }}" placeholder="250" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 tabular-nums transition-colors duration-150" />
                            <x-input-error :messages="$errors->get('calories_burned')" class="mt-1.5" />
                        </div>

                        {{-- Notes --}}
                        <div>
                            <label for="notes" class="block text-[13px] font-medium text-[#a1a1a6] mb-1.5">Notes (optional)</label>
                            <textarea id="notes" name="notes" rows="3" placeholder="Heart rate, splits, perceived effort" class="block w-full rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 text-[14px] py-2.5 px-3 transition-colors duration-150">{{ old('notes') }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-1.5" />
                        </div>

                        <div class="pt-1">
                            <button type="submit" class="w-full h-10 px-4 bg-[#ededed] hover:bg-white text-[#141415] font-medium text-[14px] rounded-lg shadow-[inset_0_1px_0_rgba(255,255,255,0.2)] active:scale-[0.98] transition-[background-color,transform] duration-150 inline-flex items-center justify-center gap-2 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="M12 5v14M5 12h14" />
                                </svg>
                                Save workout session
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Recent Workouts Table Section (7 Columns) --}}
                <div class="lg:col-span-7 bg-[#19191b] rounded-2xl border border-white/[0.08] p-6 h-full flex flex-col justify-between">
                    <div id="recent-workouts-container" data-ajax-pagination class="transition-opacity duration-150">
                        <div class="flex items-center justify-between mb-4 pb-4 border-b border-white/[0.08]">
                            <div>
                                <h2 class="text-[16px] font-medium text-[#ededed] tracking-[-0.01em]">Recent workouts</h2>
                                <p class="text-[13px] text-[#85858b] mt-0.5">Scrollable log of your latest sessions</p>
                            </div>
                            <a href="{{ route('workouts.index') }}" class="h-8 px-3 bg-[#232325] hover:bg-[#2c2c30] text-[#ededed] rounded-lg border border-white/[0.08] text-[12px] font-mono tabular-nums transition-colors duration-150 inline-flex items-center gap-1.5" title="View full workout history">
                                <span>{{ $workouts->total() }} Total Logged</span>
                                <svg class="w-3.5 h-3.5 text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </a>
                        </div>

                        @if($workouts->isEmpty())
                            <div class="text-center py-14 px-4 border border-dashed border-white/[0.08] rounded-xl bg-[#141415]">
                                <div class="w-10 h-10 bg-[#19191b] border border-white/[0.08] text-[#85858b] rounded-lg flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        <path d="M3 12h4l2.5-6 4 12 2.5-6h5" />
                                    </svg>
                                </div>
                                <h3 class="text-[15px] font-medium text-[#ededed]">No workouts logged yet</h3>
                                <p class="text-[13px] text-[#85858b] mt-1 max-w-sm mx-auto">Use the form on the left to record indoor cycling, treadmill, strength, jump rope, or yoga sessions.</p>
                            </div>
                        @else
                            <div class="overflow-x-auto overflow-y-auto max-h-[520px] custom-scrollbar pr-1">
                                <table class="w-full text-left border-collapse">
                                    <thead class="sticky top-0 z-10 bg-[#19191b]">
                                        <tr class="border-b border-white/[0.08] text-[12px] font-medium text-[#85858b]">
                                            <th class="pb-3 pr-3 font-medium">Activity</th>
                                            <th class="pb-3 px-3 font-medium">Date</th>
                                            <th class="pb-3 px-3 text-right font-medium">Duration</th>
                                            <th class="pb-3 px-3 text-right font-medium">Distance</th>
                                            <th class="pb-3 px-3 text-right font-medium">Calories</th>
                                            <th class="pb-3 pl-3 text-right font-medium">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-white/[0.06] text-[13px]">
                                        @foreach($workouts as $workout)
                                            @php
                                                $dotColors = [
                                                    'Indoor Cycling' => 'bg-[#60a5fa]',
                                                    'Treadmill' => 'bg-[#4cc38a]',
                                                    'Heavyweight Training' => 'bg-[#e5484d]',
                                                    'Jump Rope' => 'bg-[#f59e0b]',
                                                    'Yoga' => 'bg-[#a78bfa]',
                                                    'Other' => 'bg-[#85858b]',
                                                ];
                                                $dotClass = $dotColors[$workout->type] ?? $dotColors['Other'];
                                            @endphp
                                            <tr class="hover:bg-[#232325]/50 transition-colors duration-150">
                                                {{-- Activity & Details --}}
                                                <td class="py-3.5 pr-3 align-top">
                                                    <span class="inline-flex items-center gap-2 px-2.5 py-1 rounded-md text-[12px] font-medium bg-[#141415] border border-white/[0.08] text-[#ededed]">
                                                        <span class="w-1.5 h-1.5 rounded-full {{ $dotClass }} shrink-0"></span>
                                                        {{ $workout->type }}
                                                    </span>

                                                    @if($workout->type === 'Heavyweight Training' && ($workout->weight_kg || $workout->sets))
                                                        <p class="text-[12px] font-mono tabular-nums text-[#a1a1a6] mt-1.5">
                                                            @if($workout->weight_kg) {{ number_format($workout->weight_kg, 1) }} kg @endif
                                                            @if($workout->sets && $workout->reps) · {{ $workout->sets }} sets × {{ $workout->reps }} reps @endif
                                                        </p>
                                                    @elseif($workout->type === 'Jump Rope' && $workout->jumps_count)
                                                        <p class="text-[12px] font-mono tabular-nums text-[#a1a1a6] mt-1.5">
                                                            {{ number_format($workout->jumps_count) }} jumps
                                                        </p>
                                                    @elseif(in_array($workout->type, ['Indoor Cycling', 'Treadmill']) && $workout->speed_kmh)
                                                        <p class="text-[12px] font-mono tabular-nums text-[#85858b] mt-1.5">
                                                            {{ number_format($workout->speed_kmh, 1) }} km/h
                                                        </p>
                                                    @endif

                                                    @if($workout->notes)
                                                        <p class="text-[12px] text-[#85858b] mt-1 line-clamp-1 max-w-xs" title="{{ $workout->notes }}">
                                                            {{ $workout->notes }}
                                                        </p>
                                                    @endif
                                                </td>

                                                {{-- Date --}}
                                                <td class="py-3.5 px-3 align-top whitespace-nowrap font-mono tabular-nums">
                                                    <div class="text-[12px] text-[#ededed]">{{ $workout->workout_date->setTimezone('Asia/Dhaka')->format('d/m/Y') }}</div>
                                                    <div class="text-[11px] text-[#85858b] mt-0.5">{{ $workout->workout_date->setTimezone('Asia/Dhaka')->format('h:i A') }}</div>
                                                </td>

                                                {{-- Duration --}}
                                                <td class="py-3.5 px-3 align-top whitespace-nowrap text-right font-mono tabular-nums text-[#ededed]">
                                                    {{ $workout->duration_minutes }} <span class="text-[11px] text-[#85858b]">min</span>
                                                </td>

                                                {{-- Distance --}}
                                                <td class="py-3.5 px-3 align-top whitespace-nowrap text-right font-mono tabular-nums">
                                                    @if(in_array($workout->type, ['Indoor Cycling', 'Treadmill']) && $workout->distance_km)
                                                        <span class="text-[#ededed]">{{ number_format($workout->distance_km, 2) }}</span> <span class="text-[11px] text-[#85858b]">km</span>
                                                    @else
                                                        <span class="text-[#85858b]">—</span>
                                                    @endif
                                                </td>

                                                {{-- Calories --}}
                                                <td class="py-3.5 px-3 align-top whitespace-nowrap text-right font-mono tabular-nums">
                                                    @if($workout->calories_burned)
                                                        <span class="text-[#f59e0b]">{{ number_format($workout->calories_burned) }}</span> <span class="text-[11px] text-[#85858b]">kcal</span>
                                                    @else
                                                        <span class="text-[#85858b]">—</span>
                                                    @endif
                                                </td>

                                                {{-- Actions --}}
                                                <td class="py-3.5 pl-3 align-top text-right whitespace-nowrap">
                                                    <div class="inline-flex items-center justify-end gap-1">
                                                        <a href="{{ route('workouts.edit', $workout) }}" class="p-1.5 text-[#85858b] hover:text-[#ededed] hover:bg-[#232325] rounded-md transition-colors duration-150" title="Edit workout">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                                                <path d="M12 20h9" />
                                                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
                                                            </svg>
                                                        </a>
                                                        <form action="{{ route('workouts.destroy', $workout) }}" method="POST" onsubmit="return confirm('Delete this workout session?');" class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="p-1.5 text-[#85858b] hover:text-[#e5484d] hover:bg-[#e5484d]/10 rounded-md transition-colors duration-150 cursor-pointer" title="Delete workout">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                                                    <path d="M3 6h18" />
                                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                                                    <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- Pagination --}}
                            @if($workouts->hasPages())
                                <div class="mt-4 pt-3 border-t border-white/[0.08]">
                                    {{ $workouts->links() }}
                                </div>
                            @endif
                        @endif
                    </div>
                </div>

            </div>

        </div>
    </div>

    {{-- Interactive Form Alpine Component Script --}}
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('workoutForm', (initialType, initialDuration, initialDistance, initialSpeed, initialCalories) => ({
                type: initialType || 'Indoor Cycling',
                duration: initialDuration || 30,
                distance: initialDistance || '',
                speed: initialSpeed || '',
                calories: initialCalories || '',

                get isCardio() {
                    return ['Indoor Cycling', 'Treadmill'].includes(this.type);
                },

                onTypeChange() {
                    if (!this.isCardio) {
                        this.distance = '';
                        this.speed = '';
                    }
                }
            }));
        });

        document.addEventListener('DOMContentLoaded', () => {
            if (typeof flatpickr !== 'undefined') {
                flatpickr('#workout_date', {
                    enableTime: true,
                    dateFormat: 'd/m/Y H:i',
                    altInput: true,
                    altFormat: 'd/m/Y h:i K',
                    time_24hr: false,
                    closeOnSelect: true,
                    onChange: function(selectedDates, dateStr, instance) {
                        instance.close();
                    }
                });

                flatpickr('#weight_logged_date', {
                    dateFormat: 'd/m/Y',
                    altInput: true,
                    altFormat: 'd/m/Y',
                    closeOnSelect: true,
                    onChange: function(selectedDates, dateStr, instance) {
                        instance.close();
                    }
                });
            }
        });
    </script>
</x-app-layout>
