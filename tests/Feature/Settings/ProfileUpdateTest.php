<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;

pest()->use(RefreshDatabase::class);

test('profile page is displayed', function (): void {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/settings/profile');

    $response->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('settings/Profile')
            ->where('mustVerifyEmail', true));
});

test('profile information can be updated', function (): void {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/settings/profile', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/settings/profile')
        ->assertInertiaFlash('success_toast', 'Profile information has been saved.');

    $user->refresh();

    $this->assertSame('Test User', $user->name);
    $this->assertSame('test@example.com', $user->email);
    $this->assertNull($user->email_verified_at);
});

test('email verification status is unchanged when the email address is unchanged', function (): void {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/settings/profile', [
            'name' => 'Test User',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/settings/profile');

    $this->assertNotNull($user->refresh()->email_verified_at);
});

test('user can delete their account', function (): void {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete('/settings/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/')
        ->assertInertiaFlash('success_message', 'Your account has been deleted.');

    $this->assertGuest();
    $this->assertNull($user->fresh());
});

test('an account cannot be deleted without its current password', function (array $input, string $message): void {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/settings/profile')
        ->delete('/settings/profile', $input);

    $response
        ->assertSessionHasErrors(['password' => $message])
        ->assertRedirect('/settings/profile')
        ->assertInertiaFlashMissing('success_message');

    $this->assertAuthenticatedAs($user);
    $this->assertModelExists($user);
})->with([
    'incorrect password' => [['password' => 'wrong-password'], 'The provided password does not match your current password.'],
    'missing password' => [[], 'The password field is required.'],
]);
