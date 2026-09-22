@extends('layouts.web')
@section('title', 'Berita & Artikel')

@section('content')
<div class="section-head">
    <h2>Berita &amp; Artikel</h2>
    <div class="rule"></div>
    <span class="tag">{{ $articles->total() }} ARTIKEL</span>
</div>

<form method="GET" class="mb-4" style="max-width:400px;">
    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari artikel...">
</form>

<div class="row g-4">
    @forelse($articles as $article)
    <div class="col-md-4">
        <a href="{{ route('berita.show', $article->slug) }}" class="text-decoration-none">
            <div class="specimen-card">
                <div class="specimen-media">
                    <img src="{{ $article->gambarUrl() }}" alt="{{ $article->judul }}" style="filter:none;" loading="lazy">
                </div>
                <div class="specimen-body">
                    <div class="font-mono text-muted mb-1" style="font-size:.7rem;">
                        {{ $article->tanggal_terbit?->translatedFormat('d F Y') }}
                    </div>
                    <div class="name" style="font-size:1rem;">{{ $article->judul }}</div>
                    <p class="text-muted small mt-1 mb-0">{{ \Illuminate\Support\Str::limit($article->ringkasan, 90) }}</p>
                </div>
            </div>
        </a>
    </div>
    @empty
    <p class="text-muted">Belum ada berita yang diterbitkan.</p>
    @endforelse
</div>

<div class="mt-4">{{ $articles->links() }}</div>
@endsection
