<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia;
use Symfony\Component\HttpFoundation\Response;

test('inertia mutation requests receive configured error payload for known statuses', function (): void {
    $response = $this->withHeaders([
        'X-Inertia' => 'true',
    ])->post('/missing-endpoint');

    $response->assertNotFound()
        ->assertJsonPath('status', 404)
        ->assertJsonPath('errorSummary', (Response::$statusTexts[404] ?? 'Error') . ' - 404')
        ->assertJsonPath('errorDetail', config('errors.statuses.404.detail'))
        ->assertJsonPath('errorIcon', 'search-x');
});

test('inertia mutation requests use fallback metadata for unknown statuses', function (): void {
    Route::post('/_tests/error-418', fn () => abort(418));

    $response = $this->withHeaders([
        'X-Inertia' => 'true',
    ])->post('/_tests/error-418');

    $response->assertStatus(418)
        ->assertJsonPath('status', 418)
        ->assertJsonPath('errorSummary', (Response::$statusTexts[418] ?? 'Error') . ' - 418')
        ->assertJsonPath('errorDetail', config('errors.defaults.4xx.detail'));
});

test('session expired errors redirect back with configured inertia flash message', function (): void {
    Route::patch('/_tests/error-419', fn () => abort(419));

    $response = $this->from(route('index', absolute: false))->patch('/_tests/error-419');

    $response->assertStatus(Response::HTTP_SEE_OTHER)
        ->assertRedirect(route('index', absolute: false))
        ->assertInertiaFlash('warn_message', config('errors.statuses.419.detail'));
});

test('error page receives resolved error metadata for get requests', function (): void {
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
});

test('inertia head requests use the navigation error response', function (): void {
    $this->call('HEAD', '/missing-page', server: ['HTTP_X_INERTIA' => 'true'])
        ->assertNotFound()
        ->assertHeader('X-Inertia', 'true');
});

test('validation failures preserve the JSON 422 response', function (string $path, array $headers): void {
    Route::post($path, fn (Request $request) => $request->validate(['name' => 'required']));

    $this->post($path, [], $headers)
        ->assertUnprocessable()
        ->assertJsonValidationErrors('name')
        ->assertJsonMissingPath('errorDetail');
})->with([
    'API without an Accept header' => ['/api/_tests/validation', []],
    'ordinary JSON' => ['/_tests/validation', ['Accept' => 'application/json']],
]);

test('a missing API route returns JSON 404 without an Accept header', function (): void {
    $this->get('/api/missing')
        ->assertNotFound()
        ->assertJsonStructure(['message'])
        ->assertJsonMissingPath('component');
});

test('json 404 response does not use the inertia error payload', function (): void {
    $this->getJson('/missing-page')
        ->assertNotFound()
        ->assertJsonStructure(['message'])
        ->assertJsonMissingPath('errorDetail');
});

test('inertia server error preserves the debug response', function (): void {
    config(['app.debug' => true]);
    Exceptions::fake();
    Route::post('/_tests/debug-error', fn () => throw new RuntimeException('Debug error details'));

    $this->withHeader('X-Inertia', 'true')
        ->post('/_tests/debug-error')
        ->assertInternalServerError()
        ->assertSee('Debug error details')
        ->assertHeaderMissing('X-Inertia');

    Exceptions::assertReported(RuntimeException::class);
});

test('expired ordinary JSON requests return 419 without a redirect or flash', function (): void {
    Route::post('/_tests/expired', fn () => abort(419, 'Session expired'));

    $this->postJson('/_tests/expired')
        ->assertStatus(419)
        ->assertJsonPath('message', 'Session expired')
        ->assertHeaderMissing('Location')
        ->assertInertiaFlashMissing('warn_message');
});

test('Inertia GET errors render a shared error page rather than a toast', function (): void {
    $this->get('/missing-page', ['X-Inertia' => 'true'])
        ->assertNotFound()
        ->assertHeader('X-Inertia', 'true')
        ->assertJsonPath('component', 'Error')
        ->assertJsonPath('props.status', 404)
        ->assertJsonPath('props.config.appName', config('app.name'))
        ->assertJsonMissingPath('errorSummary');
});

test('throttled Inertia mutations return configured feedback and preserve Retry-After', function (): void {
    Route::post('/_tests/throttled', fn () => response()->noContent())->middleware('throttle:1,1');

    $this->post('/_tests/throttled')->assertNoContent();

    $this->post('/_tests/throttled', [], ['X-Inertia' => 'true'])
        ->assertTooManyRequests()
        ->assertHeader('Retry-After')
        ->assertJsonPath('status', 429)
        ->assertJsonPath('errorDetail', config('errors.statuses.429.detail'))
        ->assertJsonPath('errorIcon', 'timer');
});

test('unknown server errors use the configured 5xx toast fallback with debug disabled', function (): void {
    config(['app.debug' => false]);
    Route::post('/_tests/server-error', fn () => abort(599));

    $this->post('/_tests/server-error', [], ['X-Inertia' => 'true'])
        ->assertStatus(599)
        ->assertJsonPath('status', 599)
        ->assertJsonPath('errorSummary', 'Error - 599')
        ->assertJsonPath('errorDetail', config('errors.defaults.5xx.detail'))
        ->assertJsonPath('errorIcon', 'server-crash');
});

test('debug browser navigation errors retain the diagnostic page', function (): void {
    config(['app.debug' => true]);
    Exceptions::fake();
    Route::get('/_tests/debug', fn () => throw new RuntimeException('Browser diagnostic'));

    $this->get('/_tests/debug')
        ->assertInternalServerError()
        ->assertSee('Browser diagnostic')
        ->assertHeaderMissing('X-Inertia');

    Exceptions::assertReported(RuntimeException::class);
});

test('debug JSON Inertia mutations retain the original exception message', function (): void {
    config(['app.debug' => true]);
    Exceptions::fake();
    Route::post('/_tests/debug', fn () => throw new RuntimeException('JSON diagnostic'));

    $this->postJson('/_tests/debug', [], ['X-Inertia' => 'true'])
        ->assertInternalServerError()
        ->assertJsonPath('message', 'JSON diagnostic')
        ->assertJsonMissingPath('errorSummary');

    Exceptions::assertReported(RuntimeException::class);
});
