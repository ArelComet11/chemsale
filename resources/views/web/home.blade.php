@extends('layouts.web')

@section('content')
{{-- ================= HERO ================= --}}
<section class="relative overflow-hidden bg-brand-gradient text-white">
    <div class="pointer-events-none absolute inset-0 bg-grid" aria-hidden="true"></div>
    <div class="pointer-events-none absolute inset-0 bg-hex opacity-70" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-40 top-10 h-[28rem] w-[28rem] rounded-full bg-brand-cyan/25 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -left-20 bottom-0 h-72 w-72 rounded-full bg-brand-blue/30 blur-3xl" aria-hidden="true"></div>

    <div class="container-page relative grid items-center gap-10 py-14 sm:py-20 lg:grid-cols-12 lg:py-24">
        <div class="lg:col-span-6 xl:col-span-6">
            <span class="inline-flex animate-fade-up items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.14em] text-white/90 backdrop-blur">
                <x-heroicon-m-beaker class="h-4 w-4 text-brand-cyan" /> {{ \App\Support\Brand::TAGLINE }}
            </span>
            <h1 class="mt-5 animate-fade-up font-display text-display-md text-white [animation-delay:80ms] sm:text-display-lg xl:text-display-xl">
                Pengadaan bahan kimia &amp; laboratorium, <span class="text-gradient">lebih cerdas bersama Molecora</span>
            </h1>
            <p class="mt-5 max-w-xl animate-fade-up text-base text-white/75 [animation-delay:160ms] sm:text-lg">
                {{ \App\Support\Brand::NAME }} membantu laboratorium, industri, dan institusi menemukan bahan kimia serta
                perlengkapan laboratorium dengan informasi produk yang terstruktur, harga transparan, dan transaksi yang mudah.
            </p>
            <div class="mt-8 flex animate-fade-up flex-wrap gap-3 [animation-delay:240ms]">
                <a href="{{ route('produk.index') }}" class="btn btn-light btn-lg">
                    <x-heroicon-o-squares-2x2 /> Jelajahi Produk
                </a>
                <a href="{{ route('toko.index') }}" class="btn btn-outline-light btn-lg">
                    <x-heroicon-o-chat-bubble-left-right /> Hubungi Kami
                </a>
            </div>

            <dl class="mt-10 grid max-w-lg animate-fade-up grid-cols-3 gap-4 border-t border-white/15 pt-6 [animation-delay:320ms]">
                <div>
                    <dt class="text-xs text-white/60">Produk aktif</dt>
                    <dd class="mt-1 font-display text-2xl font-extrabold sm:text-3xl" data-count-to="{{ $stats['produk'] }}">{{ number_format($stats['produk'], 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-white/60">Kategori</dt>
                    <dd class="mt-1 font-display text-2xl font-extrabold sm:text-3xl" data-count-to="{{ $stats['kategori'] }}">{{ $stats['kategori'] }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-white/60">Lokasi toko</dt>
                    <dd class="mt-1 font-display text-2xl font-extrabold sm:text-3xl" data-count-to="{{ $stats['toko'] }}">{{ $stats['toko'] }}</dd>
                </div>
            </dl>
        </div>

        <div class="relative hidden animate-fade-in [animation-delay:200ms] sm:block lg:col-span-6">
            <div class="mx-auto max-w-lg lg:max-w-none">
                @include('partials.hero-illustration')
            </div>
        </div>
    </div>

    {{-- Lengkung bawah --}}
    <svg class="relative -mb-px block h-10 w-full text-canvas sm:h-14" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor" d="M0 80h1440V18C1200 70 960 80 720 56 480 32 240 6 0 30z"/>
    </svg>
</section>

{{-- ================= KEUNGGULAN ================= --}}
<section class="container-page relative z-10 -mt-4">
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4" data-reveal-stagger="80">
        @foreach ([
            ['icon' => 'heroicon-o-document-text', 'title' => 'Informasi produk terstruktur', 'text' => 'Kode produk, satuan, deskripsi, dan spesifikasi tersaji rapi di setiap halaman produk.'],
            ['icon' => 'heroicon-o-banknotes', 'title' => 'Harga transparan', 'text' => 'Harga per satuan tampil jelas sebelum Anda menambahkan produk ke keranjang.'],
            ['icon' => 'heroicon-o-credit-card', 'title' => 'Pembayaran aman', 'text' => 'Transaksi diproses melalui gerbang pembayaran Midtrans dengan berbagai metode.'],
            ['icon' => 'heroicon-o-truck', 'title' => 'Status pesanan real-time', 'text' => 'Pantau pesanan dari pembayaran, pengemasan, hingga pengiriman di dashboard Anda.'],
        ] as $f)
            <div class="card card-hover card-body">
                <div class="stat-icon bg-brand-ice text-brand-blue dark:bg-accent-soft dark:text-accent">
                    <x-dynamic-component :component="$f['icon']" />
                </div>
                <h2 class="mt-4 text-base">{{ $f['title'] }}</h2>
                <p class="mt-1.5 text-sm text-ink-muted">{{ $f['text'] }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- ================= KATEGORI ================= --}}
@if ($categories->isNotEmpty())
<section class="section">
    <div class="container-page">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between" data-reveal>
            <div>
                <span class="eyebrow">Kategori</span>
                <h2 class="section-title mt-3">Temukan produk sesuai kebutuhan</h2>
                <p class="section-lead">Telusuri katalog berdasarkan kategori produk.</p>
            </div>
            <a href="{{ route('produk.index') }}" class="btn btn-secondary">Semua produk <x-heroicon-m-arrow-right /></a>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6" data-reveal-stagger="50">
            @foreach ($categories as $cat)
                <a href="{{ route('produk.index', ['category_id' => $cat->id]) }}"
                   class="card card-hover group flex flex-col items-start gap-3 p-4">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-ice text-brand-blue transition duration-250 group-hover:bg-brand-gradient-soft group-hover:text-white dark:bg-accent-soft dark:text-accent">
                        <x-heroicon-o-beaker class="h-6 w-6" />
                    </span>
                    <span class="font-display text-sm font-bold leading-snug text-heading">{{ $cat->nama_kategori }}</span>
                    <span class="text-xs text-ink-muted">{{ $cat->products_count }} produk</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ================= PRODUK TERBARU ================= --}}
<section class="section {{ $categories->isNotEmpty() ? 'pt-0 sm:pt-0' : '' }}">
    <div class="container-page">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between" data-reveal>
            <div>
                <span class="eyebrow">Produk Terbaru</span>
                <h2 class="section-title mt-3">Baru masuk katalog</h2>
            </div>
            <a href="{{ route('produk.index') }}" class="btn btn-secondary">Lihat katalog <x-heroicon-m-arrow-right /></a>
        </div>

        @if ($produkTerbaru->isNotEmpty())
            <div class="mt-8 grid grid-cols-1 gap-4 xs:grid-cols-2 lg:grid-cols-4" data-reveal-stagger="70">
                @foreach ($produkTerbaru as $p)
                    <x-ui.product-card :product="$p" />
                @endforeach
            </div>
        @else
            <x-ui.empty-state class="mt-8" title="Belum ada produk" icon="heroicon-o-cube">
                Produk akan tampil di sini setelah ditambahkan melalui panel admin.
            </x-ui.empty-state>
        @endif
    </div>
</section>

{{-- ================= PRODUK POPULER ================= --}}
@if ($produkPopuler->isNotEmpty())
<section class="section bg-surface">
    <div class="container-page">
        <div data-reveal>
            <span class="eyebrow"><x-heroicon-m-star class="h-3.5 w-3.5" /> Populer</span>
            <h2 class="section-title mt-3">Produk pilihan pelanggan</h2>
        </div>
        <div class="mt-8 grid grid-cols-1 gap-4 xs:grid-cols-2 lg:grid-cols-4" data-reveal-stagger="70">
            @foreach ($produkPopuler as $p)
                <x-ui.product-card :product="$p" />
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ================= TENTANG KAMI ================= --}}
<section id="tentang" class="section">
    <div class="container-page grid items-center gap-10 lg:grid-cols-2">
        <div data-reveal>
            <span class="eyebrow">Tentang {{ \App\Support\Brand::NAME }}</span>
            <h2 class="section-title mt-3">{{ \App\Support\Brand::NAME }} — {{ \App\Support\Brand::TAGLINE }}</h2>
            <p class="mt-4 text-ink-muted">
                Molecora merupakan platform e-commerce dan distribusi bahan kimia serta perlengkapan laboratorium yang
                mengutamakan kemudahan transaksi, kepercayaan, profesionalisme, dan teknologi. Katalog produk, pemesanan,
                pembayaran, dan pelacakan pesanan tersedia dalam satu tempat.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('produk.index') }}" class="btn btn-navy">Mulai belanja</a>
                <a href="{{ route('toko.index') }}" class="btn btn-secondary">Kunjungi toko kami</a>
            </div>
        </div>

        <ol class="relative grid gap-4 sm:grid-cols-2" data-reveal-stagger="90">
            @foreach ([
                ['n' => '01', 'title' => 'Pilih produk', 'text' => 'Cari dan bandingkan produk dari katalog berdasarkan kategori.'],
                ['n' => '02', 'title' => 'Checkout', 'text' => 'Masukkan alamat pengiriman dan pilih kurir.'],
                ['n' => '03', 'title' => 'Bayar', 'text' => 'Selesaikan pembayaran dengan aman melalui Midtrans.'],
                ['n' => '04', 'title' => 'Pantau pesanan', 'text' => 'Lihat status pengemasan dan pengiriman di dashboard.'],
            ] as $step)
                <li class="card card-body">
                    <span class="font-display text-sm font-extrabold text-brand-cyan">{{ $step['n'] }}</span>
                    <h3 class="mt-2 text-base">{{ $step['title'] }}</h3>
                    <p class="mt-1 text-sm text-ink-muted">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- ================= ARTIKEL ================= --}}
