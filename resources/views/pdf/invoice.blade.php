<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 6px 8px; }
        th { background: #eee; text-align: left; }
        .text-end { text-align: right; }
        h2 { margin-bottom: 0; }
    </style>
</head>
<body>
    @include('pdf.partials.brand-header', ['docTitle' => 'INVOICE', 'docSubtitle' => $order->invoice])

    <table style="border:none;">
        <tr style="border:none;">
            <td style="border:none;width:50%;">
                <strong>No. Invoice:</strong> {{ $order->invoice }}<br>
                <strong>Tanggal:</strong> {{ $order->tanggal->format('d/m/Y H:i') }}<br>
                <strong>Status:</strong> {{ ucfirst($order->status) }}
            </td>
            <td style="border:none;">
                <strong>Kepada:</strong> {{ $order->customer->nama }}<br>
                {{ $order->shipping->alamat ?? '-' }}<br>
                {{ $order->shipping->kota ?? '' }}, {{ $order->shipping->provinsi ?? '' }}<br>
                Telp: {{ $order->customer->telepon ?? '-' }}
            </td>
        </tr>
    </table>

    <table>
        <thead><tr><th>#</th><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead>
        <tbody>
            @foreach($order->items as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $item->product->nama_produk }}</td>
                <td>{{ $item->qty }}</td>
                <td class="text-end">Rp {{ number_format($item->harga,0,',','.') }}</td>
                <td class="text-end">Rp {{ number_format($item->subtotal,0,',','.') }}</td>
            </tr>
            @endforeach
            <tr><td colspan="4" class="text-end">Subtotal</td><td class="text-end">Rp {{ number_format($order->subtotal,0,',','.') }}</td></tr>
            <tr><td colspan="4" class="text-end">Ongkir</td><td class="text-end">Rp {{ number_format($order->ongkir,0,',','.') }}</td></tr>
            <tr><td colspan="4" class="text-end"><strong>Total</strong></td><td class="text-end"><strong>Rp {{ number_format($order->total,0,',','.') }}</strong></td></tr>
        </tbody>
    </table>

    @if($order->latestPayment)
    <p style="margin-top:15px;"><strong>Metode Pembayaran:</strong> {{ $order->latestPayment->payment_type ?? '-' }} ({{ ucfirst($order->latestPayment->status) }})</p>
    @endif

    <p style="margin-top:40px;">Terima kasih telah berbelanja di {{ \App\Support\Brand::NAME }}.</p>
</body>
</html>
