@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    @php
        $statCards = [
            ['label' => 'Total Produk', 'value' => $cards['total_produk'], 'icon' => 'box-seam', 'color' => '#60a5fa'],
            ['label' => 'Total Customer', 'value' => $cards['total_customer'], 'icon' => 'people', 'color' => '#5f8b6f'],
            ['label' => 'Total Supplier', 'value' => $cards['total_supplier'], 'icon' => 'truck', 'color' => '#38bdf8'],
            ['label' => 'Penjualan Bulan Ini', 'value' => $cards['total_penjualan_bulan_ini'], 'icon' => 'cart-check', 'color' => '#c17a30'],
            ['label' => 'Total Pendapatan', 'value' => 'Rp '.number_format($cards['total_pendapatan'], 0, ',', '.'), 'icon' => 'cash-stack', 'color' => '#5f8b6f'],
            ['label' => 'Order Pending', 'value' => $cards['total_order_pending'], 'icon' => 'hourglass-split', 'color' => '#f87171'],
        ];
    @endphp
    @foreach($statCards as $c)
    <div class="col-md-4 col-xl-2">
        <div class="card card-stat p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: {{ $c['color'] }}22; color: {{ $c['color'] }};">
                    <i class="bi bi-{{ $c['icon'] }}"></i>
                </div>
                <div>
                    <div class="text-muted small">{{ $c['label'] }}</div>
                    <div class="fs-5 fw-bold font-display">{{ $c['value'] }}</div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card p-3">
            <h6 class="mb-3 font-display">Grafik Penjualan Bulanan</h6>
            <canvas id="chartPenjualan" height="110"></canvas>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card p-3">
            <h6 class="mb-3 font-display">Kategori Terlaris</h6>
            <canvas id="chartKategori" height="130"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-3">
            <h6 class="mb-3 font-display">Produk Terlaris</h6>
            <canvas id="chartProduk" height="130"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-3">
            <h6 class="mb-3 font-display">Customer Terbanyak Membeli</h6>
            <table class="table table-sm mb-0">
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
    // Warna teks/grid Chart.js otomatis menyesuaikan mode gelap/terang
    const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
    const textColor = isDark ? '#c9d1cc' : '#3a453e';
    const gridColor = isDark ? 'rgba(255,255,255,.06)' : 'rgba(0,0,0,.06)';

    Chart.defaults.color = textColor;
    Chart.defaults.borderColor = gridColor;

    const penjualanData = @json($penjualanBulanan);
    new Chart(document.getElementById('chartPenjualan'), {
        type: 'line',
        data: {
            labels: penjualanData.map(d => d.bulan),
            datasets: [{
                label: 'Total Penjualan', data: penjualanData.map(d => d.total),
                borderColor: '#c17a30', backgroundColor: 'rgba(193,122,48,.15)',
                fill: true, tension: .3, pointBackgroundColor: '#c17a30',
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { x: { grid: { color: gridColor } }, y: { grid: { color: gridColor } } }
        }
    });

    const kategoriData = @json($kategoriTerlaris);
    new Chart(document.getElementById('chartKategori'), {
        type: 'doughnut',
        data: {
            labels: kategoriData.map(d => d.nama_kategori),
            datasets: [{ data: kategoriData.map(d => d.total_qty), backgroundColor: ['#c17a30','#5f8b6f','#60a5fa','#f87171','#38bdf8'], borderColor: 'transparent' }]
        },
        options: { plugins: { legend: { labels: { color: textColor } } } }
    });

    const produkData = @json($produkTerlaris);
    new Chart(document.getElementById('chartProduk'), {
        type: 'bar',
        data: {
            labels: produkData.map(d => d.product?.nama_produk ?? '-'),
            datasets: [{ label: 'Qty Terjual', data: produkData.map(d => d.total_qty), backgroundColor: '#5f8b6f', borderRadius: 4 }]
        },
        options: {
            responsive: true, plugins: { legend: { display: false } }, indexAxis: 'y',
            scales: { x: { grid: { color: gridColor } }, y: { grid: { display: false } } }
        }
    });
</script>
@endpush
