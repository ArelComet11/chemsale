@extends('layouts.admin')
@section('title', $title ?? 'Segera Hadir')

@section('content')
<div class="card p-5 text-center">
    <i class="bi bi-cone-striped display-4 text-warning mb-3"></i>
    <h5>Modul "{{ $title ?? '' }}" sedang dalam pengembangan (Phase berikutnya)</h5>
    <p class="text-muted">Struktur route, migration, dan model untuk modul ini sudah siap — tinggal controller & view lengkap yang menyusul.</p>
</div>
@endsection
