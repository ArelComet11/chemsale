<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ChemSale') — Distributor Bahan Kimia</title>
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
        .nav-link-plain { color: var(--ink); text-decoration: none; font-size: .9rem; font-weight: 500; }
        .nav-link-plain:hover { color: var(--accent); }
        .nav-pill { border: 1px solid var(--line); border-radius: 999px; padding: .4rem 1rem; font-size: .9rem; color: var(--ink); background: var(--paper-raised); }
        .nav-pill:hover { border-color: var(--ink); }
        .btn-stamp { border: 1.5px solid var(--ink); border-radius: 4px; background: var(--paper-raised); color: var(--ink); font-weight: 600; font-size: .9rem; padding: .45rem 1.1rem; transition: all .15s ease; }
        .btn-stamp:hover { background: var(--ink); color: var(--paper); }
        .btn-stamp-fill { border: 1.5px solid var(--ink); border-radius: 4px; background: var(--accent); color: #fff; font-weight: 600; font-size: .9rem; padding: .45rem 1.1rem; transition: all .15s ease; }
        .btn-stamp-fill:hover { background: var(--ink); border-color: var(--ink); color: #fff; }

        /* ===== Hero lama (dipakai halaman selain beranda kalau perlu) ===== */
        .hero-lab { background-color: var(--ink); background-image: linear-gradient(rgba(255,255,255,.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.045) 1px, transparent 1px); background-size: 28px 28px; color: var(--paper); border-radius: 14px; padding: 3.2rem 2.5rem; position: relative; overflow: hidden; }
        .hero-eyebrow { font-family: 'IBM Plex Mono', monospace; letter-spacing: .12em; text-transform: uppercase; font-size: .75rem; color: var(--accent); border: 1px solid rgba(193,122,48,.5); display: inline-block; padding: .25rem .6rem; border-radius: 3px; margin-bottom: 1rem; }
        .hero-lab h1 { font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 2.6rem; line-height: 1.15; max-width: 620px; }
        .hero-lab p { color: rgba(243,243,238,.75); max-width: 520px; }

        /* ===== BARU: Hero foto besar (gaya landing page) ===== */
        .hero-photo {
            position: relative; border-radius: 18px; overflow: hidden; min-height: 460px;
            display: flex; align-items: center; margin-bottom: -60px; z-index: 1;
        }
        .hero-photo img { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; z-index:0; }
        .hero-photo::before {
            content: ''; position: absolute; inset: 0; z-index: 1;
            background: linear-gradient(100deg, rgba(16,27,24,.92) 15%, rgba(16,27,24,.55) 55%, rgba(16,27,24,.15) 90%);
        }
        .hero-photo-content { position: relative; z-index: 2; padding: 3rem 3rem 5.5rem; color: #fff; max-width: 640px; }
        .hero-photo-content h1 { font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 2.6rem; line-height: 1.15; }
        .hero-photo-content p { color: rgba(255,255,255,.8); }
        .hero-eyebrow-2 { font-family: 'IBM Plex Mono', monospace; letter-spacing: .12em; text-transform: uppercase; font-size: .75rem; color: #fff; background: var(--accent); display: inline-block; padding: .3rem .7rem; border-radius: 3px; margin-bottom: 1rem; }

        /* ===== BARU: Kartu fitur mengambang di bawah hero ===== */
        .feature-strip { position: relative; z-index: 3; padding: 0 1rem; }
        .feature-card {
            background: var(--paper-raised); border: 1px solid var(--line); border-radius: 14px;
            padding: 1.5rem 1.25rem; text-align: center; box-shadow: 0 14px 34px rgba(16,27,24,.12);
            height: 100%; transition: transform .15s ease;
        }
        .feature-card:hover { transform: translateY(-4px); }
        .feature-icon {
            width: 52px; height: 52px; border-radius: 12px; margin: 0 auto .9rem;
            display: flex; align-items: center; justify-content: center; font-size: 1.4rem;
            background: rgba(193,122,48,.12); color: var(--accent);
        }
        .feature-card h6 { font-family: 'Space Grotesk', sans-serif; font-weight: 600; margin-bottom: .4rem; }
        .feature-card p { color: var(--muted); font-size: .82rem; margin-bottom: .9rem; }
        .feature-link { font-size: .78rem; font-weight: 600; color: var(--accent); text-decoration: none; border: 1px solid var(--line); border-radius: 999px; padding: .3rem .9rem; display: inline-block; }
        .feature-link:hover { background: var(--accent); color: #fff; border-color: var(--accent); }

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
        .user-menu .dropdown-menu { border: 1px solid var(--line); border-radius: 8px; }
        .user-menu .dropdown-item:hover { background: var(--paper); }
    </style>
</head>
<body>
<nav class="site-nav">
    <div class="container d-flex align-items-center py-3 gap-3">
        <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none">
            <span class="brand-mark">C</span>
            <span class="brand-name fs-5">ChemSale</span>
        </a>

        <div class="d-none d-md-flex gap-4 ms-4">
            <a href="{{ route('produk.index') }}" class="nav-link-plain">Produk</a>
            <a href="{{ route('berita.index') }}" class="nav-link-plain">Berita</a>
            <a href="{{ route('toko.index') }}" class="nav-link-plain">Toko Kami</a>
        </div>

        <div class="d-flex gap-2 ms-auto align-items-center">
            <a href="{{ route('produk.index') }}" class="nav-pill text-decoration-none d-md-none">Produk</a>
            @auth
                <a href="{{ route('cart.index') }}" class="nav-pill text-decoration-none"><i class="bi bi-basket3"></i></a>
                <a href="{{ route('order.riwayat') }}" class="nav-pill text-decoration-none d-none d-sm-inline-block">Pesanan Saya</a>

                <div class="dropdown user-menu">
                    <button class="btn-stamp dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ Str::limit(auth()->user()->name, 14) }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item d-sm-none" href="{{ route('order.riwayat') }}">
                                <i class="bi bi-receipt me-2"></i>Pesanan Saya
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person-circle me-2"></i>Profil Saya
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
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
    <div class="container py-4">
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <span class="brand-name">ChemSale</span>
                <p class="text-muted small mt-2 mb-0">Distributor bahan kimia industri, laboratorium, dan pertanian dengan standar keselamatan dan mutu terjamin.</p>
            </div>
            <div class="col-md-3">
                <div class="small fw-semibold mb-2">Tautan</div>
                <a href="{{ route('produk.index') }}" class="d-block nav-link-plain small mb-1">Produk</a>
                <a href="{{ route('berita.index') }}" class="d-block nav-link-plain small mb-1">Berita</a>
                <a href="{{ route('toko.index') }}" class="d-block nav-link-plain small mb-1">Toko Kami</a>
            </div>
        </div>
        <div class="d-flex flex-wrap justify-content-between align-items-center small text-muted pt-3" style="border-top:1px solid var(--line);">
            <span class="font-mono">© {{ date('Y') }} CHEMSALE // DISTRIBUTOR BAHAN KIMIA</span>
            <span>Ditangani dengan standar keselamatan &amp; mutu industri.</span>
        </div>
    </div>
</footer>

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
