{{-- Indikator langkah pembelian: 1 Keranjang → 2 Checkout → 3 Pembayaran → 4 Selesai --}}
@php
    $steps = ['Keranjang', 'Pengiriman', 'Pembayaran', 'Selesai'];
@endphp
<ol class="flex items-center gap-2 overflow-x-auto text-xs font-semibold scrollbar-none sm:text-sm" aria-label="Langkah pembelian">
    @foreach ($steps as $i => $label)
        @php $n = $i + 1; @endphp
        <li class="flex shrink-0 items-center gap-2" @if($n === $current) aria-current="step" @endif>
            <span @class([
                'flex h-7 w-7 items-center justify-center rounded-full text-xs transition',
                'bg-brand-gradient-soft text-white shadow-glow' => $n === $current,
                'bg-success text-white' => $n < $current,
                'border border-line bg-surface text-ink-muted' => $n > $current,
            ])>
                @if ($n < $current) <x-heroicon-m-check class="h-4 w-4" /> @else {{ $n }} @endif
            </span>
            <span @class(['text-heading' => $n <= $current, 'text-ink-muted' => $n > $current])>{{ $label }}</span>
        </li>
        @if (! $loop->last)
            <li aria-hidden="true" @class(['h-px w-6 shrink-0 sm:w-12', 'bg-success' => $n < $current, 'bg-line' => $n >= $current])></li>
        @endif
    @endforeach
</ol>
