<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia;

pest()->use(RefreshDatabase::class);

test('reset password link screen can be rendered', function (): void {
    $response = $this->get('/forgot-password');

    $response->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page->component('auth/ForgotPassword'));
});

test('reset password link can be requested', function (): void {
    Notification::fake();

    $user = User::factory()->create();

    $response = $this->from(route('password.request'))
        ->post(route('password.email'), ['email' => $user->email]);

    $response->assertRedirect(route('password.request'))
        ->assertInertiaFlash('success_message', __('passwords.sent'));
    Notification::assertSentTo($user, ResetPassword::class);
});

test('reset password screen can be rendered', function (): void {
    $token = 'sample-token';
    $email = 'user@example.com';

    $this->get(route('password.reset', ['token' => $token, 'email' => $email]))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('auth/ResetPassword')
            ->where('token', $token)
            ->where('email', $email));
});

test('password can be reset with valid token', function (): void {
    Notification::fake();

    $user = User::factory()->create();

    $this->post('/forgot-password', ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
        $response = $this->post('/reset-password', [
            'token' => $notification->token,
            'email' => $user->email,
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('login'))
            ->assertInertiaFlash('success_message', __('passwords.reset'));

        return true;
    });
});

test('invalid password reset link request does not flash success', function (): void {
    Notification::fake();

    $response = $this->from(route('password.request'))
        ->post(route('password.email'), ['email' => 'not-an-email']);

    $response->assertSessionHasErrors('email')->assertInertiaFlashMissing('success_message');
    Notification::assertNothingSent();
});
