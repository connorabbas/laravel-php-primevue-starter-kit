<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('Index')->where('auth.user', null));
    }

    public function test_authenticated_users_can_visit_the_home_page(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('Index')->where('auth.user.id', $user->id));
    }

    public function test_unverified_users_are_redirected_from_the_dashboard(): void
    {
        $this->actingAs(User::factory()->unverified()->create())
            ->get(route('dashboard'))
            ->assertRedirect(route('verification.notice'));
    }

    public function test_verified_users_can_access_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page->component('Dashboard'));
    }

    #[TestWith(['10.0.0.10', 'https://starter.example'])]
    #[TestWith(['10.0.0.20', 'http://localhost'])]
    public function test_forwarded_url_is_used_only_from_a_trusted_proxy(string $proxy, string $expectedUrl): void
    {
        config(['trustedproxy.proxies' => '10.0.0.10']);
        Route::get('/_tests/proxy', fn (Request $request) => ['url' => $request->getSchemeAndHttpHost()]);

        $this->withServerVariables(['REMOTE_ADDR' => $proxy])
            ->getJson('http://localhost/_tests/proxy', [
                'X-Forwarded-Host' => 'starter.example',
                'X-Forwarded-Proto' => 'https',
            ])
            ->assertOk()
            ->assertJsonPath('url', $expectedUrl);
    }
}
