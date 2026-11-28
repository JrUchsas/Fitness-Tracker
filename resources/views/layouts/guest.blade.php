<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ trim(preg_replace('/^APP_NAME\s*=\s*/i', '', config('app.name', 'Fitness Tracker')), '"\' ') ?: 'Fitness Tracker' }} — Indoor Training Log</title>

        <style>
            @keyframes ftReveal { to { opacity: 1; } }
            html { background-color: #141415; color: #ededed; color-scheme: dark; }
            body { background-color: #141415; color: #ededed; margin: 0; opacity: 0; animation: ftReveal 0s 1.2s forwards; }
            [x-cloak] { display: none !important; }
            :where(svg) { width: 1rem; height: 1rem; }
        </style>
        <noscript><style>body { opacity: 1 !important; animation: none !important; }</style></noscript>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    </head>
    <body class="h-full bg-[#141415] text-[#ededed] antialiased selection:bg-[#f59e0b]/25 selection:text-[#ededed]">
        <div class="min-h-screen flex flex-col lg:flex-row">

            {{-- Left Column: Product Context --}}
            <div class="lg:w-1/2 bg-[#0f0f10] p-8 sm:p-12 lg:p-16 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-white/[0.08]">

                {{-- Brand --}}
                <div>
                    <a href="/" class="inline-flex items-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f59e0b]/60 rounded-md">
                        <x-application-logo />
                    </a>
                </div>

                {{-- Copy --}}
                <div class="my-10 lg:my-0 max-w-md space-y-4">
                    <h1 class="text-[32px] sm:text-[40px] font-medium text-[#ededed] leading-[1.12] tracking-[-0.025em]">
                        Every session, split, and weigh-in in one log
                    </h1>
                    <p class="text-[15px] text-[#a1a1a6] leading-relaxed">
                        Track indoor cycling, treadmill runs, heavyweight sets, jump rope, and yoga alongside weekly goals and biometric benchmarks.
                    </p>

                    <div class="pt-4 flex flex-wrap gap-2">
                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-[#19191b] border border-white/[0.08] text-[12px] text-[#a1a1a6]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#60a5fa]"></span>
                            Indoor Cycling
                        </span>
                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-[#19191b] border border-white/[0.08] text-[12px] text-[#a1a1a6]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#4cc38a]"></span>
                            Treadmill
                        </span>
                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-[#19191b] border border-white/[0.08] text-[12px] text-[#a1a1a6]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#e5484d]"></span>
                            Heavyweight
                        </span>
                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-[#19191b] border border-white/[0.08] text-[12px] text-[#a1a1a6]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#f59e0b]"></span>
                            Jump Rope
                        </span>
                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-[#19191b] border border-white/[0.08] text-[12px] text-[#a1a1a6]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#a78bfa]"></span>
                            Yoga
                        </span>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="text-[12px] text-[#85858b]">
                    &copy; {{ date('Y') }} Fitness Tracker
                </div>
            </div>

            {{-- Right Column: Form Container --}}
            <div class="lg:w-1/2 p-6 sm:p-12 lg:p-16 flex items-center justify-center bg-[#141415]">
                <div class="w-full max-w-md">
                    {{ $slot }}
                </div>
            </div>

        </div>
    </body>
</html>
