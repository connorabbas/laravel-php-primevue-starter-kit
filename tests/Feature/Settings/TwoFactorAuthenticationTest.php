<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Laravel\Fortify\Features;
use PragmaRX\Google2FA\Google2FA;

pest()->use(RefreshDatabase::class);

test('two-factor settings show no setup data when disabled', function (): void {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->get('/settings/two-factor');

    $response->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('settings/TwoFactor')
            ->where('requiresConfirmation', true)
            ->where('twoFactorEnabled', false)
            ->where('isConfirming', false)
            ->where('setupKey', null)
            ->where('qrCode', null)
            ->where('recoveryCodes', []));
});

test('user can enable two factor authentication', function (): void {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->post(route('two-factor.enable'));

    $response->assertSessionHasNoErrors()
        ->assertInertiaFlashMissing('success_toast');

    $user->refresh();

    $this->assertNotNull($user->two_factor_secret);
    $this->assertNotNull($user->two_factor_recovery_codes);
    $this->assertNull($user->two_factor_confirmed_at);
});

test('user can confirm two factor authentication', function (): void {
    $user = User::factory()->create();

    $this
        ->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->post(route('two-factor.enable'));

    $user->refresh();

    $otpCode = app(Google2FA::class)
        ->getCurrentOtp(decrypt($user->two_factor_secret));

    $response = $this
        ->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->post(route('two-factor.confirm'), [
            'code' => $otpCode,
        ]);

    $response->assertSessionHasNoErrors()
        ->assertInertiaFlash('success_toast', 'Two-factor authentication is now active');

    $user->refresh();

    $this->assertNotNull($user->two_factor_confirmed_at);
    $this->assertTrue($user->hasEnabledTwoFactorAuthentication());

    $this->get(route('two-factor.show'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('settings/TwoFactor')
            ->where('twoFactorEnabled', true)
            ->where('isConfirming', false));
});

test('an invalid two-factor code leaves setup pending and shares a string error', function (): void {
    $user = User::factory()->create();
    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->post(route('two-factor.enable'))
        ->assertSessionHasNoErrors();

    $message = 'The provided two factor authentication code was invalid.';

    $this->from(route('two-factor.show'))
        ->post(route('two-factor.confirm'), ['code' => 'invalid'], ['X-Inertia' => 'true'])
        ->assertRedirectToRoute('two-factor.show')
        ->assertSessionHasErrors(['code' => $message], errorBag: 'confirmTwoFactorAuthentication')
        ->assertInertiaFlashMissing('success_toast');

    $this->get(route('two-factor.show'))
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->where('errors.confirmTwoFactorAuthentication.code', $message));

    expect($user->refresh()->two_factor_confirmed_at)->toBeNull();
});

test('user can disable two factor authentication', function (): void {
    $user = User::factory()->create();

    $this
        ->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->post(route('two-factor.enable'));

    $response = $this
        ->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->delete(route('two-factor.disable'));

    $response->assertSessionHasNoErrors()
        ->assertInertiaFlash('success_toast', 'Two-factor authentication has been disabled.');

    $user->refresh();

    $this->assertNull($user->two_factor_secret);
    $this->assertNull($user->two_factor_recovery_codes);
    $this->assertNull($user->two_factor_confirmed_at);
});

test('pending two factor setup can be resumed', function (): void {
    $user = User::factory()->create();
    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->post(route('two-factor.enable'));

    $response = $this->get(route('two-factor.show'));

    $response->assertOk()->assertInertia(
        fn (AssertableInertia $page) => $page
            ->component('settings/TwoFactor')
            ->where('twoFactorEnabled', false)
            ->where('isConfirming', true)
            ->whereType('setupKey', 'string')
            ->whereType('qrCode', 'string')
    );
});

test('two factor enable flashes success when confirmation is disabled', function (): void {
    Features::twoFactorAuthentication(['confirm' => false, 'confirmPassword' => true]);
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->post(route('two-factor.enable'));

    $response->assertSessionHasNoErrors()
        ->assertInertiaFlash('success_toast', 'Two-factor authentication has been enabled.');
    $this->assertTrue($user->refresh()->hasEnabledTwoFactorAuthentication());
});

test('user can regenerate recovery codes', function (): void {
    $user = User::factory()->create();

    $this
        ->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->post(route('two-factor.enable'));

    $user->refresh();
    $initialRecoveryCodes = $user->recoveryCodes();

    $response = $this
        ->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->post(route('two-factor.regenerate-recovery-codes'));

    $response->assertSessionHasNoErrors();

    $user->refresh();

    expect($user->recoveryCodes())->not->toBe($initialRecoveryCodes);
});

test('the recovery-code endpoint returns the current codes after password confirmation', function (): void {
    $user = User::factory()->create();
    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->post(route('two-factor.enable'))
        ->assertSessionHasNoErrors();

    $codes = $user->refresh()->recoveryCodes();
    expect($codes)->not->toBeEmpty();

    $this->getJson(route('two-factor.recovery-codes'))
        ->assertOk()
        ->assertExactJson($codes);
});
