@extends('layouts.guest')
@section('title', 'Masuk')

@section('content')
@include('auth.partials.heading', ['title' => 'Selamat datang kembali', 'subtitle' => 'Masuk untuk melanjutkan belanja dan memantau pesanan Anda.', 'icon' => 'heroicon-o-arrow-right-end-on-rectangle'])

<form method="POST" action="{{ route('login') }}" class="space-y-5" data-loading-on-submit x-data="{ show: false }">
    @csrf
    <div>
        <label for="email" class="label">Email</label>
        <div class="input-group">
            <x-heroicon-o-envelope />
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="input @error('email') input-error @enderror" placeholder="nama@perusahaan.com">
        </div>
        <x-ui.field-error name="email" />
    </div>
    <div>
        <div class="flex items-center justify-between">
            <label for="password" class="label">Password</label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="mb-1.5 text-xs font-semibold text-brand-blue hover:underline dark:text-accent">Lupa password?</a>
            @endif
        </div>
        <div class="input-group">
            <x-heroicon-o-lock-closed />
            <input id="password" :type="show ? 'text' : 'password'" type="password" name="password" required autocomplete="current-password" class="input !pr-11 @error('password') input-error @enderror">
            <button type="button" class="absolute right-2 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-lg text-ink-muted hover:text-heading" @click="show = !show" :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'">
                <x-heroicon-o-eye class="h-5 w-5" x-show="!show" />
                <x-heroicon-o-eye-slash class="h-5 w-5" x-cloak x-show="show" />
            </button>
        </div>
        <x-ui.field-error name="password" />
    </div>
    <label for="remember" class="flex cursor-pointer items-center gap-2.5 text-sm text-ink">
        <input id="remember" type="checkbox" name="remember" class="checkbox"> Ingat saya
    </label>
    <button type="submit" class="btn btn-primary btn-lg w-full">
        <span class="btn-spinner"></span> Masuk
    </button>
    <p class="text-center text-sm text-ink-muted">
        Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-brand-blue hover:underline dark:text-accent">Daftar gratis</a>
    </p>
</form>
@endsection
