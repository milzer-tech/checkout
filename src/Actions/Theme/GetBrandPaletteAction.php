<?php

declare(strict_types=1);

namespace Nezasa\Checkout\Actions\Theme;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Nezasa\Checkout\Dtos\View\BrandPalette;
use Nezasa\Checkout\Integrations\Nezasa\Connectors\NezasaIbeConnector;
use Nezasa\Checkout\Integrations\Nezasa\Requests\Theme\GetThemeSettingsRequest;
use Throwable;

class GetBrandPaletteAction
{
    /**
     * The seconds the brand colour of a TripBuilder is cached.
     */
    private const int CACHE_SECONDS = 3600;

    /**
     * The seconds a failed read is cached, so the IBE is not asked again on every page.
     */
    private const int FAILED_CACHE_SECONDS = 300;

    /**
     * Get the palette of the TripBuilder's brand colour, or the default palette when the theme is
     * disabled or its colour cannot be read.
     */
    public function run(): BrandPalette
    {
        $color = $this->primaryColor();

        return ($color === null ? null : BrandPalette::fromColor($color)) ?? BrandPalette::default();
    }

    /**
     * Get the brand colour of the TripBuilder's IBE, read once and then taken from the cache.
     */
    private function primaryColor(): ?string
    {
        if (! Config::boolean('checkout.nezasa.theme.enabled')) {
            return null;
        }

        $ibeUrl = NezasaIbeConnector::urlOf(Config::string('checkout.nezasa.base_url'));

        if ($ibeUrl === null) {
            return null;
        }

        $cacheKey = 'checkout-theme-'.$ibeUrl;
        $cached = Cache::get($cacheKey);

        if (is_array($cached)) {
            return is_string($cached['primary_color'] ?? null) ? $cached['primary_color'] : null;
        }

        $color = $this->readPrimaryColor($ibeUrl);

        Cache::put(
            key: $cacheKey,
            value: ['primary_color' => $color],
            ttl: $color === null ? self::FAILED_CACHE_SECONDS : self::CACHE_SECONDS,
        );

        return $color;
    }

    /**
     * Read the brand colour from the theme settings of the IBE, or null when it has no valid one.
     */
    private function readPrimaryColor(string $ibeUrl): ?string
    {
        try {
            $color = NezasaIbeConnector::make($ibeUrl)
                ->send(new GetThemeSettingsRequest)
                ->dto()
                ->primaryColor;
        } catch (Throwable $throwable) {
            report($throwable);

            return null;
        }

        return $color === null ? null : BrandPalette::normalizeColor($color);
    }
}
