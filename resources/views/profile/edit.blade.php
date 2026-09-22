@extends('layouts.web')
@section('title', 'Profil Saya')

@section('content')
<div class="row g-4">
    <div class="col-md-7">
        <div class="card p-4">
            <h5 class="mb-3">Informasi Profil</h5>
            @if(session('status') === 'profile-updated')
            <div class="alert alert-success small">Profil berhasil diperbarui.</div>
            @endif
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf @method('PATCH')
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" rows="2" class="form-control">{{ old('address', $user->address) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password Baru <span class="text-muted small">(kosongkan jika tidak ingin ganti)</span></label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
                <button class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card p-4 mb-4">
            <h6>Sesi Akun</h6>
            <p class="text-muted small">Keluar dari akun kamu di perangkat ini.</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-dark w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar (Logout)
                </button>
            </form>
        </div>

        <div class="card p-4 border-danger">
            <h6 class="text-danger">Hapus Akun</h6>
            <p class="text-muted small">Setelah akun dihapus, semua data terkait akan hilang secara permanen.</p>
            <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Yakin ingin menghapus akun secara permanen?')">
                @csrf @method('DELETE')
                <input type="password" name="password" placeholder="Masukkan password untuk konfirmasi" class="form-control mb-2 @error('password') is-invalid @enderror" required>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <button class="btn btn-outline-danger w-100">Hapus Akun</button>
            </form>
        </div>
    </div>
</div>
@endsection
