@extends('layouts.web')
@section('title', $activeCategory ? $activeCategory->nama_kategori : 'Katalog Produk')

@section('content')
<x-ui.page-header
    :title="$activeCategory ? $activeCategory->nama_kategori : 'Katalog Produk'"
    :subtitle="$products->total().' produk ditemukan'.(request('q') ? ' untuk “'.request('q').'”' : '')"
    :crumbs="$activeCategory ? ['Produk' => route('produk.index'), $activeCategory->nama_kategori => null] : ['Produk' => null]" />

@php
    $hasFilter = request()->hasAny(['q', 'category_id', 'min_harga', 'max_harga', 'tersedia']);
@endphp

<div class="container-page py-8" x-data="{ filters: false }">
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-[17rem_minmax(0,1fr)]">
        {{-- ============ FILTER ============ --}}
        <aside>
            {{-- Tombol filter mobile --}}
            <button type="button" class="btn btn-secondary w-full lg:hidden" @click="filters = !filters" :aria-expanded="filters.toString()" aria-controls="filter-panel">
                <x-heroicon-o-adjustments-horizontal /> Filter &amp; Urutkan
                @if ($hasFilter)<span class="badge badge-info">Aktif</span>@endif
            </button>

            <form id="filter-panel" method="GET" action="{{ route('produk.index') }}" data-skeleton-target="#product-grid"
                  class="card mt-3 hidden space-y-5 p-5 lg:sticky lg:top-[calc(var(--mc-nav-h)+1.5rem)] lg:mt-0 lg:block"
                  :class="filters && '!block animate-fade-up'"
                  x-data="autoSubmit(550)">
                <div>
                    <label for="f-q" class="label">Cari produk</label>
                    <div class="input-group">
                        <x-heroicon-o-magnifying-glass />
                        <input id="f-q" type="search" name="q" value="{{ request('q') }}" placeholder="Nama, kode, deskripsi…" class="input" @input="queue()" autocomplete="off">
                    </div>
                </div>

                <div>
                    <label for="f-cat" class="label">Kategori</label>
                    <select id="f-cat" name="category_id" class="select" @change="$el.form.requestSubmit()">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected((int) request('category_id') === $cat->id)>{{ $cat->nama_kategori }} ({{ $cat->products_count }})</option>
                        @endforeach
                    </select>
                </div>

                <fieldset>
                    <legend class="label">Rentang harga (Rp)</legend>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label for="f-min" class="sr-only">Harga minimum</label>
                            <input id="f-min" type="number" min="0" step="1000" name="min_harga" value="{{ request('min_harga') }}" placeholder="Min" class="input" inputmode="numeric">
                        </div>
                        <div>
                            <label for="f-max" class="sr-only">Harga maksimum</label>
                            <input id="f-max" type="number" min="0" step="1000" name="max_harga" value="{{ request('max_harga') }}" placeholder="Maks" class="input" inputmode="numeric">
                        </div>
                    </div>
                </fieldset>

                <div>
                    <label for="f-sort" class="label">Urutkan</label>
                    <select id="f-sort" name="sort" class="select" @change="$el.form.requestSubmit()">
                        @foreach ($sorts as $key => $label)
                            <option value="{{ $key }}" @selected(request('sort', 'terbaru') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <label class="flex cursor-pointer items-center gap-2.5 text-sm font-medium text-heading">
                    <input type="checkbox" name="tersedia" value="1" class="checkbox" @checked(request()->boolean('tersedia')) @change="$el.form.requestSubmit()">
                    Hanya yang tersedia
                </label>

                <div class="flex gap-2 pt-1">
                    <button type="submit" class="btn btn-primary flex-1">Terapkan</button>
                    @if ($hasFilter)
                        <a href="{{ route('produk.index') }}" class="btn btn-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </aside>

        {{-- ============ GRID ============ --}}
        <div>
            {{-- Chip kategori cepat --}}
            @if ($categories->isNotEmpty())
                <div class="-mx-1 mb-6 flex gap-2 overflow-x-auto px-1 pb-1 scrollbar-none">
                    <a href="{{ route('produk.index', request()->except(['category_id', 'page'])) }}"
                       @class(['badge shrink-0 !px-3.5 !py-1.5 !text-[0.8125rem] transition', 'badge-navy' => ! request('category_id'), 'badge-neutral hover:bg-brand-ice' => request('category_id')])>Semua</a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('produk.index', array_merge(request()->except('page'), ['category_id' => $cat->id])) }}"
                           @class(['badge shrink-0 !px-3.5 !py-1.5 !text-[0.8125rem] transition', 'badge-navy' => (int) request('category_id') === $cat->id, 'badge-neutral hover:bg-brand-ice' => (int) request('category_id') !== $cat->id])>{{ $cat->nama_kategori }}</a>
                    @endforeach
                </div>
            @endif

            @if ($products->isNotEmpty())
                <div id="product-grid" class="group/grid relative">
                    {{-- Skeleton tampil saat filter sedang dimuat --}}
                    <div class="pointer-events-none absolute inset-0 z-10 hidden grid-cols-1 gap-4 bg-canvas xs:grid-cols-2 xl:grid-cols-3 group-data-[loading]/grid:grid" aria-hidden="true">
                        <x-ui.product-skeleton :count="6" />
                    </div>
                    <div class="grid grid-cols-1 gap-4 xs:grid-cols-2 xl:grid-cols-3" data-reveal-stagger="60">
                        @foreach ($products as $p)
                            <x-ui.product-card :product="$p" />
                        @endforeach
                    </div>
                </div>

                <div class="mt-10">{{ $products->onEachSide(1)->links() }}</div>
            @else
                <x-ui.empty-state title="Produk tidak ditemukan" icon="heroicon-o-magnifying-glass">
                    Coba ubah kata kunci atau hapus beberapa filter untuk melihat lebih banyak produk.
                    <x-slot:actions>
                        <a href="{{ route('produk.index') }}" class="btn btn-primary">Reset filter</a>
                    </x-slot:actions>
                </x-ui.empty-state>
            @endif
        </div>
    </div>
</div>
@endsection
