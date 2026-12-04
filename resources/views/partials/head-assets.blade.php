{{-- Aset bersama (font, favicon, tema, Vite) untuk semua layout website --}}
<link rel="icon" href="{{ \App\Support\Brand::favicon() }}">
<link rel="apple-touch-icon" href="{{ \App\Support\Brand::favicon() }}">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

{{-- Terapkan tema sebelum render agar tidak berkedip (FOUC) --}}
<script>
    (function () {
        var d = document.documentElement;
        d.classList.remove('no-js');
        try {
            var t = localStorage.getItem('mc-theme');
            if (t === 'dark' || (!t && window.matchMedia('(prefers-color-scheme: dark)').matches)) d.classList.add('dark');
        } catch (e) {}
    })();
</script>

@vite(['resources/css/app.css', 'resources/js/app.js'])
