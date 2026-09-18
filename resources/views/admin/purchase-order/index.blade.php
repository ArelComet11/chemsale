@extends('layouts.admin')
@section('title', 'Purchase Order')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <form method="GET" class="d-flex gap-2">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                @foreach(['draft','dipesan','diterima','dibatalkan'] as $s)
                <option value="{{ $s }}" @selected(request('status')==$s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('admin.purchase-order.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Buat PO</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr><th>Nomor PO</th><th>Supplier</th><th>Tanggal</th><th>Total</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($purchaseOrders as $po)
                <tr>
                    <td class="fw-semibold">{{ $po->nomor_po }}</td>
                    <td>{{ $po->supplier->nama_supplier }}</td>
                    <td>{{ $po->tanggal->format('d/m/Y') }}</td>
                    <td>Rp {{ number_format($po->total, 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('admin.purchase-order.status', $po) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <select name="status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()" {{ $po->status === 'diterima' ? 'disabled' : '' }}>
                                @foreach(['draft','dipesan','diterima','dibatalkan'] as $s)
                                <option value="{{ $s }}" @selected($po->status==$s)>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.purchase-order.cetak', $po) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer"></i></a>
                        @if($po->status !== 'diterima')
                        <a href="{{ route('admin.purchase-order.edit', $po) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete('del-{{ $po->id }}')"><i class="bi bi-trash"></i></button>
                        <form id="del-{{ $po->id }}" action="{{ route('admin.purchase-order.destroy', $po) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada purchase order.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $purchaseOrders->links() }}</div>
</div>
@endsection
