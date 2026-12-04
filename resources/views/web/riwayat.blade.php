@extends('layouts.web')
@section('title', 'Riwayat Pesanan')

@section('content')
<x-ui.page-header title="Pesanan Saya" subtitle="Pantau status pembayaran dan pengiriman pesanan Anda." :crumbs="['Dashboard Saya' => route('akun.dashboard'), 'Pesanan' => null]" />

@php
    $tabs = [null => 'Semua', 'pending' => 'Menunggu Bayar', 'paid' => 'Dibayar', 'packing' => 'Dikemas', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'];
@endphp

<div class="container-page grid grid-cols-1 gap-8 py-8 lg:grid-cols-[15rem_minmax(0,1fr)]">
    <aside>@include('web.partials.account-nav')</aside>

    <div>
        <div class="-mx-1 mb-5 flex gap-2 overflow-x-auto px-1 pb-1 scrollbar-none" role="tablist" aria-label="Filter status pesanan">
            @foreach ($tabs as $key => $label)
                @php $active = ($status ?? null) === ($key ?: null); @endphp
                <a href="{{ route('order.riwayat', $key ? ['status' => $key] : []) }}" role="tab" aria-selected="{{ $active ? 'true' : 'false' }}"
                   @class(['shrink-0 rounded-full px-4 py-2 text-sm font-semibold transition',
                           'bg-navy text-white shadow-sm dark:bg-brand-blue' => $active,
                           'border border-line bg-surface text-ink hover:border-brand-blue/40 hover:text-heading' => ! $active])>{{ $label }}</a>
            @endforeach
        </div>

        @if ($orders->isEmpty())
            <x-ui.empty-state title="{{ $status ? 'Tidak ada pesanan dengan status ini' : 'Belum ada pesanan' }}" icon="heroicon-o-receipt-percent">
                Pesanan yang Anda buat akan muncul di halaman ini.
                <x-slot:actions><a href="{{ route('produk.index') }}" class="btn btn-primary">Mulai belanja</a></x-slot:actions>
            </x-ui.empty-state>
        @else
            <div data-reveal>@include('web.partials.orders-table', ['orders' => $orders])</div>
            <div class="mt-8">{{ $orders->links() }}</div>
        @endif
    </div>
</div>
@endsection
