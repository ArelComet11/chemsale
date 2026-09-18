@extends('layouts.admin')
@section('title', 'Detail Transaksi')

@section('content')
<div class="row g-3">
    <div class="col-md-8">
        <div class="card p-4 mb-3">
            <h5 class="mb-3">{{ $order->invoice }}</h5>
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
            <div class="text-end">
                <div>Subtotal: Rp {{ number_format($order->subtotal,0,',','.') }}</div>
                <div>Ongkir: Rp {{ number_format($order->ongkir,0,',','.') }}</div>
                <h5>Total: Rp {{ number_format($order->total,0,',','.') }}</h5>
            </div>
        </div>

        <div class="card p-4">
            <h6 class="mb-3">Riwayat Pembayaran</h6>
            @forelse($order->payments as $payment)
            <div class="d-flex justify-content-between border-bottom py-2">
                <div>
                    <div class="fw-semibold">{{ $payment->payment_type ?? '-' }} — {{ ucfirst($payment->status) }}</div>
                    <small class="text-muted">{{ $payment->transaction_id }} · {{ $payment->created_at->format('d/m/Y H:i') }}</small>
                </div>
                <div class="text-end">
                    <div>Rp {{ number_format($payment->gross_amount,0,',','.') }}</div>
                    @if($payment->pdf_url)<a href="{{ $payment->pdf_url }}" target="_blank">Bukti Pembayaran</a>@endif
                </div>
            </div>
            @empty
            <p class="text-muted">Belum ada pembayaran.</p>
            @endforelse
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4 mb-3">
            <h6>Data Customer</h6>
            <p class="mb-1"><strong>{{ $order->customer->nama }}</strong></p>
            <p class="mb-1 text-muted">{{ $order->customer->email }}</p>
            <p class="mb-1 text-muted">{{ $order->customer->telepon }}</p>
        </div>

        @if($order->shipping)
        <div class="card p-4 mb-3">
            <h6>Pengiriman</h6>
            <p class="mb-1">{{ $order->shipping->alamat }}</p>
            <p class="mb-1">{{ $order->shipping->kota }}, {{ $order->shipping->provinsi }} {{ $order->shipping->kode_pos }}</p>
            <p class="mb-1">Kurir: {{ $order->shipping->kurir ?: '-' }}</p>
            <p class="mb-0">No. Resi: {{ $order->shipping->resi ?: '-' }}</p>
        </div>
        @endif

        <div class="card p-4">
            <h6>Ubah Status</h6>
            <form method="POST" action="{{ route('admin.transaksi.status', $order->invoice) }}">
                @csrf @method('PATCH')
                <select name="status" class="form-select mb-2">
                    @foreach(['pending','paid','packing','dikirim','selesai','dibatalkan'] as $s)
                    <option value="{{ $s }}" @selected($order->status==$s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-primary btn-sm w-100">Simpan Status</button>
            </form>
            <a href="{{ route('admin.transaksi.invoice', $order->invoice) }}" class="btn btn-outline-secondary btn-sm w-100 mt-2">
                <i class="bi bi-printer"></i> Cetak Invoice
            </a>
        </div>
    </div>
</div>
@endsection
