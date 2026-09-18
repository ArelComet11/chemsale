@extends('layouts.web')
@section('title', $product->nama_produk)

@section('content')
<div class="mb-3">
    <a href="{{ route('produk.index') }}" class="text-decoration-none font-mono small text-muted">&larr; KEMBALI KE KATALOG</a>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="specimen-media rounded-3 border" style="border-color: var(--line);">
            <img src="{{ $product->gambarUrl() }}" alt="{{ $product->nama_produk }}" style="filter:none;">
            <span class="specimen-code">{{ $product->kode_produk }}</span>
        </div>
    </div>
    <div class="col-md-7">
        <span class="specimen-cat" style="position:static; display:inline-block;">{{ $product->category?->nama_kategori }}</span>
        <h2 class="font-display fw-bold mt-2 mb-1">{{ $product->nama_produk }}</h2>
        <div class="font-mono text-muted small mb-3">KODE: {{ $product->kode_produk }} · SATUAN: {{ strtoupper($product->satuan) }}</div>

        <div class="d-flex align-items-end gap-2 mb-3">
            <span class="font-display fw-bold" style="font-size:1.8rem;">Rp {{ number_format($product->harga,0,',','.') }}</span>
            <span class="text-muted">/ {{ $product->satuan }}</span>
        </div>
        <p class="font-mono small" style="color: {{ $product->stok > 0 ? 'var(--accent-2)' : '#c0392b' }};">
            ● STOK {{ $product->stok > 0 ? 'TERSEDIA' : 'HABIS' }} — {{ $product->stok }} {{ $product->satuan }}
        </p>

        <hr style="border-color: var(--line);">

        <h6 class="font-display">Deskripsi</h6>
        <p>{{ $product->deskripsi ?: '-' }}</p>

        <h6 class="font-display">Spesifikasi</h6>
        <p style="white-space:pre-line">{{ $product->spesifikasi ?: '-' }}</p>

        @auth
            @if($product->stok > 0)
            <form method="POST" action="{{ route('cart.store', $product) }}" class="d-flex gap-2 mt-4">
                @csrf
                <input type="number" name="qty" value="1" min="1" max="{{ $product->stok }}" class="form-control" style="max-width:120px;">
                <button class="btn-stamp-fill"><i class="bi bi-basket3 me-1"></i> Tambah Keranjang</button>
            </form>
            @else
            <div class="alert alert-warning mt-4">Stok habis.</div>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn-stamp text-decoration-none d-inline-block mt-4">Masuk untuk membeli</a>
        @endauth
    </div>
</div>
@endsection
