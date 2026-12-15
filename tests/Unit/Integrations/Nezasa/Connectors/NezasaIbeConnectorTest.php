<?php

declare(strict_types=1);

use Nezasa\Checkout\Integrations\Nezasa\Connectors\NezasaIbeConnector;

it('gets the URL of the IBE from the URL of the TripBuilder', function (string $tripBuilderUrl, ?string $ibeUrl): void {
    expect(NezasaIbeConnector::urlOf($tripBuilderUrl))->toBe($ibeUrl);
})->with([
    'production' => ['https://gowayb2c.tripbuilder.app', 'https://gowayb2c-ibe.tripbuilder.app'],
    'staging' => ['https://milzercheckout.stg.tripbuilder.app', 'https://milzercheckout-ibe.stg.tripbuilder.app'],
    'with a path' => ['https://gowayb2c.tripbuilder.app/', 'https://gowayb2c-ibe.tripbuilder.app'],
    'with spaces and capitals' => [' https://GowayB2C.TripBuilder.app ', 'https://gowayb2c-ibe.tripbuilder.app'],
    'already the IBE' => ['https://gowayb2c-ibe.tripbuilder.app', 'https://gowayb2c-ibe.tripbuilder.app'],
    'with a port' => ['http://gowayb2c.tripbuilder.test:8080', 'http://gowayb2c-ibe.tripbuilder.test:8080'],
    'without a subdomain' => ['https://localhost', null],
    'not a URL' => ['must_be_set_in_env', null],
    'empty' => ['', null],
]);

it('uses the IBE as its base URL', function (): void {
    expect(NezasaIbeConnector::make('https://gowayb2c-ibe.tripbuilder.app')->resolveBaseUrl())
        ->toBe('https://gowayb2c-ibe.tripbuilder.app');
});

it('has short timeouts, as the page waits for it', function (): void {
    $connector = NezasaIbeConnector::make('https://gowayb2c-ibe.tripbuilder.app');

    expect($connector->getConnectTimeout())->toBe(floatval(3))
        ->and($connector->getRequestTimeout())->toBe(floatval(5));
});

it('sends no credentials', function (): void {
    $connector = NezasaIbeConnector::make('https://gowayb2c-ibe.tripbuilder.app');

    expect($connector->getAuthenticator())->toBeNull()
        ->and($connector->headers()->all())->toBe(['Accept' => 'application/json']);
});
