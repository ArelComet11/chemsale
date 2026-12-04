{{--
    Logo ChemSale untuk panel Filament.
    Dua varian dirender; CSS (public/css/chemsale-admin.css) memilih yang tepat:
    - .cs-logo-on-light : topbar / halaman login (background terang)
    - .cs-logo-on-dark  : sidebar navy & dark mode
--}}
@php
    $light = \App\Support\Brand::logo();
    $dark = \App\Support\Brand::logo(onDark: true);
    $mark = \App\Support\Brand::mark();
@endphp
<span class="cs-brand">
    <span class="cs-logo-on-light">
        @if ($light)
            <img src="{{ $light }}" alt="ChemSale" class="cs-brand-img">
        @else
            <span class="cs-brand-text">ChemSale</span>
        @endif
    </span>
    <span class="cs-logo-on-dark">
        @if ($dark)
            <img src="{{ $dark }}" alt="ChemSale" class="cs-brand-img">
        @else
            <span class="cs-brand-text">ChemSale</span>
        @endif
    </span>
    @if ($mark)
        <img src="{{ $mark }}" alt="" aria-hidden="true" class="cs-brand-mark">
    @endif
</span>
