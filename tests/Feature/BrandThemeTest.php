<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Config;
use Nezasa\Checkout\Integrations\Nezasa\Requests\Theme\GetThemeSettingsRequest;
use Saloon\Http\Faking\MockClient;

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
    MockClient::getGlobal()?->addResponses([GetThemeSettingsRequest::class => mockFixture('theme_settings_response')]);
});

it('shows the checkout in the default blue when the theme is disabled', function (): void {
    Config::set('checkout.nezasa.theme.enabled', false);

    $this->get(route('traveler-details', brandThemeQueryParams()))
        ->assertOk()
        ->assertSee('--checkout-brand-500: #3b82f6;', false)
        ->assertSee('--checkout-brand-accent: #2681ff;', false)
        ->assertSee('--checkout-brand-contrast: #ffffff;', false)
        ->assertSee('brand-bg-500 brand-hover-bg-600 brand-text-contrast', false);

    MockClient::getGlobal()?->assertNotSent(GetThemeSettingsRequest::class);
});

it('shows the checkout in the brand colour of the TripBuilder when the theme is enabled', function (): void {
    Config::set('checkout.nezasa.theme.enabled', true);

    $this->get(route('traveler-details', brandThemeQueryParams()))
        ->assertOk()
        ->assertSee('--checkout-brand-500: #2628dd;', false)
        ->assertSee('--checkout-brand-600: #2022bc;', false)
        ->assertSee('--checkout-brand-accent: #2628dd;', false)
        ->assertSee('--checkout-brand-contrast: #ffffff;', false)
        ->assertDontSee('#3b82f6', false)
        ->assertDontSee('#2681ff', false)
        ->assertDontSee('#2681FF', false);

    MockClient::getGlobal()?->assertSent(GetThemeSettingsRequest::class);
});
