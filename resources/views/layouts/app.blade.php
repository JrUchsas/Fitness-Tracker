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

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

        <!-- Flatpickr Date Picker (DD/MM/YYYY Format) -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
        <script defer src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    </head>
    <body class="h-full bg-[#141415] text-[#ededed] antialiased selection:bg-[#f59e0b]/25 selection:text-[#ededed]">
        <div class="min-h-screen bg-[#141415] flex flex-col">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-[#0f0f10] border-b border-white/[0.08]">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-1">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
