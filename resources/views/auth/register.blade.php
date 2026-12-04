@extends('layouts.guest')
@section('title', 'Daftar')

@section('content')
@include('auth.partials.heading', ['title' => 'Buat akun '.\App\Support\Brand::DISPLAY, 'subtitle' => 'Daftar untuk mulai memesan bahan kimia secara online.', 'icon' => 'heroicon-o-user-plus'])

<form method="POST" action="{{ route('register') }}" class="space-y-4" data-loading-on-submit>
    @csrf
    <div>
        <label for="name" class="label">Nama lengkap</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="input @error('name') input-error @enderror">
        <x-ui.field-error name="name" />
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="email" class="label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="input @error('email') input-error @enderror">
            <x-ui.field-error name="email" />
        </div>
        <div>
            <label for="phone" class="label">No. telepon <span class="font-normal text-ink-muted">(opsional)</span></label>
            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" class="input @error('phone') input-error @enderror">
            <x-ui.field-error name="phone" />
        </div>
    </div>
    <div>
        <label for="address" class="label">Alamat <span class="font-normal text-ink-muted">(opsional)</span></label>
        <textarea id="address" name="address" rows="2" autocomplete="street-address" class="textarea @error('address') input-error @enderror">{{ old('address') }}</textarea>
        <x-ui.field-error name="address" />
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="password" class="label">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" class="input @error('password') input-error @enderror">
            <x-ui.field-error name="password" />
        </div>
        <div>
            <label for="password_confirmation" class="label">Konfirmasi password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="input">
        </div>
    </div>
    <button type="submit" class="btn btn-primary btn-lg w-full">
        <span class="btn-spinner"></span> Daftar
    </button>
    <p class="text-center text-sm text-ink-muted">
        Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-brand-blue hover:underline dark:text-accent">Masuk</a>
    </p>
</form>
@endsection
