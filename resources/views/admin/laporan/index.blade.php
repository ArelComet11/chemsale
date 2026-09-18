@extends('layouts.admin')
@section('title', 'Laporan Penjualan')

@section('content')
<div class="card p-4 mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-2">
            <label class="form-label small">Tanggal</label>
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Bulan</label>
            <select name="bulan" class="form-select">
                <option value="">Semua</option>
                @foreach(range(1,12) as $m)
                <option value="{{ $m }}" @selected(request('bulan')==$m)>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Tahun</label>
            <select name="tahun" class="form-select">
                <option value="">Semua</option>
                @foreach(range(now()->year, now()->year - 4) as $y)
                <option value="{{ $y }}" @selected(request('tahun')==$y)>{{ $y }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Customer</label>
            <select name="customer_id" class="form-select">
                <option value="">Semua</option>
                @foreach($customers as $c)
                <option value="{{ $c->id }}" @selected(request('customer_id')==$c->id)>{{ $c->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Status</label>
            <select name="status" class="form-select">
                <option value="">Semua</option>
                @foreach(['pending','paid','packing','dikirim','selesai','dibatalkan'] as $s)
                <option value="{{ $s }}" @selected(request('status')==$s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button class="btn btn-primary btn-sm w-100">Filter</button>
        </div>
    </form>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="card p-3"><div class="text-muted small">Total Transaksi</div><div class="fs-4 fw-bold">{{ $summary['total_transaksi'] }}</div></div>
    </div>
    <div class="col-md-3">
        <div class="card p-3"><div class="text-muted small">Total Pendapatan</div><div class="fs-5 fw-bold">Rp {{ number_format($summary['total_pendapatan'],0,',','.') }}</div></div>
    </div>
    <div class="col-md-6 d-flex align-items-center justify-content-end gap-2">
        <a href="{{ route('admin.laporan.export.pdf', request()->query()) }}" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
        <a href="{{ route('admin.laporan.export.excel', request()->query()) }}" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel"></i> Export Excel</a>
    </div>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr><th>Invoice</th><th>Customer</th><th>Produk</th><th>Total</th><th>Metode Bayar</th><th>Status</th><th>Tanggal</th></tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>{{ $order->invoice }}</td>
                    <td>{{ $order->customer->nama }}</td>
                    <td>{{ $order->items->pluck('product.nama_produk')->implode(', ') }}</td>
                    <td>Rp {{ number_format($order->total,0,',','.') }}</td>
                    <td>{{ $order->latestPayment->payment_type ?? '-' }}</td>
                    <td><span class="badge bg-primary">{{ ucfirst($order->status) }}</span></td>
                    <td>{{ $order->tanggal->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data sesuai filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $orders->links() }}</div>
</div>
@endsection
