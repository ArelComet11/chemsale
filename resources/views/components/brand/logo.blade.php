{{--
    Logo MOLECORA.
    Props:
      variant  : 'horizontal' (default) | 'mark'
      onDark   : true bila diletakkan di atas background gelap
      height   : kelas tinggi Tailwind (default h-9)
      tagline  : true untuk menampilkan tagline di bawah logo
    File logo dibaca dari public/images/brand (lihat App\Support\Brand).
--}}
@props(['variant' => 'horizontal', 'onDark' => false, 'height' => 'h-9', 'tagline' => false])

@use('App\Support\Brand')

@php
    $src = $variant === 'mark' ? Brand::mark() : Brand::logo($onDark);
    // Di dark mode, pakai versi light bila tersedia.
    $darkSrc = ($variant !== 'mark' && ! $onDark) ? Brand::asset('molecora-logo-light') : null;
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex shrink-0 flex-col justify-center']) }}>
    @if ($src)
        <img src="{{ $src }}" alt="{{ Brand::NAME }}" @class([$height, 'w-auto object-contain', 'dark:hidden' => $darkSrc]) decoding="async">
        @if ($darkSrc)
            <img src="{{ $darkSrc }}" alt="" aria-hidden="true" class="{{ $height }} hidden w-auto object-contain dark:block" decoding="async">
        @endif
    @elseif ($variant === 'mark')
        {{-- Placeholder netral sampai file molecora-mark tersedia (bukan logo) --}}
        <span class="{{ $height }} inline-flex aspect-square items-center justify-center rounded-xl bg-navy text-brand-cyan" title="{{ Brand::NAME }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" class="h-1/2 w-1/2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0 1 12 15a9.065 9.065 0 0 0-6.23-.693L5 14.5m14.8.8 1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0 1 12 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5"/></svg>
        </span>
    @else
        {{-- Placeholder teks sampai file molecora-logo tersedia --}}
        <span @class([
            'font-display text-xl font-extrabold uppercase leading-none tracking-[0.12em]',
            'text-white' => $onDark,
            'text-heading' => ! $onDark,
        ])>{{ Brand::NAME }}</span>
    @endif

    @if ($tagline && $variant !== 'mark')
        <span @class([
            'mt-1 text-[0.625rem] font-semibold uppercase leading-none tracking-[0.16em]',
            'text-brand-cyan' => $onDark,
            'text-brand-blue dark:text-accent' => ! $onDark,
        ])>{{ Brand::TAGLINE }}</span>
    @endif
</span>
