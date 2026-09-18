@extends('layouts.admin')
@section('title', $supplier->exists ? 'Edit Supplier' : 'Tambah Supplier')

@section('content')
<div class="card p-4" style="max-width:700px;">
    <h5 class="mb-3">{{ $supplier->exists ? 'Edit Supplier' : 'Tambah Supplier' }}</h5>
    <form method="POST" action="{{ $supplier->exists ? route('admin.supplier.update', $supplier) : route('admin.supplier.store') }}">
        @csrf
        @if($supplier->exists) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Supplier</label>
                <input type="text" name="nama_supplier" value="{{ old('nama_supplier', $supplier->nama_supplier) }}" class="form-control @error('nama_supplier') is-invalid @enderror" required>
                @error('nama_supplier') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Telepon</label>
                <input type="text" name="telepon" value="{{ old('telepon', $supplier->telepon) }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $supplier->email) }}" class="form-control @error('email') is-invalid @enderror">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Kota</label>
                <input type="text" name="kota" value="{{ old('kota', $supplier->kota) }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Provinsi</label>
                <input type="text" name="provinsi" value="{{ old('provinsi', $supplier->provinsi) }}" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" rows="3" class="form-control">{{ old('alamat', $supplier->alamat) }}</textarea>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Simpan</button>
            <a href="{{ route('admin.supplier.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
