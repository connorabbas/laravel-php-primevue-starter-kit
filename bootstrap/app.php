<?php

use App\Data\ErrorToastResponseData;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Inertia\ExceptionResponse;
use Inertia\Inertia;
use Inertia\Support\Header;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: ['colorScheme']);
        $middleware->web(
            append: [
                HandleInertiaRequests::class,
                AddLinkHeadersForPreloadedAssets::class,
            ],
        );
        $middleware->trustProxies(
            headers: Request::HEADER_X_FORWARDED_FOR
                | Request::HEADER_X_FORWARDED_HOST
                | Request::HEADER_X_FORWARDED_PORT
                | Request::HEADER_X_FORWARDED_PROTO,
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request): bool => $request->is('api', 'api/*') || $request->expectsJson(),
        );
        $exceptions->respond(function (Response $response, Throwable $exception, Request $request): Response {
            $statusCode = $response->getStatusCode();
            $isInertia = (bool) $request->header(Header::INERTIA);

            if ($statusCode < 400 || $request->is('api', 'api/*') || (! $isInertia && $request->expectsJson())) {
                return $response;
            }

            if ($statusCode === 419) {
                return Inertia::flash(
                    'warn_message',
                    config('errors.statuses.419.detail', 'The page expired, please try again.'),
                )->back(Response::HTTP_SEE_OTHER);
            }

            if ($statusCode >= 500 && app()->hasDebugModeEnabled()) {
                return $response;
            }

            $metadata = config("errors.statuses.{$statusCode}")
                ?? config($statusCode >= 500 ? 'errors.defaults.5xx' : 'errors.defaults.4xx', []);
            $title = Response::$statusTexts[$statusCode] ?? 'Error';
            $detail = $metadata['detail'] ?? 'An unexpected error occurred.';

            if ($isInertia && ! $request->isMethodSafe()) {
                $payload = new ErrorToastResponseData(
                    status: $statusCode,
                    errorSummary: "{$title} - {$statusCode}",
                    errorDetail: $detail,
                    errorIcon: $metadata['icon'] ?? 'triangle-alert',
                );

                $errorResponse = response()->json($payload->toArray(), $statusCode);
            } else {
                $errorResponse = app(ExceptionResponse::class, [
                    'exception' => $exception,
                    'request' => $request,
                    'response' => $response,
                ])->render('Error', [
                    'title' => $title,
                    'detail' => $detail,
                    'status' => $statusCode,
                    'homepageRoute' => route('index', absolute: false),
                ])->withSharedData()->toResponse($request);
            }

            $errorResponse->headers->add(array_intersect_key(
                $response->headers->all(),
                array_flip(['allow', 'retry-after', 'www-authenticate']),
            ));

            return $errorResponse;
        });
    })->create();
