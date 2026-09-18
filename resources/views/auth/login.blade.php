@extends('layouts.guest')
@section('title', 'Masuk')

@section('content')
<h5 class="text-center mb-4">Masuk ke Akun Anda</h5>

@if(session('status'))
<div class="alert alert-success small">{{ session('status') }}</div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="form-check mb-3">
        <input type="checkbox" name="remember" class="form-check-input" id="remember">
        <label class="form-check-label" for="remember">Ingat saya</label>
    </div>
    <button class="btn btn-primary w-100">Masuk</button>
    <div class="text-center mt-3 small">
        <a href="{{ route('password.request') }}">Lupa password?</a>
        <span class="mx-1">·</span>
        <a href="{{ route('register') }}">Belum punya akun? Daftar</a>
    </div>
</form>
@endsection
