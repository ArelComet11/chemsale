{{--
    Logo ChemSale.
    Props:
      variant  : 'horizontal' (default) | 'mark'
      onDark   : true bila diletakkan di atas background gelap
      height   : kelas tinggi Tailwind (default h-9)
    File logo dibaca dari public/images/brand (lihat App\Support\Brand).
--}}
@props(['variant' => 'horizontal', 'onDark' => false, 'height' => 'h-9'])

@php
    $src = $variant === 'mark' ? \App\Support\Brand::mark() : \App\Support\Brand::logo($onDark);
    // Di dark mode, pakai versi light bila tersedia.
    $darkSrc = ($variant !== 'mark' && ! $onDark) ? \App\Support\Brand::asset('chemsale-logo-light') : null;
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex shrink-0 items-center']) }}>
    @if ($src)
        <img src="{{ $src }}" alt="ChemSale" @class([$height, 'w-auto', 'dark:hidden' => $darkSrc]) decoding="async">
        @if ($darkSrc)
            <img src="{{ $darkSrc }}" alt="" aria-hidden="true" class="{{ $height }} hidden w-auto dark:block" decoding="async">
        @endif
    @elseif ($variant === 'mark')
        {{-- Placeholder sementara sampai file chemsale-mark tersedia --}}
        <span class="{{ $height }} inline-flex aspect-square items-center justify-center rounded-xl bg-navy font-display text-sm font-extrabold text-white">CS</span>
    @else
        {{-- Placeholder sementara sampai file chemsale-logo tersedia --}}
        <span @class([
            'font-display text-xl font-extrabold tracking-tight',
            'text-white' => $onDark,
            'text-heading' => ! $onDark,
        ])>ChemSale</span>
    @endif
</span>
