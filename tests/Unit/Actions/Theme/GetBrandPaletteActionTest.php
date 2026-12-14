<?php

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Exceptions;
use Nezasa\Checkout\Actions\Theme\GetBrandPaletteAction;
use Nezasa\Checkout\Dtos\View\BrandPalette;
use Nezasa\Checkout\Integrations\Nezasa\Requests\Theme\GetThemeSettingsRequest;
use Saloon\Exceptions\Request\FatalRequestException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;
use Saloon\Http\Response;

beforeEach(function (): void {
    Config::set('checkout.nezasa.base_url', 'https://gowayb2c.tripbuilder.app');
    Config::set('checkout.nezasa.theme.enabled', true);
});

it('shows the default blue without asking the IBE when the theme is disabled', function (): void {
    Config::set('checkout.nezasa.theme.enabled', false);
    $mockClient = MockClient::global([GetThemeSettingsRequest::class => mockFixture('theme_settings_response')]);

    expect(resolve(GetBrandPaletteAction::class)->run())->toEqual(BrandPalette::default());

    $mockClient->assertNothingSent();
});

it('shows the brand colour from the IBE of the TripBuilder', function (): void {
    $mockClient = MockClient::global([GetThemeSettingsRequest::class => mockFixture('theme_settings_response')]);

    expect(resolve(GetBrandPaletteAction::class)->run())->toEqual(BrandPalette::fromColor('#2628DD'));

    $mockClient->assertSent(fn (Request $request, Response $response): bool => $response->getPendingRequest()->getUrl()
        === 'https://gowayb2c-ibe.tripbuilder.app/theming-service/v1/theme-settings');
});

it('asks the IBE once an hour', function (): void {
    $mockClient = MockClient::global([GetThemeSettingsRequest::class => mockFixture('theme_settings_response')]);

    resolve(GetBrandPaletteAction::class)->run();
    $this->travel(59)->minutes();

    expect(resolve(GetBrandPaletteAction::class)->run())->toEqual(BrandPalette::fromColor('#2628DD'));
    $mockClient->assertSentCount(1);

    $this->travel(2)->minutes();
    resolve(GetBrandPaletteAction::class)->run();

    $mockClient->assertSentCount(2);
});

it('asks the IBE of the other TripBuilder when the base URL changes', function (): void {
    $mockClient = MockClient::global([GetThemeSettingsRequest::class => mockFixture('theme_settings_response')]);

    resolve(GetBrandPaletteAction::class)->run();
    Config::set('checkout.nezasa.base_url', 'https://rjholidays.tripbuilder.app');
    resolve(GetBrandPaletteAction::class)->run();

    $mockClient->assertSentCount(2);
    $mockClient->assertSent(fn (Request $request, Response $response): bool => $response->getPendingRequest()->getUrl()
        === 'https://rjholidays-ibe.tripbuilder.app/theming-service/v1/theme-settings');
});

it('shows the default blue when the IBE has no valid brand colour', function (MockResponse $response): void {
    MockClient::global([GetThemeSettingsRequest::class => $response]);

    expect(resolve(GetBrandPaletteAction::class)->run())->toEqual(BrandPalette::default());
})->with([
    'login required' => fn (): MockResponse => MockResponse::make(['error' => 'Credentials required'], 401),
    'not found page' => fn (): MockResponse => MockResponse::make('<title>Page not found</title>', 404),
    'theme without colours' => fn (): MockResponse => MockResponse::make(['theme' => ['radius' => ['m' => '6px']]]),
    'no hex colour' => fn (): MockResponse => MockResponse::make(['theme' => ['colors' => ['primary' => 'red']]]),
]);

it('shows the default blue and reports it when the IBE cannot be read', function (MockResponse $response, string $exception): void {
    Exceptions::fake();
    MockClient::global([GetThemeSettingsRequest::class => $response]);

    expect(resolve(GetBrandPaletteAction::class)->run())->toEqual(BrandPalette::default());

    Exceptions::assertReported($exception);
})->with([
    'unreachable' => [
        fn (): MockResponse => MockResponse::make()->throw(
            fn (PendingRequest $pendingRequest): FatalRequestException => new FatalRequestException(new Exception('Connection timed out'), $pendingRequest)
        ),
        FatalRequestException::class,
    ],
    'broken JSON' => [fn (): MockResponse => MockResponse::make('{"theme":'), JsonException::class],
]);

it('asks the IBE again 5 minutes after it had no brand colour', function (): void {
    $mockClient = MockClient::global([GetThemeSettingsRequest::class => MockResponse::make(['error' => 'Credentials required'], 401)]);

    resolve(GetBrandPaletteAction::class)->run();
    $this->travel(4)->minutes();
    resolve(GetBrandPaletteAction::class)->run();

    $mockClient->assertSentCount(1);

    $this->travel(2)->minutes();
    resolve(GetBrandPaletteAction::class)->run();

    $mockClient->assertSentCount(2);
});

it('shows the default blue without asking when the base URL has no subdomain', function (): void {
    Config::set('checkout.nezasa.base_url', 'must_be_set_in_env');
    $mockClient = MockClient::global([GetThemeSettingsRequest::class => mockFixture('theme_settings_response')]);

    expect(resolve(GetBrandPaletteAction::class)->run())->toEqual(BrandPalette::default());

    $mockClient->assertNothingSent();
});
