<?php

use App\Models\User;

test('new pending solves do not earn solve medals', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post('/solves', [
            'scramble' => 'R U R',
            'time_ms' => 12000,
        ]);

    $response
        ->assertOk()
        ->assertJsonPath('earned_medals', []);

    $this->assertDatabaseMissing('user_medals', [
        'user_id' => $user->id,
        'slug' => 'first-solve',
    ]);
    $this->assertDatabaseMissing('user_medals', [
        'user_id' => $user->id,
        'slug' => 'sub-15',
    ]);
});

test('solve medals are recalculated using accepted solves only', function () {
    $user = User::factory()->create();
    $pendingSolves = [];

    for ($index = 1; $index <= 10; $index++) {
        $pendingSolves[] = $user->solves()->create([
            'scramble' => "R U {$index}",
            'time_ms' => 12000,
        ]);
    }

    $medalSlugs = ['first-solve', 'ten-solves', 'sub-15', 'personal-best'];
    foreach ($medalSlugs as $slug) {
        $user->medals()->create([
            'slug' => $slug,
            'earned_at' => now(),
        ]);
    }

    $this->actingAs($user)->get('/dashboard')->assertOk();

    foreach ($medalSlugs as $slug) {
        $this->assertDatabaseMissing('user_medals', [
            'user_id' => $user->id,
            'slug' => $slug,
        ]);
    }

    $pendingSolves[0]->accepted = true;
    $pendingSolves[0]->save();
    $this->get('/dashboard')->assertOk();

    foreach (['first-solve', 'sub-15', 'personal-best'] as $slug) {
        $this->assertDatabaseHas('user_medals', [
            'user_id' => $user->id,
            'slug' => $slug,
        ]);
    }
    $this->assertDatabaseMissing('user_medals', [
        'user_id' => $user->id,
        'slug' => 'ten-solves',
    ]);

    foreach ($pendingSolves as $solve) {
        $solve->accepted = true;
        $solve->save();
    }
    $this->get('/dashboard')->assertOk();

    $this->assertDatabaseHas('user_medals', [
        'user_id' => $user->id,
        'slug' => 'ten-solves',
    ]);
});

test('admin approval awards eligible medals and rejection removes them', function () {
    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    $user = User::factory()->create();
    $solve = $user->solves()->create([
        'scramble' => 'R U R',
        'time_ms' => 12000,
    ]);

    $this->actingAs($admin)
        ->patch(route('admin.solves.accept', $solve))
        ->assertRedirect();

    $this->assertDatabaseHas('user_medals', [
        'user_id' => $user->id,
        'slug' => 'sub-15',
    ]);

    $this->patch(route('admin.solves.reject', $solve))
        ->assertRedirect();

    $this->assertDatabaseMissing('user_medals', [
        'user_id' => $user->id,
        'slug' => 'sub-15',
    ]);
});
