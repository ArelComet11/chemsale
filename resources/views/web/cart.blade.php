@extends('layouts.web')
@section('title', 'Keranjang')

@section('content')
<h4 class="mb-3">Keranjang Belanja</h4>

@if($items->isEmpty())
    <p class="text-muted">Keranjang kosong. <a href="{{ route('produk.index') }}">Belanja sekarang</a></p>
@else
<div class="table-responsive">
    <table class="table align-middle bg-white">
        <thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead>
        <tbody>
            @foreach($items as $item)
            <tr>
                <td>{{ $item->product->nama_produk }}</td>
                <td>Rp {{ number_format($item->product->harga,0,',','.') }}</td>
                <td style="max-width:100px;">
                    <form method="POST" action="{{ route('cart.update', $item) }}" class="d-flex">
                        @csrf @method('PATCH')
                        <input type="number" name="qty" value="{{ $item->qty }}" min="1" class="form-control form-control-sm" onchange="this.form.submit()">
                    </form>
                </td>
                <td>Rp {{ number_format($item->qty * $item->product->harga,0,',','.') }}</td>
                <td>
                    <form method="POST" action="{{ route('cart.destroy', $item) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-between align-items-center mt-3">
    <h5>Total: Rp {{ number_format($items->sum(fn($i) => $i->qty * $i->product->harga),0,',','.') }}</h5>
    <a href="{{ route('checkout.index') }}" class="btn-stamp-fill text-decoration-none">Checkout <i class="bi bi-arrow-right"></i></a>
</div>
@endif
@endsection
