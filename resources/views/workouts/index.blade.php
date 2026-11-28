<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-[24px] sm:text-[28px] font-medium text-[#ededed] leading-[1.15] tracking-[-0.02em]">
                    {{ __('Workout History') }}
                </h1>
                <p class="text-[13px] text-[#a1a1a6] mt-1">Complete log of recorded sessions, splits, and session notes</p>
            </div>
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="h-9 px-3.5 bg-[#19191b] hover:bg-[#232325] border border-white/[0.08] text-[#ededed] rounded-lg text-[13px] font-medium transition-colors duration-150 inline-flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#85858b]" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="m12 19-7-7 7-7" />
                        <path d="M19 12H5" />
                    </svg>
                    Back to dashboard
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Metric Highlights Strip --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-[#19191b] p-5 rounded-2xl border border-white/[0.08]">
                    <span class="text-[13px] text-[#a1a1a6] block">Total sessions</span>
                    <p class="text-[28px] font-medium text-[#ededed] mt-2 leading-none tabular-nums">{{ number_format($totalCount) }}</p>
                    <p class="text-[12px] text-[#85858b] mt-2">All-time recorded workouts</p>
                </div>

                <div class="bg-[#19191b] p-5 rounded-2xl border border-white/[0.08]">
                    <span class="text-[13px] text-[#a1a1a6] block">Active time</span>
                    <p class="text-[28px] font-medium text-[#ededed] mt-2 leading-none tabular-nums">
                        {{ $totalHours }} <span class="text-[14px] font-mono text-[#85858b]">hrs</span>
                    </p>
                    <p class="text-[12px] font-mono tabular-nums text-[#85858b] mt-2">{{ number_format($totalMinutes) }} total minutes</p>
                </div>

                <div class="bg-[#19191b] p-5 rounded-2xl border border-white/[0.08]">
                    <span class="text-[13px] text-[#a1a1a6] block">Energy burned</span>
                    <p class="text-[28px] font-medium text-[#f59e0b] mt-2 leading-none tabular-nums">
                        {{ number_format($totalCalories) }} <span class="text-[14px] font-mono text-[#85858b]">kcal</span>
                    </p>
                    <p class="text-[12px] text-[#85858b] mt-2">Cumulative energy output</p>
                </div>

                <div class="bg-[#19191b] p-5 rounded-2xl border border-white/[0.08]">
                    <span class="text-[13px] text-[#a1a1a6] block">Total distance</span>
                    <p class="text-[28px] font-medium text-[#ededed] mt-2 leading-none tabular-nums">
                        {{ number_format($totalDistance, 2) }} <span class="text-[14px] font-mono text-[#85858b]">km</span>
                    </p>
                    <p class="text-[12px] text-[#85858b] mt-2">Cycling and treadmill logs</p>
                </div>
            </div>

            {{-- Filters & Search --}}
            <div class="bg-[#19191b] rounded-2xl border border-white/[0.08] p-4 sm:p-5">
                <form action="{{ route('workouts.index') }}" method="GET" class="flex flex-col md:flex-row md:items-center justify-between gap-4">

                    {{-- Activity Filter Tabs --}}
                    <div class="flex flex-wrap items-center gap-1.5">
                        @php
                            $activities = [
                                'All' => 'All',
                                'Indoor Cycling' => 'Cycling',
                                'Treadmill' => 'Treadmill',
                                'Heavyweight Training' => 'Heavyweight',
                                'Jump Rope' => 'Jump Rope',
                                'Yoga' => 'Yoga',
                                'Other' => 'Other',
                            ];
                            $dotColors = [
                                'Indoor Cycling' => 'bg-[#60a5fa]',
                                'Treadmill' => 'bg-[#4cc38a]',
                                'Heavyweight Training' => 'bg-[#e5484d]',
                                'Jump Rope' => 'bg-[#f59e0b]',
                                'Yoga' => 'bg-[#a78bfa]',
                                'Other' => 'bg-[#85858b]',
                            ];
                        @endphp
                        @foreach($activities as $actKey => $actLabel)
                            @php $isActive = ($typeFilter == $actKey || (!$typeFilter && $actKey === 'All')); @endphp
                            <a href="{{ route('workouts.index', array_merge(request()->query(), ['type' => $actKey === 'All' ? null : $actKey, 'page' => null])) }}"
                               class="h-8 px-3 rounded-lg text-[13px] font-medium transition-colors duration-150 inline-flex items-center gap-1.5 {{ $isActive ? 'bg-[#ededed] text-[#141415]' : 'bg-[#141415] text-[#a1a1a6] hover:text-[#ededed] hover:bg-[#232325] border border-white/[0.08]' }}">
                                @if($actKey !== 'All')
                                    <span class="w-1.5 h-1.5 rounded-full {{ $dotColors[$actKey] ?? 'bg-[#85858b]' }}"></span>
                                @endif
                                {{ $actLabel }}
                            </a>
                        @endforeach
                    </div>

                    {{-- Search Input --}}
                    <div class="flex items-center gap-2 w-full md:w-auto">
                        @if($typeFilter)
                            <input type="hidden" name="type" value="{{ $typeFilter }}">
                        @endif
                        <div class="relative flex-1 md:w-64">
                            <input type="text" name="search" value="{{ $search }}" placeholder="Search" class="block w-full h-9 rounded-lg border border-white/[0.08] bg-[#0f0f10] text-[#ededed] placeholder-[#85858b] text-[13px] pl-9 pr-3 focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 transition-colors duration-150" />
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#85858b]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <circle cx="11" cy="11" r="8" />
                                    <path d="m21 21-4.3-4.3" />
                                </svg>
                            </div>
                        </div>
                        <button type="submit" class="h-9 px-3.5 bg-[#232325] hover:bg-[#2c2c30] border border-white/[0.08] text-[#ededed] rounded-lg text-[13px] font-medium transition-colors duration-150 cursor-pointer shrink-0">
                            Search
                        </button>
                        @if($search || $typeFilter)
                            <a href="{{ route('workouts.index') }}" class="h-9 w-9 bg-[#141415] hover:bg-[#232325] border border-white/[0.08] text-[#a1a1a6] hover:text-[#ededed] rounded-lg transition-colors duration-150 inline-flex items-center justify-center shrink-0" title="Reset filters">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Workouts List / Table Card --}}
            <div id="workouts-history-container" data-ajax-pagination class="bg-[#19191b] rounded-2xl border border-white/[0.08] p-6 space-y-5 transition-opacity duration-150">
                <div class="flex items-center justify-between pb-4 border-b border-white/[0.08]">
                    <div>
                        <h2 class="text-[16px] font-medium text-[#ededed] tracking-[-0.01em]">Logged activity sessions</h2>
                        <p class="text-[13px] text-[#85858b] mt-0.5 font-mono tabular-nums">Showing {{ $workouts->firstItem() ?? 0 }}–{{ $workouts->lastItem() ?? 0 }} of {{ $workouts->total() }} entries</p>
                    </div>
                    <span class="text-[12px] font-mono tabular-nums text-[#a1a1a6]">
                        {{ $workouts->total() }} workouts
                    </span>
                </div>

                @if($workouts->isEmpty())
                    <div class="text-center py-14 px-4 border border-dashed border-white/[0.08] rounded-xl bg-[#141415]">
                        <div class="w-10 h-10 bg-[#19191b] border border-white/[0.08] text-[#85858b] rounded-lg flex items-center justify-center mx-auto mb-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M3 12h4l2.5-6 4 12 2.5-6h5" />
                            </svg>
                        </div>
                        <h3 class="text-[15px] font-medium text-[#ededed]">No matching workouts found</h3>
                        <p class="text-[13px] text-[#85858b] mt-1 max-w-sm mx-auto">
                            @if($search || $typeFilter)
                                Clear your search filter or choose another discipline.
                            @else
                                No workout sessions have been logged yet.
                            @endif
                        </p>
                        <div class="mt-4">
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 h-9 px-4 bg-[#ededed] hover:bg-white text-[#141415] text-[13px] font-medium rounded-lg transition-colors duration-150">
                                Log workout
                            </a>
                        </div>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-white/[0.08] text-[12px] font-medium text-[#85858b]">
                                    <th class="pb-3 pr-4 font-medium">Activity &amp; splits</th>
                                    <th class="pb-3 px-4 font-medium">Date</th>
                                    <th class="pb-3 px-4 text-right font-medium">Duration</th>
                                    <th class="pb-3 px-4 text-right font-medium">Distance</th>
                                    <th class="pb-3 px-4 text-right font-medium">Calories</th>
                                    <th class="pb-3 px-4 font-medium">Notes</th>
                                    <th class="pb-3 pl-4 text-right font-medium">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/[0.06] text-[13px]">
                                @foreach($workouts as $workout)
                                    @php
                                        $dotClass = $dotColors[$workout->type] ?? $dotColors['Other'];
                                    @endphp
                                    <tr class="hover:bg-[#232325]/50 transition-colors duration-150">
                                        {{-- Activity & Metrics --}}
                                        <td class="py-4 pr-4 align-top">
                                            <span class="inline-flex items-center gap-2 px-2.5 py-1 rounded-md text-[12px] font-medium bg-[#141415] border border-white/[0.08] text-[#ededed]">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $dotClass }} shrink-0"></span>
                                                {{ $workout->type }}
                                            </span>

                                            @if($workout->type === 'Heavyweight Training' && ($workout->weight_kg || $workout->sets))
                                                <p class="text-[12px] font-mono tabular-nums text-[#a1a1a6] mt-1.5">
                                                    @if($workout->weight_kg) <span>{{ number_format($workout->weight_kg, 1) }} kg</span> @endif
                                                    @if($workout->sets && $workout->reps) <span class="text-[#85858b]">·</span> <span>{{ $workout->sets }} sets × {{ $workout->reps }} reps</span> @endif
                                                </p>
                                            @elseif($workout->type === 'Jump Rope' && $workout->jumps_count)
                                                <p class="text-[12px] font-mono tabular-nums text-[#a1a1a6] mt-1.5">
                                                    {{ number_format($workout->jumps_count) }} total jumps
                                                </p>
                                            @elseif(in_array($workout->type, ['Indoor Cycling', 'Treadmill']) && $workout->speed_kmh)
                                                <p class="text-[12px] font-mono tabular-nums text-[#85858b] mt-1.5">
                                                    {{ number_format($workout->speed_kmh, 1) }} km/h
                                                </p>
                                            @endif
                                        </td>

                                        {{-- Date & Time --}}
                                        <td class="py-4 px-4 align-top whitespace-nowrap font-mono tabular-nums">
                                            <div class="text-[12px] text-[#ededed]">{{ $workout->workout_date->setTimezone('Asia/Dhaka')->format('d M, Y') }}</div>
                                            <div class="text-[11px] text-[#85858b] mt-0.5">{{ $workout->workout_date->setTimezone('Asia/Dhaka')->format('h:i A') }}</div>
                                        </td>

                                        {{-- Duration --}}
                                        <td class="py-4 px-4 align-top whitespace-nowrap text-right font-mono tabular-nums text-[#ededed]">
                                            {{ $workout->duration_minutes }} <span class="text-[11px] text-[#85858b]">min</span>
                                        </td>

                                        {{-- Distance --}}
                                        <td class="py-4 px-4 align-top whitespace-nowrap text-right font-mono tabular-nums">
                                            @if(in_array($workout->type, ['Indoor Cycling', 'Treadmill']) && $workout->distance_km)
                                                <span class="text-[#ededed]">{{ number_format($workout->distance_km, 2) }}</span> <span class="text-[11px] text-[#85858b]">km</span>
                                            @else
                                                <span class="text-[#85858b]">—</span>
                                            @endif
                                        </td>

                                        {{-- Calories --}}
                                        <td class="py-4 px-4 align-top whitespace-nowrap text-right font-mono tabular-nums">
                                            @if($workout->calories_burned)
                                                <span class="text-[#f59e0b]">{{ number_format($workout->calories_burned) }}</span> <span class="text-[11px] text-[#85858b]">kcal</span>
                                            @else
                                                <span class="text-[#85858b]">—</span>
                                            @endif
                                        </td>

                                        {{-- Session Notes --}}
                                        <td class="py-4 px-4 align-top min-w-[220px]">
                                            @if($workout->notes)
                                                <p class="text-[13px] text-[#a1a1a6] leading-relaxed">{{ $workout->notes }}</p>
                                            @else
                                                <span class="text-[#85858b] text-[12px]">—</span>
                                            @endif
                                        </td>

                                        {{-- Actions --}}
                                        <td class="py-4 pl-4 align-top text-right whitespace-nowrap">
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
                        <div class="pt-4 border-t border-white/[0.08]">
                            {{ $workouts->links() }}
                        </div>
                    @endif
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
