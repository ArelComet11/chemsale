{{-- Header halaman dalam dengan breadcrumb. $crumbs = ['Label' => url|null, ...] --}}
@props(['title', 'subtitle' => null, 'crumbs' => []])

<section class="relative overflow-hidden border-b border-line bg-surface">
    <div class="pointer-events-none absolute inset-0 bg-hex opacity-60 dark:opacity-30" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-brand-cyan/10 blur-3xl" aria-hidden="true"></div>
    <div class="container-page relative py-8 sm:py-10">
        @if ($crumbs)
            <nav aria-label="Breadcrumb" class="mb-3">
                <ol class="flex flex-wrap items-center gap-1.5 text-xs font-medium text-ink-muted">
                    <li><a href="{{ route('home') }}" class="hover:text-brand-blue dark:hover:text-accent">Beranda</a></li>
                    @foreach ($crumbs as $label => $url)
                        <li aria-hidden="true"><x-heroicon-m-chevron-right class="h-3.5 w-3.5" /></li>
                        <li>
                            @if ($url)
                                <a href="{{ $url }}" class="hover:text-brand-blue dark:hover:text-accent">{{ $label }}</a>
                            @else
                                <span class="text-heading" aria-current="page">{{ $label }}</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="animate-fade-up">
                <h1 class="text-2xl sm:text-3xl">{{ $title }}</h1>
                @if ($subtitle)
                    <p class="mt-1.5 max-w-2xl text-ink-muted">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="flex flex-wrap gap-2">{{ $actions }}</div>
            @endisset
        </div>
    </div>
</section>
