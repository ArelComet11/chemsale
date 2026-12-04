{{-- Pagination bergaya ChemSale (menggantikan bawaan Laravel) --}}
@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col items-center gap-4 sm:flex-row sm:justify-between">
        <p class="text-sm text-ink-muted">
            Menampilkan <span class="font-semibold text-heading">{{ $paginator->firstItem() }}</span>–<span class="font-semibold text-heading">{{ $paginator->lastItem() }}</span>
            dari <span class="font-semibold text-heading">{{ $paginator->total() }}</span>
        </p>

        <ul class="flex items-center gap-1">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-line text-ink-muted opacity-50" aria-disabled="true" aria-label="Sebelumnya"><x-heroicon-m-chevron-left class="h-4 w-4" /></span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="flex h-10 w-10 items-center justify-center rounded-xl border border-line bg-surface text-heading transition hover:border-brand-blue/40 hover:text-brand-blue" aria-label="Sebelumnya"><x-heroicon-m-chevron-left class="h-4 w-4" /></a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="flex h-10 w-8 items-center justify-center text-ink-muted">{{ $element }}</span></li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li class="{{ abs($page - $paginator->currentPage()) > 1 && ! in_array($page, [1, $paginator->lastPage()]) ? 'hidden sm:block' : '' }}">
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="flex h-10 min-w-[2.5rem] items-center justify-center rounded-xl bg-brand-gradient-soft px-3 text-sm font-bold text-white shadow-glow">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="flex h-10 min-w-[2.5rem] items-center justify-center rounded-xl border border-line bg-surface px-3 text-sm font-semibold text-heading transition hover:border-brand-blue/40 hover:text-brand-blue" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="flex h-10 w-10 items-center justify-center rounded-xl border border-line bg-surface text-heading transition hover:border-brand-blue/40 hover:text-brand-blue" aria-label="Berikutnya"><x-heroicon-m-chevron-right class="h-4 w-4" /></a>
                @else
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-line text-ink-muted opacity-50" aria-disabled="true" aria-label="Berikutnya"><x-heroicon-m-chevron-right class="h-4 w-4" /></span>
                @endif
            </li>
        </ul>
    </nav>
@endif
