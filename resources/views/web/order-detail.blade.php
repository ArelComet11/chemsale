@extends('layouts.web')
@section('title', 'Pesanan '.$order->invoice)

@section('content')
@php
    $flow = [
        'pending' => ['Pesanan dibuat', 'heroicon-o-document-text'],
        'paid' => ['Dibayar', 'heroicon-o-credit-card'],
        'packing' => ['Dikemas', 'heroicon-o-archive-box'],
        'dikirim' => ['Dikirim', 'heroicon-o-truck'],
        'selesai' => ['Selesai', 'heroicon-o-check-badge'],
    ];
    $keys = array_keys($flow);
    $cancelled = $order->status === 'dibatalkan';
    $currentIndex = $cancelled ? -1 : array_search($order->status, $keys, true);
    $payment = $order->latestPayment;
    $snapUrl = config('services.midtrans.is_production')
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js';
@endphp

<x-ui.page-header :title="'Pesanan '.$order->invoice" :subtitle="'Dibuat '.$order->tanggal?->translatedFormat('d F Y, H:i')"
                  :crumbs="['Pesanan Saya' => route('order.riwayat'), $order->invoice => null]">
    <x-slot:actions>
        <x-ui.status-badge :status="$order->status" id="status-badge" class="!px-3 !py-1 !text-sm" />
    </x-slot:actions>
</x-ui.page-header>

<div class="container-page py-8">
    @if ($order->status === 'pending')
        @include('web.partials.checkout-steps', ['current' => 3])
    @endif

    <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-[minmax(0,1fr)_22rem]">
        <div class="space-y-6">
            {{-- Timeline status --}}
            <section class="card card-body" data-reveal>
                <h2 class="text-lg">Status pesanan</h2>
                @if ($cancelled)
                    <div class="alert alert-danger mt-4">
                        <x-heroicon-o-x-circle class="text-danger-ink" />
                        <div>
                            <p class="font-semibold">Pesanan dibatalkan</p>
                            <p class="text-ink-muted">Pembayaran tidak diselesaikan atau pesanan dibatalkan oleh admin. Stok telah dikembalikan.</p>
                        </div>
                    </div>
                @else
                    <ol class="mt-6 grid gap-4 sm:grid-cols-5">
                        @foreach ($flow as $key => [$label, $icon])
                            @php $i = $loop->index; $done = $i <= $currentIndex; $now = $i === $currentIndex; @endphp
                            <li class="relative flex items-center gap-3 sm:flex-col sm:text-center">
                                @if (! $loop->last)
                                    <span aria-hidden="true" @class(['absolute hidden h-0.5 sm:left-[calc(50%+1.5rem)] sm:right-[calc(-50%+1.5rem)] sm:top-5 sm:block',
                                        'bg-success' => $i < $currentIndex, 'bg-line' => $i >= $currentIndex])></span>
                                @endif
                                <span @class(['relative flex h-10 w-10 shrink-0 items-center justify-center rounded-full transition',
                                    'bg-brand-gradient-soft text-white shadow-glow' => $now,
                                    'bg-success text-white' => $done && ! $now,
                                    'border border-line bg-surface-2 text-ink-muted' => ! $done])>
                                    <x-dynamic-component :component="$icon" class="h-5 w-5" />
                                    @if ($now)<span class="absolute inset-0 animate-ping rounded-full bg-brand-cyan/30 motion-reduce:hidden"></span>@endif
                                </span>
                                <span @class(['text-sm font-semibold', 'text-heading' => $done, 'text-ink-muted' => ! $done])>{{ $label }}</span>
                            </li>
                        @endforeach
                    </ol>
                @endif

                @if ($order->shipping && ($order->shipping->resi || $order->shipping->dikirim_at))
                    <dl class="mt-6 grid gap-4 rounded-xl bg-surface-2 p-4 text-sm sm:grid-cols-3">
                        <div><dt class="text-ink-muted">Kurir</dt><dd class="font-semibold text-heading">{{ $order->shipping->kurir ?: '—' }}</dd></div>
                        <div><dt class="text-ink-muted">No. resi</dt><dd class="font-mono font-semibold text-heading">{{ $order->shipping->resi ?: '—' }}</dd></div>
                        <div><dt class="text-ink-muted">Dikirim</dt><dd class="font-semibold text-heading">{{ $order->shipping->dikirim_at?->translatedFormat('d M Y, H:i') ?? '—' }}</dd></div>
                    </dl>
                @endif
            </section>

            {{-- Item --}}
            <section class="card overflow-hidden" data-reveal>
                <h2 class="card-body !pb-0 text-lg">Produk dipesan</h2>
                <ul class="divide-y divide-line">
                    @foreach ($order->items as $item)
                        <li class="flex items-center gap-4 p-5">
                            <img src="{{ $item->product?->gambarUrl() ?? asset('images/product-placeholder.png') }}" alt="" class="h-14 w-14 shrink-0 rounded-xl object-cover" loading="lazy">
                            <div class="min-w-0 flex-1">
                                <p class="line-clamp-1 font-semibold text-heading">{{ $item->product?->nama_produk ?? 'Produk tidak tersedia' }}</p>
                                <p class="text-sm text-ink-muted">{{ $item->qty }} × <x-ui.price :value="$item->harga" /></p>
                            </div>
                            <x-ui.price :value="$item->subtotal" class="font-semibold text-heading" />
                        </li>
                    @endforeach
                </ul>
            </section>

            @if ($order->shipping)
                <section class="card card-body" data-reveal>
                    <h2 class="text-lg">Alamat pengiriman</h2>
                    <p class="mt-3 text-sm leading-relaxed text-ink">
                        {{ $order->shipping->alamat }}<br>
                        {{ $order->shipping->kota }}, {{ $order->shipping->provinsi }} {{ $order->shipping->kode_pos }}
                    </p>
                    @if ($order->catatan)
                        <p class="mt-3 rounded-xl bg-surface-2 p-3 text-sm text-ink"><span class="font-semibold text-heading">Catatan:</span> {{ $order->catatan }}</p>
                    @endif
                </section>
            @endif
        </div>

        {{-- Ringkasan & pembayaran --}}
        <aside class="space-y-6">
            <div class="card card-body lg:sticky lg:top-[calc(var(--cs-nav-h)+1.5rem)]">
                <h2 class="text-lg">Ringkasan pembayaran</h2>
                <dl class="mt-4 space-y-2.5 text-sm">
                    <div class="flex justify-between"><dt class="text-ink-muted">Subtotal</dt><dd class="font-semibold text-heading"><x-ui.price :value="$order->subtotal" /></dd></div>
                    <div class="flex justify-between"><dt class="text-ink-muted">Ongkos kirim{{ $order->shipping?->kurir ? ' ('.$order->shipping->kurir.')' : '' }}</dt><dd class="font-semibold text-heading"><x-ui.price :value="$order->ongkir" /></dd></div>
                </dl>
                <div class="mt-4 flex items-end justify-between border-t border-line pt-4">
                    <span class="font-semibold text-heading">Total</span>
                    <x-ui.price :value="$order->total" class="font-display text-2xl font-extrabold text-heading" />
                </div>

                @if ($payment)
                    <div class="mt-4 flex items-center justify-between rounded-xl bg-surface-2 px-3 py-2.5 text-sm">
                        <span class="text-ink-muted">Pembayaran{{ $payment->payment_type ? ' · '.\Illuminate\Support\Str::headline($payment->payment_type) : '' }}</span>
                        <x-ui.status-badge :status="$payment->status" type="payment" />
                    </div>
                @endif

                @if ($order->status === 'pending')
                    <div id="payment-area" class="mt-5 space-y-2">
                        <button id="pay-button" type="button" class="btn btn-primary btn-lg w-full">
                            <span class="btn-spinner"></span>
                            <x-heroicon-o-credit-card class="btn-icon-default" /> Bayar Sekarang
                        </button>
                        <button id="check-status-button" type="button" class="btn btn-secondary w-full">
                            <span class="btn-spinner"></span>
                            <x-heroicon-o-arrow-path class="btn-icon-default" /> Sudah bayar? Cek status
                        </button>
                        <div id="payment-message" class="pt-1" aria-live="polite"></div>
                    </div>
                @endif
            </div>

            <a href="{{ route('order.riwayat') }}" class="btn btn-ghost w-full"><x-heroicon-m-arrow-left /> Kembali ke daftar pesanan</a>
        </aside>
    </div>
