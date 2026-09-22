@extends('layouts.web')
@section('title', 'Detail Pesanan')

@section('content')
<h4 class="mb-3">Pesanan {{ $order->invoice }}</h4>
<div class="card p-4">
    <p>Status: <span class="badge bg-primary" id="status-badge">{{ ucfirst($order->status) }}</span></p>
    <table class="table">
        <thead><tr><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product->nama_produk }}</td>
                <td>{{ $item->qty }}</td>
                <td>Rp {{ number_format($item->harga,0,',','.') }}</td>
                <td>Rp {{ number_format($item->subtotal,0,',','.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <p>Ongkir: Rp {{ number_format($order->ongkir,0,',','.') }}</p>
    <h5>Total: Rp {{ number_format($order->total,0,',','.') }}</h5>

    @if($order->status === 'pending')
    <div id="payment-area">
        <button id="pay-button" class="btn btn-success mt-3">
            <i class="bi bi-credit-card me-1"></i> Bayar Sekarang
        </button>
        <button id="check-status-button" class="btn btn-outline-secondary mt-3 ms-2">
            <i class="bi bi-arrow-clockwise me-1"></i> Sudah Bayar? Cek Status
        </button>
        <div id="payment-message" class="mt-3"></div>
    </div>
    @endif
</div>

@if($order->status === 'pending')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
const orderId = {{ $order->id }};
const payButton = document.getElementById('pay-button');
const checkButton = document.getElementById('check-status-button');
const messageBox = document.getElementById('payment-message');

function showMessage(text, type) {
    messageBox.innerHTML = `<div class="alert alert-${type}">${text}</div>`;
}

async function syncStatus(silent = false) {
    if (!silent) showMessage('Mengecek status pembayaran ke Midtrans...', 'info');
    try {
        const res = await fetch('/api/payment/sync', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ order_id: orderId })
        });
        const data = await res.json();

        if (data.status && data.status !== 'pending') {
            showMessage('Pembayaran berhasil dikonfirmasi! Halaman akan dimuat ulang...', 'success');
            setTimeout(() => window.location.reload(), 1500);
        } else if (!silent) {
            showMessage('Status pembayaran masih "' + (data.payment_status || 'pending') + '". Kalau kamu yakin sudah bayar, tunggu beberapa detik lalu klik tombol ini lagi.', 'warning');
        }
    } catch (e) {
        if (!silent) showMessage('Gagal mengecek status: ' + e.message, 'danger');
    }
}

checkButton.addEventListener('click', () => syncStatus(false));

payButton.addEventListener('click', async () => {
    payButton.disabled = true;
    payButton.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memuat...';

    try {
        const res = await fetch('/api/payment', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ order_id: orderId })
        });
        const data = await res.json();

        if (!data.snap_token) {
            showMessage('Gagal membuat Snap Token: ' + (data.message || 'periksa log Laravel (storage/logs/laravel.log)'), 'danger');
            payButton.disabled = false;
            payButton.innerHTML = '<i class="bi bi-credit-card me-1"></i> Bayar Sekarang';
            return;
        }

        payButton.disabled = false;
        payButton.innerHTML = '<i class="bi bi-credit-card me-1"></i> Bayar Sekarang';

        window.snap.pay(data.snap_token, {
            onSuccess: function (result) { syncStatus(true); },
            onPending: function (result) { syncStatus(true); },
            onError: function (result) {
                showMessage('Pembayaran gagal. Silakan coba lagi.', 'danger');
            },
            onClose: function () {
                // Customer menutup popup — tetap coba sync diam-diam, siapa
                // tahu pembayaran (misal transfer bank) sudah tercatat.
                syncStatus(true);
            }
        });
    } catch (e) {
        showMessage('Gagal menghubungi server: ' + e.message, 'danger');
        payButton.disabled = false;
        payButton.innerHTML = '<i class="bi bi-credit-card me-1"></i> Bayar Sekarang';
    }
});
</script>
@endif
@endsection
