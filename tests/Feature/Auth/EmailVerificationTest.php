<?php

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Inertia\Testing\AssertableInertia;

pest()->use(RefreshDatabase::class);

test('email verification screen can be rendered', function (): void {
    $user = User::factory()->unverified()->create();

    $response = $this->actingAs($user)->get(route('verification.notice'));

    $response->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page->component('auth/VerifyEmail'));
});

test('resending a verification link flashes an inline message', function (): void {
    $user = User::factory()->unverified()->create();
    Notification::fake();

    $response = $this->actingAs($user)
        ->from(route('verification.notice'))
        ->post(route('verification.send'));

    $response->assertRedirect(route('verification.notice'))
        ->assertInertiaFlash('success_message', 'A new verification link has been sent to your email address.');
    Notification::assertSentTo($user, VerifyEmail::class);
});

test('json verification response does not flash a message', function (): void {
    $user = User::factory()->unverified()->create();
    Notification::fake();

    $response = $this->actingAs($user)->postJson(route('verification.send'));

    $response->assertAccepted()->assertInertiaFlashMissing('success_message');
    Notification::assertSentTo($user, VerifyEmail::class);
});

test('email can be verified', function (): void {
    $user = User::factory()->unverified()->create();
    Event::fake([Verified::class]);

    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        ['id' => $user->id, 'hash' => sha1($user->email)]
    );

    $response = $this->actingAs($user)->get($verificationUrl);

    Event::assertDispatched(Verified::class);
    $this->assertTrue($user->fresh()->hasVerifiedEmail());
    $response->assertRedirect(route('dashboard', absolute: false) . '?verified=1');
});

test('email is not verified with invalid hash', function (): void {
    $user = User::factory()->unverified()->create();

    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        ['id' => $user->id, 'hash' => sha1('wrong-email')]
    );

    $this->actingAs($user)->get($verificationUrl)->assertForbidden();

    $this->assertFalse($user->fresh()->hasVerifiedEmail());
});

test('already verified users are redirected without another notification or flash', function (): void {
    $user = User::factory()->create();
    Notification::fake();

    $this->actingAs($user)
        ->post(route('verification.send'))
        ->assertRedirectToRoute('dashboard')
        ->assertInertiaFlashMissing('success_message');

    Notification::assertNothingSent();
});
