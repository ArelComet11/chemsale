{{-- Kartu produk — dipakai di beranda, katalog, dan produk terkait --}}
@props(['product'])

<article {{ $attributes->merge(['class' => 'product-card group']) }}>
    <a href="{{ route('produk.show', $product->slug) }}" class="product-media block" aria-label="Lihat detail {{ $product->nama_produk }}">
        <img src="{{ $product->gambarUrl() }}" alt="{{ $product->nama_produk }}" loading="lazy" decoding="async" width="480" height="360">
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-navy-deep/40 via-transparent to-transparent opacity-0 transition duration-400 group-hover:opacity-100"></div>
        @if ($product->kode_produk)
            <span class="absolute left-3 top-3 rounded-md bg-navy-deep/80 px-2 py-0.5 font-mono text-[0.68rem] font-medium tracking-wide text-white backdrop-blur">{{ $product->kode_produk }}</span>
        @endif
        @if ($product->is_populer)
            <span class="absolute right-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2 py-0.5 text-[0.68rem] font-semibold text-navy shadow-sm">
                <x-heroicon-s-star class="h-3 w-3 text-warning" /> Populer
            </span>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-4">
        @if ($product->category)
            <a href="{{ route('produk.index', ['category_id' => $product->category_id]) }}" class="mb-1 text-xs font-semibold uppercase tracking-wider text-brand-blue hover:underline dark:text-accent">
                {{ $product->category->nama_kategori }}
            </a>
        @endif
        <h3 class="line-clamp-2 font-display text-[0.95rem] font-bold leading-snug">
            <a href="{{ route('produk.show', $product->slug) }}" class="hover:text-brand-blue dark:hover:text-accent">{{ $product->nama_produk }}</a>
        </h3>

        <div class="mt-2"><x-ui.stock-badge :product="$product" /></div>

        <div class="mt-auto flex items-end justify-between gap-2 pt-4">
            <div>
                <x-ui.price :value="$product->harga" class="font-display text-lg font-extrabold text-heading" />
                @if ($product->satuan)
                    <span class="text-xs text-ink-muted">/ {{ $product->satuan }}</span>
                @endif
            </div>
            @auth
                @if ($product->stok > 0)
                    <form method="POST" action="{{ route('cart.store', $product) }}" data-loading-on-submit>
                        @csrf
                        <input type="hidden" name="qty" value="1">
                        <button type="submit" class="btn btn-primary btn-icon !h-10 !w-10 !rounded-xl" aria-label="Tambah {{ $product->nama_produk }} ke keranjang" title="Tambah ke keranjang">
                            <span class="btn-spinner"></span>
                            <x-heroicon-o-shopping-cart class="btn-icon-default" />
                        </button>
                    </form>
                @endif
            @endauth
        </div>
        <a href="{{ route('produk.show', $product->slug) }}" class="btn btn-secondary btn-sm mt-3 w-full">Lihat Detail</a>
    </div>
</article>
