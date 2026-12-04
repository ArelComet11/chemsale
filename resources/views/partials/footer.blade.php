<footer class="relative mt-20 overflow-hidden bg-navy-deep text-white/80">
    <div class="pointer-events-none absolute inset-0 bg-grid opacity-60" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -left-32 -top-32 h-80 w-80 rounded-full bg-brand-blue/20 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-40 right-0 h-96 w-96 rounded-full bg-brand-cyan/10 blur-3xl" aria-hidden="true"></div>

    <div class="container-page relative grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <a href="{{ route('home') }}" aria-label="{{ \App\Support\Brand::NAME }} — Beranda">
                <x-brand.logo :on-dark="true" height="h-10" :tagline="true" />
            </a>
            <p class="mt-4 max-w-sm text-sm leading-relaxed text-white/65">
                Platform e-commerce dan distribusi bahan kimia serta perlengkapan laboratorium.
                Pesan produk secara online, bayar dengan aman, dan pantau status pengiriman dari satu tempat.
            </p>
        </div>

        <div class="lg:col-span-2">
            <h2 class="text-sm font-semibold uppercase tracking-wider text-white">Navigasi</h2>
            <ul class="mt-4 space-y-2.5 text-sm">
                <li><a href="{{ route('home') }}" class="hover:text-brand-cyan">Beranda</a></li>
                <li><a href="{{ route('produk.index') }}" class="hover:text-brand-cyan">Produk</a></li>
                <li><a href="{{ route('berita.index') }}" class="hover:text-brand-cyan">Artikel</a></li>
                <li><a href="{{ route('home') }}#tentang" class="hover:text-brand-cyan">Tentang Kami</a></li>
                <li><a href="{{ route('toko.index') }}" class="hover:text-brand-cyan">Kontak &amp; Lokasi</a></li>
            </ul>
        </div>

        <div class="lg:col-span-2">
            <h2 class="text-sm font-semibold uppercase tracking-wider text-white">Akun</h2>
            <ul class="mt-4 space-y-2.5 text-sm">
                @auth
                    <li><a href="{{ route('akun.dashboard') }}" class="hover:text-brand-cyan">Dashboard Saya</a></li>
                    <li><a href="{{ route('order.riwayat') }}" class="hover:text-brand-cyan">Riwayat Pesanan</a></li>
                    <li><a href="{{ route('cart.index') }}" class="hover:text-brand-cyan">Keranjang</a></li>
                    <li><a href="{{ route('profile.edit') }}" class="hover:text-brand-cyan">Profil</a></li>
                @else
                    <li><a href="{{ route('login') }}" class="hover:text-brand-cyan">Masuk</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-brand-cyan">Daftar Akun</a></li>
                @endauth
            </ul>
        </div>

        <div class="lg:col-span-4">
            <h2 class="text-sm font-semibold uppercase tracking-wider text-white">Kontak</h2>
            @if ($footerStore)
                <ul class="mt-4 space-y-3 text-sm">
                    <li class="flex gap-3">
                        <x-heroicon-o-building-storefront class="mt-0.5 h-5 w-5 shrink-0 text-brand-cyan" />
                        <span><span class="font-semibold text-white">{{ $footerStore->nama_toko }}</span><br>{{ $footerStore->alamat }}, {{ $footerStore->kota }}@if($footerStore->provinsi), {{ $footerStore->provinsi }}@endif</span>
                    </li>
                    @if ($footerStore->telepon)
                        <li class="flex gap-3">
                            <x-heroicon-o-phone class="mt-0.5 h-5 w-5 shrink-0 text-brand-cyan" />
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $footerStore->telepon) }}" class="hover:text-brand-cyan">{{ $footerStore->telepon }}</a>
                        </li>
                    @endif
                    @if ($footerStore->jam_operasional)
                        <li class="flex gap-3">
                            <x-heroicon-o-clock class="mt-0.5 h-5 w-5 shrink-0 text-brand-cyan" />
                            <span>{{ $footerStore->jam_operasional }}</span>
                        </li>
                    @endif
                </ul>
            @else
                <p class="mt-4 text-sm text-white/60">Informasi kontak akan segera tersedia.</p>
            @endif
            <a href="{{ route('toko.index') }}" class="btn btn-outline-light btn-sm mt-5">
                <x-heroicon-o-map-pin /> Lihat semua lokasi
            </a>
        </div>
    </div>

    <div class="relative border-t border-white/10">
        <div class="container-page flex flex-col gap-2 py-5 text-xs text-white/55 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ \App\Support\Brand::NAME }} — {{ \App\Support\Brand::TAGLINE }}. Hak cipta dilindungi.</p>
            <p>Pembayaran diproses dengan aman melalui Midtrans.</p>
        </div>
    </div>
</footer>
