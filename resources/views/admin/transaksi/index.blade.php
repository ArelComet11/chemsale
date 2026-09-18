@extends('layouts.admin')
@section('title', 'Transaksi')

@section('content')
<div class="card p-4">
    <form method="GET" class="d-flex gap-2 mb-3 flex-wrap">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari invoice / nama customer..." style="max-width:280px;">
        <select name="status" class="form-select" style="max-width:180px;" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            @foreach(['pending','paid','packing','dikirim','selesai','dibatalkan'] as $s)
            <option value="{{ $s }}" @selected(request('status')==$s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr><th>Invoice</th><th>Customer</th><th>Tanggal</th><th>Total</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td class="fw-semibold">{{ $order->invoice }}</td>
                    <td>{{ $order->customer->nama }}</td>
                    <td>{{ $order->tanggal->format('d/m/Y H:i') }}</td>
                    <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    <td>
                        @php
                        $badge = match($order->status) {
                            'pending' => 'secondary', 'paid' => 'info', 'packing' => 'warning',
                            'dikirim' => 'primary', 'selesai' => 'success', 'dibatalkan' => 'danger', default => 'secondary'
                        };
                        @endphp
                        <span class="badge bg-{{ $badge }}">{{ ucfirst($order->status) }}</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.transaksi.show', $order->invoice) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.transaksi.invoice', $order->invoice) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $orders->links() }}</div>
</div>
@endsection
