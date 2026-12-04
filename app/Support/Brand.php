<?php

namespace App\Support;

/**
 * Identitas brand MOLECORA — satu sumber untuk nama, tagline, dan aset logo.
 *
 * Letakkan file logo resmi di public/images/brand/ (format .svg diutamakan;
 * .png / .webp juga didukung) dengan nama berikut:
 *
 *   molecora-logo        → logo horizontal untuk background terang (navbar, login, topbar admin)
 *   molecora-logo-light  → logo horizontal versi terang untuk background gelap (footer, sidebar admin, dark mode)
 *   molecora-mark        → simbol/icon saja (favicon, loader, apple-touch-icon)
 *   molecora-og          → gambar Open Graph 1200×630 untuk pratinjau tautan (opsional)
 *
 * Selama file belum tersedia, komponen <x-brand.logo> menampilkan teks "MOLECORA"
 * sebagai placeholder — tidak membuat simbol/logo pengganti.
 */
class Brand
{
    /** Penulisan brand utama (logo, judul, dokumen). */
    public const NAME = 'MOLECORA';

    /** Penulisan untuk kalimat biasa. */
    public const DISPLAY = 'Molecora';

    public const TAGLINE = 'Chemical & Laboratory Supplies';

    public const DESCRIPTION = 'Temukan bahan kimia dan perlengkapan laboratorium di MOLECORA — platform modern untuk pengadaan produk kimia dan peralatan ilmiah.';

    public const THEME_COLOR = '#102A43';

    public const DIR = 'images/brand';

    public const EXTENSIONS = ['svg', 'png', 'webp'];

    /** @var array<string, string|null> */
    protected static array $cache = [];

    /** "MOLECORA | Chemical & Laboratory Supplies" */
    public static function fullTitle(): string
    {
        return static::NAME.' | '.static::TAGLINE;
    }

    public static function asset(string $name): ?string
    {
        if (array_key_exists($name, static::$cache)) {
            return static::$cache[$name];
        }

        foreach (static::EXTENSIONS as $ext) {
            $relative = static::DIR."/{$name}.{$ext}";
            if (is_file(public_path($relative))) {
                return static::$cache[$name] = asset($relative).'?v='.filemtime(public_path($relative));
            }
        }

        return static::$cache[$name] = null;
    }

    /** Logo horizontal; $onDark = true untuk background gelap. */
    public static function logo(bool $onDark = false): ?string
    {
        return $onDark
            ? (static::asset('molecora-logo-light') ?? static::asset('molecora-logo'))
            : static::asset('molecora-logo');
    }

    public static function mark(): ?string
    {
        return static::asset('molecora-mark');
    }

    public static function favicon(): string
    {
        return static::mark() ?? asset('favicon.ico');
    }

    /**
     * Path file lokal untuk dokumen PDF (DomPDF membaca file lokal; PNG paling aman).
     */
    public static function localPath(string $name, array $extensions = ['png', 'jpg']): ?string
    {
        foreach ($extensions as $ext) {
            $path = public_path(static::DIR."/{$name}.{$ext}");
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    /** Gambar pratinjau tautan (Open Graph): molecora-og → logo → null. */
    public static function ogImage(): ?string
    {
        return static::asset('molecora-og') ?? static::logo() ?? static::mark();
    }
}
