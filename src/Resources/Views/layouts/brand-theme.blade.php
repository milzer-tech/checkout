{{--
    The colours of the buttons, links, stepper and payment choices: the TripBuilder's brand colour when
    CHECKOUT_NEZASA_THEME_ENABLED is set, otherwise the default blue. The classes are written here instead of in
    Tailwind, so the colours work without rebuilding the assets of the application. Each "brand-*" class stands for
    the Tailwind class of the same shade, e.g. "brand-bg-500 brand-hover-bg-600" for "bg-blue-500 hover:bg-blue-600",
    and the "accent" classes for Nezasa's blue, e.g. "brand-bg-accent-8" for "bg-[#2681FF14]".
--}}
@php($brandPalette = app(\Nezasa\Checkout\Actions\Theme\GetBrandPaletteAction::class)->run())
<style>
    :root {
@foreach($brandPalette->cssVariables() as $name => $value)
        {{ $name }}: {{ $value }};
@endforeach
    }

    .brand-bg-500 { background-color: var(--checkout-brand-500); }
    .brand-bg-600 { background-color: var(--checkout-brand-600); }
    .brand-hover-bg-50:hover { background-color: var(--checkout-brand-50); }
    .brand-hover-bg-600:hover { background-color: var(--checkout-brand-600); }
    .brand-hover-bg-700:hover { background-color: var(--checkout-brand-700); }
    .brand-text-contrast { color: var(--checkout-brand-contrast); }
    .brand-text-500 { color: var(--checkout-brand-500); }
    .brand-text-600 { color: var(--checkout-brand-600); }
    .brand-text-700 { color: var(--checkout-brand-700); }
    .brand-hover-text-600:hover { color: var(--checkout-brand-600); }
    .brand-hover-text-700:hover { color: var(--checkout-brand-700); }
    .brand-border-200 { border-color: var(--checkout-brand-200); }
    .brand-border-500 { border-color: var(--checkout-brand-500); }
    .brand-border-600 { border-color: var(--checkout-brand-600); }
    {{-- Colours the ring of Tailwind's "ring-*" width classes. --}}
    .brand-ring-500 { --tw-ring-color: var(--checkout-brand-500); }
    {{-- The ring around the current step, like "shadow-[0px_0px_0px_4px] shadow-blue-300". --}}
    .brand-halo-300 { box-shadow: 0 0 0 4px var(--checkout-brand-300); }
    {{-- The links in a text, like "[&_a]:text-blue-600", "[&_a:hover]:text-blue-700" and "[&_a]:hover:text-blue-800". --}}
    .brand-links-600 a { color: var(--checkout-brand-600); }
    .brand-links-hover-700 a:hover { color: var(--checkout-brand-700); }
    .brand-hover-links-800:hover a { color: var(--checkout-brand-800); }
    {{-- The accent at full, 8% and 20% opacity, like "text-[#2681FF]", "bg-[#2681FF14]" and "ring-[#2681FF33]". --}}
    .brand-bg-accent { background-color: var(--checkout-brand-accent); }
    .brand-bg-accent-8 { background-color: var(--checkout-brand-accent-8); }
    .brand-hover-bg-accent-8:hover { background-color: var(--checkout-brand-accent-8); }
    .brand-text-accent { color: var(--checkout-brand-accent); }
    .brand-border-accent { border-color: var(--checkout-brand-accent); }
    .brand-border-accent-8 { border-color: var(--checkout-brand-accent-8); }
    .brand-hover-border-accent:hover { border-color: var(--checkout-brand-accent); }
    .brand-focus-ring-accent-20:focus { --tw-ring-color: var(--checkout-brand-accent-20); }
    {{-- Like "peer-checked:*", for the payment choices: the element after a checked ".peer" input. --}}
    .peer:checked ~ .brand-peer-checked-border-accent { border-color: var(--checkout-brand-accent); }
    .peer:checked ~ .brand-peer-checked-ring-accent-20 { --tw-ring-color: var(--checkout-brand-accent-20); }
</style>
