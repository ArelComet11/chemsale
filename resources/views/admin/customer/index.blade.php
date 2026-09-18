@extends('layouts.admin')
@section('title', 'Customer')

@section('content')
<div class="card p-4">
    <form method="GET" class="d-flex gap-2 mb-3">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama customer...">
        <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama</th><th>Email</th><th>Telepon</th>
                    <th>Jumlah Pembelian</th><th>Total Belanja</th><th>Bergabung</th><th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                <tr>
                    <td class="fw-semibold">{{ $customer->nama }}</td>
                    <td>{{ $customer->email ?: '-' }}</td>
                    <td>{{ $customer->telepon ?: '-' }}</td>
                    <td><span class="badge bg-secondary">{{ $customer->orders_count }}</span></td>
                    <td>Rp {{ number_format($customer->total_belanja, 0, ',', '.') }}</td>
                    <td>{{ $customer->created_at->format('d/m/Y') }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.customer.show', $customer) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada customer.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $customers->links() }}</div>
</div>
@endsection
