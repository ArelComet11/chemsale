@extends('layouts.admin')
@section('title', 'Detail Customer')

@section('content')
<div class="card p-4 mb-4">
    <div class="row">
        <div class="col-md-3"><strong>Nama</strong><div>{{ $customer->nama }}</div></div>
        <div class="col-md-3"><strong>Email</strong><div>{{ $customer->email ?: '-' }}</div></div>
        <div class="col-md-3"><strong>Telepon</strong><div>{{ $customer->telepon ?: '-' }}</div></div>
        <div class="col-md-3"><strong>Total Belanja</strong><div>Rp {{ number_format($customer->total_belanja, 0, ',', '.') }}</div></div>
        <div class="col-12 mt-2"><strong>Alamat</strong><div>{{ $customer->alamat ?: '-' }}</div></div>
    </div>
</div>

<h6 class="mb-3">Riwayat Transaksi</h6>
@forelse($customer->orders as $order)
<div class="card p-3 mb-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
            <span class="fw-bold">{{ $order->invoice }}</span>
            <span class="text-muted small ms-2">{{ $order->tanggal->format('d/m/Y H:i') }}</span>
        </div>
        <span class="badge bg-primary">{{ ucfirst($order->status) }}</span>
    </div>

    <table class="table table-sm mb-2">
        <thead><tr><th>Produk</th><th>Qty</th><th>Subtotal</th></tr></thead>
        <tbody>
            @foreach($order->items as $item)
            <tr><td>{{ $item->product->nama_produk }}</td><td>{{ $item->qty }}</td><td>Rp {{ number_format($item->subtotal,0,',','.') }}</td></tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex justify-content-between">
        <div>
            <strong>Status Pembayaran:</strong>
            @forelse($order->payments as $payment)
                <span class="badge bg-{{ $payment->isSuccessful() ? 'success' : 'warning' }}">
                    {{ $payment->payment_type ?? '-' }} — {{ ucfirst($payment->status) }}
                </span>
                @if($payment->pdf_url)
                    <a href="{{ $payment->pdf_url }}" target="_blank" class="ms-1"><i class="bi bi-file-earmark-arrow-down"></i> Bukti</a>
                @endif
            @empty
                <span class="text-muted">Belum ada pembayaran</span>
            @endforelse
        </div>
        <div class="fw-bold">Total: Rp {{ number_format($order->total, 0, ',', '.') }}</div>
    </div>
</div>
@empty
<p class="text-muted">Belum ada transaksi.</p>
@endforelse
@endsection
