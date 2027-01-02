<?php

use App\Http\Controllers\Pagination\BasicPaginationCardsController;
use App\Http\Controllers\Pagination\BasicPaginationTableController;
use App\Http\Controllers\Pagination\PaginationCardsController;
use App\Http\Controllers\Pagination\PaginationTableController;
use App\Http\Controllers\Settings\PasswordController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\Settings\TwoFactorAuthenticationController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Index', [
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('index');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->middleware('verified')->name('dashboard');

    Route::prefix('pagination')->name('pagination.')->middleware(['verified', 'can:viewPaginationExamples'])->group(function (): void {
        Route::get('basic/table', BasicPaginationTableController::class)->name('basic.table');
        Route::get('basic/cards', BasicPaginationCardsController::class)->name('basic.cards');
        Route::get('table', PaginationTableController::class)->name('table');
        Route::get('cards', PaginationCardsController::class)->name('cards');
    });

    Route::redirect('/settings', '/settings/profile')->name('settings');

    Route::get('/settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/settings/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/settings/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/settings/password', [PasswordController::class, 'edit'])->name('settings.password.edit');
    Route::put('/settings/password', [PasswordController::class, 'update'])->name('settings.password.update');

    Route::get('/settings/appearance', function () {
        return Inertia::render('settings/Appearance');
    })->name('appearance.edit');

    Route::get('/settings/two-factor', [TwoFactorAuthenticationController::class, 'show'])->name('two-factor.show');
});
