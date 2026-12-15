{{--
    The TripBuilder's brand colour, shown when CHECKOUT_NEZASA_THEME_ENABLED is set and the colour could be read.
    Otherwise nothing is output, and the checkout keeps the colours of its own classes, including colours an
    application changed in its Tailwind config or CSS.

    The views keep their colour classes and add a "brand-*" class of the same shade, e.g. "bg-blue-500 hover:bg-blue-600
    brand-bg-500 brand-hover-bg-600", or an "accent" class for Nezasa's blue, e.g. "bg-[#2681FF14] brand-bg-accent-8".
    The rules start with ":root", so they win over the Tailwind class they stand for, whichever CSS loads first.
    They are written here instead of in Tailwind, so the colours need no rebuild of the application's assets.
--}}
@php($brandPalette = app(\Nezasa\Checkout\Actions\Theme\GetBrandPaletteAction::class)->run())
@if($brandPalette !== null)
<style>
    :root {
@foreach($brandPalette->cssVariables() as $name => $value)
        {{ $name }}: {{ $value }};
@endforeach
    }

    :root .brand-bg-500 { background-color: var(--checkout-brand-500); }
    :root .brand-bg-600 { background-color: var(--checkout-brand-600); }
    :root .brand-hover-bg-50:hover { background-color: var(--checkout-brand-50); }
    :root .brand-hover-bg-600:hover { background-color: var(--checkout-brand-600); }
    :root .brand-hover-bg-700:hover { background-color: var(--checkout-brand-700); }
    :root .brand-text-contrast { color: var(--checkout-brand-contrast); }
    :root .brand-text-500 { color: var(--checkout-brand-500); }
    :root .brand-text-600 { color: var(--checkout-brand-600); }
    :root .brand-text-700 { color: var(--checkout-brand-700); }
    :root .brand-hover-text-600:hover { color: var(--checkout-brand-600); }
    :root .brand-hover-text-700:hover { color: var(--checkout-brand-700); }
    :root .brand-border-200 { border-color: var(--checkout-brand-200); }
    :root .brand-border-500 { border-color: var(--checkout-brand-500); }
    :root .brand-border-600 { border-color: var(--checkout-brand-600); }
    {{-- Colours the ring of Tailwind's "ring-*" width classes. --}}
    :root .brand-ring-500 { --tw-ring-color: var(--checkout-brand-500); }
    {{-- The ring around the current step, like "shadow-[0px_0px_0px_4px] shadow-blue-300". --}}
    :root .brand-halo-300 { box-shadow: 0 0 0 4px var(--checkout-brand-300); }
    {{-- The links in a text, like "[&_a]:text-blue-600", "[&_a:hover]:text-blue-700" and "[&_a]:hover:text-blue-800". --}}
    :root .brand-links-600 a { color: var(--checkout-brand-600); }
    :root .brand-links-hover-700 a:hover { color: var(--checkout-brand-700); }
    :root .brand-hover-links-800:hover a { color: var(--checkout-brand-800); }
    {{-- The accent at full, 8% and 20% opacity, like "text-[#2681FF]", "bg-[#2681FF14]" and "ring-[#2681FF33]". --}}
    :root .brand-bg-accent { background-color: var(--checkout-brand-accent); }
    :root .brand-bg-accent-8 { background-color: var(--checkout-brand-accent-8); }
    :root .brand-hover-bg-accent-8:hover { background-color: var(--checkout-brand-accent-8); }
    :root .brand-text-accent { color: var(--checkout-brand-accent); }
    :root .brand-border-accent { border-color: var(--checkout-brand-accent); }
    :root .brand-border-accent-8 { border-color: var(--checkout-brand-accent-8); }
    :root .brand-hover-border-accent:hover { border-color: var(--checkout-brand-accent); }
    :root .brand-focus-ring-accent-20:focus { --tw-ring-color: var(--checkout-brand-accent-20); }
    {{-- Like "peer-checked:*", for the payment choices: the element after a checked ".peer" input. --}}
    :root .peer:checked ~ .brand-peer-checked-border-accent { border-color: var(--checkout-brand-accent); }
    :root .peer:checked ~ .brand-peer-checked-ring-accent-20 { --tw-ring-color: var(--checkout-brand-accent-20); }
</style>
@endif
