{{--
    Metadata brand & SEO MOLECORA (dipakai semua layout website).
    Halaman bisa mengisi:
      @section('title', 'Judul Halaman')          → "Judul Halaman · MOLECORA"
      @section('meta_description', '...')
      @section('og_image', 'https://...')          → opsional, gambar khusus halaman
    Tanpa section 'title' → "MOLECORA | Chemical & Laboratory Supplies".
--}}
@use('App\Support\Brand')
@php
    // @section('x', 'nilai') menyimpan nilai yang sudah di-escape — decode agar tidak double-escape.
    $section = fn (string $name) => trim(html_entity_decode($__env->yieldContent($name), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    $pageTitle = $section('title');
    $fullTitle = $pageTitle !== '' ? $pageTitle.' · '.Brand::NAME : Brand::fullTitle();
    $description = $section('meta_description') ?: Brand::DESCRIPTION;
    $ogImage = $section('og_image') ?: Brand::ogImage();
    $canonical = url()->current();
@endphp
<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $description }}">
<meta name="application-name" content="{{ Brand::NAME }}">
<meta name="apple-mobile-web-app-title" content="{{ Brand::NAME }}">
<meta name="theme-color" content="{{ Brand::THEME_COLOR }}">
<link rel="canonical" href="{{ $canonical }}">
<link rel="manifest" href="{{ asset('site.webmanifest') }}">

{{-- Open Graph --}}
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ Brand::NAME }}">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:locale" content="id_ID">
@if ($ogImage)
    <meta property="og:image" content="{{ $ogImage }}">
@endif

{{-- Twitter --}}
<meta name="twitter:card" content="{{ $ogImage ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title" content="{{ $fullTitle }}">
<meta name="twitter:description" content="{{ $description }}">
@if ($ogImage)
    <meta name="twitter:image" content="{{ $ogImage }}">
@endif

{{-- Structured data: hanya data yang memang ada (tanpa kontak/alamat karangan).
     Dibangun di blok PHP karena kata context dengan awalan @ di luar blok dibaca Blade sebagai directive. --}}
@php
    $jsonLd = json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => Brand::NAME,
        'slogan' => Brand::TAGLINE,
        'description' => Brand::DESCRIPTION,
        'url' => url('/'),
        'logo' => Brand::mark() ?? Brand::logo(),
    ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
@endphp
<script type="application/ld+json">{!! $jsonLd !!}</script>
