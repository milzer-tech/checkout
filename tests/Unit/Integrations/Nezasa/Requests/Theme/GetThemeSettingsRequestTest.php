<?php

use Nezasa\Checkout\Integrations\Nezasa\Connectors\NezasaIbeConnector;
use Nezasa\Checkout\Integrations\Nezasa\Requests\Theme\GetThemeSettingsRequest;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Request;
use Saloon\Http\Response;

it('reads the brand colour from the theme settings of the IBE', function (): void {
    $mockClient = MockClient::global([GetThemeSettingsRequest::class => mockFixture('theme_settings_response')]);

    $theme = NezasaIbeConnector::make('https://gowayb2c-ibe.tripbuilder.app')
        ->send(new GetThemeSettingsRequest)
        ->dto();

    expect($theme->primaryColor)->toBe('#2628DD');

    $mockClient->assertSent(fn (Request $request, Response $response): bool => $response->getPendingRequest()->getUrl()
        === 'https://gowayb2c-ibe.tripbuilder.app/theming-service/v1/theme-settings');
});

it('has no brand colour when the IBE does not answer with one', function (MockResponse $response): void {
    MockClient::global([GetThemeSettingsRequest::class => $response]);

    $theme = NezasaIbeConnector::make('https://gowayb2c-ibe.tripbuilder.app')
        ->send(new GetThemeSettingsRequest)
        ->dto();

    expect($theme->primaryColor)->toBeNull();
})->with([
    'login required' => fn (): MockResponse => MockResponse::make(['error' => 'Credentials required'], 401),
    'not found page' => fn (): MockResponse => MockResponse::make('<title>Page not found</title>', 404),
    'theme without colours' => fn (): MockResponse => MockResponse::make(['theme' => ['radius' => ['m' => '6px']]]),
    'colour that is no text' => fn (): MockResponse => MockResponse::make(['theme' => ['colors' => ['primary' => 123]]]),
]);
