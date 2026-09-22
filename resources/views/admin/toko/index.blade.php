@extends('layouts.admin')
@section('title', 'Lokasi Toko')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Lokasi Toko Offline</h5>
        <a href="{{ route('admin.toko.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Lokasi</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr><th>Nama Toko</th><th>Kota</th><th>Telepon</th><th>Koordinat</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($stores as $store)
                <tr>
                    <td class="fw-semibold">{{ $store->nama_toko }}</td>
                    <td>{{ $store->kota }}, {{ $store->provinsi }}</td>
                    <td>{{ $store->telepon ?: '-' }}</td>
                    <td class="font-monospace small">{{ $store->latitude }}, {{ $store->longitude }}</td>
                    <td>
                        <span class="badge bg-{{ $store->is_active ? 'success' : 'secondary' }}">
                            {{ $store->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ $store->mapsEmbedUrl() }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-map"></i></a>
                        <a href="{{ route('admin.toko.edit', $store) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('del-{{ $store->id }}')"><i class="bi bi-trash"></i></button>
                        <form id="del-{{ $store->id }}" action="{{ route('admin.toko.destroy', $store) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada lokasi toko.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $stores->links() }}</div>
</div>
@endsection
