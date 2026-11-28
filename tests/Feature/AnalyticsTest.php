<?php

use App\Models\User;
use App\Models\Workout;

test('unauthenticated users are redirected from analytics page', function () {
    $this->get('/analytics')->assertRedirect('/login');
});

test('authenticated user can view analytics page with summary metrics', function () {
    $user = User::factory()->create();

    Workout::factory()->create([
        'user_id' => $user->id,
        'type' => 'Indoor Cycling',
        'duration_minutes' => 60,
        'distance_km' => 25.0,
        'calories_burned' => 500,
        'workout_date' => now(),
    ]);

    Workout::factory()->create([
        'user_id' => $user->id,
        'type' => 'Heavyweight Training',
        'duration_minutes' => 45,
        'distance_km' => null,
        'weight_kg' => 100.0,
        'sets' => 4,
        'reps' => 10,
        'calories_burned' => 300,
        'workout_date' => now(),
    ]);

    $response = $this->actingAs($user)->get('/analytics');

    $response->assertStatus(200);
    $response->assertSee('Fitness Analytics');
    $response->assertSee('800');
    $response->assertSee('25.00');
    $response->assertSee('4,000');
});

test('user can select different day ranges on analytics page', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/analytics?days=30');

    $response->assertStatus(200);
    $response->assertSee('Last 30 Days (1 Month)');
});

test('analytics defaults to all time when user only has older historical workouts', function () {
    $user = User::factory()->create();

    Workout::factory()->create([
        'user_id' => $user->id,
        'type' => 'Indoor Cycling',
        'duration_minutes' => 45,
        'distance_km' => 18.5,
        'calories_burned' => 410,
        'workout_date' => now()->subDays(120),
    ]);

    $response = $this->actingAs($user)->get('/analytics');

    $response->assertStatus(200);
    $response->assertViewHas('selectedDays', 'all');
    $response->assertSee('410');
});

test('analytics formats singular session and honest zero-baseline comparison', function () {
    $user = User::factory()->create();

    Workout::factory()->create([
        'user_id' => $user->id,
        'type' => 'Treadmill',
        'duration_minutes' => 20,
        'distance_km' => 5.0,
        'calories_burned' => 70,
        'workout_date' => now(),
    ]);

    $response = $this->actingAs($user)->get('/analytics');

    $response->assertStatus(200);
    $response->assertSee('1');
    $response->assertSee('session');
    $response->assertDontSee('1 sessions');
    $response->assertDontSee('+100%');
    $response->assertSee('No weigh-ins in this range');
});

test('analytics does not show -100 percent when current month has zero workouts', function () {
    $user = User::factory()->create();

    Workout::factory()->create([
        'user_id' => $user->id,
        'type' => 'Indoor Cycling',
        'duration_minutes' => 45,
        'distance_km' => 12.5,
        'calories_burned' => 250,
        'workout_date' => now()->subMonth()->startOfMonth()->addDays(5),
    ]);

    $response = $this->actingAs($user)->get('/analytics');

    $response->assertStatus(200);
    $response->assertDontSee('-100%');
    $response->assertSee('No logs yet');
});
