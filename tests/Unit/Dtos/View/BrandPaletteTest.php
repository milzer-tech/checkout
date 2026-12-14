<?php

use Nezasa\Checkout\Dtos\View\BrandPalette;

it('has the blue the checkout showed before by default', function (): void {
    expect(BrandPalette::default()->cssVariables())->toBe([
        '--checkout-brand-50' => '#eff6ff',
        '--checkout-brand-200' => '#bfdbfe',
        '--checkout-brand-300' => '#93c5fd',
        '--checkout-brand-500' => '#3b82f6',
        '--checkout-brand-600' => '#2563eb',
        '--checkout-brand-700' => '#1d4ed8',
        '--checkout-brand-800' => '#1e40af',
        '--checkout-brand-contrast' => '#ffffff',
        '--checkout-brand-accent' => '#2681ff',
        '--checkout-brand-accent-8' => '#2681ff14',
        '--checkout-brand-accent-20' => '#2681ff33',
    ]);
});

it('makes lighter and darker shades of the brand colour', function (): void {
    expect(BrandPalette::fromColor('#2628DD')?->cssVariables())->toBe([
        '--checkout-brand-50' => '#eeeefc',
        '--checkout-brand-200' => '#bebff5',
        '--checkout-brand-300' => '#9394ee',
        '--checkout-brand-500' => '#2628dd',
        '--checkout-brand-600' => '#2022bc',
        '--checkout-brand-700' => '#1b1c9b',
        '--checkout-brand-800' => '#15167a',
        '--checkout-brand-contrast' => '#ffffff',
        '--checkout-brand-accent' => '#2628dd',
        '--checkout-brand-accent-8' => '#2628dd14',
        '--checkout-brand-accent-20' => '#2628dd33',
    ]);
});

it('makes every shade from light to dark', function (string $color): void {
    $brightness = array_map(
        fn (string $shade): int => array_sum(array_map(hexdec(...), str_split(substr($shade, 1), 2))),
        array_values(BrandPalette::fromColor($color)->shades),
    );

    expect($brightness)->toBe(collect($brightness)->sortDesc()->values()->all());
})->with(['#BF062F', '#2628DD', '#2681FF', '#FFD700', '#000000']);

it('writes white on the brand colour unless white is too light to read on it', function (string $color, string $contrast): void {
    expect(BrandPalette::fromColor($color)?->contrast)->toBe($contrast);
})->with([
    'RJ Holidays red' => ['#BF062F', '#ffffff'],
    'Goway blue' => ['#2628DD', '#ffffff'],
    'Nezasa blue' => ['#2681FF', '#ffffff'],
    'Tailwind blue' => ['#3b82f6', '#ffffff'],
    'amber' => ['#F59E0B', '#111827'],
    'yellow' => ['#FFD700', '#111827'],
    'white' => ['#ffffff', '#111827'],
]);

it('accepts hex colours only', function (string $color, ?string $normalized): void {
    expect(BrandPalette::normalizeColor($color))->toBe($normalized)
        ->and(BrandPalette::fromColor($color)?->shades[500])->toBe($normalized);
})->with([
    'six digits' => ['#BF062F', '#bf062f'],
    'three digits' => ['#AbC', '#aabbcc'],
    'with spaces' => [' #2628DD ', '#2628dd'],
    'a name' => ['red', null],
    'rgb' => ['rgb(191, 6, 47)', null],
    'without a hash' => ['BF062F', null],
    'five digits' => ['#BF062', null],
    'with alpha' => ['#BF062FFF', null],
    'CSS that closes the rule' => ['#BF062F; } body { display: none', null],
    'HTML' => ['</style><script>alert(1)</script>', null],
    'empty' => ['', null],
]);
