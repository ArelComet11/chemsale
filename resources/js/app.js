/**
 * ChemSale — interaksi website customer.
 * Ringan & tanpa library tambahan selain Alpine.js (sudah ada di project).
 *
 *  - Alpine store: theme (dark mode), toast
 *  - Scroll reveal via IntersectionObserver ([data-reveal], [data-reveal-stagger])
 *  - Page loader & progress bar saat navigasi / submit form
 *  - Tombol loading otomatis pada form ([data-loading-on-submit])
 *  - Number counter ([data-count-to])
 *
 * Semua animasi menghormati prefers-reduced-motion.
 */
import Alpine from 'alpinejs';

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ------------------------------------------------------------------ */
/* Theme (dark mode)                                                   */
/* ------------------------------------------------------------------ */
document.addEventListener('alpine:init', () => {
    Alpine.store('theme', {
        dark: document.documentElement.classList.contains('dark'),
        toggle() {
            this.dark = !this.dark;
            document.documentElement.classList.toggle('dark', this.dark);
            try {
                localStorage.setItem('cs-theme', this.dark ? 'dark' : 'light');
            } catch (e) {
                /* storage tidak tersedia — abaikan */
            }
        },
    });

    Alpine.store('toast', {
        items: [],
        push(message, type = 'success', timeout = 4200) {
            const id = Date.now() + Math.random();
            this.items.push({ id, message, type });
            setTimeout(() => this.dismiss(id), timeout);
        },
        dismiss(id) {
            this.items = this.items.filter((t) => t.id !== id);
        },
    });

    /* Debounce helper untuk pencarian interaktif */
    Alpine.data('autoSubmit', (delay = 500) => ({
        timer: null,
        queue() {
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.$el.closest('form')?.requestSubmit(), delay);
        },
    }));

    /* Input jumlah (+/-) */
    Alpine.data('qtyInput', (value = 1, min = 1, max = 9999) => ({
        qty: Number(value) || min,
        min: Number(min),
        max: Number(max),
        inc() { this.qty = Math.min(this.max, this.qty + 1); },
        dec() { this.qty = Math.max(this.min, this.qty - 1); },
        clamp() { this.qty = Math.min(this.max, Math.max(this.min, Number(this.qty) || this.min)); },
        // Kirim form induk setelah pengguna berhenti mengubah jumlah (dipakai di keranjang).
        submitLater(delay = 650) {
            clearTimeout(this._t);
            this._t = setTimeout(() => this.$el.closest('form')?.requestSubmit(), delay);
        },
    }));
});

window.Alpine = Alpine;
Alpine.start();

/* ------------------------------------------------------------------ */
/* Scroll reveal                                                       */
/* ------------------------------------------------------------------ */
function initReveal() {
    // Stagger: anak langsung dari [data-reveal-stagger] mendapat delay bertahap.
    document.querySelectorAll('[data-reveal-stagger]').forEach((group) => {
        const step = Number(group.dataset.revealStagger) || 70;
        Array.from(group.children).forEach((child, i) => {
            if (!child.hasAttribute('data-reveal')) child.setAttribute('data-reveal', '');
            child.style.setProperty('--reveal-delay', `${Math.min(i, 8) * step}ms`);
        });
    });

    const items = document.querySelectorAll('[data-reveal]');
    if (!items.length || reduceMotion || !('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    document.documentElement.classList.add('cs-reveal');

    const revealInView = (observer) => {
        const thresholdY = window.innerHeight + 40;
        items.forEach((el) => {
            if (el.classList.contains('is-visible')) return;
            if (el.getBoundingClientRect().top <= thresholdY) {
                el.classList.add('is-visible');
                observer?.unobserve(el);
            }
        });
    };

    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting || entry.boundingClientRect.top <= window.innerHeight) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        },
        { rootMargin: '0px 0px 40px 0px', threshold: 0.01 },
    );
    items.forEach((el) => io.observe(el));

    // Pastikan elemen yang sudah tampak saat awal render langsung terbuka meski IO tertunda.
    requestAnimationFrame(() => revealInView(io));
    setTimeout(() => revealInView(io), 600);
}

/* ------------------------------------------------------------------ */
/* Number counter                                                      */
/* ------------------------------------------------------------------ */
function initCounters() {
    const els = document.querySelectorAll('[data-count-to]');
    const format = (n, el) => {
        const prefix = el.dataset.countPrefix || '';
        return prefix + Math.round(n).toLocaleString('id-ID');
    };
    const run = (el) => {
        const target = Number(el.dataset.countTo) || 0;
        if (reduceMotion || target === 0) {
            el.textContent = format(target, el);
            return;
        }
        const duration = 1100;
        const start = performance.now();
        const tick = (now) => {
            const p = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - p, 3);
            el.textContent = format(target * eased, el);
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };

    if (!('IntersectionObserver' in window)) {
        els.forEach(run);
        return;
    }
    const io = new IntersectionObserver((entries) => {
        entries.forEach((e) => {
            if (e.isIntersecting) {
                run(e.target);
                io.unobserve(e.target);
            }
        });
    });
    els.forEach((el) => io.observe(el));
}

/* ------------------------------------------------------------------ */
/* Loader, progress bar, tombol loading                                 */
/* ------------------------------------------------------------------ */
function startProgress() {
    const bar = document.getElementById('cs-progress');
    if (!bar) return;
    bar.style.opacity = '1';
    bar.style.width = '35%';
    setTimeout(() => (bar.style.width = '70%'), 250);
    setTimeout(() => (bar.style.width = '88%'), 900);
}

function initLoaders() {
    const loader = document.getElementById('cs-loader');
    if (loader) loader.classList.remove('is-active');

    // Progress bar saat berpindah halaman via link internal.
    document.addEventListener('click', (e) => {
        const a = e.target.closest('a[href]');
        if (!a || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
        if (a.target === '_blank' || a.hasAttribute('download') || a.dataset.noProgress !== undefined) return;
        const url = new URL(a.href, location.href);
        if (url.origin !== location.origin || url.hash && url.pathname === location.pathname) return;
        startProgress();
    });

    // Form: progress bar + spinner pada tombol submit.
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (e.defaultPrevented || form.dataset.noProgress !== undefined) return;
        startProgress();
        const btn = e.submitter || form.querySelector('[type="submit"]');
        if (btn && form.hasAttribute('data-loading-on-submit')) {
            btn.setAttribute('data-loading', '');
            btn.setAttribute('aria-busy', 'true');
            // cegah double submit
            setTimeout(() => (btn.disabled = true), 0);
        }
        // Skeleton katalog saat filter dikirim
        const target = form.dataset.skeletonTarget && document.querySelector(form.dataset.skeletonTarget);
        if (target) target.setAttribute('data-loading', '');
    });

    // Saat kembali via tombol Back (bfcache), reset state.
    window.addEventListener('pageshow', (e) => {
        if (!e.persisted) return;
        const bar = document.getElementById('cs-progress');
        if (bar) { bar.style.width = '0'; bar.style.opacity = '0'; }
        document.querySelectorAll('[data-loading]').forEach((el) => {
            el.removeAttribute('data-loading');
            el.disabled = false;
        });
    });
}

/* ------------------------------------------------------------------ */
/* Boot                                                                */
/* ------------------------------------------------------------------ */
function boot() {
    document.documentElement.classList.remove('no-js');
    initReveal();
    initCounters();
    initLoaders();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
