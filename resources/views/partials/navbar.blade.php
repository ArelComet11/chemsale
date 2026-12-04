@php
    $user = auth()->user();
    $isStaff = $user && in_array($user->role, ['admin', 'staff'], true);
    $links = [
        ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Produk', 'url' => route('produk.index'), 'active' => request()->routeIs('produk.*') && ! request()->filled('category_id')],
    ];
    $after = [
        ['label' => 'Artikel', 'url' => route('berita.index'), 'active' => request()->routeIs('berita.*')],
        ['label' => 'Tentang Kami', 'url' => route('home').'#tentang', 'active' => false],
        ['label' => 'Kontak', 'url' => route('toko.index'), 'active' => request()->routeIs('toko.*')],
    ];
@endphp

<header x-data="{ open: false, scrolled: false }"
        x-init="scrolled = window.scrollY > 8"
        @scroll.window.passive="scrolled = window.scrollY > 8"
        @keydown.escape.window="open = false"
        class="sticky top-0 z-50">
    <div class="border-b transition duration-250"
         :class="scrolled ? 'border-line bg-surface/85 shadow-nav backdrop-blur-xl' : 'border-transparent bg-surface/70 backdrop-blur-md'">
        <nav class="container-page flex h-[var(--mc-nav-h)] items-center gap-3" aria-label="Navigasi utama">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="mr-2 flex items-center rounded-lg" aria-label="{{ \App\Support\Brand::NAME }} — Beranda">
                <x-brand.logo height="h-9" />
            </a>

            {{-- Menu desktop --}}
            <div class="hidden items-center gap-0.5 lg:flex">
                @foreach ($links as $link)
                    <a href="{{ $link['url'] }}" class="nav-link" @if($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>
                @endforeach

                {{-- Dropdown kategori --}}
                <div x-data="{ cat: false }" class="relative" @mouseleave="cat = false" @click.outside="cat = false">
                    <button type="button" class="nav-link inline-flex items-center gap-1"
                            @click="cat = !cat" @mouseenter="cat = true"
                            :aria-expanded="cat.toString()" aria-haspopup="true"
                            @if(request()->routeIs('produk.index') && request()->filled('category_id')) aria-current="page" @endif>
                        Kategori
                        <x-heroicon-m-chevron-down class="h-4 w-4 transition duration-200" ::class="cat && 'rotate-180'" />
                    </button>
                    <div x-cloak x-show="cat"
                         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1 scale-[.98]" x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0 translate-y-1"
                         class="absolute left-0 top-full w-72 pt-2">
                        <div class="dropdown-panel max-h-[60vh] overflow-y-auto">
                            @forelse ($navCategories as $cat)
                                <a href="{{ route('produk.index', ['category_id' => $cat->id]) }}" class="dropdown-item justify-between">
                                    <span class="flex items-center gap-2.5"><x-heroicon-o-beaker /> {{ $cat->nama_kategori }}</span>
                                    <span class="text-xs text-ink-muted">{{ $cat->products_count }}</span>
                                </a>
                            @empty
                                <p class="px-3 py-2 text-sm text-ink-muted">Belum ada kategori.</p>
                            @endforelse
                            <div class="my-1 border-t border-line"></div>
                            <a href="{{ route('produk.index') }}" class="dropdown-item font-semibold text-brand-blue dark:text-accent">
                                Lihat semua produk <x-heroicon-m-arrow-right class="!text-current" />
                            </a>
                        </div>
                    </div>
                </div>

                @foreach ($after as $link)
                    <a href="{{ $link['url'] }}" class="nav-link" @if($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>
                @endforeach
            </div>

            {{-- Kanan --}}
            <div class="ml-auto flex items-center gap-1.5">
                <form action="{{ route('produk.index') }}" method="GET" role="search" class="hidden md:block">
                    <label for="nav-search" class="sr-only">Cari produk</label>
                    <div class="input-group w-44 transition-all duration-250 focus-within:w-60 xl:w-56 xl:focus-within:w-72">
                        <x-heroicon-o-magnifying-glass />
                        <input id="nav-search" type="search" name="q" value="{{ request()->routeIs('produk.index') ? request('q') : '' }}"
                               placeholder="Cari produk…" class="input !rounded-full !py-2 !text-[0.8125rem]">
                    </div>
                </form>

                <button type="button" class="btn btn-ghost btn-icon !h-10 !w-10 !rounded-full" @click="$store.theme.toggle()"
                        :aria-label="$store.theme.dark ? 'Gunakan mode terang' : 'Gunakan mode gelap'" title="Ganti tema">
                    <x-heroicon-o-moon class="dark:hidden" />
                    <x-heroicon-o-sun class="hidden dark:block" />
                </button>

                @auth
                    <a href="{{ route('cart.index') }}" class="btn btn-ghost btn-icon relative !h-10 !w-10 !rounded-full" aria-label="Keranjang belanja ({{ $cartCount }} item)">
                        <x-heroicon-o-shopping-cart />
                        @if ($cartCount > 0)
                            <span class="absolute -right-0.5 -top-0.5 flex h-5 min-w-[1.25rem] animate-pop items-center justify-center rounded-full bg-brand-cyan px-1 text-[0.65rem] font-bold text-white ring-2 ring-surface">
                                {{ $cartCount > 99 ? '99+' : $cartCount }}
                            </span>
                        @endif
                    </a>

                    <div x-data="{ menu: false }" class="relative hidden sm:block" @click.outside="menu = false" @keydown.escape="menu = false">
                        <button type="button" @click="menu = !menu" :aria-expanded="menu.toString()" aria-haspopup="true"
                                class="flex items-center gap-2 rounded-full border border-line bg-surface py-1 pl-1 pr-3 text-sm font-semibold text-heading transition hover:border-brand-blue/40 hover:shadow-card">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-gradient-soft text-xs font-bold text-white">
                                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) }}
                            </span>
                            <span class="max-w-[8rem] truncate">{{ \Illuminate\Support\Str::words($user->name, 1, '') }}</span>
                            <x-heroicon-m-chevron-down class="h-4 w-4 text-ink-muted" />
                        </button>
                        <div x-cloak x-show="menu"
                             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                             class="dropdown-panel absolute right-0 mt-2 w-60 origin-top-right">
                            <div class="px-3 py-2">
                                <p class="truncate text-sm font-semibold text-heading">{{ $user->name }}</p>
                                <p class="truncate text-xs text-ink-muted">{{ $user->email }}</p>
                            </div>
                            <div class="my-1 border-t border-line"></div>
                            @if ($isStaff)
                                <a href="{{ route('filament.admin.pages.dashboard') }}" class="dropdown-item"><x-heroicon-o-squares-2x2 /> Panel Admin</a>
                            @endif
                            <a href="{{ route('akun.dashboard') }}" class="dropdown-item"><x-heroicon-o-home /> Dashboard Saya</a>
                            <a href="{{ route('order.riwayat') }}" class="dropdown-item"><x-heroicon-o-receipt-percent /> Pesanan Saya</a>
                            <a href="{{ route('profile.edit') }}" class="dropdown-item"><x-heroicon-o-user-circle /> Profil</a>
                            <div class="my-1 border-t border-line"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item !text-danger-ink"><x-heroicon-o-arrow-right-start-on-rectangle class="!text-danger-ink" /> Keluar</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost btn-sm hidden sm:inline-flex">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm hidden sm:inline-flex">Daftar</a>
                @endauth

                {{-- Tombol menu mobile --}}
                <button type="button" class="btn btn-ghost btn-icon !h-10 !w-10 !rounded-full lg:hidden" @click="open = !open"
                        :aria-expanded="open.toString()" aria-controls="mobile-menu" aria-label="Buka menu">
                    <x-heroicon-o-bars-3 x-show="!open" />
                    <x-heroicon-o-x-mark x-cloak x-show="open" />
                </button>
            </div>
        </nav>
    </div>

    {{-- Menu mobile --}}
    <div x-cloak x-show="open" class="lg:hidden" id="mobile-menu">
        <div x-show="open" x-transition.opacity.duration.200ms class="fixed inset-0 top-[var(--mc-nav-h)] bg-navy-deep/40 backdrop-blur-sm" @click="open = false"></div>
        <div x-show="open"
             x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-3" x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0 -translate-y-3"
             class="absolute inset-x-0 top-full max-h-[calc(100dvh-var(--mc-nav-h))] overflow-y-auto border-b border-line bg-surface shadow-lift">
            <div class="container-page space-y-4 py-5 safe-bottom">
                <form action="{{ route('produk.index') }}" method="GET" role="search">
                    <label for="m-search" class="sr-only">Cari produk</label>
                    <div class="input-group">
                        <x-heroicon-o-magnifying-glass />
                        <input id="m-search" type="search" name="q" placeholder="Cari produk…" class="input">
                    </div>
                </form>

                <div class="grid gap-1">
                    @foreach ([...$links, ...$after] as $link)
                        <a href="{{ $link['url'] }}" @click="open = false"
                           @class(['flex items-center justify-between rounded-xl px-3 py-3 text-base font-semibold transition',
                                   'bg-brand-ice text-brand-blue dark:bg-accent-soft dark:text-accent' => $link['active'],
                                   'text-heading hover:bg-surface-2' => ! $link['active']])>
                            {{ $link['label'] }} <x-heroicon-m-chevron-right class="h-4 w-4 opacity-50" />
                        </a>
                    @endforeach
                </div>

                @if ($navCategories->isNotEmpty())
                    <div>
                        <p class="mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-ink-muted">Kategori</p>
                        <div class="flex gap-2 overflow-x-auto px-1 pb-1 scrollbar-none">
                            @foreach ($navCategories as $cat)
                                <a href="{{ route('produk.index', ['category_id' => $cat->id]) }}" class="badge badge-info shrink-0 !px-3 !py-1.5">{{ $cat->nama_kategori }}</a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="border-t border-line pt-4">
                    @auth
                        <div class="grid grid-cols-2 gap-2">
                            @if ($isStaff)
                                <a href="{{ route('filament.admin.pages.dashboard') }}" class="btn btn-secondary col-span-2">Panel Admin</a>
                            @endif
                            <a href="{{ route('akun.dashboard') }}" class="btn btn-secondary">Dashboard</a>
                            <a href="{{ route('order.riwayat') }}" class="btn btn-secondary">Pesanan</a>
                            <a href="{{ route('profile.edit') }}" class="btn btn-secondary">Profil</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-danger-ghost w-full">Keluar</button>
                            </form>
                        </div>
                    @else
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('login') }}" class="btn btn-secondary">Masuk</a>
                            <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</header>
