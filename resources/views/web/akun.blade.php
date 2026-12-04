@extends('layouts.web')
@section('title', 'Dashboard Saya')

@section('content')
<x-ui.page-header :title="'Halo, '.\Illuminate\Support\Str::words($user->name, 2, '')" subtitle="Ringkasan aktivitas belanja dan akun Anda." :crumbs="['Dashboard Saya' => null]">
    <x-slot:actions>
        <a href="{{ route('produk.index') }}" class="btn btn-primary"><x-heroicon-o-shopping-bag /> Belanja lagi</a>
    </x-slot:actions>
</x-ui.page-header>

<div class="container-page grid grid-cols-1 gap-8 py-8 lg:grid-cols-[15rem_minmax(0,1fr)]">
    <aside>@include('web.partials.account-nav')</aside>

    <div class="space-y-8">
        {{-- Statistik --}}
        <div class="grid grid-cols-2 gap-4 xl:grid-cols-4" data-reveal-stagger="70">
            @foreach ([
                ['label' => 'Total pesanan', 'value' => $summary['total'], 'icon' => 'heroicon-o-receipt-percent', 'tone' => 'bg-brand-ice text-brand-blue dark:bg-accent-soft dark:text-accent', 'href' => route('order.riwayat')],
                ['label' => 'Menunggu pembayaran', 'value' => $summary['menunggu'], 'icon' => 'heroicon-o-clock', 'tone' => 'bg-warning-soft text-warning-ink', 'href' => route('order.riwayat', ['status' => 'pending'])],
                ['label' => 'Sedang diproses', 'value' => $summary['diproses'], 'icon' => 'heroicon-o-truck', 'tone' => 'bg-brand-ice text-brand-blue dark:bg-accent-soft dark:text-accent', 'href' => route('order.riwayat')],
                ['label' => 'Selesai', 'value' => $summary['selesai'], 'icon' => 'heroicon-o-check-badge', 'tone' => 'bg-success-soft text-success-ink', 'href' => route('order.riwayat', ['status' => 'selesai'])],
            ] as $s)
                <a href="{{ $s['href'] }}" class="stat-card card-hover !p-5">
                    <span class="stat-icon {{ $s['tone'] }}"><x-dynamic-component :component="$s['icon']" /></span>
                    <div>
                        <p class="text-xs font-medium text-ink-muted">{{ $s['label'] }}</p>
                        <p class="mt-1 font-display text-2xl font-extrabold text-heading" data-count-to="{{ $s['value'] }}">{{ $s['value'] }}</p>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="grid gap-6 xl:grid-cols-3">
            {{-- Total transaksi --}}
            <div class="relative overflow-hidden rounded-2xl bg-brand-gradient p-6 text-white shadow-lift xl:col-span-1" data-reveal>
                <div class="pointer-events-none absolute inset-0 bg-hex opacity-60" aria-hidden="true"></div>
                <div class="relative">
                    <p class="text-sm text-white/70">Total transaksi dibayar</p>
                    <p class="mt-2 font-display text-3xl font-extrabold" data-count-to="{{ (int) round($totalBelanja) }}" data-count-prefix="Rp ">Rp {{ number_format($totalBelanja, 0, ',', '.') }}</p>
                    <p class="mt-4 text-xs text-white/60">Dihitung dari pesanan berstatus dibayar, dikemas, dikirim, dan selesai.</p>
                </div>
            </div>

            {{-- Profil & alamat --}}
            <div class="card card-body xl:col-span-2" data-reveal>
                <div class="flex items-start justify-between gap-4">
                    <h2 class="text-lg">Profil &amp; alamat pengiriman</h2>
                    <a href="{{ route('profile.edit') }}" class="btn btn-secondary btn-sm"><x-heroicon-o-pencil-square /> Ubah</a>
                </div>
                <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                    <div><dt class="text-ink-muted">Nama</dt><dd class="mt-0.5 font-semibold text-heading">{{ $user->name }}</dd></div>
                    <div><dt class="text-ink-muted">Email</dt><dd class="mt-0.5 break-all font-semibold text-heading">{{ $user->email }}</dd></div>
                    <div><dt class="text-ink-muted">Telepon</dt><dd class="mt-0.5 font-semibold text-heading">{{ $user->phone ?: '—' }}</dd></div>
                    <div><dt class="text-ink-muted">Alamat utama</dt><dd class="mt-0.5 font-semibold text-heading">{{ $user->address ?: 'Belum diisi' }}</dd></div>
                </dl>
            </div>
        </div>

        {{-- Pesanan terbaru --}}
        <section data-reveal>
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg">Riwayat transaksi terbaru</h2>
                <a href="{{ route('order.riwayat') }}" class="text-sm font-semibold text-brand-blue hover:underline dark:text-accent">Lihat semua</a>
            </div>
            @if ($recentOrders->isEmpty())
                <x-ui.empty-state title="Belum ada pesanan" icon="heroicon-o-receipt-percent">
                    Pesanan Anda akan tampil di sini setelah checkout.
                    <x-slot:actions><a href="{{ route('produk.index') }}" class="btn btn-primary">Mulai belanja</a></x-slot:actions>
                </x-ui.empty-state>
            @else
                @include('web.partials.orders-table', ['orders' => $recentOrders])
            @endif
        </section>
    </div>
</div>
@endsection
