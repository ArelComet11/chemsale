<!DOCTYPE html>
<html lang="id" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#102A43">
    <meta name="description" content="@yield('meta_description', 'ChemSale — distributor bahan kimia dan perlengkapan laboratorium. Belanja produk kimia secara online dengan pembayaran aman.')">
    <title>@yield('title', 'Beranda') · ChemSale</title>

    @include('partials.head-assets')
</head>
<body class="min-h-screen">
    @include('partials.page-loader')

    <a href="#konten" class="sr-only z-[70] rounded-lg bg-navy px-4 py-2 text-white focus:not-sr-only focus:fixed focus:left-4 focus:top-4">Lewati ke konten</a>

    @include('partials.navbar')

    <x-ui.flash />

    <main id="konten" class="cs-page min-h-[60vh]">
        @if ($errors->any() && ! $__env->hasSection('no_error_summary'))
            <div class="container-page pt-6">
                <div class="alert alert-danger" role="alert">
                    <x-heroicon-o-exclamation-triangle class="text-danger-ink" />
                    <ul class="list-inside list-disc space-y-0.5">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    @include('partials.footer')

    @stack('scripts')
</body>
</html>
