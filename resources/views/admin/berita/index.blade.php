@extends('layouts.admin')
@section('title', 'Berita & Artikel')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul berita...">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="draft" @selected(request('status')=='draft')>Draft</option>
                <option value="terbit" @selected(request('status')=='terbit')>Terbit</option>
            </select>
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.berita.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tulis Berita</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr><th>Gambar</th><th>Judul</th><th>Penulis</th><th>Tanggal Terbit</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($articles as $article)
                <tr>
                    <td><img src="{{ $article->gambarUrl() }}" width="48" height="48" class="rounded" style="object-fit:cover;"></td>
                    <td class="fw-semibold">{{ $article->judul }}</td>
                    <td>{{ $article->penulis?->name ?? '-' }}</td>
                    <td>{{ $article->tanggal_terbit?->format('d/m/Y') ?? '-' }}</td>
                    <td>
                        <span class="badge bg-{{ $article->status === 'terbit' ? 'success' : 'secondary' }}">
                            {{ ucfirst($article->status) }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.berita.edit', $article) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('del-{{ $article->id }}')"><i class="bi bi-trash"></i></button>
                        <form id="del-{{ $article->id }}" action="{{ route('admin.berita.destroy', $article) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada berita.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $articles->links() }}</div>
</div>
@endsection
