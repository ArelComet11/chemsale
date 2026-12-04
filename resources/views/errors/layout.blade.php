{{--
    Halaman error MOLECORA — sengaja mandiri (CSS inline, tanpa database & tanpa Vite)
    agar tetap tampil walaupun aplikasi sedang bermasalah.
--}}
@use('App\Support\Brand')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="{{ Brand::THEME_COLOR }}">
    <title>@yield('code') · @yield('title') · {{ Brand::NAME }}</title>
    <link rel="icon" href="{{ Brand::favicon() }}">
    <style>
        :root { color-scheme: light dark; }
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: #fff;
            background:
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='64' viewBox='0 0 56 64'%3E%3Cpath d='M28 2 54 17v30L28 62 2 47V17z' fill='none' stroke='%2316B8C9' stroke-opacity='.12' stroke-width='1.2'/%3E%3C/svg%3E") 0 0 / 56px 64px,
                linear-gradient(135deg, #0B1F33 0%, #102A43 45%, #1677B8 100%);
        }
        main { width: 100%; max-width: 560px; text-align: center; }
        .brand { display: inline-flex; flex-direction: column; align-items: center; gap: 6px; text-decoration: none; color: #fff; }
        .brand img { height: 40px; width: auto; }
        .brand-name { font-family: "Plus Jakarta Sans", Inter, sans-serif; font-weight: 800; font-size: 22px; letter-spacing: .12em; }
        .brand-tag { font-size: 10px; font-weight: 600; letter-spacing: .16em; text-transform: uppercase; color: #16B8C9; }
        .code { margin: 40px 0 0; font-family: "Plus Jakarta Sans", Inter, sans-serif; font-size: clamp(72px, 18vw, 128px); font-weight: 800; line-height: 1;
                background: linear-gradient(90deg, #7FE3EE, #16B8C9 45%, #9ED8FF); -webkit-background-clip: text; background-clip: text; color: transparent; }
        h1 { margin: 12px 0 0; font-family: "Plus Jakarta Sans", Inter, sans-serif; font-size: 24px; }
        p { margin: 10px auto 0; max-width: 420px; color: rgba(255,255,255,.72); line-height: 1.6; }
        .actions { margin-top: 32px; display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; }
        .btn { display: inline-flex; align-items: center; min-height: 44px; padding: 0 20px; border-radius: 12px; font-weight: 600; font-size: 14px; text-decoration: none; transition: transform .2s, box-shadow .2s; }
        .btn:hover { transform: translateY(-2px); }
        .btn-light { background: #fff; color: #102A43; }
        .btn-light:hover { box-shadow: 0 12px 28px -10px rgba(22,184,201,.7); }
        .btn-ghost { border: 1px solid rgba(255,255,255,.3); color: #fff; }
        .btn:focus-visible { outline: 2px solid #16B8C9; outline-offset: 3px; }
        footer { margin-top: 48px; font-size: 12px; color: rgba(255,255,255,.5); }
        @media (prefers-reduced-motion: reduce) { .btn { transition: none; } }
    </style>
</head>
<body>
    <main>
        <a href="{{ url('/') }}" class="brand" aria-label="{{ Brand::NAME }} — Beranda">
            @if ($logo = Brand::logo(onDark: true))
                <img src="{{ $logo }}" alt="{{ Brand::NAME }}">
            @else
                <span class="brand-name">{{ Brand::NAME }}</span>
            @endif
            <span class="brand-tag">{{ Brand::TAGLINE }}</span>
        </a>

        <p class="code">@yield('code')</p>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>

        <div class="actions">
            <a href="{{ url('/') }}" class="btn btn-light">Kembali ke beranda</a>
            @hasSection('secondary')
                @yield('secondary')
            @else
                <a href="{{ url('/produk') }}" class="btn btn-ghost">Lihat katalog</a>
            @endif
        </div>

        <footer>&copy; {{ date('Y') }} {{ Brand::NAME }} — {{ Brand::TAGLINE }}</footer>
    </main>
</body>
</html>
