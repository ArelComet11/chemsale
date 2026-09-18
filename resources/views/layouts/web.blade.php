<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ChemSale') — Distributor Bahan Kimia</title>
    {{-- Bootstrap & Bootstrap Icons dimuat LOKAL (public/vendor/), karena cdnjs.cloudflare.com
         terbukti diblokir di jaringan user. Google Fonts dibiarkan tetap dari fonts.googleapis.com
         (domain berbeda dari cdnjs) — kalau ternyata ini juga diblokir, beri tahu saya, saya
         localkan juga fontnya. --}}
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #101b18;
            --paper: #f3f3ee;
            --paper-raised: #ffffff;
            --line: #d9d6c9;
            --accent: #c17a30;
            --accent-2: #5f8b6f;
            --muted: #6b7169;
        }
        * { box-sizing: border-box; }
        body { background: var(--paper); color: var(--ink); font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Space Grotesk', sans-serif; }
        .font-mono { font-family: 'IBM Plex Mono', monospace; }
        .site-nav { background: var(--paper); border-bottom: 1px solid var(--line); position: sticky; top: 0; z-index: 50; }
        .site-nav::after { content: ''; display: block; height: 3px; background: repeating-linear-gradient(90deg, var(--ink) 0 6px, transparent 6px 12px); opacity: .55; }
        .brand-mark { width: 40px; height: 40px; border: 1.5px solid var(--ink); border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 1.1rem; background: var(--paper-raised); }
        .brand-name { font-family: 'Space Grotesk', sans-serif; font-weight: 700; letter-spacing: .01em; color: var(--ink) !important; }
        .nav-pill { border: 1px solid var(--line); border-radius: 999px; padding: .4rem 1rem; font-size: .9rem; color: var(--ink); background: var(--paper-raised); }
        .nav-pill:hover { border-color: var(--ink); }
        .btn-stamp { border: 1.5px solid var(--ink); border-radius: 4px; background: var(--paper-raised); color: var(--ink); font-weight: 600; font-size: .9rem; padding: .45rem 1.1rem; transition: all .15s ease; }
        .btn-stamp:hover { background: var(--ink); color: var(--paper); }
        .btn-stamp-fill { border: 1.5px solid var(--ink); border-radius: 4px; background: var(--accent); color: #fff; font-weight: 600; font-size: .9rem; padding: .45rem 1.1rem; transition: all .15s ease; }
        .btn-stamp-fill:hover { background: var(--ink); border-color: var(--ink); color: #fff; }
        .hero-lab { background-color: var(--ink); background-image: linear-gradient(rgba(255,255,255,.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.045) 1px, transparent 1px); background-size: 28px 28px; color: var(--paper); border-radius: 14px; padding: 3.2rem 2.5rem; position: relative; overflow: hidden; }
        .hero-eyebrow { font-family: 'IBM Plex Mono', monospace; letter-spacing: .12em; text-transform: uppercase; font-size: .75rem; color: var(--accent); border: 1px solid rgba(193,122,48,.5); display: inline-block; padding: .25rem .6rem; border-radius: 3px; margin-bottom: 1rem; }
        .hero-lab h1 { font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 2.6rem; line-height: 1.15; max-width: 620px; }
        .hero-lab p { color: rgba(243,243,238,.75); max-width: 520px; }
        .section-head { display: flex; align-items: baseline; gap: .75rem; margin-bottom: 1.25rem; }
        .section-head h2 { font-family: 'Space Grotesk', sans-serif; font-weight: 600; font-size: 1.35rem; margin: 0; }
        .section-head .rule { flex: 1; height: 1px; background: var(--line); }
        .section-head .tag { font-family: 'IBM Plex Mono', monospace; font-size: .75rem; color: var(--muted); }
        .specimen-card { background: var(--paper-raised); border: 1px solid var(--line); border-radius: 10px; overflow: hidden; transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease; height: 100%; display: flex; flex-direction: column; }
        .specimen-card:hover { transform: translateY(-3px); box-shadow: 0 14px 28px rgba(16,27,24,.1); border-color: var(--ink); }
        .specimen-media { position: relative; aspect-ratio: 4/3; overflow: hidden; background: #e9e7dd; }
        .specimen-media img { width: 100%; height: 100%; object-fit: cover; filter: grayscale(1) contrast(1.05); transition: filter .5s ease, transform .5s ease; }
        .specimen-card:hover .specimen-media img { filter: grayscale(0); transform: scale(1.04); }
        .specimen-code { position: absolute; top: 8px; left: 8px; font-family: 'IBM Plex Mono', monospace; font-size: .68rem; background: rgba(16,27,24,.85); color: var(--paper); padding: .15rem .45rem; border-radius: 3px; letter-spacing: .03em; }
        .specimen-cat { position: absolute; top: 8px; right: 8px; font-size: .68rem; font-weight: 600; background: var(--accent-2); color: #fff; padding: .15rem .5rem; border-radius: 999px; }
        .specimen-body { padding: .9rem 1rem 1rem; display: flex; flex-direction: column; flex: 1; }
        .specimen-body .name { font-weight: 600; font-size: .93rem; line-height: 1.3; margin-bottom: .3rem; color: var(--ink); }
        .specimen-body .price { font-family: 'Space Grotesk', sans-serif; font-weight: 700; color: var(--ink); margin-top: auto; }
        .specimen-body .stock { font-family: 'IBM Plex Mono', monospace; font-size: .72rem; color: var(--muted); }
        .cat-chip { border: 1px solid var(--line); border-radius: 10px; background: var(--paper-raised); padding: 1rem; text-align: center; transition: border-color .15s ease, transform .15s ease; display: block; text-decoration: none; color: var(--ink); height: 100%; }
        .cat-chip:hover { border-color: var(--accent); transform: translateY(-2px); color: var(--ink); }
        .cat-chip i { font-size: 1.4rem; color: var(--accent); }
        .site-footer { border-top: 1px solid var(--line); margin-top: 4rem; }
        .card { border: 1px solid var(--line); border-radius: 10px; }
        .alert { border-radius: 8px; }
    </style>
</head>
<body>
<nav class="site-nav">
    <div class="container d-flex align-items-center py-3 gap-3">
        <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none">
            <span class="brand-mark">C</span>
            <span class="brand-name fs-5">ChemSale</span>
        </a>
        <div class="d-flex gap-2 ms-auto">
            <a href="{{ route('produk.index') }}" class="nav-pill text-decoration-none">Produk</a>
            @auth
                <a href="{{ route('cart.index') }}" class="nav-pill text-decoration-none"><i class="bi bi-basket3"></i></a>
                <a href="{{ route('order.riwayat') }}" class="nav-pill text-decoration-none">Pesanan Saya</a>
                <a href="{{ route('profile.edit') }}" class="btn-stamp text-decoration-none">{{ Str::limit(auth()->user()->name, 14) }}</a>
            @else
                <a href="{{ route('login') }}" class="nav-pill text-decoration-none">Masuk</a>
                <a href="{{ route('register') }}" class="btn-stamp-fill text-decoration-none">Daftar</a>
            @endauth
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container py-4 d-flex flex-wrap justify-content-between align-items-center small text-muted">
        <span class="font-mono">© {{ date('Y') }} CHEMSALE // DISTRIBUTOR BAHAN KIMIA</span>
        <span>Ditangani dengan standar keselamatan &amp; mutu industri.</span>
    </div>
</footer>

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
