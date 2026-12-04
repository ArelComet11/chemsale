@extends('layouts.web')
@section('title', $product->nama_produk)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags((string) $product->deskripsi), 155) ?: $product->nama_produk.' — '.\App\Support\Brand::NAME)

@section('content')
<div class="border-b border-line bg-surface">
    <nav aria-label="Breadcrumb" class="container-page py-4">
        <ol class="flex flex-wrap items-center gap-1.5 text-xs font-medium text-ink-muted">
            <li><a href="{{ route('home') }}" class="hover:text-brand-blue dark:hover:text-accent">Beranda</a></li>
            <li aria-hidden="true"><x-heroicon-m-chevron-right class="h-3.5 w-3.5" /></li>
            <li><a href="{{ route('produk.index') }}" class="hover:text-brand-blue dark:hover:text-accent">Produk</a></li>
            @if ($product->category)
                <li aria-hidden="true"><x-heroicon-m-chevron-right class="h-3.5 w-3.5" /></li>
                <li><a href="{{ route('produk.index', ['category_id' => $product->category_id]) }}" class="hover:text-brand-blue dark:hover:text-accent">{{ $product->category->nama_kategori }}</a></li>
            @endif
            <li aria-hidden="true"><x-heroicon-m-chevron-right class="h-3.5 w-3.5" /></li>
            <li class="line-clamp-1 text-heading" aria-current="page">{{ $product->nama_produk }}</li>
        </ol>
    </nav>
</div>

