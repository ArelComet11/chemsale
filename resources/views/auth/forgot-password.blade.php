@extends('layouts.guest')
@section('title', 'Lupa Password')

@section('content')
<h5 class="text-center mb-3">Lupa Password</h5>
<p class="text-muted small text-center mb-4">Masukkan email Anda, kami akan kirimkan link untuk reset password.</p>

@if(session('status'))
<div class="alert alert-success small">{{ session('status') }}</div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <button class="btn btn-primary w-100">Kirim Link Reset Password</button>
    <div class="text-center mt-3 small"><a href="{{ route('login') }}">Kembali ke Login</a></div>
</form>
@endsection
