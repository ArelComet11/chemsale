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
    @include('pdf.partials.brand-header', ['docTitle' => 'PURCHASE ORDER', 'docSubtitle' => $purchaseOrder->nomor_po])
    <table style="border:none;">
        <tr style="border:none;">
            <td style="border:none;width:50%;">
                <strong>Nomor PO:</strong> {{ $purchaseOrder->nomor_po }}<br>
                <strong>Tanggal:</strong> {{ $purchaseOrder->tanggal->format('d/m/Y') }}<br>
                <strong>Status:</strong> {{ ucfirst($purchaseOrder->status) }}
            </td>
            <td style="border:none;">
                <strong>Supplier:</strong> {{ $purchaseOrder->supplier->nama_supplier }}<br>
                {{ $purchaseOrder->supplier->alamat }}<br>
                {{ $purchaseOrder->supplier->kota }}, {{ $purchaseOrder->supplier->provinsi }}<br>
                Telp: {{ $purchaseOrder->supplier->telepon }}
            </td>
        </tr>
    </table>

    <table>
        <thead><tr><th>#</th><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead>
        <tbody>
            @foreach($purchaseOrder->items as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $item->product->nama_produk }}</td>
                <td>{{ $item->qty }} {{ $item->product->satuan }}</td>
                <td class="text-end">Rp {{ number_format($item->harga,0,',','.') }}</td>
                <td class="text-end">Rp {{ number_format($item->subtotal,0,',','.') }}</td>
            </tr>
            @endforeach
            <tr>
                <td colspan="4" class="text-end"><strong>Total</strong></td>
                <td class="text-end"><strong>Rp {{ number_format($purchaseOrder->total,0,',','.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    @if($purchaseOrder->catatan)
    <p><strong>Catatan:</strong> {{ $purchaseOrder->catatan }}</p>
    @endif

    <p style="margin-top:40px;">Dibuat oleh: {{ $purchaseOrder->user->name ?? '-' }}</p>
</body>
</html>
