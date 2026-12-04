<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 5px 7px; }
        th { background: #eee; text-align: left; }
    </style>
</head>
<body>
    @include('pdf.partials.brand-header', ['docTitle' => 'Laporan Penjualan', 'docSubtitle' => 'Dicetak: '.now()->format('d/m/Y H:i')])
    <table>
        <thead><tr><th>Invoice</th><th>Customer</th><th>Produk</th><th>Total</th><th>Metode Bayar</th><th>Status</th><th>Tanggal</th></tr></thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->invoice }}</td>
                <td>{{ $order->customer->nama }}</td>
                <td>{{ $order->items->pluck('product.nama_produk')->implode(', ') }}</td>
                <td>Rp {{ number_format($order->total,0,',','.') }}</td>
                <td>{{ $order->latestPayment->payment_type ?? '-' }}</td>
                <td>{{ ucfirst($order->status) }}</td>
                <td>{{ $order->tanggal->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <p style="margin-top:15px;"><strong>Total Pendapatan Valid: Rp {{ number_format($orders->whereIn('status', ['paid', 'packing', 'dikirim', 'selesai'])->sum('total'),0,',','.') }}</strong></p>
</body>
</html>
