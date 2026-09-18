@extends('layouts.admin')
@section('title', 'Kategori Produk')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kategori...">
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        @can('kategori.kelola')
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
        </a>
        @endcan
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Produk</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $i => $category)
                <tr>
                    <td>{{ $categories->firstItem() + $i }}</td>
                    <td class="fw-semibold">{{ $category->nama_kategori }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($category->deskripsi, 60) ?: '-' }}</td>
                    <td><span class="badge bg-secondary">{{ $category->products_count }}</span></td>
                    <td class="text-end">
                        @can('kategori.kelola')
                        <a href="{{ route('admin.kategori.edit', $category) }}" class="btn btn-sm btn-outline-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('delete-form-{{ $category->id }}')">
                            <i class="bi bi-trash"></i>
                        </button>
                        <form id="delete-form-{{ $category->id }}" action="{{ route('admin.kategori.destroy', $category) }}" method="POST" class="d-none">
                            @csrf @method('DELETE')
                        </form>
                        @else
                        <span class="text-muted small">Read only</span>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $categories->links() }}</div>
</div>
@endsection