<div class="container-page py-8 sm:py-12">
    <div class="grid gap-8 lg:grid-cols-2 lg:gap-12">
        {{-- ============ GALERI ============ --}}
        <div x-data="{ zoom: false, x: 50, y: 50, lightbox: false }" class="lg:sticky lg:top-[calc(var(--mc-nav-h)+1.5rem)] lg:self-start">
            <button type="button"
                    class="group relative block aspect-square w-full cursor-zoom-in overflow-hidden rounded-3xl border border-line bg-surface shadow-card"
                    @mousemove="const r = $el.getBoundingClientRect(); x = (($event.clientX - r.left) / r.width) * 100; y = (($event.clientY - r.top) / r.height) * 100"
                    @mouseenter="zoom = true" @mouseleave="zoom = false" @click="lightbox = true"
                    aria-label="Perbesar gambar {{ $product->nama_produk }}">
                <img src="{{ $product->gambarUrl() }}" alt="{{ $product->nama_produk }}"
                     class="h-full w-full object-cover transition-transform duration-400 ease-smooth"
                     :style="zoom ? `transform: scale(1.6); transform-origin: ${x}% ${y}%` : ''">
                <span class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 rounded-full bg-surface/90 px-3 py-1.5 text-xs font-semibold text-heading shadow-sm backdrop-blur">
                    <x-heroicon-o-magnifying-glass-plus class="h-4 w-4" /> Perbesar
                </span>
            </button>

            {{-- Lightbox --}}
            <template x-teleport="body">
                <div x-cloak x-show="lightbox" @keydown.escape.window="lightbox = false"
                     x-transition.opacity.duration.250ms
                     class="fixed inset-0 z-[90] flex items-center justify-center bg-navy-deep/85 p-4 backdrop-blur" @click.self="lightbox = false"
                     role="dialog" aria-modal="true" aria-label="Gambar {{ $product->nama_produk }}">
                    <img x-show="lightbox" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                         src="{{ $product->gambarUrl() }}" alt="{{ $product->nama_produk }}" class="max-h-[85vh] max-w-full rounded-2xl object-contain shadow-lift">
                    <button type="button" class="btn btn-light btn-icon absolute right-4 top-4 !rounded-full" @click="lightbox = false" aria-label="Tutup">
                        <x-heroicon-o-x-mark />
                    </button>
                </div>
            </template>
        </div>

        {{-- ============ INFO ============ --}}
        <div class="animate-fade-up">
            <div class="flex flex-wrap items-center gap-2">
                @if ($product->category)
                    <a href="{{ route('produk.index', ['category_id' => $product->category_id]) }}" class="badge badge-info">{{ $product->category->nama_kategori }}</a>
                @endif
                <x-ui.stock-badge :product="$product" />
                @if ($product->is_populer)
                    <span class="badge badge-warning"><x-heroicon-s-star class="h-3 w-3" /> Populer</span>
                @endif
            </div>

            <h1 class="mt-4 text-display-md sm:text-display-lg">{{ $product->nama_produk }}</h1>

            <dl class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-sm">
                @if ($product->kode_produk)
                    <div class="flex items-center gap-2"><dt class="text-ink-muted">Kode/SKU</dt><dd class="font-mono font-semibold text-heading">{{ $product->kode_produk }}</dd></div>
                @endif
                @if ($product->satuan)
                    <div class="flex items-center gap-2"><dt class="text-ink-muted">Satuan</dt><dd class="font-semibold text-heading">{{ $product->satuan }}</dd></div>
                @endif
                <div class="flex items-center gap-2"><dt class="text-ink-muted">Stok</dt><dd class="font-semibold text-heading">{{ number_format($product->stok, 0, ',', '.') }} {{ $product->satuan }}</dd></div>
            </dl>

            <div class="mt-6 rounded-2xl border border-line bg-surface p-5 shadow-card">
                <div class="flex items-end gap-2">
                    <x-ui.price :value="$product->harga" class="font-display text-3xl font-extrabold text-heading sm:text-4xl" />
                    @if ($product->satuan)<span class="pb-1 text-ink-muted">/ {{ $product->satuan }}</span>@endif
                </div>

                @auth
                    @if ($product->stok > 0)
                        <div x-data="qtyInput(1, 1, {{ (int) $product->stok }})">
                        <form method="POST" action="{{ route('cart.store', $product) }}" class="mt-5 flex flex-col gap-3 xs:flex-row" data-loading-on-submit>
                            @csrf
                            <div class="flex h-[3.25rem] items-center rounded-2xl border border-line bg-surface">
                                <button type="button" class="flex h-full w-12 items-center justify-center rounded-l-2xl text-ink transition hover:bg-surface-2 disabled:opacity-40" @click="dec()" :disabled="qty <= min" aria-label="Kurangi jumlah">
                                    <x-heroicon-m-minus class="h-4 w-4" />
                                </button>
                                <label for="qty" class="sr-only">Jumlah</label>
                                <input id="qty" type="number" name="qty" x-model.number="qty" @blur="clamp()" min="1" max="{{ $product->stok }}"
                                       class="h-full w-16 border-0 bg-transparent text-center font-semibold text-heading focus:ring-0">
                                <button type="button" class="flex h-full w-12 items-center justify-center rounded-r-2xl text-ink transition hover:bg-surface-2 disabled:opacity-40" @click="inc()" :disabled="qty >= max" aria-label="Tambah jumlah">
                                    <x-heroicon-m-plus class="h-4 w-4" />
                                </button>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg flex-1">
                                <span class="btn-spinner"></span>
                                <x-heroicon-o-shopping-cart class="btn-icon-default" /> Tambah ke Keranjang
                            </button>
                        </form>
                        <p class="mt-3 text-sm text-ink-muted">Subtotal: <span class="font-semibold text-heading" x-text="'Rp ' + Math.round({{ (float) $product->harga }} * (qty || 1)).toLocaleString('id-ID')">Rp {{ number_format($product->harga, 0, ',', '.') }}</span></p>
                        </div>
                    @else
                        <div class="alert alert-warning mt-5">
                            <x-heroicon-o-exclamation-triangle class="text-warning" />
                            Stok produk ini sedang habis. Silakan hubungi toko kami untuk informasi ketersediaan.
                        </div>
                    @endif
                @else
                    <div class="mt-5 flex flex-col gap-2 xs:flex-row">
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg flex-1"><x-heroicon-o-lock-closed /> Masuk untuk membeli</a>
                        <a href="{{ route('register') }}" class="btn btn-secondary btn-lg">Daftar</a>
                    </div>
                @endauth
            </div>

            {{-- Tab deskripsi / spesifikasi --}}
            <div class="mt-8" x-data="{ tab: 'deskripsi' }">
                <div class="flex gap-1 rounded-xl bg-surface-2 p-1" role="tablist">
                    <button type="button" role="tab" class="flex-1 rounded-lg px-4 py-2 text-sm font-semibold transition" @click="tab = 'deskripsi'"
                            :class="tab === 'deskripsi' ? 'bg-surface text-heading shadow-xs' : 'text-ink-muted hover:text-heading'" :aria-selected="(tab === 'deskripsi').toString()">Deskripsi</button>
                    <button type="button" role="tab" class="flex-1 rounded-lg px-4 py-2 text-sm font-semibold transition" @click="tab = 'spesifikasi'"
                            :class="tab === 'spesifikasi' ? 'bg-surface text-heading shadow-xs' : 'text-ink-muted hover:text-heading'" :aria-selected="(tab === 'spesifikasi').toString()">Spesifikasi</button>
                </div>
                <div class="mt-4 rounded-2xl border border-line bg-surface p-5 sm:p-6">
                    <div x-show="tab === 'deskripsi'" x-transition.opacity role="tabpanel">
                        @if (filled($product->deskripsi))
                            <div class="prose-cs">{{ $product->deskripsi }}</div>
                        @else
                            <p class="text-sm text-ink-muted">Deskripsi produk belum tersedia.</p>
                        @endif
                    </div>
                    <div x-cloak x-show="tab === 'spesifikasi'" x-transition.opacity role="tabpanel">
                        @if (filled($product->spesifikasi))
                            <div class="prose-cs font-mono text-sm leading-7">{{ $product->spesifikasi }}</div>
                        @else
                            <p class="text-sm text-ink-muted">Spesifikasi produk belum tersedia. Hubungi kami untuk informasi teknis.</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-6 flex gap-3 rounded-2xl border border-brand-blue/15 bg-brand-ice p-4 text-sm text-heading dark:bg-accent-soft">
                <x-heroicon-o-shield-exclamation class="h-5 w-5 shrink-0 text-brand-blue dark:text-accent" />
                <p>Tangani bahan kimia sesuai Lembar Data Keselamatan (SDS) dari produsen. Hubungi kami bila memerlukan dokumen teknis untuk produk ini.</p>
            </div>
        </div>
    </div>

    {{-- ============ TERKAIT ============ --}}
    @if ($related->isNotEmpty())
        <section class="mt-16 sm:mt-20">
            <div class="flex items-end justify-between gap-4" data-reveal>
                <h2 class="section-title">Produk terkait</h2>
                <a href="{{ route('produk.index', $product->category_id ? ['category_id' => $product->category_id] : []) }}" class="btn btn-secondary btn-sm">Lihat semua</a>
            </div>
            <div class="mt-6 grid grid-cols-1 gap-4 xs:grid-cols-2 lg:grid-cols-4" data-reveal-stagger="70">
                @foreach ($related as $p)
                    <x-ui.product-card :product="$p" />
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
