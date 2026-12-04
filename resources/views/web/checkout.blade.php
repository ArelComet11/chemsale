@extends('layouts.web')
@section('title', 'Checkout')
@section('no_error_summary', true)

@section('content')
@php
    $user = auth()->user();
    $subtotal = $items->sum(fn ($i) => $i->qty * $i->product->harga);
    $firstCourier = array_key_first($couriers);
    $rates = collect($couriers)->map(fn ($c) => (int) $c['rate']);
@endphp

<x-ui.page-header title="Checkout" subtitle="Lengkapi alamat pengiriman dan pilih kurir." :crumbs="['Keranjang' => route('cart.index'), 'Checkout' => null]" />

<div class="container-page py-8"
     x-data="{ kurir: @js(old('kurir', $firstCourier)), rates: @js($rates), subtotal: {{ (float) $subtotal }},
               get ongkir() { return Number(this.rates[this.kurir] ?? 0) },
               rupiah(v) { return 'Rp ' + Math.round(v).toLocaleString('id-ID') } }">
    @include('web.partials.checkout-steps', ['current' => 2])

    <form method="POST" action="{{ route('checkout.store') }}" class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-[minmax(0,1fr)_24rem]" data-loading-on-submit>
        @csrf

        <div class="space-y-6">
            {{-- Alamat --}}
            <section class="card card-body">
                <div class="flex items-center gap-3">
                    <span class="stat-icon bg-brand-ice text-brand-blue dark:bg-accent-soft dark:text-accent"><x-heroicon-o-map-pin /></span>
                    <div>
                        <h2 class="text-lg">Alamat pengiriman</h2>
                        <p class="text-sm text-ink-muted">Pesanan dikirim atas nama {{ $customer?->nama ?? $user->name }}{{ $customer?->telepon ? ' · '.$customer->telepon : '' }}</p>
                    </div>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="alamat" class="label">Alamat lengkap <span class="text-danger-ink">*</span></label>
                        <textarea id="alamat" name="alamat" rows="3" required class="textarea @error('alamat') input-error @enderror" placeholder="Nama jalan, nomor, RT/RW, kelurahan, kecamatan">{{ old('alamat', $user->address) }}</textarea>
                        <x-ui.field-error name="alamat" />
                    </div>
                    <div>
                        <label for="kota" class="label">Kota/Kabupaten <span class="text-danger-ink">*</span></label>
                        <input id="kota" type="text" name="kota" value="{{ old('kota') }}" required maxlength="100" class="input @error('kota') input-error @enderror" autocomplete="address-level2">
                        <x-ui.field-error name="kota" />
                    </div>
                    <div>
                        <label for="provinsi" class="label">Provinsi <span class="text-danger-ink">*</span></label>
                        <input id="provinsi" type="text" name="provinsi" value="{{ old('provinsi') }}" required maxlength="100" class="input @error('provinsi') input-error @enderror" autocomplete="address-level1">
                        <x-ui.field-error name="provinsi" />
                    </div>
                    <div>
                        <label for="kode_pos" class="label">Kode pos</label>
                        <input id="kode_pos" type="text" name="kode_pos" value="{{ old('kode_pos') }}" maxlength="10" inputmode="numeric" class="input @error('kode_pos') input-error @enderror" autocomplete="postal-code">
                        <x-ui.field-error name="kode_pos" />
                    </div>
                </div>
            </section>

            {{-- Kurir --}}
            <section class="card card-body">
                <div class="flex items-center gap-3">
                    <span class="stat-icon bg-brand-ice text-brand-blue dark:bg-accent-soft dark:text-accent"><x-heroicon-o-truck /></span>
                    <div>
                        <h2 class="text-lg">Pilihan pengiriman</h2>
                        <p class="text-sm text-ink-muted">Ongkos kirim dihitung otomatis sesuai kurir.</p>
                    </div>
                </div>
                <fieldset class="mt-6 grid gap-3 sm:grid-cols-3">
                    <legend class="sr-only">Kurir</legend>
                    @foreach ($couriers as $key => $courier)
                        <label class="relative flex cursor-pointer flex-col gap-1 rounded-xl border p-4 transition duration-200"
                               :class="kurir === @js($key) ? 'border-brand-blue bg-brand-ice ring-2 ring-brand-cyan/20 dark:border-accent dark:bg-accent-soft' : 'border-line bg-surface hover:border-brand-blue/40'">
                            <input type="radio" name="kurir" value="{{ $key }}" x-model="kurir" class="sr-only" required>
                            <span class="font-semibold text-heading">{{ $courier['label'] }}</span>
                            <span class="text-sm text-ink-muted">{{ $courier['rate'] > 0 ? 'Rp '.number_format($courier['rate'], 0, ',', '.') : 'Dikonfirmasi admin' }}</span>
                            <x-heroicon-s-check-circle class="absolute right-3 top-3 h-5 w-5 text-brand-blue dark:text-accent" x-show="kurir === {{ \Illuminate\Support\Js::from($key) }}" x-transition />
                        </label>
                    @endforeach
                </fieldset>
                <x-ui.field-error name="kurir" />
            </section>

            {{-- Catatan & pembayaran --}}
            <section class="card card-body">
                <label for="catatan" class="label">Catatan pesanan (opsional)</label>
                <textarea id="catatan" name="catatan" rows="2" class="textarea" placeholder="Contoh: kirim di jam kerja, mohon kemasan tambahan">{{ old('catatan') }}</textarea>

                <div class="mt-6 flex gap-3 rounded-xl border border-line bg-surface-2 p-4">
                    <x-heroicon-o-credit-card class="h-6 w-6 shrink-0 text-brand-blue dark:text-accent" />
                    <div class="text-sm">
                        <p class="font-semibold text-heading">Metode pembayaran</p>
                        <p class="mt-0.5 text-ink-muted">Setelah pesanan dibuat, Anda memilih metode pembayaran di jendela pembayaran aman Midtrans.</p>
                    </div>
                </div>
            </section>
        </div>

        {{-- Ringkasan --}}
        <aside>
            <div class="card card-body lg:sticky lg:top-[calc(var(--mc-nav-h)+1.5rem)]">
                <h2 class="text-lg">Ringkasan pesanan</h2>
                <ul class="mt-4 max-h-72 space-y-3 overflow-y-auto pr-1">
                    @foreach ($items as $item)
                        <li class="flex gap-3">
                            <img src="{{ $item->product->gambarUrl() }}" alt="" class="h-12 w-12 shrink-0 rounded-lg object-cover" loading="lazy">
                            <div class="min-w-0 flex-1 text-sm">
                                <p class="line-clamp-1 font-semibold text-heading">{{ $item->product->nama_produk }}</p>
                                <p class="text-ink-muted">{{ $item->qty }} × <x-ui.price :value="$item->product->harga" /></p>
                            </div>
                            <x-ui.price :value="$item->qty * $item->product->harga" class="text-sm font-semibold text-heading" />
                        </li>
                    @endforeach
                </ul>
                <dl class="mt-5 space-y-2.5 border-t border-line pt-4 text-sm">
                    <div class="flex justify-between"><dt class="text-ink-muted">Subtotal</dt><dd class="font-semibold text-heading"><x-ui.price :value="$subtotal" /></dd></div>
                    <div class="flex justify-between"><dt class="text-ink-muted">Ongkos kirim</dt><dd class="font-semibold text-heading" x-text="rupiah(ongkir)">Rp 0</dd></div>
                </dl>
                <div class="mt-4 flex items-end justify-between border-t border-line pt-4">
                    <span class="font-semibold text-heading">Total</span>
                    <span class="font-display text-2xl font-extrabold text-heading" x-text="rupiah(subtotal + ongkir)"><x-ui.price :value="$subtotal" /></span>
                </div>
                <button type="submit" class="btn btn-primary btn-lg mt-5 w-full">
                    <span class="btn-spinner"></span>
                    <x-heroicon-o-lock-closed class="btn-icon-default" /> Buat Pesanan
                </button>
                <p class="mt-3 text-center text-xs text-ink-muted">Stok akan dipesankan untuk Anda setelah pesanan dibuat.</p>
            </div>
        </aside>
    </form>
</div>
@endsection
