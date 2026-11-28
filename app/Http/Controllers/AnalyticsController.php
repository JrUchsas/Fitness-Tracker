<?php

namespace App\Http\Controllers;

use App\Models\Workout;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    /**
     * Display analytics and graphical charts for workout statistics.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $allWorkouts = $user->workouts()->get();
        $allWeightLogs = $user->weightLogs()->orderBy('logged_date', 'asc')->orderBy('id', 'asc')->get();

        // Available day range options
        $dayOptions = [
            7 => 'Last 7 Days',
            14 => 'Last 14 Days',
            30 => 'Last 30 Days (1 Month)',
            60 => 'Last 60 Days (2 Months)',
            90 => 'Last 90 Days (3 Months)',
            180 => 'Last 180 Days (6 Months)',
            365 => 'Last 365 Days (1 Year)',
            'all' => 'All Time',
        ];

        $requestedDays = $request->query('days');
        if ($requestedDays === null) {
            $defaultCutoff = now()->subDays(13)->startOfDay();
            $hasRecentWorkouts = $allWorkouts->contains(fn (Workout $w): bool => $w->workout_date >= $defaultCutoff);
            $hasRecentWeights = $allWeightLogs->contains(fn ($log): bool => $log->logged_date >= $defaultCutoff->copy()->startOfDay());

            if (! $hasRecentWorkouts && ! $hasRecentWeights && ($allWorkouts->isNotEmpty() || $allWeightLogs->isNotEmpty())) {
                $selectedDays = 'all';
            } else {
                $selectedDays = 14;
            }
        } elseif ($requestedDays === 'all') {
            $selectedDays = 'all';
        } else {
            $selectedDays = (int) $requestedDays;
            if (! array_key_exists($selectedDays, $dayOptions)) {
                $selectedDays = 14;
            }
        }

        // 1. Daily Trends for Selected Days Range
        if ($selectedDays === 'all') {
            $dates = collect();
            if ($allWorkouts->isNotEmpty()) {
                $dates->push(Carbon::parse($allWorkouts->min('workout_date'))->setTimezone('Asia/Dhaka'));
                $dates->push(Carbon::parse($allWorkouts->max('workout_date'))->setTimezone('Asia/Dhaka'));
            }
            if ($allWeightLogs->isNotEmpty()) {
                $dates->push(Carbon::parse($allWeightLogs->min('logged_date'))->setTimezone('Asia/Dhaka'));
                $dates->push(Carbon::parse($allWeightLogs->max('logged_date'))->setTimezone('Asia/Dhaka'));
            }

            if ($dates->isEmpty()) {
                $startDate = now()->setTimezone('Asia/Dhaka')->subDays(13)->startOfDay();
                $endDate = now()->setTimezone('Asia/Dhaka')->endOfDay();
            } else {
                $startDate = $dates->min()->copy()->startOfDay();
                $endDate = $dates->max()->copy()->endOfDay();
                if ($startDate->diffInDays($endDate) < 6) {
                    $startDate = $endDate->copy()->subDays(6)->startOfDay();
                }
            }
        } else {
            $startDate = now()->setTimezone('Asia/Dhaka')->subDays($selectedDays - 1)->startOfDay();
            $endDate = now()->setTimezone('Asia/Dhaka')->endOfDay();
        }

        $recentWorkouts = $allWorkouts->filter(function (Workout $w) use ($startDate, $endDate): bool {
            $d = $w->workout_date->setTimezone('Asia/Dhaka');

            return $d->greaterThanOrEqualTo($startDate->copy()->setTimezone($d->timezone))
                && $d->lessThanOrEqualTo($endDate->copy()->setTimezone($d->timezone));
        });

        $dailyLabels = [];
        $dailyCalories = [];
        $dailyDistance = [];
        $dailyDuration = [];

        $cursor = $startDate->copy()->startOfDay();
        $lastDay = $endDate->copy()->startOfDay();
        while ($cursor->lessThanOrEqualTo($lastDay)) {
            $dateStr = $cursor->format('Y-m-d');
            $dailyLabels[] = $cursor->format('d/m/Y');

            $dayWorkouts = $recentWorkouts->filter(function (Workout $w) use ($dateStr) {
                return $w->workout_date->setTimezone('Asia/Dhaka')->format('Y-m-d') === $dateStr;
            });

            $dailyCalories[] = (int) $dayWorkouts->sum('calories_burned');
            $dailyDistance[] = (float) round($dayWorkouts->sum('distance_km'), 2);
            $dailyDuration[] = (int) $dayWorkouts->sum('duration_minutes');

            $cursor->addDay();
        }

        // 2. Activity Type Breakdown

        $typeBreakdown = $allWorkouts->groupBy('type')->map(function ($items, $type) {
            return [
                'type' => $type,
                'count' => $items->count(),
                'total_minutes' => $items->sum('duration_minutes'),
                'total_calories' => $items->sum('calories_burned'),
            ];
        })->values();

        // 3. Summary Performance Metrics
        $totalWorkouts = $allWorkouts->count();
        $totalCalories = $allWorkouts->sum('calories_burned');
        $totalDistance = (float) $allWorkouts->sum('distance_km');
        $totalMinutes = $allWorkouts->sum('duration_minutes');

        $totalHeavyweightVolume = $allWorkouts->where('type', 'Heavyweight Training')->sum(function (Workout $w) {
            return ($w->weight_kg ?? 0) * ($w->sets ?? 1) * ($w->reps ?? 1);
        });

        $totalJumps = $allWorkouts->where('type', 'Jump Rope')->sum('jumps_count');

        // 4. Monthly vs Previous Month Growth Calculations
        $currentMonthStart = now()->startOfMonth();
        $currentMonthEnd = now()->endOfMonth();

        $prevMonthStart = now()->subMonth()->startOfMonth();
        $prevMonthEnd = now()->subMonth()->endOfMonth();

        $currentMonthWorkouts = $allWorkouts->filter(function (Workout $w) use ($currentMonthStart, $currentMonthEnd) {
            return $w->workout_date >= $currentMonthStart && $w->workout_date <= $currentMonthEnd;
        });

        $prevMonthWorkouts = $allWorkouts->filter(function (Workout $w) use ($prevMonthStart, $prevMonthEnd) {
            return $w->workout_date >= $prevMonthStart && $w->workout_date <= $prevMonthEnd;
        });

        $calcGrowth = function ($curr, $prev): ?int {
            if ($prev == 0 || $curr == 0) {
                return null;
            }

            return (int) round((($curr - $prev) / $prev) * 100);
        };

        $minutesCurrent = (int) $currentMonthWorkouts->sum('duration_minutes');
        $minutesPrev = (int) $prevMonthWorkouts->sum('duration_minutes');
        $caloriesCurrent = (int) $currentMonthWorkouts->sum('calories_burned');
        $caloriesPrev = (int) $prevMonthWorkouts->sum('calories_burned');
        $distanceCurrent = (float) $currentMonthWorkouts->sum('distance_km');
        $distancePrev = (float) $prevMonthWorkouts->sum('distance_km');
        $sessionsCurrent = $currentMonthWorkouts->count();
        $sessionsPrev = $prevMonthWorkouts->count();

        $monthlyGrowth = [
            'currentMonthName' => now()->format('M'),
            'prevMonthName' => now()->subMonth()->format('M'),

            'minutesCurrent' => $minutesCurrent,
            'minutesPrev' => $minutesPrev,
            'minutesGrowth' => $calcGrowth($minutesCurrent, $minutesPrev),

            'caloriesCurrent' => $caloriesCurrent,
            'caloriesPrev' => $caloriesPrev,
            'caloriesGrowth' => $calcGrowth($caloriesCurrent, $caloriesPrev),

            'distanceCurrent' => $distanceCurrent,
            'distancePrev' => $distancePrev,
            'distanceGrowth' => $calcGrowth($distanceCurrent, $distancePrev),

            'sessionsCurrent' => $sessionsCurrent,
            'sessionsPrev' => $sessionsPrev,
            'sessionsGrowth' => $calcGrowth($sessionsCurrent, $sessionsPrev),
        ];

        // 5. Body Weight Progression Logs
        $weightLogs = $selectedDays === 'all'
            ? $allWeightLogs
            : $allWeightLogs->filter(fn ($log): bool => $log->logged_date->format('Y-m-d') >= $startDate->format('Y-m-d'));
        $weightLabels = [];
        $weightData = [];

        foreach ($weightLogs as $log) {
            $weightLabels[] = $log->logged_date->format('d/m/Y');
            $weightData[] = (float) $log->weight_kg;
        }

        $latestWeight = $allWeightLogs->last()?->weight_kg ?? $user->weight_kg;
        $initialWeight = $allWeightLogs->first()?->weight_kg;
        $weightChange = ($initialWeight && $latestWeight) ? round($latestWeight - $initialWeight, 1) : 0;

        return view('analytics', [
            'dailyLabels' => $dailyLabels,
            'dailyCalories' => $dailyCalories,
            'dailyDistance' => $dailyDistance,
            'dailyDuration' => $dailyDuration,
            'typeBreakdown' => $typeBreakdown,
            'totalWorkouts' => $totalWorkouts,
            'totalCalories' => $totalCalories,
            'totalDistance' => $totalDistance,
            'totalMinutes' => $totalMinutes,
            'totalHeavyweightVolume' => $totalHeavyweightVolume,
            'totalJumps' => $totalJumps,
            'selectedDays' => $selectedDays,
            'dayOptions' => $dayOptions,
            'monthlyGrowth' => $monthlyGrowth,
            'weightLabels' => $weightLabels,
            'weightData' => $weightData,
            'latestWeight' => $latestWeight,
            'weightChange' => $weightChange,
        ]);
    }
}
