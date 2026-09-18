@extends('layouts.web')
@section('title', 'Riwayat Pesanan')

@section('content')
<h4 class="mb-3">Riwayat Pesanan</h4>
<div class="table-responsive">
    <table class="table bg-white align-middle">
        <thead><tr><th>Invoice</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td>{{ $order->invoice }}</td>
                <td>{{ $order->tanggal->format('d/m/Y H:i') }}</td>
                <td>Rp {{ number_format($order->total,0,',','.') }}</td>
                <td><span class="badge bg-primary">{{ ucfirst($order->status) }}</span></td>
                <td><a href="{{ route('order.detail', $order->invoice) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center text-muted">Belum ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $orders?->links() }}
@endsection
