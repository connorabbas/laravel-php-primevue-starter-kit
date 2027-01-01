<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Laravel\Fortify\Contracts\EmailVerificationNotificationSentResponse as EmailVerificationNotificationSentResponseContract;
use Laravel\Fortify\Contracts\PasswordResetResponse as PasswordResetResponseContract;
use Laravel\Fortify\Contracts\SuccessfulPasswordResetLinkRequestResponse as SuccessfulPasswordResetLinkRequestResponseContract;
use Laravel\Fortify\Contracts\TwoFactorConfirmedResponse as TwoFactorConfirmedResponseContract;
use Laravel\Fortify\Contracts\TwoFactorDisabledResponse as TwoFactorDisabledResponseContract;
use Laravel\Fortify\Contracts\TwoFactorEnabledResponse as TwoFactorEnabledResponseContract;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Responses\EmailVerificationNotificationSentResponse;
use Laravel\Fortify\Http\Responses\PasswordResetResponse;
use Laravel\Fortify\Http\Responses\SuccessfulPasswordResetLinkRequestResponse;
use Laravel\Fortify\Http\Responses\TwoFactorConfirmedResponse;
use Laravel\Fortify\Http\Responses\TwoFactorDisabledResponse;
use Laravel\Fortify\Http\Responses\TwoFactorEnabledResponse;
use Symfony\Component\HttpFoundation\Response;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(EmailVerificationNotificationSentResponseContract::class, fn () => new class () extends EmailVerificationNotificationSentResponse {
            public function toResponse($request): Response
            {
                if (! $request->wantsJson()) {
                    Inertia::flash('success_message', __('A new verification link has been sent to your email address.'));
                }

                return parent::toResponse($request);
            }
        });

        $this->app->bind(SuccessfulPasswordResetLinkRequestResponseContract::class, fn ($app, array $parameters) => new class ($parameters['status']) extends SuccessfulPasswordResetLinkRequestResponse {
            public function toResponse($request): Response
            {
                if (! $request->wantsJson()) {
                    Inertia::flash('success_message', trans($this->status));
                }

                return parent::toResponse($request);
            }
        });

        $this->app->bind(PasswordResetResponseContract::class, fn ($app, array $parameters) => new class ($parameters['status']) extends PasswordResetResponse {
            public function toResponse($request): Response
            {
                if (! $request->wantsJson()) {
                    Inertia::flash('success_message', trans($this->status));
                }

                return parent::toResponse($request);
            }
        });

        $this->app->bind(TwoFactorEnabledResponseContract::class, fn () => new class () extends TwoFactorEnabledResponse {
            public function toResponse($request): Response
            {
                if (! $request->wantsJson() && $request->user()?->hasEnabledTwoFactorAuthentication()) {
                    Inertia::flash('success_toast', __('Two-factor authentication has been enabled.'));
                }

                return parent::toResponse($request);
            }
        });

        $this->app->bind(TwoFactorDisabledResponseContract::class, fn () => new class () extends TwoFactorDisabledResponse {
            public function toResponse($request): Response
            {
                if (! $request->wantsJson()) {
                    Inertia::flash('success_toast', __('Two-factor authentication has been disabled.'));
                }

                return parent::toResponse($request);
            }
        });

        $this->app->bind(TwoFactorConfirmedResponseContract::class, fn () => new class () extends TwoFactorConfirmedResponse {
            public function toResponse($request): Response
            {
                if (! $request->wantsJson()) {
                    Inertia::flash('success_toast', __('Two-factor authentication is now active'));
                }

                return parent::toResponse($request);
            }
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureActions();
        $this->configureViews();
        $this->configureRateLimiting();
    }

    /**
     * Configure Fortify actions.
     */
    private function configureActions(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
    }

    /**
     * Configure Fortify views.
     */
    private function configureViews(): void
    {
        Fortify::loginView(function () {
            return Inertia::render('auth/Login', [
                'canResetPassword' => Features::enabled(Features::resetPasswords()),
                'canRegister' => Features::enabled(Features::registration()),
            ]);
        });

        Fortify::registerView(function () {
            return Inertia::render('auth/Register');
        });

        Fortify::requestPasswordResetLinkView(fn () => Inertia::render('auth/ForgotPassword'));

        Fortify::resetPasswordView(function (Request $request) {
            return Inertia::render('auth/ResetPassword', [
                'token' => $request->route('token'),
                'email' => $request->string('email')->toString(),
            ]);
        });

        Fortify::verifyEmailView(fn () => Inertia::render('auth/VerifyEmail'));

        Fortify::confirmPasswordView(function () {
            return Inertia::render('auth/ConfirmPassword');
        });

        Fortify::twoFactorChallengeView(function () {
            return Inertia::render('auth/TwoFactorChallenge');
        });
    }

    /**
     * Configure rate limiting.
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())) . '|' . $request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });
    }
}
