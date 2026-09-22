@extends('layouts.admin')
@section('title', $store->exists ? 'Edit Lokasi Toko' : 'Tambah Lokasi Toko')

@section('content')
<div class="row g-4">
    <div class="col-md-7">
        <div class="card p-4">
            <h5 class="mb-3">{{ $store->exists ? 'Edit Lokasi Toko' : 'Tambah Lokasi Toko' }}</h5>

            <form method="POST" action="{{ $store->exists ? route('admin.toko.update', $store) : route('admin.toko.store') }}">
                @csrf
                @if($store->exists) @method('PUT') @endif

                <div class="mb-3">
                    <label class="form-label">Nama Toko</label>
                    <input type="text" name="nama_toko" value="{{ old('nama_toko', $store->nama_toko) }}" class="form-control @error('nama_toko') is-invalid @enderror" required>
                    @error('nama_toko') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat', $store->alamat) }}</textarea>
                    @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Kota</label>
                        <input type="text" name="kota" value="{{ old('kota', $store->kota) }}" class="form-control @error('kota') is-invalid @enderror" required>
                        @error('kota') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Provinsi</label>
                        <input type="text" name="provinsi" value="{{ old('provinsi', $store->provinsi) }}" class="form-control @error('provinsi') is-invalid @enderror" required>
                        @error('provinsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Telepon</label>
                        <input type="text" name="telepon" value="{{ old('telepon', $store->telepon) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jam Operasional</label>
                        <input type="text" name="jam_operasional" value="{{ old('jam_operasional', $store->jam_operasional) }}" class="form-control" placeholder="Senin-Sabtu 08.00-17.00">
                    </div>
                </div>

                <div class="alert alert-info small">
                    <i class="bi bi-info-circle me-1"></i>
                    <strong>Cara dapat koordinat:</strong> buka <a href="https://www.google.com/maps" target="_blank">Google Maps</a>,
                    cari lokasi toko, klik kanan pada titik lokasinya → koordinat (lat, long) akan muncul di menu — klik untuk copy, lalu tempel di 2 kolom bawah ini.
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Latitude</label>
                        <input type="text" name="latitude" id="latitude" value="{{ old('latitude', $store->latitude) }}"
                               class="form-control @error('latitude') is-invalid @enderror" placeholder="3.5951956" required oninput="updatePreview()">
                        @error('latitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Longitude</label>
                        <input type="text" name="longitude" id="longitude" value="{{ old('longitude', $store->longitude) }}"
                               class="form-control @error('longitude') is-invalid @enderror" placeholder="98.6722227" required oninput="updatePreview()">
                        @error('longitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" @checked(old('is_active', $store->is_active ?? true))>
                    <label class="form-check-label" for="isActive">Tampilkan di halaman "Toko Kami"</label>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Simpan</button>
                    <a href="{{ route('admin.toko.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card p-3">
            <h6 class="mb-2">Preview Peta</h6>
            <iframe id="map-preview" width="100%" height="350" style="border:0; border-radius:8px;"
                src="https://www.google.com/maps?q={{ $store->latitude ?: '3.5951956' }},{{ $store->longitude ?: '98.6722227' }}&output=embed"
                loading="lazy"></iframe>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updatePreview() {
        const lat = document.getElementById('latitude').value || '3.5951956';
        const lng = document.getElementById('longitude').value || '98.6722227';
        document.getElementById('map-preview').src = `https://www.google.com/maps?q=${lat},${lng}&output=embed`;
    }
</script>
@endpush
