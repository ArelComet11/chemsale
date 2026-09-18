@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    @php
        $statCards = [
            ['label' => 'Total Produk', 'value' => $cards['total_produk'], 'icon' => 'box-seam', 'color' => 'primary'],
            ['label' => 'Total Customer', 'value' => $cards['total_customer'], 'icon' => 'people', 'color' => 'success'],
            ['label' => 'Total Supplier', 'value' => $cards['total_supplier'], 'icon' => 'truck', 'color' => 'info'],
            ['label' => 'Penjualan Bulan Ini', 'value' => $cards['total_penjualan_bulan_ini'], 'icon' => 'cart-check', 'color' => 'warning'],
            ['label' => 'Total Pendapatan', 'value' => 'Rp '.number_format($cards['total_pendapatan'], 0, ',', '.'), 'icon' => 'cash-stack', 'color' => 'success'],
            ['label' => 'Order Pending', 'value' => $cards['total_order_pending'], 'icon' => 'hourglass-split', 'color' => 'danger'],
        ];
    @endphp
    @foreach($statCards as $c)
    <div class="col-md-4 col-xl-2">
        <div class="card card-stat p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="fs-2 text-{{ $c['color'] }}"><i class="bi bi-{{ $c['icon'] }}"></i></div>
                <div>
                    <div class="text-muted small">{{ $c['label'] }}</div>
                    <div class="fs-5 fw-bold">{{ $c['value'] }}</div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card p-3">
            <h6 class="mb-3">Grafik Penjualan Bulanan</h6>
            <canvas id="chartPenjualan" height="110"></canvas>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card p-3">
            <h6 class="mb-3">Kategori Terlaris</h6>
            <canvas id="chartKategori" height="130"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-3">
            <h6 class="mb-3">Produk Terlaris</h6>
            <canvas id="chartProduk" height="130"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-3">
            <h6 class="mb-3">Customer Terbanyak Membeli</h6>
            <table class="table table-sm">
                <thead><tr><th>Nama</th><th>Jumlah Order</th><th>Total Belanja</th></tr></thead>
                <tbody>
                    @forelse($customerTerbanyak as $c)
                    <tr>
                        <td>{{ $c->nama }}</td>
                        <td>{{ $c->jumlah_order }}</td>
                        <td>Rp {{ number_format($c->total_belanja, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const penjualanData = @json($penjualanBulanan);
    new Chart(document.getElementById('chartPenjualan'), {
        type: 'line',
        data: {
            labels: penjualanData.map(d => d.bulan),
            datasets: [{ label: 'Total Penjualan', data: penjualanData.map(d => d.total), borderColor: '#1e40af', backgroundColor: 'rgba(30,64,175,.15)', fill: true, tension: .3 }]
        },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });

    const kategoriData = @json($kategoriTerlaris);
    new Chart(document.getElementById('chartKategori'), {
        type: 'doughnut',
        data: {
            labels: kategoriData.map(d => d.nama_kategori),
            datasets: [{ data: kategoriData.map(d => d.total_qty), backgroundColor: ['#1e40af','#16a34a','#f59e0b','#dc2626','#0ea5e9'] }]
        }
    });

    const produkData = @json($produkTerlaris);
    new Chart(document.getElementById('chartProduk'), {
        type: 'bar',
        data: {
            labels: produkData.map(d => d.product?.nama_produk ?? '-'),
            datasets: [{ label: 'Qty Terjual', data: produkData.map(d => d.total_qty), backgroundColor: '#16a34a' }]
        },
        options: { responsive: true, plugins: { legend: { display: false } }, indexAxis: 'y' }
    });
</script>
@endpush
