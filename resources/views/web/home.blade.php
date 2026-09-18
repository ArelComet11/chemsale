@extends('layouts.web')
@section('title', 'Beranda')

@section('content')
<div class="hero-lab mb-5">
    <span class="hero-eyebrow">Katalog Reagen &amp; Bahan Kimia — 2026</span>
    <h1>Bahan kimia industri, presisi, dan siap kirim.</h1>
    <p>Distributor bahan kimia untuk kebutuhan industri, laboratorium, dan pertanian — stok termonitor, spesifikasi lengkap, pembayaran aman lewat Midtrans.</p>
    <a href="{{ route('produk.index') }}" class="btn-stamp-fill text-decoration-none d-inline-block mt-3">
        Lihat Katalog Produk <i class="bi bi-arrow-right ms-1"></i>
    </a>
</div>

<div class="section-head">
    <h2>Kategori</h2>
    <div class="rule"></div>
    <span class="tag">{{ $categories->count() }} KATEGORI</span>
</div>
<div class="row g-3 mb-5">
    @foreach($categories as $cat)
    <div class="col-6 col-md-3">
        <a href="{{ route('produk.index', ['category_id' => $cat->id]) }}" class="cat-chip">
            <i class="bi bi-droplet-half d-block mb-2"></i>
            <div class="fw-semibold small">{{ $cat->nama_kategori }}</div>
            <div class="font-mono text-muted" style="font-size:.7rem;">{{ $cat->products_count }} PRODUK</div>
        </a>
    </div>
    @endforeach
</div>

<div class="section-head">
    <h2>Produk Terbaru</h2>
    <div class="rule"></div>
    <span class="tag">NEW ARRIVALS</span>
</div>
<div class="row g-3 mb-5">
    @foreach($produkTerbaru as $p)
    <div class="col-6 col-md-3">
        <a href="{{ route('produk.show', $p->slug) }}" class="text-decoration-none">
            <div class="specimen-card">
                <div class="specimen-media">
                    <img src="{{ $p->gambarUrl() }}" alt="{{ $p->nama_produk }}" loading="lazy">
                    <span class="specimen-code">{{ $p->kode_produk }}</span>
                    <span class="specimen-cat">{{ $p->category?->nama_kategori }}</span>
                </div>
                <div class="specimen-body">
                    <div class="name">{{ $p->nama_produk }}</div>
                    <div class="stock mb-1">STOK: {{ $p->stok }} {{ $p->satuan }}</div>
                    <div class="price">Rp {{ number_format($p->harga,0,',','.') }}</div>
                </div>
            </div>
        </a>
    </div>
    @endforeach
</div>

<div class="section-head">
    <h2>Produk Populer</h2>
    <div class="rule"></div>
    <span class="tag">BEST SELLER</span>
</div>
<div class="row g-3">
    @forelse($produkPopuler as $p)
    <div class="col-6 col-md-3">
        <a href="{{ route('produk.show', $p->slug) }}" class="text-decoration-none">
            <div class="specimen-card">
                <div class="specimen-media">
                    <img src="{{ $p->gambarUrl() }}" alt="{{ $p->nama_produk }}" loading="lazy">
                    <span class="specimen-code">{{ $p->kode_produk }}</span>
                    <span class="specimen-cat">{{ $p->category?->nama_kategori }}</span>
                </div>
                <div class="specimen-body">
                    <div class="name">{{ $p->nama_produk }}</div>
                    <div class="stock mb-1">STOK: {{ $p->stok }} {{ $p->satuan }}</div>
                    <div class="price">Rp {{ number_format($p->harga,0,',','.') }}</div>
                </div>
            </div>
        </a>
    </div>
    @empty
    <p class="text-muted">Belum ada produk populer.</p>
    @endforelse
</div>
@endsection
