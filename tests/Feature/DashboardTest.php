<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;

pest()->use(RefreshDatabase::class);

test('guests are redirected to login from the dashboard', function (): void {
    $this->get(route('dashboard'))->assertRedirectToRoute('login');
});

test('unverified users are redirected from the dashboard', function (): void {
    $this->actingAs(User::factory()->unverified()->create())
        ->get(route('dashboard'))
        ->assertRedirectToRoute('verification.notice');
});

test('verified users can access the dashboard', function (): void {
    $this->actingAs(User::factory()->create())
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page->component('Dashboard'));
});
