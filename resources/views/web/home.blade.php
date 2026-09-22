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
<div class="row g-3 mb-5">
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

{{-- ===== BARU: Berita Terbaru ===== --}}
@if($beritaTerbaru->isNotEmpty())
<div class="section-head">
    <h2>Berita &amp; Artikel</h2>
    <div class="rule"></div>
    <a href="{{ route('berita.index') }}" class="tag text-decoration-none">LIHAT SEMUA &rarr;</a>
</div>
<div class="row g-3 mb-5">
    @foreach($beritaTerbaru as $b)
    <div class="col-md-4">
        <a href="{{ route('berita.show', $b->slug) }}" class="text-decoration-none">
            <div class="specimen-card">
                <div class="specimen-media">
                    <img src="{{ $b->gambarUrl() }}" alt="{{ $b->judul }}" style="filter:none;" loading="lazy">
                </div>
                <div class="specimen-body">
                    <div class="font-mono text-muted mb-1" style="font-size:.7rem;">{{ $b->tanggal_terbit?->translatedFormat('d F Y') }}</div>
                    <div class="name" style="font-size:1rem;">{{ $b->judul }}</div>
                    <p class="text-muted small mt-1 mb-0">{{ \Illuminate\Support\Str::limit($b->ringkasan, 80) }}</p>
                </div>
            </div>
        </a>
    </div>
    @endforeach
</div>
@endif

{{-- ===== BARU: Toko Kami (teaser) ===== --}}
@if($toko)
<div class="section-head">
    <h2>Kunjungi Toko Kami</h2>
    <div class="rule"></div>
    <span class="tag">OFFLINE STORE</span>
</div>
<div class="card p-0 mb-5 overflow-hidden">
    <div class="row g-0">
        <div class="col-md-5">
            <iframe width="100%" height="260" style="border:0; display:block;" src="{{ $toko->mapsEmbedUrl() }}" loading="lazy"></iframe>
        </div>
        <div class="col-md-7 p-4 d-flex flex-column justify-content-center">
            <h5 class="font-display fw-bold mb-2">{{ $toko->nama_toko }}</h5>
            <p class="mb-2"><i class="bi bi-geo-alt me-2"></i>{{ $toko->alamat }}, {{ $toko->kota }}</p>
            @if($toko->jam_operasional)
            <p class="mb-3"><i class="bi bi-clock me-2"></i>{{ $toko->jam_operasional }}</p>
            @endif
            <a href="{{ route('toko.index') }}" class="btn-stamp text-decoration-none d-inline-block" style="width:fit-content;">
                Lihat Semua Lokasi <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>
@endif
@endsection
