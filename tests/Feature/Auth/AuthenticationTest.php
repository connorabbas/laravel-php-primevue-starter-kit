<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;

pest()->use(RefreshDatabase::class);

test('login renders the Inertia page with registration and password reset options', function (): void {
    $this->get(route('login'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('auth/Login')
            ->where('canResetPassword', true)
            ->where('canRegister', true));
});

test('users can authenticate using the login screen', function (): void {
    $user = User::factory()->create();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('users can not authenticate with invalid password', function (): void {
    $user = User::factory()->create();

    $this->from(route('login'))
        ->post(route('login'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])
        ->assertRedirectToRoute('login')
        ->assertSessionHasErrors(['email' => __('auth.failed')]);

    $this->assertGuest();
});

test('login failures are shared as one Inertia error string per field', function (): void {
    $this->from(route('login'))
        ->post(route('login'), [], ['X-Inertia' => 'true'])
        ->assertRedirectToRoute('login')
        ->assertSessionHasErrors(['email', 'password']);

    $this->get(route('login'))
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->where('errors.email', 'The email field is required.')
            ->where('errors.password', 'The password field is required.'));
});

test('the two-factor challenge renders its Inertia page for a pending login', function (): void {
    $user = User::factory()->create();

    $this->withSession(['login.id' => $user->id])
        ->get(route('two-factor.login'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page->component('auth/TwoFactorChallenge'));
});

test('the two-factor challenge redirects to login without a pending login', function (): void {
    $this->get(route('two-factor.login'))->assertRedirectToRoute('login');
});

test('users can logout', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});
