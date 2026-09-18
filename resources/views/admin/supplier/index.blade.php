@extends('layouts.admin')
@section('title', 'Supplier')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari supplier...">
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.supplier.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Supplier</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr><th>Nama Supplier</th><th>Telepon</th><th>Email</th><th>Kota</th><th>Provinsi</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($suppliers as $supplier)
                <tr>
                    <td class="fw-semibold">{{ $supplier->nama_supplier }}</td>
                    <td>{{ $supplier->telepon ?: '-' }}</td>
                    <td>{{ $supplier->email ?: '-' }}</td>
                    <td>{{ $supplier->kota ?: '-' }}</td>
                    <td>{{ $supplier->provinsi ?: '-' }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.supplier.edit', $supplier) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('del-{{ $supplier->id }}')"><i class="bi bi-trash"></i></button>
                        <form id="del-{{ $supplier->id }}" action="{{ route('admin.supplier.destroy', $supplier) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada supplier.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $suppliers->links() }}</div>
</div>
@endsection
