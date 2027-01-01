<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

test('forwarded URLs are used only from trusted proxies', function (string $proxy, string $expectedUrl): void {
    config(['trustedproxy.proxies' => '10.0.0.10,192.0.2.0/24']);
    Route::get('/_tests/proxy', fn (Request $request) => ['url' => $request->url()]);

    $this->withServerVariables(['REMOTE_ADDR' => $proxy])
        ->getJson('http://localhost/_tests/proxy', [
            'X-Forwarded-Host' => 'starter.example',
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Port' => '8443',
        ])
        ->assertOk()
        ->assertJsonPath('url', $expectedUrl);
})->with([
    'trusted address' => ['10.0.0.10', 'https://starter.example:8443/_tests/proxy'],
    'trusted range' => ['192.0.2.42', 'https://starter.example:8443/_tests/proxy'],
    'untrusted address' => ['10.0.0.20', 'http://localhost/_tests/proxy'],
]);
