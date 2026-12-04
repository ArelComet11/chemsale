@extends('layouts.guest')
@section('title', 'Lupa Password')

@section('content')
@include('auth.partials.heading', ['title' => 'Lupa password?', 'subtitle' => 'Masukkan email akun Anda. Kami akan mengirimkan tautan untuk mengatur ulang password.', 'icon' => 'heroicon-o-key'])

@if (session('status'))
    <div class="alert alert-success mb-5"><x-heroicon-o-check-circle class="text-success-ink" /> {{ session('status') }}</div>
@endif

<form method="POST" action="{{ route('password.email') }}" class="space-y-5" data-loading-on-submit>
    @csrf
    <div>
        <label for="email" class="label">Email</label>
        <div class="input-group">
            <x-heroicon-o-envelope />
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="input @error('email') input-error @enderror">
        </div>
        <x-ui.field-error name="email" />
    </div>
    <button type="submit" class="btn btn-primary btn-lg w-full"><span class="btn-spinner"></span> Kirim tautan reset</button>
    <p class="text-center text-sm"><a href="{{ route('login') }}" class="font-semibold text-brand-blue hover:underline dark:text-accent">Kembali ke halaman masuk</a></p>
</form>
@endsection
