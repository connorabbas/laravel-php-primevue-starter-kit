<?php

namespace Tests\Feature;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class ErrorResponseTest extends TestCase
{
    public function test_inertia_mutation_requests_receive_configured_error_payload_for_known_statuses(): void
    {
        $response = $this->withHeaders([
            'X-Inertia' => 'true',
        ])->post('/missing-endpoint');

        $response->assertNotFound()
            ->assertJsonPath('status', 404)
            ->assertJsonPath('errorSummary', (Response::$statusTexts[404] ?? 'Error') . ' - 404')
            ->assertJsonPath('errorDetail', config('errors.statuses.404.detail'))
            ->assertJsonPath('errorIcon', 'search-x');
    }

    public function test_inertia_mutation_requests_use_fallback_metadata_for_unknown_statuses(): void
    {
        Route::post('/_tests/error-418', fn () => abort(418));

        $response = $this->withHeaders([
            'X-Inertia' => 'true',
        ])->post('/_tests/error-418');

        $response->assertStatus(418)
            ->assertJsonPath('status', 418)
            ->assertJsonPath('errorSummary', (Response::$statusTexts[418] ?? 'Error') . ' - 418')
            ->assertJsonPath('errorDetail', config('errors.defaults.4xx.detail'));
    }

    public function test_session_expired_errors_redirect_back_with_configured_inertia_flash_message(): void
    {
        Route::patch('/_tests/error-419', fn () => abort(419));

        $response = $this->from(route('index', absolute: false))->patch('/_tests/error-419');

        $response->assertStatus(Response::HTTP_SEE_OTHER)
            ->assertRedirect(route('index', absolute: false))
            ->assertInertiaFlash('warn_message', config('errors.statuses.419.detail'));
    }

    public function test_error_page_receives_resolved_error_metadata_for_get_requests(): void
    {
        $response = $this->get('/missing-page');

        $response->assertNotFound()
            ->assertInertia(
                fn (AssertableInertia $page) => $page
                    ->component('Error', false)
                    ->where('title', Response::$statusTexts[404] ?? 'Error')
                    ->where('detail', config('errors.statuses.404.detail'))
                    ->where('status', 404)
                    ->where('auth.user', null)
                    ->where('config.appName', config('app.name'))
                    ->where('config.timezone', config('app.timezone'))
            );
    }

    public function test_inertia_head_requests_use_the_navigation_error_response(): void
    {
        $this->call('HEAD', '/missing-page', server: ['HTTP_X_INERTIA' => 'true'])
            ->assertNotFound()
            ->assertHeader('X-Inertia', 'true');
    }

    public function test_api_validation_preserves_the_json_422_response(): void
    {
        Route::post('/api/_tests/validation', fn (Request $request) => $request->validate(['name' => 'required']));

        $this->post('/api/_tests/validation')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name')
            ->assertJsonMissingPath('errorDetail');
    }

    public function test_json_404_response_does_not_use_the_inertia_error_payload(): void
    {
        $this->getJson('/missing-page')
            ->assertNotFound()
            ->assertJsonStructure(['message'])
            ->assertJsonMissingPath('errorDetail');
    }

    public function test_inertia_server_error_preserves_the_debug_response(): void
    {
        config(['app.debug' => true]);
        Route::post('/_tests/debug-error', fn () => throw new RuntimeException('Debug error details'));

        $this->withHeader('X-Inertia', 'true')
            ->post('/_tests/debug-error')
            ->assertInternalServerError()
            ->assertSee('Debug error details');
    }
}
