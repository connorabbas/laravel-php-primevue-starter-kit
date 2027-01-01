<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;

pest()->use(RefreshDatabase::class);

test('guests are redirected to login from settings pages', function (string $routeName): void {
    $this->get(route($routeName))->assertRedirectToRoute('login');
})->with([
    'settings index' => 'settings',
    'profile' => 'profile.edit',
    'password' => 'settings.password.edit',
    'two factor' => 'two-factor.show',
    'appearance' => 'appearance.edit',
]);

test('settings index redirects to the profile page', function (): void {
    $this->actingAs(User::factory()->unverified()->create())
        ->get(route('settings'))
        ->assertRedirectToRoute('profile.edit');
});

test('password and appearance settings render their Inertia pages', function (string $routeName, string $component): void {
    $this->actingAs(User::factory()->create())
        ->get(route($routeName))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page->component($component));
})->with([
    'password' => ['settings.password.edit', 'settings/Password'],
    'appearance' => ['appearance.edit', 'settings/Appearance'],
]);

test('two-factor settings require recent password confirmation', function (): void {
    $this->actingAs(User::factory()->create())
        ->get(route('two-factor.show'))
        ->assertRedirectToRoute('password.confirm');
});
