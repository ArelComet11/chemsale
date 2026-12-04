@extends('layouts.web')
@section('title', 'Keranjang Belanja')

@section('content')
<x-ui.page-header title="Keranjang Belanja" :subtitle="$items->isEmpty() ? null : $items->sum('qty').' item di keranjang Anda'" :crumbs="['Keranjang' => null]" />

<div class="container-page py-8">
    @include('web.partials.checkout-steps', ['current' => 1])

    @if ($items->isEmpty())
        <x-ui.empty-state title="Keranjang Anda masih kosong" icon="heroicon-o-shopping-cart" class="mt-8">
            Jelajahi katalog dan tambahkan produk yang Anda butuhkan.
            <x-slot:actions>
                <a href="{{ route('produk.index') }}" class="btn btn-primary"><x-heroicon-o-squares-2x2 /> Lihat Katalog</a>
            </x-slot:actions>
        </x-ui.empty-state>
    @else
        @php
            $total = $items->sum(fn ($i) => $i->qty * $i->product->harga);
            $hasIssue = $items->contains(fn ($i) => $i->qty > $i->product->stok || $i->product->status !== 'aktif' || $i->product->trashed());
        @endphp

        <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-[minmax(0,1fr)_22rem]">
            <ul class="space-y-3" data-reveal-stagger="50">
                @foreach ($items as $item)
                    @php
                        $p = $item->product;
                        $short = $item->qty > $p->stok;
                        $inactive = $p->status !== 'aktif' || $p->trashed();
                    @endphp
                    <li class="card flex gap-4 p-4 sm:items-center">
                        <a href="{{ $inactive ? '#' : route('produk.show', $p->slug) }}" class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-surface-2 sm:h-24 sm:w-24">
                            <img src="{{ $p->gambarUrl() }}" alt="{{ $p->nama_produk }}" class="h-full w-full object-cover" loading="lazy">
                        </a>

                        <div class="flex min-w-0 flex-1 flex-col gap-3 sm:flex-row sm:items-center">
                            <div class="min-w-0 flex-1">
                                <h2 class="line-clamp-2 text-base">{{ $p->nama_produk }}</h2>
                                <p class="mt-0.5 text-sm text-ink-muted"><x-ui.price :value="$p->harga" /> / {{ $p->satuan }}</p>
                                @if ($inactive)
                                    <p class="mt-1 text-xs font-semibold text-danger-ink">Produk tidak lagi tersedia — hapus dari keranjang.</p>
                                @elseif ($short)
                                    <p class="mt-1 text-xs font-semibold text-danger-ink">Stok tersisa {{ $p->stok }} {{ $p->satuan }}.</p>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-2 sm:flex-nowrap sm:justify-end sm:gap-4">
                                <form method="POST" action="{{ route('cart.update', $item) }}" x-data="qtyInput({{ $item->qty }}, 1, {{ max(1, (int) $p->stok, (int) $item->qty) }})">
                                    @csrf @method('PATCH')
                                    <div class="flex h-10 items-center rounded-xl border border-line bg-surface">
                                        <button type="button" class="flex h-full w-9 items-center justify-center rounded-l-xl text-ink hover:bg-surface-2 disabled:opacity-40" @click="dec(); submitLater()" :disabled="qty <= min" aria-label="Kurangi">
                                            <x-heroicon-m-minus class="h-4 w-4" />
                                        </button>
                                        <label class="sr-only" for="qty-{{ $item->id }}">Jumlah</label>
                                        <input id="qty-{{ $item->id }}" type="number" name="qty" x-model.number="qty" min="1" @change="clamp(); submitLater()"
                                               class="h-full w-12 border-0 bg-transparent p-0 text-center text-sm font-semibold text-heading focus:ring-0">
                                        <button type="button" class="flex h-full w-9 items-center justify-center rounded-r-xl text-ink hover:bg-surface-2 disabled:opacity-40" @click="inc(); submitLater()" :disabled="qty >= max" aria-label="Tambah">
                                            <x-heroicon-m-plus class="h-4 w-4" />
                                        </button>
                                    </div>
                                </form>

                                <x-ui.price :value="$item->qty * $p->harga" class="text-right font-display font-bold text-heading sm:w-28" />

                                <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-icon !h-9 !w-9 text-ink-muted hover:!bg-danger-soft hover:!text-danger-ink" aria-label="Hapus {{ $p->nama_produk }} dari keranjang">
                                        <x-heroicon-o-trash />
                                    </button>
                                </form>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>

            <aside>
                <div class="card card-body lg:sticky lg:top-[calc(var(--cs-nav-h)+1.5rem)]">
                    <h2 class="text-lg">Ringkasan</h2>
                    <dl class="mt-4 space-y-2.5 text-sm">
                        <div class="flex justify-between"><dt class="text-ink-muted">Subtotal ({{ $items->sum('qty') }} item)</dt><dd class="font-semibold text-heading"><x-ui.price :value="$total" /></dd></div>
                        <div class="flex justify-between"><dt class="text-ink-muted">Ongkos kirim</dt><dd class="text-ink-muted">Dihitung saat checkout</dd></div>
                    </dl>
                    <div class="mt-4 flex items-end justify-between border-t border-line pt-4">
                        <span class="font-semibold text-heading">Total</span>
                        <x-ui.price :value="$total" class="font-display text-2xl font-extrabold text-heading" />
                    </div>
                    @if ($hasIssue)
                        <div class="alert alert-warning mt-4 !text-xs"><x-heroicon-o-exclamation-triangle class="text-warning" /> Perbaiki item yang ditandai sebelum checkout.</div>
                    @endif
                    <a href="{{ route('checkout.index') }}" @class(['btn btn-primary btn-lg mt-5 w-full', 'pointer-events-none opacity-60' => $hasIssue]) @if($hasIssue) aria-disabled="true" tabindex="-1" @endif>
                        Lanjut ke Checkout <x-heroicon-m-arrow-right />
                    </a>
                    <a href="{{ route('produk.index') }}" class="btn btn-ghost mt-2 w-full">Lanjut belanja</a>
                </div>
            </aside>
        </div>
    @endif
</div>
@endsection
