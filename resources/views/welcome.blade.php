<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Fitness Tracker — Indoor Training & Biometrics</title>

        <style>
            @keyframes ftReveal { to { opacity: 1; } }
            html { background-color: #141415; color: #ededed; color-scheme: dark; }
            body { background-color: #141415; color: #ededed; margin: 0; opacity: 0; animation: ftReveal 0s 1.2s forwards; }
            [x-cloak] { display: none !important; }
            :where(svg) { width: 1rem; height: 1rem; }
        </style>
        <noscript><style>body { opacity: 1 !important; animation: none !important; }</style></noscript>

        <!-- Scripts / Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    </head>
    <body class="h-full bg-[#141415] text-[#ededed] antialiased selection:bg-[#f59e0b]/25 selection:text-[#ededed]">
        <div class="min-h-screen flex flex-col justify-between bg-[#141415]">

            {{-- Top Navbar --}}
            <header class="sticky top-0 z-30 border-b border-white/[0.08] bg-[#0f0f10]/90 backdrop-blur-md">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                    <a href="/" class="flex items-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f59e0b]/60 rounded-md">
                        <x-application-logo />
                    </a>

                    <nav class="flex items-center gap-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ route('dashboard') }}" class="inline-flex items-center h-9 px-4 rounded-lg bg-[#ededed] hover:bg-white text-[#141415] font-medium text-[13px] shadow-[inset_0_1px_0_rgba(255,255,255,0.2)] transition-colors duration-150">
                                    Open dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="text-[13px] font-medium text-[#a1a1a6] hover:text-[#ededed] transition-colors duration-150 px-2 py-1.5">
                                    Log in
                                </a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="inline-flex items-center h-9 px-4 rounded-lg bg-[#ededed] hover:bg-white text-[#141415] font-medium text-[13px] shadow-[inset_0_1px_0_rgba(255,255,255,0.2)] transition-colors duration-150">
                                        Get started
                                    </a>
                                @endif
                            @endauth
                        @endif
                    </nav>
                </div>
            </header>

            {{-- Main Hero + Capabilities --}}
            <main class="flex-1">
                {{-- Scene Hero + Rising Product Preview --}}
                <section class="relative overflow-hidden border-b border-white/[0.08]">
                    {{-- Studio background scene on the right, masked softly into #141415 --}}
                    <div class="absolute inset-0 pointer-events-none select-none overflow-hidden" aria-hidden="true">
                        <img
                            src="{{ asset('images/hero-studio.jpg') }}"
                            alt=""
                            fetchpriority="high"
                            class="w-full h-full object-cover object-right opacity-80"
                        />
                        <div class="absolute inset-0 bg-gradient-to-r from-[#141415] via-[#141415]/80 to-transparent"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-[#141415] via-transparent to-[#141415]/60"></div>
                    </div>

                    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-24 lg:pt-28 pb-0">
                        {{-- Text block placed in the calm left studio space --}}
                        <div class="max-w-xl space-y-5">
                            <h1 class="text-[36px] sm:text-[48px] lg:text-[56px] font-medium text-[#ededed] tracking-[-0.03em] leading-[1.06]">
                                Log indoor training, track your output
                            </h1>

                            <p class="text-[16px] sm:text-[18px] text-[#a1a1a6] leading-[1.6] max-w-[34rem]">
                                Record indoor cycling, treadmill runs, heavyweight sets, jump rope, and yoga sessions alongside body weight, BMR, and weekly targets.
                            </p>

                            <div class="pt-2 flex flex-wrap items-center gap-3">
                                @auth
                                    <a href="{{ route('dashboard') }}" class="inline-flex items-center h-11 px-5 rounded-lg bg-[#ededed] hover:bg-white text-[#141415] font-medium text-[14px] shadow-[inset_0_1px_0_rgba(255,255,255,0.2)] active:scale-[0.98] transition-[background-color,transform] duration-150">
                                        Open dashboard
                                    </a>
                                @else
                                    <a href="{{ route('register') }}" class="inline-flex items-center h-11 px-5 rounded-lg bg-[#ededed] hover:bg-white text-[#141415] font-medium text-[14px] shadow-[inset_0_1px_0_rgba(255,255,255,0.2)] active:scale-[0.98] transition-[background-color,transform] duration-150">
                                        Get started
                                    </a>
                                    <a href="{{ route('login') }}" class="inline-flex items-center h-11 px-5 rounded-lg bg-[#19191b] hover:bg-[#232325] border border-white/[0.08] text-[#ededed] font-medium text-[14px] transition-colors duration-150">
                                        Log in
                                    </a>
                                @endauth
                            </div>
                        </div>

                        {{-- Product View rising from the bottom edge --}}
                        <div class="mt-14 sm:mt-16 rounded-t-2xl border border-b-0 border-white/[0.08] bg-[#19191b] shadow-[0_24px_64px_rgba(0,0,0,0.6)] overflow-hidden">
                            {{-- Window Chrome --}}
                            <div class="h-11 px-4 sm:px-6 border-b border-white/[0.08] bg-[#0f0f10] flex items-center justify-between">
                                <div class="flex items-center gap-2 text-[12px] font-mono text-[#85858b]">
                                    <span class="w-2 h-2 rounded-full bg-[#f59e0b]"></span>
                                    <span>Dashboard</span>
                                    <span class="text-[#85858b]/50">/</span>
                                    <span class="text-[#a1a1a6]">Current week</span>
                                </div>
                                <div class="flex items-center gap-4 text-[12px] font-mono tabular-nums text-[#a1a1a6]">
                                    <span>6 Day Streak</span>
                                    <span class="hidden sm:inline text-[#85858b]">TDEE 2,640 kcal</span>
                                </div>
                            </div>

                            {{-- Preview Body --}}
                            <div class="p-4 sm:p-6 space-y-5">
                                {{-- 4-stat telemetry strip --}}
                                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                                    <div class="bg-[#141415] border border-white/[0.08] rounded-xl p-4">
                                        <p class="text-[12px] text-[#85858b]">Active time</p>
                                        <p class="mt-1.5 text-[24px] sm:text-[28px] font-medium leading-none text-[#ededed] tabular-nums">
                                            4<span class="text-[13px] font-mono text-[#85858b] ms-0.5">h</span> 15<span class="text-[13px] font-mono text-[#85858b] ms-0.5">m</span>
                                        </p>
                                        <p class="mt-2 text-[12px] font-mono tabular-nums text-[#4cc38a]">85% of 300 min goal</p>
                                    </div>
                                    <div class="bg-[#141415] border border-white/[0.08] rounded-xl p-4">
                                        <p class="text-[12px] text-[#85858b]">Distance logged</p>
                                        <p class="mt-1.5 text-[24px] sm:text-[28px] font-medium leading-none text-[#ededed] tabular-nums">
                                            46.80 <span class="text-[13px] font-mono text-[#85858b]">km</span>
                                        </p>
                                        <p class="mt-2 text-[12px] font-mono text-[#85858b]">Cycling & treadmill</p>
                                    </div>
                                    <div class="bg-[#141415] border border-white/[0.08] rounded-xl p-4">
                                        <p class="text-[12px] text-[#85858b]">Calories burned</p>
                                        <p class="mt-1.5 text-[24px] sm:text-[28px] font-medium leading-none text-[#ededed] tabular-nums">
                                            1,840 <span class="text-[13px] font-mono text-[#85858b]">kcal</span>
                                        </p>
                                        <p class="mt-2 text-[12px] font-mono tabular-nums text-[#f59e0b]">92% of 2,000 kcal</p>
                                    </div>
                                    <div class="bg-[#141415] border border-white/[0.08] rounded-xl p-4">
                                        <p class="text-[12px] text-[#85858b]">Body weight</p>
                                        <p class="mt-1.5 text-[24px] sm:text-[28px] font-medium leading-none text-[#ededed] tabular-nums">
                                            72.4 <span class="text-[13px] font-mono text-[#85858b]">kg</span>
                                        </p>
                                        <p class="mt-2 text-[12px] font-mono tabular-nums text-[#4cc38a]">BMI 22.9 · Normal</p>
                                    </div>
                                </div>

                                {{-- Bottom Split: Calibrated Weekly Output Chart + Recent Sessions --}}
                                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                                    {{-- Weekly Output Chart --}}
                                    <div class="lg:col-span-7 bg-[#141415] border border-white/[0.08] rounded-xl p-4 sm:p-5">
                                        <div class="flex items-center justify-between mb-4">
                                            <div>
                                                <p class="text-[14px] font-medium text-[#ededed]">Daily energy output</p>
                                                <p class="text-[12px] text-[#85858b]">7-day kcal cadence</p>
                                            </div>
                                            <span class="text-[12px] font-mono tabular-nums text-[#f59e0b]">Today 420 kcal</span>
                                        </div>
                                        <div class="h-36 flex items-end gap-2 sm:gap-3 pt-4 border-b border-white/[0.08] pb-2">
                                            @php
                                                $previewBars = [
                                                    ['day' => 'Mon', 'h' => 54, 'kcal' => 310, 'active' => false],
                                                    ['day' => 'Tue', 'h' => 76, 'kcal' => 440, 'active' => false],
                                                    ['day' => 'Wed', 'h' => 28, 'kcal' => 160, 'active' => false],
                                                    ['day' => 'Thu', 'h' => 64, 'kcal' => 370, 'active' => false],
                                                    ['day' => 'Fri', 'h' => 0, 'kcal' => 0, 'active' => false],
                                                    ['day' => 'Sat', 'h' => 24, 'kcal' => 140, 'active' => false],
                                                    ['day' => 'Sun', 'h' => 74, 'kcal' => 420, 'active' => true],
                                                ];
                                            @endphp
                                            @foreach ($previewBars as $bar)
                                                <div class="flex-1 flex flex-col items-center justify-end h-full gap-1.5">
                                                    <div class="w-full flex items-end justify-center flex-1">
                                                        @if ($bar['h'] > 0)
                                                            <div
                                                                class="w-full max-w-[36px] rounded-t {{ $bar['active'] ? 'bg-[#f59e0b]' : 'bg-[#2a2a2e]' }}"
                                                                style="height: {{ $bar['h'] }}%"
                                                            ></div>
                                                        @else
                                                            <div class="w-full max-w-[36px] h-[2px] bg-white/[0.08] rounded-full"></div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="flex items-center gap-2 sm:gap-3 pt-2">
                                            @foreach ($previewBars as $bar)
                                                <div class="flex-1 text-center text-[11px] font-mono {{ $bar['active'] ? 'text-[#ededed]' : 'text-[#85858b]' }}">
                                                    {{ $bar['day'] }}
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    {{-- Recent Sessions --}}
                                    <div class="lg:col-span-5 bg-[#141415] border border-white/[0.08] rounded-xl p-4 sm:p-5 flex flex-col justify-between">
                                        <div class="flex items-center justify-between mb-3">
                                            <p class="text-[14px] font-medium text-[#ededed]">Recent sessions</p>
                                            <span class="text-[12px] font-mono text-[#85858b]">Last 3 entries</span>
                                        </div>
                                        <div class="divide-y divide-white/[0.08]">
                                            <div class="py-2.5 flex items-center justify-between gap-3">
                                                <div class="flex items-center gap-2.5 min-w-0">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-[#60a5fa] shrink-0"></span>
                                                    <div class="min-w-0">
                                                        <p class="text-[13px] font-medium text-[#ededed] truncate">Indoor Cycling</p>
                                                        <p class="text-[12px] font-mono tabular-nums text-[#85858b]">18.40 km · 24.5 km/h</p>
                                                    </div>
                                                </div>
                                                <div class="text-right font-mono tabular-nums shrink-0">
                                                    <p class="text-[13px] text-[#ededed]">45 min</p>
                                                    <p class="text-[11px] text-[#85858b]">420 kcal</p>
                                                </div>
                                            </div>

                                            <div class="py-2.5 flex items-center justify-between gap-3">
                                                <div class="flex items-center gap-2.5 min-w-0">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-[#e5484d] shrink-0"></span>
                                                    <div class="min-w-0">
                                                        <p class="text-[13px] font-medium text-[#ededed] truncate">Heavyweight Training</p>
                                                        <p class="text-[12px] font-mono tabular-nums text-[#85858b]">85.0 kg · 4 sets × 10 reps</p>
                                                    </div>
                                                </div>
                                                <div class="text-right font-mono tabular-nums shrink-0">
                                                    <p class="text-[13px] text-[#ededed]">50 min</p>
                                                    <p class="text-[11px] text-[#85858b]">310 kcal</p>
                                                </div>
                                            </div>

                                            <div class="py-2.5 flex items-center justify-between gap-3">
                                                <div class="flex items-center gap-2.5 min-w-0">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-[#4cc38a] shrink-0"></span>
                                                    <div class="min-w-0">
                                                        <p class="text-[13px] font-medium text-[#ededed] truncate">Treadmill</p>
                                                        <p class="text-[12px] font-mono tabular-nums text-[#85858b]">5.20 km · 9.8 km/h</p>
                                                    </div>
                                                </div>
                                                <div class="text-right font-mono tabular-nums shrink-0">
                                                    <p class="text-[13px] text-[#ededed]">32 min</p>
                                                    <p class="text-[11px] text-[#85858b]">360 kcal</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Capabilities Section --}}
                <section class="py-20 sm:py-24">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="max-w-xl mb-12">
                            <h2 class="text-[28px] sm:text-[34px] font-medium text-[#ededed] tracking-[-0.02em] leading-[1.15]">
                                Built around indoor sessions and biometrics
                            </h2>
                            <p class="text-[15px] text-[#a1a1a6] mt-3 leading-relaxed">
                                Six discipline logs, body composition formulas, and a single-file SQLite database you can export anytime.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-px bg-white/[0.08] border border-white/[0.08] rounded-2xl overflow-hidden">
                            <div class="bg-[#141415] p-6 space-y-3">
                                <svg class="w-[18px] h-[18px] text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <circle cx="5.5" cy="17.5" r="3.5" />
                                    <circle cx="18.5" cy="17.5" r="3.5" />
                                    <path d="M15 6a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-3 11.5V14l-3-3 4-3 2 3h2" />
                                </svg>
                                <h3 class="text-[15px] font-medium text-[#ededed]">Indoor Cycling</h3>
                                <p class="text-[14px] text-[#a1a1a6] leading-relaxed">Log stationary rides with distance, average speed, duration, and active calories.</p>
                            </div>

                            <div class="bg-[#141415] p-6 space-y-3">
                                <svg class="w-[18px] h-[18px] text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="M13 4v6l3 2" />
                                    <circle cx="12" cy="12" r="9" />
                                </svg>
                                <h3 class="text-[15px] font-medium text-[#ededed]">Treadmill Runs</h3>
                                <p class="text-[14px] text-[#a1a1a6] leading-relaxed">Record indoor runs with kilometers covered, pace in km/h, and exact session timestamps.</p>
                            </div>

                            <div class="bg-[#141415] p-6 space-y-3">
                                <svg class="w-[18px] h-[18px] text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="M6 7v10M18 7v10M3 9v6M21 9v6M6 12h12" />
                                </svg>
                                <h3 class="text-[15px] font-medium text-[#ededed]">Heavyweight Training</h3>
                                <p class="text-[14px] text-[#a1a1a6] leading-relaxed">Track weight lifted in kg, sets, reps per set, and cumulative training volume.</p>
                            </div>

                            <div class="bg-[#141415] p-6 space-y-3">
                                <svg class="w-[18px] h-[18px] text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="M3 12h4l2.5-6 4 12 2.5-6h5" />
                                </svg>
                                <h3 class="text-[15px] font-medium text-[#ededed]">Jump Rope &amp; Yoga</h3>
                                <p class="text-[14px] text-[#a1a1a6] leading-relaxed">Count total jumps for conditioning sets and log recovery or mobility duration.</p>
                            </div>

                            <div class="bg-[#141415] p-6 space-y-3">
                                <svg class="w-[18px] h-[18px] text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="M3 3v18h18" />
                                    <path d="M7 14l4-4 4 3 5-6" />
                                </svg>
                                <h3 class="text-[15px] font-medium text-[#ededed]">Biometrics &amp; Trends</h3>
                                <p class="text-[14px] text-[#a1a1a6] leading-relaxed">Compute BMI, Mifflin-St Jeor BMR, TDEE, weight progression, and month-over-month deltas.</p>
                            </div>

                            <div class="bg-[#141415] p-6 space-y-3">
                                <svg class="w-[18px] h-[18px] text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <rect x="4" y="11" width="16" height="10" rx="2" />
                                    <path d="M8 11V7a4 4 0 0 1 8 0v4" />
                                </svg>
                                <h3 class="text-[15px] font-medium text-[#ededed]">Private SQLite Storage</h3>
                                <p class="text-[14px] text-[#a1a1a6] leading-relaxed">Your training history lives in your own database with one-click .sqlite backup export.</p>
                            </div>
                        </div>
                    </div>
                </section>
            </main>

            {{-- Footer --}}
            <footer class="border-t border-white/[0.08] bg-[#0f0f10] py-6">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-[12px] text-[#85858b]">
                    <div>
                        <span class="text-[#ededed] font-medium">Fitness Tracker</span> &copy; {{ date('Y') }}
                    </div>
                    <div class="flex items-center gap-6">
                        @auth
                            <a href="{{ route('dashboard') }}" class="hover:text-[#ededed] transition-colors duration-150">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="hover:text-[#ededed] transition-colors duration-150">Log in</a>
                            <a href="{{ route('register') }}" class="hover:text-[#ededed] transition-colors duration-150">Register</a>
                        @endauth
                    </div>
                </div>
            </footer>

        </div>
    </body>
</html>
