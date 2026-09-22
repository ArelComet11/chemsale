@extends('layouts.admin')
@section('title', $article->exists ? 'Edit Berita' : 'Tulis Berita')

@section('content')
<div class="card p-4" style="max-width:800px;">
    <h5 class="mb-3">{{ $article->exists ? 'Edit Berita' : 'Tulis Berita Baru' }}</h5>

    <form method="POST"
          action="{{ $article->exists ? route('admin.berita.update', $article) : route('admin.berita.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if($article->exists) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="judul" value="{{ old('judul', $article->judul) }}" class="form-control @error('judul') is-invalid @enderror" required>
            @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Ringkasan <span class="text-muted small">(tampil di kartu daftar berita, maks 500 karakter)</span></label>
            <textarea name="ringkasan" rows="2" maxlength="500" class="form-control">{{ old('ringkasan', $article->ringkasan) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Konten</label>
            <textarea name="konten" rows="10" class="form-control @error('konten') is-invalid @enderror" required>{{ old('konten', $article->konten) }}</textarea>
            @error('konten') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">Boleh tulis paragraf biasa. Baris baru otomatis jadi paragraf baru saat ditampilkan.</div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Gambar Sampul</label>
                <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror" onchange="previewImage(event)">
                @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label d-block">Preview</label>
                <img id="preview" src="{{ $article->gambarUrl() }}" width="90" height="90" class="rounded border" style="object-fit:cover;">
            </div>
            <div class="col-md-6">
                <label class="form-label">Tanggal Terbit</label>
                <input type="datetime-local" name="tanggal_terbit"
                       value="{{ old('tanggal_terbit', $article->tanggal_terbit?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i')) }}"
                       class="form-control">
                <div class="form-text">Kosongkan atau isi masa depan untuk jadwal terbit otomatis.</div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="draft" @selected(old('status', $article->status) == 'draft')>Draft</option>
                    <option value="terbit" @selected(old('status', $article->status) == 'terbit')>Terbit</option>
                </select>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Simpan</button>
            <a href="{{ route('admin.berita.index') }}" class="btn btn-outline-secondary">Batal</a>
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
