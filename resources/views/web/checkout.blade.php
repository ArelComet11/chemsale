@extends('layouts.web')
@section('title', 'Checkout')

@section('content')
<h4 class="mb-3">Checkout</h4>
<form method="POST" action="{{ route('checkout.store') }}" class="card p-4" style="max-width:600px;">
    @csrf
    <div class="mb-3">
        <label class="form-label">Alamat Pengiriman</label>
        <textarea name="alamat" class="form-control" rows="3" required>{{ auth()->user()->address }}</textarea>
    </div>
    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label class="form-label">Kota</label>
            <input type="text" name="kota" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Provinsi</label>
            <input type="text" name="provinsi" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Kode Pos</label>
            <input type="text" name="kode_pos" class="form-control">
        </div>
        <div class="col-md-6">
            <label class="form-label">Kurir</label>
            <select name="kurir" class="form-select">
                <option value="JNE">JNE</option>
                <option value="J&T">J&T Express</option>
                <option value="SiCepat">SiCepat</option>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label">Ongkos Kirim (Rp)</label>
            <input type="number" name="ongkir" value="0" min="0" class="form-control">
        </div>
        <div class="col-12">
            <label class="form-label">Catatan</label>
            <textarea name="catatan" class="form-control" rows="2"></textarea>
        </div>
    </div>
    <button class="btn-stamp-fill">Buat Pesanan</button>
    <p class="text-muted small mt-2">Setelah pesanan dibuat, Anda akan diarahkan untuk membayar via Midtrans (integrasi Snap dijalankan di halaman detail pesanan).</p>
</form>
@endsection
