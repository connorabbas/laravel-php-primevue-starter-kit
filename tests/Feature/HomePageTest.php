<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;

pest()->use(RefreshDatabase::class);

test('guests can visit the home page', function (): void {
    $response = $this->get(route('index', ['search' => 'example']));

    $response->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Index')
            ->where('auth.user', null)
            ->missing('queryParams'));
});

test('authenticated users can visit the home page', function (bool $verified): void {
    $factory = User::factory();
    $user = ($verified ? $factory : $factory->unverified())->create();

    $this->actingAs($user)
        ->get(route('index'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page->component('Index')->where('auth.user.id', $user->id));
})->with([
    'verified' => true,
    'unverified' => false,
]);
