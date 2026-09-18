@extends('layouts.admin')
@section('title', 'Produk')

@section('content')
<div class="card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari produk...">
            <select name="category_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->nama_kategori }}</option>
                @endforeach
            </select>
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="aktif" @selected(request('status')=='aktif')>Aktif</option>
                <option value="nonaktif" @selected(request('status')=='nonaktif')>Nonaktif</option>
            </select>
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.produk.export.pdf') }}" class="btn btn-outline-danger btn-sm"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
            <a href="{{ route('admin.produk.export.excel') }}" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Excel</a>
            <button type="button" class="btn btn-outline-info btn-sm" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="bi bi-upload"></i> Import
            </button>
            <a href="{{ route('admin.produk.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Gambar</th><th>Kode</th><th>Nama Produk</th><th>Kategori</th>
                    <th>Harga</th><th>Stok</th><th>Status</th><th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        <img src="{{ $product->gambarUrl() }}" alt="{{ $product->nama_produk }}"
                             width="48" height="48" class="rounded object-fit-cover" style="object-fit:cover;">
                    </td>
                    <td><code>{{ $product->kode_produk }}</code></td>
                    <td class="fw-semibold">{{ $product->nama_produk }}</td>
                    <td>{{ $product->category?->nama_kategori }}</td>
                    <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                    <td>{{ $product->stok }} {{ $product->satuan }}</td>
                    <td>
                        <span class="badge bg-{{ $product->status === 'aktif' ? 'success' : 'secondary' }}">
                            {{ ucfirst($product->status) }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.produk.edit', $product) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('delete-form-{{ $product->id }}')"><i class="bi bi-trash"></i></button>
                        <form id="delete-form-{{ $product->id }}" action="{{ route('admin.produk.destroy', $product) }}" method="POST" class="d-none">
                            @csrf @method('DELETE')
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $products->links() }}</div>
</div>

<!-- Modal Import Excel -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.produk.import.excel') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Import Produk (Excel)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small">Format kolom: kode_produk, nama_produk, kategori, harga, stok, satuan, status</p>
                <input type="file" name="file" accept=".xlsx,.xls,.csv" class="form-control" required>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Import</button>
            </div>
        </form>
    </div>
</div>
@endsection
