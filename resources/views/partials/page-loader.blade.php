{{--
    Loader halaman: hanya tampil bila halaman butuh > 350 ms untuk siap,
    lalu hilang saat app.js berjalan. Ada pengaman CSS (hilang otomatis setelah 4 dtk).
--}}
<div id="mc-progress" class="mc-progress" aria-hidden="true"></div>
<div id="mc-loader" class="mc-loader" aria-hidden="true">
    <div class="relative grid place-items-center">
        <div class="mc-loader-ring"></div>
        <div class="absolute">
            <x-brand.logo variant="mark" height="h-7" />
        </div>
    </div>
</div>
<script>
    setTimeout(function () {
        if (document.readyState === 'loading') {
            var l = document.getElementById('mc-loader');
            if (l) l.classList.add('is-active');
        }
    }, 350);
</script>