@if ($beritaTerbaru->isNotEmpty())
<section class="section bg-surface">
    <div class="container-page">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between" data-reveal>
            <div>
                <span class="eyebrow">Artikel</span>
                <h2 class="section-title mt-3">Berita &amp; wawasan terbaru</h2>
            </div>
            <a href="{{ route('berita.index') }}" class="btn btn-secondary">Semua artikel <x-heroicon-m-arrow-right /></a>
        </div>
        <div class="mt-8 grid gap-5 md:grid-cols-3" data-reveal-stagger="80">
            @foreach ($beritaTerbaru as $b)
                @include('web.partials.article-card', ['article' => $b])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ================= TOKO ================= --}}
@if ($toko)
<section class="section">
    <div class="container-page">
        <div class="card grid overflow-hidden lg:grid-cols-5" data-reveal>
            <div class="h-64 bg-surface-2 lg:col-span-3 lg:h-auto lg:min-h-[20rem]">
                <iframe title="Peta lokasi {{ $toko->nama_toko }}" class="h-full w-full border-0" src="{{ $toko->mapsEmbedUrl() }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="flex flex-col justify-center p-6 sm:p-8 lg:col-span-2">
                <span class="eyebrow w-fit">Toko Offline</span>
                <h2 class="mt-3 text-2xl">{{ $toko->nama_toko }}</h2>
                <ul class="mt-4 space-y-3 text-sm text-ink">
                    <li class="flex gap-3"><x-heroicon-o-map-pin class="h-5 w-5 shrink-0 text-brand-blue dark:text-accent" /> {{ $toko->alamat }}, {{ $toko->kota }}</li>
                    @if ($toko->jam_operasional)
                        <li class="flex gap-3"><x-heroicon-o-clock class="h-5 w-5 shrink-0 text-brand-blue dark:text-accent" /> {{ $toko->jam_operasional }}</li>
                    @endif
                    @if ($toko->telepon)
                        <li class="flex gap-3"><x-heroicon-o-phone class="h-5 w-5 shrink-0 text-brand-blue dark:text-accent" /> {{ $toko->telepon }}</li>
                    @endif
                </ul>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ $toko->mapsDirectionUrl() }}" target="_blank" rel="noopener" class="btn btn-primary"><x-heroicon-o-map /> Petunjuk arah</a>
                    <a href="{{ route('toko.index') }}" class="btn btn-secondary">Semua lokasi</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- ================= CTA ================= --}}
@guest
<section class="container-page">
    <div class="relative overflow-hidden rounded-3xl bg-brand-gradient px-6 py-12 text-center text-white sm:px-12" data-reveal>
        <div class="pointer-events-none absolute inset-0 bg-hex opacity-60" aria-hidden="true"></div>
        <div class="relative">
            <h2 class="text-2xl text-white sm:text-3xl">Siap memesan bahan kimia?</h2>
            <p class="mx-auto mt-3 max-w-xl text-white/75">Buat akun gratis untuk menyimpan keranjang, melakukan checkout, dan memantau seluruh pesanan Anda.</p>
            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <a href="{{ route('register') }}" class="btn btn-light btn-lg">Daftar sekarang</a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">Saya sudah punya akun</a>
            </div>
        </div>
    </div>
</section>
@endguest
@endsection
