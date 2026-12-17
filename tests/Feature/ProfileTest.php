<?php

use App\Models\User;

test('profile page is displayed', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response->assertOk();
});

test('profile lists only the authenticated users solves', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $ownSolve = $user->solves()->create([
        'scramble' => "R U R' U'",
        'time_ms' => 12000,
    ]);
    $otherSolve = $otherUser->solves()->create([
        'scramble' => "F U F' U'",
        'time_ms' => 15000,
    ]);

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response
        ->assertOk()
        ->assertSee($ownSolve->scramble)
        ->assertDontSee($otherSolve->scramble);

    $this->get('/dashboard?tab=account')
        ->assertOk()
        ->assertSee($ownSolve->scramble)
        ->assertDontSee($otherSolve->scramble);
});

test('user can delete their own solve', function () {
    $user = User::factory()->create();
    $solve = $user->solves()->create([
        'scramble' => "R U R' U'",
        'time_ms' => 12000,
    ]);

    $response = $this
        ->actingAs($user)
        ->delete(route('profile.solves.destroy', $solve));

    $response
        ->assertRedirect('/profile')
        ->assertSessionHas('status', 'solve-deleted');

    $this->assertDatabaseMissing('solves', ['id' => $solve->id]);
});

test('user cannot delete another users solve', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $otherSolve = $otherUser->solves()->create([
        'scramble' => "F U F' U'",
        'time_ms' => 15000,
    ]);

    $response = $this
        ->actingAs($user)
        ->delete(route('profile.solves.destroy', $otherSolve));

    $response->assertNotFound();
    $this->assertDatabaseHas('solves', ['id' => $otherSolve->id]);
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $user->refresh();

    $this->assertSame('Test User', $user->name);
    $this->assertSame('test@example.com', $user->email);
    $this->assertNull($user->email_verified_at);
});

test('email verification status is unchanged when the email address is unchanged', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertNotNull($user->refresh()->email_verified_at);
});

test('user can delete their account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete('/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    $this->assertNull($user->fresh());
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('userDeletion', 'password')
        ->assertRedirect('/profile');

    $this->assertNotNull($user->fresh());
});
