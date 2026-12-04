{{--
    Animasi ringan panel admin:
    - Number counter pada kartu statistik (sekali saat pertama terlihat)
    Menghormati prefers-reduced-motion & aman terhadap re-render Livewire.
--}}
<script>
(function () {
    if (window.__mcAdminBooted) return;
    window.__mcAdminBooted = true;

    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function animate(el) {
        if (el.dataset.mcCounted) return;
        el.dataset.mcCounted = '1';
        var text = (el.textContent || '').trim();
        var match = text.match(/^(\D*?)([\d.]+)(\D*)$/);
        if (reduce || !match) return;
        var prefix = match[1], digits = match[2], suffix = match[3];
        var target = parseInt(digits.replace(/\./g, ''), 10);
        if (!target || target < 2) return;
        var start = performance.now(), duration = 900;
        function tick(now) {
            var p = Math.min(1, (now - start) / duration);
            var eased = 1 - Math.pow(1 - p, 3);
            el.textContent = prefix + Math.round(target * eased).toLocaleString('id-ID') + suffix;
            if (p < 1) requestAnimationFrame(tick); else el.textContent = text;
        }
        requestAnimationFrame(tick);
    }

    function scan() {
        document.querySelectorAll('.fi-wi-stats-overview-stat-value').forEach(animate);
    }

    document.addEventListener('DOMContentLoaded', scan);
    document.addEventListener('livewire:navigated', scan);
    // Widget dimuat lazy oleh Livewire — amati penambahan elemen baru.
    var queued = false;
    new MutationObserver(function () {
        if (queued) return;
        queued = true;
        requestAnimationFrame(function () { queued = false; scan(); });
    }).observe(document.body || document.documentElement, { childList: true, subtree: true });
})();
</script>
