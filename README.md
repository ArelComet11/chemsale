# MOLECORA

**Chemical & Laboratory Supplies** — platform e-commerce dan distribusi bahan kimia serta perlengkapan laboratorium.

- **Website pelanggan**: Laravel Blade + Tailwind CSS v3 + Alpine.js (design system MOLECORA)
- **Panel admin**: Filament 5 di `/admin`, bertema MOLECORA (navy & cyan)
- **API mobile (Flutter)**: Laravel Sanctum di `/api/*`
- **Pembayaran**: Midtrans Snap (+ webhook `/api/payment/callback`)
- **Hak akses**: Spatie Laravel Permission (admin, staff, customer)

## Kebutuhan

PHP **8.4+** (Symfony 8 / Laravel 13), Composer, Node.js 20+, MySQL. Di Laragon: pilih PHP 8.4 lewat klik kanan tray → PHP.

## Instalasi (Laragon)

```bash
cd C:\laragon\www\molecora   # atau nama folder project Anda
composer install
npm install
copy .env.example .env      # lalu isi DB_*, MIDTRANS_*, SHIPPING_RATE_*
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
npm run build
```

Buka `http://molecora.test` (website) dan `http://molecora.test/admin` (panel admin).
Laragon membuat domain dari nama folder — bila folder masih bernama `chemsale`, alamatnya tetap `http://chemsale.test`
sampai folder diganti namanya (lalu sesuaikan `APP_URL` di `.env`).

| Role     | Email                  | Password |
|----------|------------------------|----------|
| Admin    | admin@molecora.test    | password |
| Staff    | staff@molecora.test    | password |
| Customer | customer@molecora.test | password |

> Database lama yang sudah di-seed tetap memakai akun `@chemsale.test` (seeder tidak membuat akun ganda).

> `public/build` di paket ini sudah berisi hasil build terbaru, tetapi tetap jalankan `npm run build`
> setiap kali mengubah file Blade, `resources/css/app.css`, atau `resources/js/app.js`.

## Logo resmi

Letakkan file logo di `public/images/brand/` (lihat `README.txt` di folder itu):

| File                      | Dipakai untuk                                     |
|---------------------------|---------------------------------------------------|
| `molecora-logo.svg`       | Navbar, login, topbar admin (background terang)   |
| `molecora-logo-light.svg` | Footer, panel login, sidebar admin, dark mode     |
| `molecora-mark.svg`       | Favicon, apple-touch-icon, loader                 |
| `molecora-logo.png`       | (opsional) Header email & PDF — keduanya butuh PNG |
| `molecora-og.png`         | (opsional) Gambar pratinjau tautan 1200×630       |

Format `.png`/`.webp` juga didukung untuk logo web. Selama file belum ada, tampil teks "MOLECORA" sebagai placeholder.
Nama, tagline, dan deskripsi brand dipusatkan di `app/Support/Brand.php`.

## Konfigurasi penting (`.env`)

```env
APP_NAME=MOLECORA            # dipakai di email, judul notifikasi, nama pengirim
MIDTRANS_SERVER_KEY=...
MIDTRANS_CLIENT_KEY=...
MIDTRANS_IS_PRODUCTION=false

# Ongkos kirim dihitung di server per kurir (lihat config/shipping.php)
SHIPPING_RATE_JNE=25000
SHIPPING_RATE_JNT=23000
SHIPPING_RATE_SICEPAT=22000

# Pesanan pending tanpa pembayaran dibatalkan otomatis setelah N jam
ORDER_PENDING_EXPIRE_HOURS=24
```

## Scheduler

Pembatalan otomatis pesanan kedaluwarsa (`orders:expire-pending`, tiap jam) butuh scheduler:

- Server Linux (cron): `* * * * * cd /path/molecora && php artisan schedule:run >> /dev/null 2>&1`
- Lokal: `php artisan schedule:work`

## Struktur design system

| Lokasi | Isi |
|---|---|
| `tailwind.config.js` | Token warna, font (Plus Jakarta Sans & Inter), radius, shadow, animasi |
| `resources/css/app.css` | CSS variable (light/dark), komponen: `.btn`, `.card`, `.badge`, `.input`, `.table`, skeleton, reveal |
| `resources/js/app.js` | Alpine store tema & toast, scroll reveal, counter, loader & progress bar |
| `resources/views/components/ui/*` | Komponen Blade: product-card, status-badge, stock-badge, price, empty-state, page-header, flash, field-error |
| `resources/views/components/brand/logo.blade.php` | Logo (horizontal / mark, terang / gelap) |
| `resources/views/partials/*` | Navbar, footer, loader, aset `<head>`, ilustrasi hero |
| `public/css/molecora-admin.css` | Tema Filament (dimuat lewat render hook, tanpa build) |

## Test

```bash
php artisan test
php artisan test --filter=Molecora
```

## Migrasi brand ChemSale → MOLECORA (database lama)

`php artisan migrate` menjalankan `2026_12_05_000000_rebrand_chemsale_text_to_molecora`, yang mengganti
teks "ChemSale" di nama toko dan judul/ringkasan/isi artikel. Slug/URL, struktur tabel, transaksi, pelanggan,
dan akun tidak diubah. Nilai lama disimpan di tabel `brand_rebrand_backups`, jadi `php artisan migrate:rollback`
mengembalikannya persis seperti semula.
