@props(['product', 'low' => 10])

@if ($product->stok <= 0)
    <span {{ $attributes->merge(['class' => 'badge badge-dot badge-danger']) }}>Stok habis</span>
@elseif ($product->stok <= $low)
    <span {{ $attributes->merge(['class' => 'badge badge-dot badge-warning']) }}>Sisa {{ $product->stok }} {{ $product->satuan }}</span>
@else
    <span {{ $attributes->merge(['class' => 'badge badge-dot badge-success']) }}>Tersedia</span>
@endif
