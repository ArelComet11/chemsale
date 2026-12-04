<!DOCTYPE html>
<html lang="id" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.seo')
    <meta name="robots" content="noindex">
    @include('partials.head-assets')
</head>
<body class="min-h-screen">
    @include('partials.page-loader')
    <x-ui.flash />

    <div class="grid min-h-screen lg:grid-cols-2">
        {{-- Panel brand --}}
        <aside class="relative hidden overflow-hidden bg-brand-gradient text-white lg:flex lg:flex-col lg:justify-between lg:p-12">
            <div class="pointer-events-none absolute inset-0 bg-grid" aria-hidden="true"></div>
            <div class="pointer-events-none absolute inset-0 bg-hex opacity-70" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-32 top-1/3 h-96 w-96 rounded-full bg-brand-cyan/25 blur-3xl" aria-hidden="true"></div>

            <a href="{{ route('home') }}" class="relative w-fit" aria-label="{{ \App\Support\Brand::NAME }} — Beranda">
                <x-brand.logo :on-dark="true" height="h-10" :tagline="true" />
            </a>

            <div class="relative mx-auto w-full max-w-md animate-fade-in">
                @include('partials.hero-illustration')
            </div>

            <div class="relative max-w-md">
                <h2 class="font-display text-3xl font-extrabold text-white">Pengadaan bahan kimia, lebih sederhana.</h2>
                <p class="mt-3 text-white/70">Kelola keranjang, pembayaran, dan status pesanan Anda di satu akun {{ \App\Support\Brand::DISPLAY }}.</p>
            </div>
        </aside>

        {{-- Form --}}
        <main class="relative flex flex-col px-5 py-8 sm:px-10">
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="lg:invisible" aria-label="{{ \App\Support\Brand::NAME }} — Beranda"><x-brand.logo height="h-9" /></a>
                <div class="flex items-center gap-1">
                    <a href="{{ route('home') }}" class="btn btn-ghost btn-sm"><x-heroicon-m-arrow-left /> Beranda</a>
                    <button type="button" class="btn btn-ghost btn-icon !h-9 !w-9 !rounded-full" @click="$store.theme.toggle()" x-data aria-label="Ganti tema">
                        <x-heroicon-o-moon class="dark:hidden" />
                        <x-heroicon-o-sun class="hidden dark:block" />
                    </button>
                </div>
            </div>

            <div class="flex flex-1 items-center justify-center py-10">
                <div class="mc-page w-full max-w-md">
                    @hasSection('content')
                        @yield('content')
                    @else
                        {{ $slot ?? '' }}
                    @endif
                </div>
            </div>

            <p class="text-center text-xs text-ink-muted">&copy; {{ date('Y') }} {{ \App\Support\Brand::NAME }} · {{ \App\Support\Brand::TAGLINE }}</p>
        </main>
    </div>
</body>
</html>