</div>
@endsection

@if ($order->status === 'pending')
@push('scripts')
<script src="{{ $snapUrl }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
(function () {
    const orderId = {{ $order->id }};
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const payButton = document.getElementById('pay-button');
    const checkButton = document.getElementById('check-status-button');
    const messageBox = document.getElementById('payment-message');

    const icons = {
        success: 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
        danger: 'M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z',
        warning: 'M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z',
        info: 'm11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z',
    };

    function showMessage(text, type) {
        messageBox.innerHTML = '';
        const box = document.createElement('div');
        box.className = 'alert alert-' + type + ' animate-fade-up';
        box.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="' + icons[type] + '"/></svg>';
        const p = document.createElement('p');
        p.textContent = text;
        box.appendChild(p);
        messageBox.appendChild(box);
    }

    function setLoading(btn, loading) {
        btn.disabled = loading;
        loading ? btn.setAttribute('data-loading', '') : btn.removeAttribute('data-loading');
    }

    async function syncStatus(silent = false) {
        if (!silent) { showMessage('Mengecek status pembayaran ke Midtrans…', 'info'); setLoading(checkButton, true); }
        try {
            const res = await fetch('/api/payment/sync', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ order_id: orderId })
            });
            const data = await res.json();

            if (data.status && data.status !== 'pending') {
                showMessage('Pembayaran dikonfirmasi! Halaman akan dimuat ulang…', 'success');
                setTimeout(() => window.location.reload(), 1500);
            } else if (!silent) {
                showMessage('Status pembayaran masih "' + (data.payment_status || 'pending') + '". Jika Anda sudah membayar, tunggu beberapa detik lalu cek lagi.', 'warning');
            }
        } catch (e) {
            if (!silent) showMessage('Gagal mengecek status: ' + e.message, 'danger');
        } finally {
            if (!silent) setLoading(checkButton, false);
        }
    }

    checkButton.addEventListener('click', () => syncStatus(false));

    payButton.addEventListener('click', async () => {
        setLoading(payButton, true);
        try {
            const res = await fetch('/api/payment', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ order_id: orderId })
            });
            const data = await res.json();

            if (!data.snap_token) {
                showMessage('Gagal memulai pembayaran: ' + (data.message || 'periksa log Laravel (storage/logs/laravel.log)'), 'danger');
                return;
            }

            window.snap.pay(data.snap_token, {
                onSuccess: () => syncStatus(true),
                onPending: () => syncStatus(true),
                onError: () => showMessage('Pembayaran gagal. Silakan coba lagi.', 'danger'),
                // Pelanggan menutup popup — tetap sync diam-diam, siapa tahu pembayaran sudah tercatat.
                onClose: () => syncStatus(true),
            });
        } catch (e) {
            showMessage('Gagal menghubungi server: ' + e.message, 'danger');
        } finally {
            setLoading(payButton, false);
        }
    });
})();
</script>
@endpush
@endif
