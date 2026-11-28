<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-[24px] sm:text-[28px] font-medium text-[#ededed] tracking-[-0.02em] leading-[1.15]">
                    {{ __('Fitness Analytics') }}
                </h1>
                <p class="text-[13px] text-[#a1a1a6] mt-1">
                    Volume, calorie output, discipline split, and body weight trajectory
                </p>
            </div>
            {{-- Time Range Selector Dropdown --}}
            <form method="GET" action="{{ route('analytics') }}" class="inline-flex items-center">
                <select name="days" onchange="this.form.submit()" aria-label="Select time range" class="h-9 pl-3 pr-8 bg-[#19191b] border border-white/[0.08] rounded-lg text-[13px] font-medium text-[#ededed] focus:outline-none focus:border-[#f59e0b]/60 focus:ring-1 focus:ring-[#f59e0b]/60 cursor-pointer transition-colors duration-150">
                    @foreach($dayOptions as $daysCount => $label)
                        <option value="{{ $daysCount }}" {{ (string) $selectedDays === (string) $daysCount ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Metric Highlights Grid --}}
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4">
                <div class="bg-[#19191b] p-5 rounded-2xl border border-white/[0.08]">
                    <span class="text-[12px] text-[#85858b] block">Body weight</span>
                    <p class="text-[22px] font-medium text-[#ededed] mt-2 leading-none tabular-nums">
                        {{ $latestWeight ? number_format($latestWeight, 1) : '--' }} <span class="text-[12px] font-mono text-[#85858b]">kg</span>
                    </p>
                </div>

                <div class="bg-[#19191b] p-5 rounded-2xl border border-white/[0.08]">
                    <span class="text-[12px] text-[#85858b] block">Total workouts</span>
                    <p class="text-[22px] font-medium text-[#ededed] mt-2 leading-none tabular-nums">
                        {{ number_format($totalWorkouts) }} <span class="text-[12px] font-mono text-[#85858b]">{{ \Illuminate\Support\Str::plural('session', $totalWorkouts) }}</span>
                    </p>
                </div>

                <div class="bg-[#19191b] p-5 rounded-2xl border border-white/[0.08]">
                    <span class="text-[12px] text-[#85858b] block">Total energy</span>
                    <p class="text-[22px] font-medium text-[#f59e0b] mt-2 leading-none tabular-nums">
                        {{ number_format($totalCalories) }} <span class="text-[12px] font-mono text-[#85858b]">kcal</span>
                    </p>
                </div>

                <div class="bg-[#19191b] p-5 rounded-2xl border border-white/[0.08]">
                    <span class="text-[12px] text-[#85858b] block">Total distance</span>
                    <p class="text-[22px] font-medium text-[#ededed] mt-2 leading-none tabular-nums">
                        {{ number_format($totalDistance, 2) }} <span class="text-[12px] font-mono text-[#85858b]">km</span>
                    </p>
                </div>

                <div class="bg-[#19191b] p-5 rounded-2xl border border-white/[0.08]">
                    <span class="text-[12px] text-[#85858b] block">Heavyweight volume</span>
                    <p class="text-[22px] font-medium text-[#ededed] mt-2 leading-none tabular-nums">
                        {{ number_format($totalHeavyweightVolume) }} <span class="text-[12px] font-mono text-[#85858b]">kg</span>
                    </p>
                </div>

                <div class="bg-[#19191b] p-5 rounded-2xl border border-white/[0.08]">
                    <span class="text-[12px] text-[#85858b] block">Total jumps</span>
                    <p class="text-[22px] font-medium text-[#ededed] mt-2 leading-none tabular-nums">
                        {{ number_format($totalJumps) }} <span class="text-[12px] font-mono text-[#85858b]">reps</span>
                    </p>
                </div>
            </div>

            {{-- Charts Grid with Clear Hierarchy --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                {{-- Primary Chart: Daily Calories Burned (Full Width) --}}
                <div class="lg:col-span-12 bg-[#19191b] rounded-2xl border border-white/[0.08] p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-5 pb-4 border-b border-white/[0.08] gap-2">
                        <div>
                            <h2 class="text-[16px] font-medium text-[#ededed] tracking-[-0.01em]">Daily calories burned</h2>
                            <p class="text-[13px] text-[#85858b] mt-0.5">
                                {{ $selectedDays === 'all' ? 'Energy output in kcal across all logged days' : 'Energy output in kcal over the last '.$selectedDays.' days' }}
                            </p>
                        </div>
                        <span class="text-[12px] font-mono tabular-nums text-[#f59e0b]">kcal / day</span>
                    </div>
                    <div class="relative h-80 w-full">
                        <canvas id="caloriesChart"></canvas>
                    </div>
                </div>

                {{-- Chart 2: Daily Distance (7 Cols) --}}
                <div class="lg:col-span-7 bg-[#19191b] rounded-2xl border border-white/[0.08] p-6">
                    <div class="flex items-center justify-between mb-5 pb-4 border-b border-white/[0.08]">
                        <div>
                            <h2 class="text-[16px] font-medium text-[#ededed] tracking-[-0.01em]">Daily distance logged</h2>
                            <p class="text-[13px] text-[#85858b] mt-0.5">Indoor cycling and treadmill distance (km)</p>
                        </div>
                    </div>
                    <div class="relative h-64 w-full">
                        <canvas id="distanceChart"></canvas>
                    </div>
                </div>

                {{-- Chart 3: Activity Distribution (5 Cols) --}}
                <div class="lg:col-span-5 bg-[#19191b] rounded-2xl border border-white/[0.08] p-6">
                    <div class="flex items-center justify-between mb-5 pb-4 border-b border-white/[0.08]">
                        <div>
                            <h2 class="text-[16px] font-medium text-[#ededed] tracking-[-0.01em]">Activity distribution</h2>
                            <p class="text-[13px] text-[#85858b] mt-0.5">Sessions grouped by discipline</p>
                        </div>
                    </div>
                    <div class="relative h-64 w-full flex items-center justify-center">
                        <canvas id="distributionChart"></canvas>
                    </div>
                </div>

                {{-- Chart 4: Daily Active Duration (6 Cols) --}}
                <div class="lg:col-span-6 bg-[#19191b] rounded-2xl border border-white/[0.08] p-6">
                    <div class="flex items-center justify-between mb-5 pb-4 border-b border-white/[0.08]">
                        <div>
                            <h2 class="text-[16px] font-medium text-[#ededed] tracking-[-0.01em]">Daily active duration</h2>
                            <p class="text-[13px] text-[#85858b] mt-0.5">Minutes logged per day</p>
                        </div>
                    </div>
                    <div class="relative h-64 w-full">
                        <canvas id="durationChart"></canvas>
                    </div>
                </div>

                {{-- Chart 5: Body Weight Progression (6 Cols) --}}
                <div class="lg:col-span-6 bg-[#19191b] rounded-2xl border border-white/[0.08] p-6">
                    <div class="flex items-center justify-between mb-5 pb-4 border-b border-white/[0.08] gap-3">
                        <div>
                            <h2 class="text-[16px] font-medium text-[#ededed] tracking-[-0.01em]">Body weight progression</h2>
                            <p class="text-[13px] text-[#85858b] mt-0.5">Logged weigh-ins over time (kg)</p>
                        </div>
                        <span class="text-[12px] font-mono tabular-nums text-[#a1a1a6] shrink-0">
                            Net: <span class="{{ $weightChange <= 0 ? 'text-[#4cc38a]' : 'text-[#f59e0b]' }}">{{ $weightChange >= 0 ? '+'.$weightChange : $weightChange }} kg</span>
                        </span>
                    </div>
                    @if(empty($weightData))
                        <div class="h-64 w-full rounded-xl border border-dashed border-white/[0.08] bg-[#141415] flex flex-col items-center justify-center text-center p-6">
                            <p class="text-[14px] font-medium text-[#ededed]">No weigh-ins in this range</p>
                            <p class="text-[13px] text-[#85858b] mt-1 max-w-xs">
                                @if($selectedDays !== 'all')
                                    Switch to a longer window to view earlier entries, or log a weigh-in from the dashboard.
                                @else
                                    Log your first weigh-in from the dashboard to track body weight over time.
                                @endif
                            </p>
                            @if($selectedDays !== 'all')
                                <a href="{{ route('analytics', ['days' => 'all']) }}" class="mt-4 h-8 px-3 bg-[#232325] hover:bg-[#2c2c30] border border-white/[0.08] text-[#ededed] rounded-lg text-[12px] font-medium inline-flex items-center transition-colors duration-150">
                                    View all time
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="relative h-64 w-full">
                            <canvas id="weightChart"></canvas>
                        </div>
                    @endif
                </div>

            </div>

            {{-- Monthly Performance Comparison --}}
            <div class="bg-[#19191b] rounded-2xl border border-white/[0.08] p-6">
                <div class="flex items-center justify-between mb-5 pb-4 border-b border-white/[0.08]">
                    <div>
                        <h2 class="text-[16px] font-medium text-[#ededed] tracking-[-0.01em]">Monthly comparison</h2>
                        <p class="text-[13px] text-[#85858b] mt-0.5">{{ date('F Y') }} vs {{ now()->subMonth()->format('F Y') }}</p>
                    </div>
                    <span class="text-[12px] font-mono text-[#a1a1a6]">
                        {{ date('F Y') }}
                    </span>
                </div>

                @php
                    $mHrs = floor($monthlyGrowth['minutesCurrent'] / 60);
                    $mMns = $monthlyGrowth['minutesCurrent'] % 60;
                    $prevMonthName = $monthlyGrowth['prevMonthName'];
                    $currMonthName = $monthlyGrowth['currentMonthName'];

                    $formatPrevMinutes = $monthlyGrowth['minutesPrev'] >= 60
                        ? floor($monthlyGrowth['minutesPrev'] / 60).'h '.($monthlyGrowth['minutesPrev'] % 60).'m'
                        : $monthlyGrowth['minutesPrev'].' min';

                    $comparisonCards = [
                        [
                            'label' => 'Active time',
                            'valueHtml' => $mHrs > 0
                                ? $mHrs.'<span class="text-[13px] font-mono text-[#85858b] ms-0.5">h</span> '.$mMns.'<span class="text-[13px] font-mono text-[#85858b] ms-0.5">m</span>'
                                : $mMns.' <span class="text-[13px] font-mono text-[#85858b]">min</span>',
                            'valueClass' => 'text-[#ededed]',
                            'barClass' => 'bg-[#ededed]',
                            'curr' => $monthlyGrowth['minutesCurrent'],
                            'prev' => $monthlyGrowth['minutesPrev'],
                            'growth' => $monthlyGrowth['minutesGrowth'],
                            'currDelta' => '+'.$monthlyGrowth['minutesCurrent'].' min',
                            'prevFormatted' => $formatPrevMinutes,
                        ],
                        [
                            'label' => 'Calories burned',
                            'valueHtml' => number_format($monthlyGrowth['caloriesCurrent']).' <span class="text-[13px] font-mono text-[#85858b]">kcal</span>',
                            'valueClass' => 'text-[#f59e0b]',
                            'barClass' => 'bg-[#f59e0b]',
                            'curr' => $monthlyGrowth['caloriesCurrent'],
                            'prev' => $monthlyGrowth['caloriesPrev'],
                            'growth' => $monthlyGrowth['caloriesGrowth'],
                            'currDelta' => '+'.number_format($monthlyGrowth['caloriesCurrent']).' kcal',
                            'prevFormatted' => number_format($monthlyGrowth['caloriesPrev']).' kcal',
                        ],
                        [
                            'label' => 'Distance logged',
                            'valueHtml' => number_format($monthlyGrowth['distanceCurrent'], 2).' <span class="text-[13px] font-mono text-[#85858b]">km</span>',
                            'valueClass' => 'text-[#ededed]',
                            'barClass' => 'bg-[#4cc38a]',
                            'curr' => $monthlyGrowth['distanceCurrent'],
                            'prev' => $monthlyGrowth['distancePrev'],
                            'growth' => $monthlyGrowth['distanceGrowth'],
                            'currDelta' => '+'.number_format($monthlyGrowth['distanceCurrent'], 2).' km',
                            'prevFormatted' => number_format($monthlyGrowth['distancePrev'], 2).' km',
                        ],
                        [
                            'label' => 'Completed sessions',
                            'valueHtml' => $monthlyGrowth['sessionsCurrent'].' <span class="text-[13px] font-mono text-[#85858b]">'.\Illuminate\Support\Str::plural('session', $monthlyGrowth['sessionsCurrent']).'</span>',
                            'valueClass' => 'text-[#ededed]',
                            'barClass' => 'bg-[#ededed]',
                            'curr' => $monthlyGrowth['sessionsCurrent'],
                            'prev' => $monthlyGrowth['sessionsPrev'],
                            'growth' => $monthlyGrowth['sessionsGrowth'],
                            'currDelta' => '+'.$monthlyGrowth['sessionsCurrent'].' '.\Illuminate\Support\Str::plural('session', $monthlyGrowth['sessionsCurrent']),
                            'prevFormatted' => (string) $monthlyGrowth['sessionsPrev'],
                        ],
                    ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($comparisonCards as $card)
                        @php
                            $maxVal = max($card['curr'], $card['prev'], 1);
                            $currPct = $card['curr'] > 0 ? max(4, (int) round(($card['curr'] / $maxVal) * 100)) : 0;
                            $prevPct = $card['prev'] > 0 ? max(4, (int) round(($card['prev'] / $maxVal) * 100)) : 0;
                        @endphp
                        <div class="bg-[#141415] p-5 rounded-xl border border-white/[0.08] flex flex-col justify-between gap-4">
                            <div>
                                <span class="text-[13px] text-[#a1a1a6] block">{{ $card['label'] }}</span>
                                <p class="text-[24px] font-medium {{ $card['valueClass'] }} mt-2 leading-none tabular-nums">
                                    {!! $card['valueHtml'] !!}
                                </p>
                                <p class="text-[12px] font-mono tabular-nums mt-2">
                                    @if($card['growth'] !== null)
                                        <span class="{{ $card['growth'] >= 0 ? 'text-[#4cc38a]' : 'text-[#e5484d]' }}">{{ $card['growth'] >= 0 ? '+'.$card['growth'] : $card['growth'] }}%</span>
                                        <span class="text-[#85858b]">vs {{ $prevMonthName }} ({{ $card['prevFormatted'] }})</span>
                                    @elseif($card['curr'] > 0)
                                        <span class="text-[#4cc38a]">{{ $card['currDelta'] }}</span>
                                        <span class="text-[#85858b]">vs {{ $prevMonthName }} (0)</span>
                                    @elseif($card['prev'] > 0)
                                        <span class="text-[#a1a1a6]">No logs yet</span>
                                        <span class="text-[#85858b]">vs {{ $prevMonthName }} ({{ $card['prevFormatted'] }})</span>
                                    @else
                                        <span class="text-[#85858b]">No activity vs {{ $prevMonthName }}</span>
                                    @endif
                                </p>
                            </div>

                            {{-- 2px Comparison Bars --}}
                            <div class="space-y-1.5 pt-2 border-t border-white/[0.06]">
                                <div class="flex items-center gap-2">
                                    <span class="w-7 text-[10px] font-mono text-[#a1a1a6] shrink-0">{{ $currMonthName }}</span>
                                    <div class="flex-1 h-[2px] bg-[#232325] rounded-full overflow-hidden">
                                        <div class="h-full {{ $card['barClass'] }} rounded-full" style="width: {{ $currPct }}%"></div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="w-7 text-[10px] font-mono text-[#85858b] shrink-0">{{ $prevMonthName }}</span>
                                    <div class="flex-1 h-[2px] bg-[#232325] rounded-full overflow-hidden">
                                        <div class="h-full bg-[#52525b] rounded-full" style="width: {{ $prevPct }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    {{-- Chart.js Script --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            Chart.defaults.color = '#85858b';
            Chart.defaults.font.family = "'JetBrains Mono', ui-monospace, monospace";
            Chart.defaults.font.size = 11;

            const gridColor = 'rgba(237, 237, 237, 0.06)';
            const tooltipOptions = {
                backgroundColor: '#19191b',
                borderColor: 'rgba(237, 237, 237, 0.12)',
                borderWidth: 1,
                titleColor: '#ededed',
                bodyColor: '#a1a1a6',
                padding: 10,
                cornerRadius: 8
            };

            const labels = @json($dailyLabels);
            const caloriesData = @json($dailyCalories);
            const distanceData = @json($dailyDistance);
            const durationData = @json($dailyDuration);
            const typeBreakdown = @json($typeBreakdown);
            const weightLabels = @json($weightLabels);
            const weightData = @json($weightData);

            // Chart 1: Primary Calories Bar Chart (Accent Amber)
            const ctxCalories = document.getElementById('caloriesChart').getContext('2d');
            new Chart(ctxCalories, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Calories (kcal)',
                        data: caloriesData,
                        backgroundColor: '#f59e0b',
                        hoverBackgroundColor: '#fbbf24',
                        borderWidth: 0,
                        borderRadius: 4,
                        maxBarThickness: 32
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: tooltipOptions
                    },
                    scales: {
                        x: { grid: { display: false }, border: { color: gridColor } },
                        y: { grid: { color: gridColor }, border: { display: false }, beginAtZero: true }
                    }
                }
            });

            // Chart 2: Distance Line Chart (Muted Sage)
            const ctxDistance = document.getElementById('distanceChart').getContext('2d');
            new Chart(ctxDistance, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Distance (km)',
                        data: distanceData,
                        borderColor: '#4cc38a',
                        backgroundColor: 'rgba(76, 195, 138, 0.10)',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true,
                        pointBackgroundColor: '#4cc38a',
                        pointRadius: 3,
                        pointHoverRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: tooltipOptions
                    },
                    scales: {
                        x: { grid: { display: false }, border: { color: gridColor } },
                        y: { grid: { color: gridColor }, border: { display: false }, beginAtZero: true }
                    }
                }
            });

            // Chart 3: Activity Distribution Doughnut Chart
            const ctxDistribution = document.getElementById('distributionChart').getContext('2d');
            const typeLabels = typeBreakdown.map(item => item.type);
            const typeCounts = typeBreakdown.map(item => item.count);
            const colorMap = {
                'Indoor Cycling': '#60a5fa',
                'Treadmill': '#4cc38a',
                'Heavyweight Training': '#e5484d',
                'Jump Rope': '#f59e0b',
                'Yoga': '#a78bfa',
                'Other': '#85858b'
            };
            const sliceColors = typeLabels.map(t => colorMap[t] || '#85858b');

            new Chart(ctxDistribution, {
                type: 'doughnut',
                data: {
                    labels: typeLabels,
                    datasets: [{
                        data: typeCounts,
                        backgroundColor: sliceColors,
                        borderWidth: 2,
                        borderColor: '#19191b'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '66%',
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                boxWidth: 10,
                                boxHeight: 10,
                                padding: 14,
                                color: '#a1a1a6',
                                font: { family: "'Inter', sans-serif", size: 12 }
                            }
                        },
                        tooltip: tooltipOptions
                    }
                }
            });

            // Chart 4: Duration Bar Chart (Neutral Graphite)
            const ctxDuration = document.getElementById('durationChart').getContext('2d');
            new Chart(ctxDuration, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Duration (min)',
                        data: durationData,
                        backgroundColor: '#52525b',
                        hoverBackgroundColor: '#ededed',
                        borderWidth: 0,
                        borderRadius: 4,
                        maxBarThickness: 28
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: tooltipOptions
                    },
                    scales: {
                        x: { grid: { display: false }, border: { color: gridColor } },
                        y: { grid: { color: gridColor }, border: { display: false }, beginAtZero: true }
                    }
                }
            });

            // Chart 5: Weight Line Chart (Off-white)
            const weightCanvas = document.getElementById('weightChart');
            if (weightCanvas) {
                const ctxWeight = weightCanvas.getContext('2d');
                new Chart(ctxWeight, {
                    type: 'line',
                    data: {
                        labels: weightLabels,
                        datasets: [{
                            label: 'Body Weight (kg)',
                            data: weightData,
                            borderColor: '#ededed',
                            backgroundColor: 'rgba(237, 237, 237, 0.08)',
                            borderWidth: 2,
                            tension: 0.25,
                            fill: true,
                            pointBackgroundColor: '#ededed',
                            pointRadius: 3.5,
                            pointHoverRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: tooltipOptions
                        },
                        scales: {
                            x: { grid: { display: false }, border: { color: gridColor } },
                            y: { grid: { color: gridColor }, border: { display: false } }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>
