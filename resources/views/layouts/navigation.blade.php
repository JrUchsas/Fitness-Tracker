<nav x-data="{ open: false }" class="bg-[#0f0f10] border-b border-white/[0.08] sticky top-0 z-30">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f59e0b]/60 rounded-md">
                        <x-application-logo class="block" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden sm:-my-px sm:ms-10 sm:flex sm:items-stretch sm:gap-6 h-16">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-1 border-b-2 text-[14px] font-medium transition-colors duration-150 {{ request()->routeIs('dashboard') ? 'border-[#f59e0b] text-[#ededed]' : 'border-transparent text-[#85858b] hover:text-[#ededed]' }}">
                        <svg width="16" height="16" class="w-4 h-4 shrink-0 {{ request()->routeIs('dashboard') ? 'text-[#f59e0b]' : 'text-[#85858b]' }}" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="7" height="9" rx="1" />
                            <rect x="14" y="3" width="7" height="5" rx="1" />
                            <rect x="14" y="12" width="7" height="9" rx="1" />
                            <rect x="3" y="16" width="7" height="5" rx="1" />
                        </svg>
                        <span>{{ __('Dashboard') }}</span>
                    </a>
                    <a href="{{ route('workouts.index') }}" class="inline-flex items-center gap-2 px-1 border-b-2 text-[14px] font-medium transition-colors duration-150 {{ request()->routeIs('workouts.index') ? 'border-[#f59e0b] text-[#ededed]' : 'border-transparent text-[#85858b] hover:text-[#ededed]' }}">
                        <svg width="16" height="16" class="w-4 h-4 shrink-0 {{ request()->routeIs('workouts.index') ? 'text-[#f59e0b]' : 'text-[#85858b]' }}" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                            <rect x="9" y="3" width="6" height="4" rx="1" />
                            <path d="M9 12h6M9 16h4" />
                        </svg>
                        <span>{{ __('Workout History') }}</span>
                    </a>
                    <a href="{{ route('analytics') }}" class="inline-flex items-center gap-2 px-1 border-b-2 text-[14px] font-medium transition-colors duration-150 {{ request()->routeIs('analytics') ? 'border-[#f59e0b] text-[#ededed]' : 'border-transparent text-[#85858b] hover:text-[#ededed]' }}">
                        <svg width="16" height="16" class="w-4 h-4 shrink-0 {{ request()->routeIs('analytics') ? 'text-[#f59e0b]' : 'text-[#85858b]' }}" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M3 3v18h18" />
                            <path d="M7 14l4-4 4 3 5-6" />
                        </svg>
                        <span>{{ __('Analytics') }}</span>
                    </a>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button" class="inline-flex items-center gap-2.5 h-9 px-3 border border-white/[0.08] text-[13px] font-medium rounded-lg text-[#ededed] bg-[#19191b] hover:bg-[#232325] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f59e0b]/60 transition-colors duration-150 cursor-pointer">
                            <span class="w-6 h-6 rounded-md bg-[#232325] border border-white/[0.08] flex items-center justify-center text-[#a1a1a6] text-[11px] font-mono font-medium">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <span>{{ Auth::user()->name }}</span>
                            <svg width="14" height="14" class="w-3.5 h-3.5 text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-2">
                            <svg width="16" height="16" class="w-4 h-4 text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M20 21a8 8 0 0 0-16 0" />
                            </svg>
                            {{ __('Profile settings') }}
                        </x-dropdown-link>

                        <div class="border-t border-white/[0.08] my-1"></div>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();"
                                    class="!text-[#e5484d] hover:!bg-[#e5484d]/10 flex items-center gap-2">
                                <svg width="16" height="16" class="w-4 h-4 text-[#e5484d]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                    <polyline points="16 17 21 12 16 7" />
                                    <line x1="21" y1="12" x2="9" y2="12" />
                                </svg>
                                {{ __('Log out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button type="button" @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-[#85858b] hover:text-[#ededed] hover:bg-[#232325] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f59e0b]/60 transition-colors duration-150" aria-label="Toggle navigation menu">
                    <svg width="20" height="20" class="h-5 w-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#0f0f10] border-b border-white/[0.08] px-4 pt-2 pb-4">
        <div class="space-y-1">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 h-9 px-3 rounded-lg text-[14px] font-medium transition-colors duration-150 {{ request()->routeIs('dashboard') ? 'bg-[#232325] text-[#ededed] border border-white/[0.08]' : 'text-[#85858b] hover:bg-[#19191b] hover:text-[#ededed]' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('dashboard') ? 'text-[#f59e0b]' : 'text-[#85858b]' }}" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="9" rx="1" />
                    <rect x="14" y="3" width="7" height="5" rx="1" />
                    <rect x="14" y="12" width="7" height="9" rx="1" />
                    <rect x="3" y="16" width="7" height="5" rx="1" />
                </svg>
                <span>{{ __('Dashboard') }}</span>
            </a>
            <a href="{{ route('workouts.index') }}" class="flex items-center gap-2.5 h-9 px-3 rounded-lg text-[14px] font-medium transition-colors duration-150 {{ request()->routeIs('workouts.index') ? 'bg-[#232325] text-[#ededed] border border-white/[0.08]' : 'text-[#85858b] hover:bg-[#19191b] hover:text-[#ededed]' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('workouts.index') ? 'text-[#f59e0b]' : 'text-[#85858b]' }}" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                    <rect x="9" y="3" width="6" height="4" rx="1" />
                    <path d="M9 12h6M9 16h4" />
                </svg>
                <span>{{ __('Workout History') }}</span>
            </a>
            <a href="{{ route('analytics') }}" class="flex items-center gap-2.5 h-9 px-3 rounded-lg text-[14px] font-medium transition-colors duration-150 {{ request()->routeIs('analytics') ? 'bg-[#232325] text-[#ededed] border border-white/[0.08]' : 'text-[#85858b] hover:bg-[#19191b] hover:text-[#ededed]' }}">
                <svg class="w-4 h-4 {{ request()->routeIs('analytics') ? 'text-[#f59e0b]' : 'text-[#85858b]' }}" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M3 3v18h18" />
                    <path d="M7 14l4-4 4 3 5-6" />
                </svg>
                <span>{{ __('Analytics') }}</span>
            </a>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 mt-3 border-t border-white/[0.08]">
            <div class="flex items-center gap-3 px-3 mb-3">
                <div class="w-8 h-8 rounded-md bg-[#232325] border border-white/[0.08] flex items-center justify-center text-[#a1a1a6] text-[12px] font-mono font-medium">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="overflow-hidden">
                    <div class="font-medium text-[14px] text-[#ededed] truncate">{{ Auth::user()->name }}</div>
                    <div class="text-[12px] text-[#85858b] truncate">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="space-y-1">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 h-9 px-3 rounded-lg text-[14px] font-medium text-[#a1a1a6] hover:bg-[#19191b] hover:text-[#ededed] transition-colors duration-150">
                    <svg class="w-4 h-4 text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M20 21a8 8 0 0 0-16 0" />
                    </svg>
                    <span>{{ __('Profile settings') }}</span>
                </a>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2.5 h-9 px-3 rounded-lg text-[14px] font-medium text-[#e5484d] hover:bg-[#e5484d]/10 transition-colors duration-150 cursor-pointer">
                        <svg class="w-4 h-4 text-[#e5484d]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" y1="12" x2="9" y2="12" />
                        </svg>
                        <span>{{ __('Log out') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
