{{-- Badge status pesanan / pembayaran yang konsisten di seluruh website --}}
@props(['status', 'type' => 'order'])

@php
    $map = $type === 'payment'
        ? [
            'pending' => ['Menunggu', 'badge-warning'],
            'settlement' => ['Lunas', 'badge-success'],
            'capture' => ['Lunas', 'badge-success'],
            'deny' => ['Ditolak', 'badge-danger'],
            'cancel' => ['Dibatalkan', 'badge-danger'],
            'expire' => ['Kedaluwarsa', 'badge-neutral'],
            'failure' => ['Gagal', 'badge-danger'],
            'refund' => ['Refund', 'badge-info'],
        ]
        : [
            'pending' => ['Menunggu Pembayaran', 'badge-warning'],
            'paid' => ['Dibayar', 'badge-info'],
            'packing' => ['Dikemas', 'badge-info'],
            'dikirim' => ['Dikirim', 'badge-navy'],
            'selesai' => ['Selesai', 'badge-success'],
            'dibatalkan' => ['Dibatalkan', 'badge-danger'],
        ];
    [$label, $class] = $map[$status] ?? [\Illuminate\Support\Str::headline((string) $status), 'badge-neutral'];
@endphp

<span {{ $attributes->merge(['class' => "badge badge-dot {$class}"]) }}>{{ $label }}</span>
