<?php

namespace Tests\Feature\Settings;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Laravel\Fortify\Features;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class TwoFactorAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_two_factor_settings_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->withSession(['auth.password_confirmed_at' => time()])
            ->get('/settings/two-factor');

        $response->assertOk();
    }

    public function test_user_can_enable_two_factor_authentication(): void
    {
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
    }

    public function test_user_can_confirm_two_factor_authentication(): void
    {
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
    }

    public function test_user_can_disable_two_factor_authentication(): void
    {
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
    }

    public function test_pending_two_factor_setup_can_be_resumed(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)
            ->withSession(['auth.password_confirmed_at' => time()])
            ->post(route('two-factor.enable'));

        $response = $this->withSession(['two_factor_confirming_at' => time() - 60])
            ->get(route('two-factor.show'));

        $response->assertOk()->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('settings/TwoFactor')
                ->where('twoFactorEnabled', false)
                ->where('isConfirming', true)
                ->whereType('setupKey', 'string')
                ->whereType('qrCode', 'string')
        );
    }

    public function test_two_factor_enable_flashes_success_when_confirmation_is_disabled(): void
    {
        Features::twoFactorAuthentication(['confirm' => false, 'confirmPassword' => true]);
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->withSession(['auth.password_confirmed_at' => time()])
            ->post(route('two-factor.enable'));

        $response->assertSessionHasNoErrors()
            ->assertInertiaFlash('success_toast', 'Two-factor authentication has been enabled.');
        $this->assertTrue($user->refresh()->hasEnabledTwoFactorAuthentication());
    }

    public function test_user_can_regenerate_recovery_codes(): void
    {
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

        $this->assertNotEquals($initialRecoveryCodes, $user->recoveryCodes());
    }
}
