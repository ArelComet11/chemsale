<article class="card card-hover group flex h-full flex-col overflow-hidden">
    <a href="{{ route('berita.show', $article->slug) }}" class="relative block aspect-[16/10] overflow-hidden bg-surface-2">
        <img src="{{ $article->gambarUrl() }}" alt="{{ $article->judul }}" loading="lazy" decoding="async"
             class="h-full w-full object-cover transition duration-600 ease-smooth group-hover:scale-[1.05]">
    </a>
    <div class="flex flex-1 flex-col p-5">
        @if ($article->tanggal_terbit)
            <time datetime="{{ $article->tanggal_terbit->toDateString() }}" class="flex items-center gap-1.5 text-xs font-medium text-ink-muted">
                <x-heroicon-o-calendar-days class="h-4 w-4" /> {{ $article->tanggal_terbit->translatedFormat('d F Y') }}
            </time>
        @endif
        <h3 class="mt-2 line-clamp-2 text-lg leading-snug">
            <a href="{{ route('berita.show', $article->slug) }}" class="hover:text-brand-blue dark:hover:text-accent">{{ $article->judul }}</a>
        </h3>
        @if ($article->ringkasan)
            <p class="mt-2 line-clamp-3 text-sm text-ink-muted">{{ $article->ringkasan }}</p>
        @endif
        <a href="{{ route('berita.show', $article->slug) }}" class="mt-auto inline-flex items-center gap-1 pt-4 text-sm font-semibold text-brand-blue dark:text-accent">
            Baca selengkapnya <x-heroicon-m-arrow-right class="h-4 w-4 transition group-hover:translate-x-1" />
        </a>
    </div>
</article>
