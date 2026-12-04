{{--
    Logo MOLECORA untuk panel Filament (sidebar, topbar, halaman login).
    Dua varian dirender; CSS (public/css/molecora-admin.css) memilih yang tepat:
    - .mc-logo-on-light : topbar / halaman login (background terang)
    - .mc-logo-on-dark  : sidebar navy & dark mode
--}}
@use('App\Support\Brand')
@php
    $light = Brand::logo();
    $dark = Brand::logo(onDark: true);
@endphp
<span class="mc-brand">
    <span class="mc-logo-on-light">
        @if ($light)
            <img src="{{ $light }}" alt="{{ Brand::NAME }}" class="mc-brand-img">
        @else
            <span class="mc-brand-placeholder">
                <span class="mc-brand-text">{{ Brand::NAME }}</span>
                <span class="mc-brand-tagline">{{ Brand::TAGLINE }}</span>
            </span>
        @endif
    </span>
    <span class="mc-logo-on-dark">
        @if ($dark)
            <img src="{{ $dark }}" alt="{{ Brand::NAME }}" class="mc-brand-img">
        @else
            <span class="mc-brand-placeholder">
                <span class="mc-brand-text">{{ Brand::NAME }}</span>
                <span class="mc-brand-tagline">{{ Brand::TAGLINE }}</span>
            </span>
        @endif
    </span>
</span>
