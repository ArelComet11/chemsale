{{-- Layout komponen (<x-app-layout>) — memakai navbar & footer yang sama dengan website --}}
<!DOCTYPE html>
<html lang="id" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#102A43">
    <title>{{ config('app.name', 'ChemSale') }}</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen">
    @include('partials.page-loader')
    @include('partials.navbar')
    <x-ui.flash />

    @isset($header)
        <header class="border-b border-line bg-surface">
            <div class="container-page py-6">{{ $header }}</div>
        </header>
    @endisset

    <main class="cs-page min-h-[60vh]">{{ $slot }}</main>

    @include('partials.footer')
</body>
</html>
