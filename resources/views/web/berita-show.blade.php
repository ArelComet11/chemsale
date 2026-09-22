@extends('layouts.web')
@section('title', $article->judul)

@section('content')
<div class="mb-3">
    <a href="{{ route('berita.index') }}" class="text-decoration-none font-mono small text-muted">&larr; KEMBALI KE BERITA</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <span class="font-mono text-muted small">{{ $article->tanggal_terbit?->translatedFormat('d F Y') }}</span>
        <h2 class="font-display fw-bold mt-1 mb-3">{{ $article->judul }}</h2>

        <div class="specimen-media rounded-3 mb-4" style="aspect-ratio:16/9;">
            <img src="{{ $article->gambarUrl() }}" alt="{{ $article->judul }}" style="filter:none; width:100%; height:100%; object-fit:cover; border-radius:10px;">
        </div>

        <div style="white-space:pre-line; line-height:1.8;">{{ $article->konten }}</div>

        @if($article->penulis)
        <hr style="border-color: var(--line);" class="my-4">
        <p class="text-muted small">Ditulis oleh <strong>{{ $article->penulis->name }}</strong></p>
        @endif
    </div>

    <div class="col-lg-4">
        <h6 class="font-display mb-3">Artikel Lainnya</h6>
        @forelse($terbaru as $t)
        <a href="{{ route('berita.show', $t->slug) }}" class="text-decoration-none d-block mb-3">
            <div class="d-flex gap-2">
                <img src="{{ $t->gambarUrl() }}" style="width:64px; height:64px; object-fit:cover; border-radius:6px;">
                <div>
                    <div class="small fw-semibold text-dark">{{ \Illuminate\Support\Str::limit($t->judul, 60) }}</div>
                    <div class="font-mono text-muted" style="font-size:.7rem;">{{ $t->tanggal_terbit?->translatedFormat('d M Y') }}</div>
                </div>
            </div>
        </a>
        @empty
        <p class="text-muted small">Belum ada artikel lain.</p>
        @endforelse
    </div>
</div>
@endsection
