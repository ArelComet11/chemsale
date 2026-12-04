@extends('layouts.web')
@section('title', 'Artikel & Berita')

@section('content')
<x-ui.page-header title="Artikel & Berita" :subtitle="$articles->total().' artikel diterbitkan'" :crumbs="['Artikel' => null]">
    <x-slot:actions>
        <form method="GET" role="search" class="w-full sm:w-72" x-data="autoSubmit(600)">
            <label for="a-q" class="sr-only">Cari artikel</label>
            <div class="input-group">
                <x-heroicon-o-magnifying-glass />
                <input id="a-q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari artikel…" class="input" @input="queue()">
            </div>
        </form>
    </x-slot:actions>
</x-ui.page-header>

<div class="container-page py-10">
    @if ($articles->isEmpty())
        <x-ui.empty-state title="{{ request('q') ? 'Artikel tidak ditemukan' : 'Belum ada artikel' }}" icon="heroicon-o-newspaper">
            {{ request('q') ? 'Coba kata kunci lain.' : 'Artikel dan berita terbaru akan tampil di sini.' }}
        </x-ui.empty-state>
    @else
        @php $featured = $articles->onFirstPage() && ! request('q') ? $articles->first() : null; @endphp

        @if ($featured)
            <a href="{{ route('berita.show', $featured->slug) }}" class="card card-hover group mb-8 grid overflow-hidden md:grid-cols-2" data-reveal>
                <div class="aspect-[16/10] overflow-hidden bg-surface-2 md:aspect-auto md:h-full">
                    <img src="{{ $featured->gambarUrl() }}" alt="{{ $featured->judul }}" class="h-full w-full object-cover transition duration-600 ease-smooth group-hover:scale-[1.04]">
                </div>
                <div class="flex flex-col justify-center p-6 sm:p-8">
                    <span class="eyebrow w-fit">Terbaru</span>
                    <h2 class="mt-3 text-2xl leading-snug group-hover:text-brand-blue dark:group-hover:text-accent">{{ $featured->judul }}</h2>
                    @if ($featured->ringkasan)<p class="mt-3 line-clamp-3 text-ink-muted">{{ $featured->ringkasan }}</p>@endif
                    <p class="mt-5 text-sm text-ink-muted">{{ $featured->tanggal_terbit?->translatedFormat('d F Y') }}</p>
                </div>
            </a>
        @endif

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3" data-reveal-stagger="70">
            @foreach ($articles as $article)
                @continue($featured && $article->is($featured))
                @include('web.partials.article-card', ['article' => $article])
            @endforeach
        </div>

        <div class="mt-10">{{ $articles->links() }}</div>
    @endif
</div>
@endsection
