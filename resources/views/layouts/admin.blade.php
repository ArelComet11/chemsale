<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - ChemSale Admin</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/datatables/dataTables.bootstrap5.min.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-deep: #070d0b;
            --bg-panel: #0d1512;
            --glass: rgba(255,255,255,.045);
            --glass-strong: rgba(255,255,255,.07);
            --glass-border: rgba(255,255,255,.09);
            --ink-light: #eef1ef;
            --muted-light: #8b978f;
            --accent: #c17a30;
            --accent-2: #5f8b6f;
            --line-light: #1c2622;
        }
        * { box-sizing: border-box; }
        body {
            background:
                radial-gradient(circle at 15% 0%, rgba(193,122,48,.08), transparent 40%),
                radial-gradient(circle at 90% 10%, rgba(95,139,111,.10), transparent 45%),
                var(--bg-deep);
            color: var(--ink-light);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
        }
        .font-display { font-family: 'Space Grotesk', sans-serif; }
        .font-mono { font-family: 'IBM Plex Mono', monospace; }

        /* ===== Shell ===== */
        .app-shell { padding: 18px; display: flex; gap: 18px; align-items: flex-start; }

        /* ===== Sidebar (glass panel) ===== */
        .sidebar {
            width: 240px; min-height: calc(100vh - 36px);
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            backdrop-filter: blur(18px);
            padding: 1.25rem 1rem;
            display: flex; flex-direction: column;
            position: sticky; top: 18px;
        }
        .brand { display:flex; align-items:center; gap:.6rem; margin-bottom: 1.75rem; }
        .brand-mark { width:36px; height:36px; border-radius:10px; background: linear-gradient(135deg, var(--accent), var(--accent-2)); display:flex; align-items:center; justify-content:center; font-weight:700; font-family:'Space Grotesk',sans-serif; color:#0a0f0d; }
        .brand-text { font-family:'Space Grotesk',sans-serif; font-weight:700; color:#fff; }
        .sidebar .nav-link {
            color: var(--muted-light); border-radius: 12px; margin-bottom: 3px;
            padding: .6rem .75rem; font-size: .875rem; display:flex; align-items:center;
            transition: all .15s ease;
        }
        .sidebar .nav-link:hover { background: var(--glass-strong); color: #fff; }
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, rgba(193,122,48,.22), rgba(95,139,111,.14));
            color: #fff; border: 1px solid rgba(193,122,48,.35);
            box-shadow: 0 0 18px rgba(193,122,48,.12);
        }
        .nav-section-label { color: #4b5852; font-size: .65rem; text-transform: uppercase; letter-spacing: .08em; margin: 1rem .6rem .35rem; }
        .btn-glass-logout {
            background: var(--glass); border: 1px solid var(--glass-border); color: var(--ink-light);
            border-radius: 12px; padding: .55rem; font-size: .85rem; transition: all .15s ease;
        }
        .btn-glass-logout:hover { background: rgba(220,53,69,.15); border-color: rgba(220,53,69,.4); color: #ff8a94; }

        /* ===== Main content ===== */
        .main-content { flex: 1; min-width: 0; }
        .topbar {
            background: var(--glass); border: 1px solid var(--glass-border); border-radius: 999px;
            backdrop-filter: blur(18px); padding: .6rem 1.25rem; display:flex; align-items:center;
            margin-bottom: 1.25rem;
        }
        .topbar .title { font-family:'Space Grotesk',sans-serif; font-weight:600; color:#fff; }
        .user-chip { background: var(--glass-strong); border:1px solid var(--glass-border); border-radius:999px; padding:.35rem .9rem .35rem .35rem; display:flex; align-items:center; gap:.5rem; }
        .user-chip .avatar { width:28px; height:28px; border-radius:50%; background:linear-gradient(135deg,var(--accent),var(--accent-2)); display:flex; align-items:center; justify-content:center; font-size:.75rem; font-weight:700; color:#0a0f0d; }
        .icon-btn { width:38px; height:38px; border-radius:50%; background:var(--glass-strong); border:1px solid var(--glass-border); color:var(--ink-light); display:flex; align-items:center; justify-content:center; }
        .icon-btn:hover { background: rgba(193,122,48,.18); }

        /* ===== Glass cards (override Bootstrap .card globally) ===== */
        .card {
            background: var(--glass) !important;
            border: 1px solid var(--glass-border) !important;
            border-radius: 18px !important;
            backdrop-filter: blur(16px);
            color: var(--ink-light);
        }
        .card-stat {
            background: var(--glass) !important; border: 1px solid var(--glass-border) !important;
            border-radius: 18px !important; backdrop-filter: blur(16px);
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .card-stat:hover { transform: translateY(-3px); box-shadow: 0 12px 28px rgba(0,0,0,.35); }
        .stat-icon { width:44px; height:44px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; }

        .table { --bs-table-color: var(--ink-light); --bs-table-bg: transparent; }
        .table-light { --bs-table-bg: var(--glass-strong); --bs-table-color: var(--ink-light); }
        .form-control, .form-select { background: var(--glass-strong); border-color: var(--glass-border); color: var(--ink-light); }
        .form-control:focus, .form-select:focus { background: var(--glass-strong); color:#fff; border-color: var(--accent); box-shadow: 0 0 0 .2rem rgba(193,122,48,.15); }
        .form-control::placeholder { color: var(--muted-light); }

        .btn-primary { background: linear-gradient(135deg, var(--accent), #a3651f); border:none; }
        .btn-primary:hover { background: linear-gradient(135deg, #d38a3c, var(--accent)); }
        .modal-content { background: var(--bg-panel); color: var(--ink-light); border:1px solid var(--glass-border); }

        [data-bs-theme="light"] body { background: #f3f3ee; color:#101b18; }
        [data-bs-theme="light"] .sidebar, [data-bs-theme="light"] .topbar, [data-bs-theme="light"] .card, [data-bs-theme="light"] .card-stat {
            background: #fff !important; border-color:#d9d6c9 !important; color:#101b18; backdrop-filter:none;
        }
        [data-bs-theme="light"] .brand-text, [data-bs-theme="light"] .topbar .title { color:#101b18; }
        [data-bs-theme="light"] .sidebar .nav-link { color:#3a453e; }
        [data-bs-theme="light"] .form-control, [data-bs-theme="light"] .form-select { background:#fff; color:#101b18; }
    </style>
    @stack('styles')
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand">
            <span class="brand-mark"><i class="bi bi-flask2"></i></span>
            <span class="brand-text">ChemSale</span>
        </div>
        <nav class="nav flex-column gap-1">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <a href="{{ route('admin.kategori.index') }}" class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                <i class="bi bi-tags me-2"></i> Kategori
            </a>
            <a href="{{ route('admin.produk.index') }}" class="nav-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam me-2"></i> Produk
            </a>
            <a href="{{ route('admin.customer.index') }}" class="nav-link {{ request()->routeIs('admin.customer.*') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i> Customer
            </a>
            <a href="{{ route('admin.supplier.index') }}" class="nav-link {{ request()->routeIs('admin.supplier.*') ? 'active' : '' }}">
                <i class="bi bi-truck me-2"></i> Supplier
            </a>
            <a href="{{ route('admin.purchase-order.index') }}" class="nav-link {{ request()->routeIs('admin.purchase-order.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-check me-2"></i> Purchase Order
            </a>
            <a href="{{ route('admin.transaksi.index') }}" class="nav-link {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}">
                <i class="bi bi-receipt me-2"></i> Transaksi
            </a>
            @can('laporan.lihat')
            <a href="{{ route('admin.laporan.index') }}" class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                <i class="bi bi-graph-up me-2"></i> Laporan
            </a>
            @endcan

            <div class="nav-section-label">Konten Website</div>
            <a href="{{ route('admin.berita.index') }}" class="nav-link {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
                <i class="bi bi-newspaper me-2"></i> Berita
            </a>
            <a href="{{ route('admin.toko.index') }}" class="nav-link {{ request()->routeIs('admin.toko.*') ? 'active' : '' }}">
                <i class="bi bi-shop me-2"></i> Lokasi Toko
            </a>
        </nav>
        <div class="mt-auto pt-3">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-glass-logout w-100"><i class="bi bi-box-arrow-right me-1"></i> Logout</button>
            </form>
        </div>
    </aside>

    <div class="main-content">
        <div class="topbar">
            <span class="title">@yield('title', 'Dashboard')</span>
            <div class="ms-auto d-flex align-items-center gap-2">
                <button id="toggleTheme" class="icon-btn"><i class="bi bi-moon-stars"></i></button>
                <span class="icon-btn"><i class="bi bi-bell"></i></span>
                <div class="user-chip">
                    <span class="avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span>
                    <span class="small">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </div>

        <main>
            @if(session('success'))
                <script>window.addEventListener('DOMContentLoaded', () => Swal.fire({icon:'success', title:'Berhasil', text:@json(session('success')), timer:2200, showConfirmButton:false}));</script>
            @endif
            @if(session('error'))
                <script>window.addEventListener('DOMContentLoaded', () => Swal.fire({icon:'error', title:'Gagal', text:@json(session('error'))}));</script>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('vendor/chartjs/chart.umd.js') }}"></script>
<script>
    const root = document.documentElement;
    const saved = localStorage.getItem('chemsale-theme') || 'dark';
    root.setAttribute('data-bs-theme', saved);
    document.getElementById('toggleTheme').addEventListener('click', () => {
        const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        root.setAttribute('data-bs-theme', next);
        localStorage.setItem('chemsale-theme', next);
    });

    function confirmDelete(formId) {
        Swal.fire({
            title: 'Yakin hapus data ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc3545',
            background: root.getAttribute('data-bs-theme') === 'dark' ? '#0d1512' : '#fff',
            color: root.getAttribute('data-bs-theme') === 'dark' ? '#eef1ef' : '#101b18',
        }).then((res) => {
            if (res.isConfirmed) document.getElementById(formId).submit();
        });
    }
</script>
@stack('scripts')
</body>
</html>
