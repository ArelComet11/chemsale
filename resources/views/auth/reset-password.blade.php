@extends('layouts.guest')
@section('title', 'Atur Ulang Password')

@section('content')
@include('auth.partials.heading', ['title' => 'Atur ulang password', 'subtitle' => 'Buat password baru untuk akun Anda.', 'icon' => 'heroicon-o-key'])

<form method="POST" action="{{ route('password.store') }}" class="space-y-5" data-loading-on-submit>
    @csrf
    <input type="hidden" name="token" value="{{ $request->route('token') }}">
    <div>
        <label for="email" class="label">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username" class="input @error('email') input-error @enderror">
        <x-ui.field-error name="email" />
    </div>
    <div>
        <label for="password" class="label">Password baru</label>
        <input id="password" type="password" name="password" required autocomplete="new-password" class="input @error('password') input-error @enderror">
        <x-ui.field-error name="password" />
    </div>
    <div>
        <label for="password_confirmation" class="label">Konfirmasi password baru</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="input">
        <x-ui.field-error name="password_confirmation" />
    </div>
    <button type="submit" class="btn btn-primary btn-lg w-full"><span class="btn-spinner"></span> Simpan password baru</button>
</form>
@endsection
