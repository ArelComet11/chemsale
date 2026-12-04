{{-- Navigasi area akun pelanggan --}}
@php
    $items = [
        ['route' => 'akun.dashboard', 'match' => 'akun.*', 'label' => 'Dashboard', 'icon' => 'heroicon-o-home'],
        ['route' => 'order.riwayat', 'match' => 'order.*', 'label' => 'Pesanan Saya', 'icon' => 'heroicon-o-receipt-percent'],
        ['route' => 'cart.index', 'match' => 'cart.*', 'label' => 'Keranjang', 'icon' => 'heroicon-o-shopping-cart'],
        ['route' => 'profile.edit', 'match' => 'profile.*', 'label' => 'Profil & Alamat', 'icon' => 'heroicon-o-user-circle'],
    ];
@endphp
<nav class="-mx-1 flex gap-1 overflow-x-auto px-1 scrollbar-none lg:flex-col" aria-label="Menu akun">
    @foreach ($items as $item)
        @php $active = request()->routeIs($item['match']); @endphp
        <a href="{{ route($item['route']) }}" @if($active) aria-current="page" @endif
           @class(['flex shrink-0 items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-semibold transition',
                   'bg-surface text-brand-blue shadow-card dark:text-accent' => $active,
                   'text-ink hover:bg-surface hover:text-heading' => ! $active])>
            <x-dynamic-component :component="$item['icon']" class="h-5 w-5" /> {{ $item['label'] }}
        </a>
    @endforeach
</nav>
