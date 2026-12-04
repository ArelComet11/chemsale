@extends('layouts.web')
@section('title', $article->judul)
@section('meta_description', \Illuminate\Support\Str::limit((string) $article->ringkasan, 155) ?: $article->judul)

@section('content')
<article>
    <header class="relative overflow-hidden border-b border-line bg-surface">
        <div class="pointer-events-none absolute inset-0 bg-hex opacity-50 dark:opacity-25" aria-hidden="true"></div>
        <div class="container-page relative max-w-4xl py-10 sm:py-14">
            <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-blue hover:underline dark:text-accent">
                <x-heroicon-m-arrow-left class="h-4 w-4" /> Semua artikel
            </a>
            <h1 class="mt-4 animate-fade-up text-display-md sm:text-display-lg">{{ $article->judul }}</h1>
            <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-ink-muted">
                @if ($article->tanggal_terbit)
                    <time datetime="{{ $article->tanggal_terbit->toDateString() }}" class="flex items-center gap-1.5"><x-heroicon-o-calendar-days class="h-4 w-4" /> {{ $article->tanggal_terbit->translatedFormat('d F Y') }}</time>
                @endif
                @if ($article->penulis)
                    <span class="flex items-center gap-1.5"><x-heroicon-o-user class="h-4 w-4" /> {{ $article->penulis->name }}</span>
                @endif
                <span class="flex items-center gap-1.5"><x-heroicon-o-clock class="h-4 w-4" /> {{ max(1, (int) ceil(str_word_count(strip_tags((string) $article->konten)) / 200)) }} menit baca</span>
            </div>
        </div>
    </header>

    <div class="container-page grid grid-cols-1 gap-10 py-10 lg:grid-cols-[minmax(0,1fr)_18rem]">
        <div class="mx-auto w-full max-w-3xl">
            <div class="overflow-hidden rounded-3xl border border-line bg-surface-2 shadow-card" data-reveal>
                <img src="{{ $article->gambarUrl() }}" alt="{{ $article->judul }}" class="aspect-[16/9] w-full object-cover">
            </div>
            @if ($article->ringkasan)
                <p class="mt-8 border-l-4 border-brand-cyan pl-4 text-lg font-medium text-heading">{{ $article->ringkasan }}</p>
            @endif
            <div class="prose-cs mt-8" data-reveal>{{ $article->konten }}</div>
        </div>

        <aside class="lg:sticky lg:top-[calc(var(--mc-nav-h)+1.5rem)] lg:self-start">
            <h2 class="text-base">Artikel lainnya</h2>
            <ul class="mt-4 space-y-4">
                @forelse ($terbaru as $t)
                    <li>
                        <a href="{{ route('berita.show', $t->slug) }}" class="group flex gap-3">
                            <img src="{{ $t->gambarUrl() }}" alt="" class="h-16 w-16 shrink-0 rounded-xl object-cover" loading="lazy">
                            <span>
                                <span class="line-clamp-2 text-sm font-semibold text-heading group-hover:text-brand-blue dark:group-hover:text-accent">{{ $t->judul }}</span>
                                <span class="mt-0.5 block text-xs text-ink-muted">{{ $t->tanggal_terbit?->translatedFormat('d M Y') }}</span>
                            </span>
                        </a>
                    </li>
                @empty
                    <li class="text-sm text-ink-muted">Belum ada artikel lain.</li>
                @endforelse
            </ul>
            <a href="{{ route('produk.index') }}" class="mt-8 block rounded-2xl bg-brand-gradient p-5 text-white shadow-lift">
                <p class="font-display text-lg font-bold">Butuh bahan kimia?</p>
                <p class="mt-1 text-sm text-white/75">Jelajahi katalog produk {{ \App\Support\Brand::NAME }}.</p>
                <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold">Lihat katalog <x-heroicon-m-arrow-right class="h-4 w-4" /></span>
            </a>
        </aside>
    </div>
</article>
@endsection
