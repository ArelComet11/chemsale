<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - ChemSale Admin</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/datatables/dataTables.bootstrap5.min.css') }}">
    <style>
        body { background-color: var(--bs-tertiary-bg); }
        .sidebar { width: 250px; min-height: 100vh; background: #0f172a; overflow-y: auto; }
        .sidebar .nav-link { color: #cbd5e1; border-radius: .5rem; margin-bottom: 2px; }
        .sidebar .nav-link.active, .sidebar .nav-link:hover { background: #1e40af; color: #fff; }
        .sidebar .brand { color: #fff; font-weight: 700; letter-spacing: .5px; }
        .sidebar .nav-section-label { color: #64748b; font-size: .7rem; text-transform: uppercase; letter-spacing: .05em; margin: .75rem .5rem .25rem; }
        .main-content { flex: 1; min-width: 0; }
        .card-stat { border: none; border-radius: 1rem; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        [data-bs-theme="dark"] body { background-color: #0b1220; }
        [data-bs-theme="dark"] .card { background-color: #111827; color: #e5e7eb; }
        [data-bs-theme="dark"] .table { color: #e5e7eb; }
    </style>
    @stack('styles')
</head>
<body>
<div class="d-flex">
    <aside class="sidebar p-3 d-flex flex-column">
        <div class="brand fs-4 mb-4"><i class="bi bi-flask2 me-2"></i>ChemSale</div>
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
                <i class="bi bi-newspaper me-2"></i> Berita &amp; Artikel
            </a>
            <a href="{{ route('admin.toko.index') }}" class="nav-link {{ request()->routeIs('admin.toko.*') ? 'active' : '' }}">
                <i class="bi bi-shop me-2"></i> Lokasi Toko
            </a>
        </nav>
        <div class="mt-auto pt-3 border-top border-secondary-subtle">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-light btn-sm w-100"><i class="bi bi-box-arrow-right me-1"></i> Logout</button>
            </form>
        </div>
    </aside>

    <div class="main-content">
        <nav class="navbar navbar-expand bg-body-tertiary border-bottom px-4 py-2">
            <span class="fw-semibold">@yield('title', 'Dashboard')</span>
            <div class="ms-auto d-flex align-items-center gap-3">
                <button id="toggleTheme" class="btn btn-sm btn-outline-secondary"><i class="bi bi-moon-stars"></i></button>
                <span><i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }} <span class="badge bg-primary">{{ auth()->user()->role }}</span></span>
            </div>
        </nav>

        <main class="p-4">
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
    const saved = localStorage.getItem('chemsale-theme') || 'light';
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
        }).then((res) => {
            if (res.isConfirmed) document.getElementById(formId).submit();
        });
    }
</script>
@stack('scripts')
</body>
</html>
