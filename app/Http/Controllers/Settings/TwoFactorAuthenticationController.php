<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\TwoFactorAuthenticationRequest;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;

class TwoFactorAuthenticationController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword')
            ? [new Middleware('password.confirm', only: ['show'])]
            : [];
    }

    public function show(TwoFactorAuthenticationRequest $request): Response
    {
        $user = $request->authenticatedUser();
        $secret = $user->two_factor_secret;
        $hasSecret = is_string($secret);
        $requiresConfirmation = Features::optionEnabled(Features::twoFactorAuthentication(), 'confirm');

        return Inertia::render('settings/TwoFactor', [
            'requiresConfirmation' => $requiresConfirmation,
            'twoFactorEnabled' => $user->hasEnabledTwoFactorAuthentication(),
            'isConfirming' => $hasSecret && $requiresConfirmation && is_null($user->two_factor_confirmed_at),
            'qrCode' => $hasSecret ? $user->twoFactorQrCodeSvg() : null,
            'setupKey' => $hasSecret ? Fortify::currentEncrypter()->decrypt($secret) : null,
            'recoveryCodes' => $hasSecret ? $user->recoveryCodes() : [],
        ]);
    }
}
