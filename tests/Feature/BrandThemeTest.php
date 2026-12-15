<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Config;
use Nezasa\Checkout\Integrations\Nezasa\Requests\Theme\GetThemeSettingsRequest;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

/**
 * @return array<string, string|bool>
 */
function brandThemeQueryParams(): array
{
    return [
        'itineraryId' => 'itinerary-123',
        'checkoutId' => 'checkout-456',
        'origin' => 'IBE',
        'lang' => 'en',
        'rest-payment' => false,
    ];
}

beforeEach(function (): void {
    Config::set('checkout.nezasa.base_url', 'https://gowayb2c.tripbuilder.app');

    fakeInitialNezasaCalls();
});

it('keeps the checkout as it was when the theme is disabled', function (): void {
    Config::set('checkout.nezasa.theme.enabled', false);
    MockClient::getGlobal()?->addResponses([GetThemeSettingsRequest::class => mockFixture('theme_settings_response')]);

    $this->get(route('traveler-details', brandThemeQueryParams()))
        ->assertOk()
        ->assertSee('bg-blue-500 hover:bg-blue-600 text-white brand-bg-500', false)
        ->assertDontSee('--checkout-brand', false)
        ->assertDontSee(':root .brand-', false);

    MockClient::getGlobal()?->assertNotSent(GetThemeSettingsRequest::class);
});

it('keeps the checkout as it was when the theme cannot be read', function (): void {
    Config::set('checkout.nezasa.theme.enabled', true);
    MockClient::getGlobal()?->addResponses([GetThemeSettingsRequest::class => MockResponse::make(['error' => 'Credentials required'], 401)]);

    $this->get(route('traveler-details', brandThemeQueryParams()))
        ->assertOk()
        ->assertSee('bg-blue-500 hover:bg-blue-600 text-white brand-bg-500', false)
        ->assertDontSee('--checkout-brand', false);

    MockClient::getGlobal()?->assertSent(GetThemeSettingsRequest::class);
});

it('shows the checkout in the brand colour of the TripBuilder when the theme is enabled', function (): void {
    Config::set('checkout.nezasa.theme.enabled', true);
    MockClient::getGlobal()?->addResponses([GetThemeSettingsRequest::class => mockFixture('theme_settings_response')]);

    $this->get(route('traveler-details', brandThemeQueryParams()))
        ->assertOk()
        ->assertSee('--checkout-brand-500: #2628dd;', false)
        ->assertSee('--checkout-brand-600: #2022bc;', false)
        ->assertSee('--checkout-brand-accent: #2628dd;', false)
        ->assertSee('--checkout-brand-contrast: #ffffff;', false)
        ->assertSee(':root .brand-bg-500 { background-color: var(--checkout-brand-500); }', false)
        ->assertSee('bg-blue-500 hover:bg-blue-600 text-white brand-bg-500', false);
});
