@extends('layouts.web')
@section('title', 'Kontak & Lokasi Toko')

@section('content')
<x-ui.page-header title="Kontak & Lokasi Toko" :subtitle="$stores->count().' lokasi toko '.\App\Support\Brand::NAME.' siap melayani Anda.'" :crumbs="['Kontak' => null]" />

<div id="kontak" class="container-page space-y-6 py-10">
    @forelse ($stores as $store)
        <div class="card grid overflow-hidden lg:grid-cols-5" data-reveal>
            <div class="h-64 bg-surface-2 lg:col-span-3 lg:h-auto lg:min-h-[18rem]">
                <iframe title="Peta {{ $store->nama_toko }}" class="h-full w-full border-0" src="{{ $store->mapsEmbedUrl() }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="flex flex-col justify-center p-6 sm:p-8 lg:col-span-2">
                <h2 class="text-xl">{{ $store->nama_toko }}</h2>
                <ul class="mt-4 space-y-3 text-sm text-ink">
                    <li class="flex gap-3"><x-heroicon-o-map-pin class="h-5 w-5 shrink-0 text-brand-blue dark:text-accent" /> <span>{{ $store->alamat }}, {{ $store->kota }}{{ $store->provinsi ? ', '.$store->provinsi : '' }}</span></li>
                    @if ($store->telepon)
                        <li class="flex gap-3"><x-heroicon-o-phone class="h-5 w-5 shrink-0 text-brand-blue dark:text-accent" /> <a href="tel:{{ preg_replace('/[^0-9+]/', '', $store->telepon) }}" class="hover:text-brand-blue dark:hover:text-accent">{{ $store->telepon }}</a></li>
                    @endif
                    @if ($store->jam_operasional)
                        <li class="flex gap-3"><x-heroicon-o-clock class="h-5 w-5 shrink-0 text-brand-blue dark:text-accent" /> <span>{{ $store->jam_operasional }}</span></li>
                    @endif
                </ul>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ $store->mapsDirectionUrl() }}" target="_blank" rel="noopener" class="btn btn-primary"><x-heroicon-o-map /> Petunjuk arah</a>
                    @if ($store->telepon)
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $store->telepon) }}" class="btn btn-secondary"><x-heroicon-o-phone /> Telepon</a>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <x-ui.empty-state title="Informasi lokasi belum tersedia" icon="heroicon-o-building-storefront">
            Data toko akan tampil setelah ditambahkan melalui panel admin.
        </x-ui.empty-state>
    @endforelse
</div>
@endsection
