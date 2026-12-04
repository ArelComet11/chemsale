@extends('layouts.guest')
@section('title', 'Konfirmasi Password')

@section('content')
@include('auth.partials.heading', ['title' => 'Konfirmasi password', 'subtitle' => 'Ini adalah area aman. Masukkan password Anda untuk melanjutkan.', 'icon' => 'heroicon-o-shield-check'])

<form method="POST" action="{{ route('password.confirm') }}" class="space-y-5" data-loading-on-submit>
    @csrf
    <div>
        <label for="password" class="label">Password</label>
        <input id="password" type="password" name="password" required autocomplete="current-password" class="input @error('password') input-error @enderror">
        <x-ui.field-error name="password" />
    </div>
    <button type="submit" class="btn btn-primary btn-lg w-full"><span class="btn-spinner"></span> Konfirmasi</button>
</form>
@endsection
