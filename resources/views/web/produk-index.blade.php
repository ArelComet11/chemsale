@extends('layouts.web')
@section('title', 'Produk')

@section('content')
<div class="section-head">
    <h2>Katalog Produk</h2>
    <div class="rule"></div>
    <span class="tag">{{ $products->total() }} ITEM</span>
</div>

<div class="row g-4">
    <div class="col-md-3">
        <form method="GET" class="card p-3" style="position:sticky; top:90px;">
            <label class="font-mono text-muted small mb-1">CARI</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control mb-3" placeholder="Nama produk...">
            <label class="font-mono text-muted small mb-1">KATEGORI</label>
            <select name="category_id" class="form-select mb-3" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category_id')==$cat->id)>{{ $cat->nama_kategori }}</option>
                @endforeach
            </select>
            <button class="btn-stamp-fill">Terapkan Filter</button>
        </form>
    </div>

    <div class="col-md-9">
        <div class="row g-3">
            @forelse($products as $p)
            <div class="col-6 col-lg-4">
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
            <p class="text-muted">Produk tidak ditemukan.</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $products->links() }}</div>
    </div>
</div>
@endsection
