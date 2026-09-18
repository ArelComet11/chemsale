@extends('layouts.web')
@section('title', 'Detail Pesanan')

@section('content')
<h4 class="mb-3">Pesanan {{ $order->invoice }}</h4>
<div class="card p-4">
    <p>Status: <span class="badge bg-primary">{{ ucfirst($order->status) }}</span></p>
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
    <button id="pay-button" class="btn btn-success mt-3">
        <i class="bi bi-credit-card me-1"></i> Bayar Sekarang
    </button>
    @endif
</div>

@if($order->status === 'pending')
{{-- Client Key Midtrans --}}
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
const payButton = document.getElementById('pay-button');

async function syncStatus() {
    try {
        await fetch('/api/payment/sync', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json', 
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}' 
            },
            credentials: 'same-origin', // Menjaga session login web tetap dikirim ke API
            body: JSON.stringify({ order_id: {{ $order->id }} })
        });
    } catch (e) {
        console.error('Gagal sync status:', e);
    } finally {
        window.location.reload();
    }
}

if (payButton) {
    payButton.addEventListener('click', async () => {
        payButton.disabled = true;
        payButton.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memuat...';

        try {
            const res = await fetch('/api/payment', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json', 
                    'Accept': 'application/json', // Menghindari response 302 Redirect
                    'X-CSRF-TOKEN': '{{ csrf_token() }}' 
                },
                credentials: 'same-origin', // Menjaga session login web tetap dikirim ke API
                body: JSON.stringify({ order_id: {{ $order->id }} })
            });

            const data = await res.json();

            // Jika response API tidak OK (contoh: 401, 403, 422)
            if (!res.ok) {
                alert(data.message || 'Gagal memproses pembayaran. Silakan coba lagi.');
                payButton.disabled = false;
                payButton.innerHTML = '<i class="bi bi-credit-card me-1"></i> Bayar Sekarang';
                return;
            }

            // Jalankan Midtrans Snap Popup
            window.snap.pay(data.snap_token, {
                onSuccess: function (result) { syncStatus(); },
                onPending: function (result) { syncStatus(); },
                onError: function (result) {
                    alert('Pembayaran gagal, silakan coba lagi.');
                    payButton.disabled = false;
                    payButton.innerHTML = '<i class="bi bi-credit-card me-1"></i> Bayar Sekarang';
                },
                onClose: function () {
                    syncStatus();
                }
            });

        } catch (error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan koneksi ke server.');
            payButton.disabled = false;
            payButton.innerHTML = '<i class="bi bi-credit-card me-1"></i> Bayar Sekarang';
        }
    });
}
</script>
@endif
@endsection