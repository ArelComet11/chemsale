@extends('layouts.guest')
@section('title', 'Verifikasi Email')

@section('content')
@include('auth.partials.heading', ['title' => 'Verifikasi email Anda', 'subtitle' => 'Terima kasih telah mendaftar! Klik tautan verifikasi yang kami kirim ke email Anda. Belum menerima email? Kami bisa mengirim ulang.', 'icon' => 'heroicon-o-envelope-open'])

@if (session('status') == 'verification-link-sent')
    <div class="alert alert-success mb-5"><x-heroicon-o-check-circle class="text-success-ink" /> Tautan verifikasi baru telah dikirim ke email Anda.</div>
@endif

<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <form method="POST" action="{{ route('verification.send') }}" data-loading-on-submit>
        @csrf
        <button type="submit" class="btn btn-primary"><span class="btn-spinner"></span> Kirim ulang email verifikasi</button>
    </form>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-ghost">Keluar</button>
    </form>
</div>
@endsection
