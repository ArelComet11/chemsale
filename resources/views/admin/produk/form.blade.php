@extends('layouts.admin')
@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
<div class="card p-4" style="max-width: 800px;">
    <h5 class="mb-3">{{ $product->exists ? 'Edit Produk' : 'Tambah Produk' }}</h5>

    <form method="POST"
          action="{{ $product->exists ? route('admin.produk.update', $product) : route('admin.produk.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if($product->exists) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->nama_kategori }}</option>
                    @endforeach
                </select>
                @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Kode Produk</label>
                <input type="text" name="kode_produk" value="{{ old('kode_produk', $product->kode_produk) }}"
                       class="form-control @error('kode_produk') is-invalid @enderror" required>
                @error('kode_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama_produk" value="{{ old('nama_produk', $product->nama_produk) }}"
                       class="form-control @error('nama_produk') is-invalid @enderror" required>
                @error('nama_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Harga</label>
                <input type="number" step="0.01" name="harga" value="{{ old('harga', $product->harga) }}"
                       class="form-control @error('harga') is-invalid @enderror" required>
                @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" value="{{ old('stok', $product->stok) }}"
                       class="form-control @error('stok') is-invalid @enderror" required>
                @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Satuan</label>
                <input type="text" name="satuan" value="{{ old('satuan', $product->satuan ?: 'kg') }}"
                       class="form-control @error('satuan') is-invalid @enderror" required>
                @error('satuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $product->deskripsi) }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Spesifikasi</label>
                <textarea name="spesifikasi" rows="3" class="form-control" placeholder="Kemurnian, kemasan, MSDS, dsb.">{{ old('spesifikasi', $product->spesifikasi) }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Gambar Produk</label>
                <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror"
                       onchange="previewImage(event)">
                @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                @if($product->gambar)
                <div class="form-text">Kosongkan jika tidak ingin mengganti gambar.</div>
                @endif
            </div>

            <div class="col-md-6">
                <label class="form-label d-block">Preview</label>
                <img id="preview" src="{{ $product->gambarUrl() }}" width="90" height="90" class="rounded border" style="object-fit:cover;">
            </div>

            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="aktif" @selected(old('status', $product->status) == 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status', $product->status) == 'nonaktif')>Nonaktif</option>
                </select>
            </div>

            <div class="col-md-6 d-flex align-items-end">
                <div class="form-check">
                    <input type="checkbox" name="is_populer" value="1" class="form-check-input" id="isPopuler"
                           @checked(old('is_populer', $product->is_populer))>
                    <label class="form-check-label" for="isPopuler">Tandai sebagai produk populer</label>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Simpan</button>
            <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) document.getElementById('preview').src = URL.createObjectURL(file);
    }
</script>
@endpush
