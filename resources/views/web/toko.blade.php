@extends('layouts.web')
@section('title', 'Toko Kami')

@section('content')
<div class="section-head">
    <h2>Toko Kami</h2>
    <div class="rule"></div>
    <span class="tag">{{ $stores->count() }} LOKASI</span>
</div>

@forelse($stores as $store)
<div class="card p-0 mb-4 overflow-hidden">
    <div class="row g-0">
        <div class="col-md-5">
            <iframe width="100%" height="280" style="border:0; display:block;"
                src="{{ $store->mapsEmbedUrl() }}" loading="lazy"></iframe>
        </div>
        <div class="col-md-7 p-4">
            <h5 class="font-display fw-bold mb-2">{{ $store->nama_toko }}</h5>
            <p class="mb-2"><i class="bi bi-geo-alt me-2"></i>{{ $store->alamat }}, {{ $store->kota }}, {{ $store->provinsi }}</p>
            @if($store->telepon)
            <p class="mb-2"><i class="bi bi-telephone me-2"></i>{{ $store->telepon }}</p>
            @endif
            @if($store->jam_operasional)
            <p class="mb-3"><i class="bi bi-clock me-2"></i>{{ $store->jam_operasional }}</p>
            @endif
            <a href="{{ $store->mapsDirectionUrl() }}" target="_blank" class="btn-stamp-fill text-decoration-none d-inline-block">
                <i class="bi bi-signpost-2 me-1"></i> Petunjuk Arah
            </a>
        </div>
    </div>
</div>
@empty
<p class="text-muted">Informasi lokasi toko belum tersedia saat ini.</p>
@endforelse
@endsection
