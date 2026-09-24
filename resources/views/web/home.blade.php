@extends('layouts.web')
@section('title', 'Beranda')

@section('content')
{{-- ===== HERO FOTO (gaya landing page) ===== --}}
<div class="hero-photo">
    <img src="https://picsum.photos/seed/chemsale-hero/1600/900" alt="ChemSale">
    <div class="hero-photo-content">
        <span class="hero-eyebrow-2">Distributor Bahan Kimia Terpercaya</span>
        <h1>Solusi Bahan Kimia untuk Industri Anda</h1>
        <p class="mt-2 mb-4">Stok lengkap, spesifikasi jelas, pengiriman aman — dari laboratorium riset hingga kebutuhan produksi skala industri.</p>
        <a href="{{ route('produk.index') }}" class="btn-stamp-fill text-decoration-none d-inline-block">
            <i class="bi bi-box-seam me-1"></i> Lihat Katalog Produk
        </a>
    </div>
</div>

{{-- ===== Kartu fitur mengambang ===== --}}
<div class="feature-strip mb-5">
    <div class="row g-3">
        <div class="col-6 col-md-3">
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-patch-check"></i></div>
                <h6>Kualitas Terjamin</h6>
                <p>Bahan kimia bersertifikat dengan MSDS lengkap.</p>
                <a href="{{ route('produk.index') }}" class="feature-link">Selengkapnya</a>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-tag"></i></div>
                <h6>Harga Kompetitif</h6>
                <p>Harga bersaing untuk pembelian eceran maupun grosir.</p>
                <a href="{{ route('produk.index') }}" class="feature-link">Selengkapnya</a>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-truck"></i></div>
                <h6>Pengiriman Aman</h6>
                <p>Dikemas dan dikirim sesuai standar keselamatan bahan kimia.</p>
                <a href="{{ route('toko.index') }}" class="feature-link">Selengkapnya</a>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-headset"></i></div>
                <h6>Respon Cepat</h6>
                <p>Tim kami siap membantu kebutuhan teknis Anda.</p>
                <a href="{{ route('toko.index') }}" class="feature-link">Selengkapnya</a>
            </div>
        </div>
    </div>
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
