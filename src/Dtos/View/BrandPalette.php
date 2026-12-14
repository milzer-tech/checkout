<?php

declare(strict_types=1);

namespace Nezasa\Checkout\Dtos\View;

use Nezasa\Checkout\Dtos\BaseDto;

/**
 * The colours the checkout shows its buttons, links, stepper and payment choices in. The shades follow
 * Tailwind's numbering, so 500 is the brand colour itself, lower shades are lighter and higher shades are darker.
 */
class BrandPalette extends BaseDto
{
    /**
     * The text colour on the brand colour when white is too light to read on it.
     */
    private const string DARK_TEXT = '#111827';

    /**
     * @param  array<int, string>  $shades  The colours by shade, as #rrggbb.
     * @param  string  $contrast  The text colour on the 500 shade.
     * @param  string  $accent  The colour of the payment choices and the support links, as #rrggbb.
     */
    public function __construct(
        public array $shades,
        public string $contrast,
        public string $accent,
    ) {}

    /**
     * Get the colours the checkout has without a brand colour: Tailwind's blue, and Nezasa's blue as the accent.
     */
    public static function default(): self
    {
        return new self(
            shades: [
                50 => '#eff6ff',
                200 => '#bfdbfe',
                300 => '#93c5fd',
                500 => '#3b82f6',
                600 => '#2563eb',
                700 => '#1d4ed8',
                800 => '#1e40af',
            ],
            contrast: '#ffffff',
            accent: '#2681ff',
        );
    }

    /**
     * Make the palette of a brand colour, or null when the colour is not a hex colour like #BF062F or #fff.
     */
    public static function fromColor(string $color): ?self
    {
        $hex = self::normalizeColor($color);

        if ($hex === null) {
            return null;
        }

        $rgb = array_map(hexdec(...), str_split(substr($hex, 1), 2));
        $white = [255, 255, 255];
        $black = [0, 0, 0];

        return new self(
            shades: [
                50 => self::mix($rgb, $white, 0.92),
                200 => self::mix($rgb, $white, 0.7),
                300 => self::mix($rgb, $white, 0.5),
                500 => $hex,
                600 => self::mix($rgb, $black, 0.15),
                700 => self::mix($rgb, $black, 0.3),
                800 => self::mix($rgb, $black, 0.45),
            ],
            // White text, unless its contrast is below 3:1, the WCAG minimum for buttons and large text.
            contrast: 1.05 / (self::luminance($rgb) + 0.05) >= 3 ? '#ffffff' : self::DARK_TEXT,
            accent: $hex,
        );
    }

    /**
     * Get a hex colour as #rrggbb, or null when it is not a hex colour like #BF062F or #fff.
     */
    public static function normalizeColor(string $color): ?string
    {
        $color = strtolower(trim($color));

        if (preg_match('/^#[0-9a-f]{3}$/', $color) === 1) {
            return '#'.$color[1].$color[1].$color[2].$color[2].$color[3].$color[3];
        }

        return preg_match('/^#[0-9a-f]{6}$/', $color) === 1 ? $color : null;
    }

    /**
     * Get the palette as CSS custom properties.
     *
     * @return array<string, string>
     */
    public function cssVariables(): array
    {
        $variables = [];

        foreach ($this->shades as $shade => $color) {
            $variables["--checkout-brand-{$shade}"] = $color;
        }

        $variables['--checkout-brand-contrast'] = $this->contrast;

        // The accent at full, 8% (hex 14) and 20% (hex 33) opacity, like the views' "#2681FF14" and "#2681FF33".
        $variables['--checkout-brand-accent'] = $this->accent;
        $variables['--checkout-brand-accent-8'] = $this->accent.'14';
        $variables['--checkout-brand-accent-20'] = $this->accent.'33';

        return $variables;
    }

    /**
     * Mix a colour with another, where the share is how much of the other colour goes in.
     *
     * @param  array<int, int|float>  $rgb
     * @param  array<int, int>  $other
     */
    private static function mix(array $rgb, array $other, float $share): string
    {
        $mixed = array_map(
            fn (int|float $channel, int $otherChannel): string => sprintf('%02x', (int) round($channel + ($otherChannel - $channel) * $share)),
            $rgb,
            $other,
        );

        return '#'.implode('', $mixed);
    }

    /**
     * Get the relative luminance of a colour as WCAG defines it.
     *
     * @param  array<int, int|float>  $rgb
     */
    private static function luminance(array $rgb): float
    {
        [$red, $green, $blue] = array_map(function (int|float $channel): float {
            $channel /= 255;

            return $channel <= 0.04045 ? $channel / 12.92 : (($channel + 0.055) / 1.055) ** 2.4;
        }, $rgb);

        return 0.2126 * $red + 0.7152 * $green + 0.0722 * $blue;
    }
}
