{{-- Disisipkan ke <head> panel admin (PanelsRenderHook::HEAD_END) --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
@php $adminCss = public_path('css/molecora-admin.css'); @endphp
<link rel="stylesheet" href="{{ asset('css/molecora-admin.css') }}?v={{ is_file($adminCss) ? filemtime($adminCss) : '1' }}">
<meta name="theme-color" content="{{ \App\Support\Brand::THEME_COLOR }}">
