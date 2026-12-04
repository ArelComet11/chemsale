<?php

namespace App\Support;

/**
 * Lokasi aset logo resmi ChemSale.
 *
 * Letakkan file logo resmi di public/images/brand/ dengan nama berikut
 * (format .svg diutamakan, .png / .webp juga didukung):
 *
 *   chemsale-logo        → logo horizontal untuk background terang (navbar, footer, login)
 *   chemsale-logo-light  → logo horizontal untuk background gelap (hero, dark mode, sidebar gelap)
 *   chemsale-mark        → simbol saja (favicon, sidebar collapsed, loader)
 *
 * Selama file belum tersedia, komponen <x-brand.logo> menampilkan teks "ChemSale"
 * sebagai pengganti sementara — tidak membuat simbol/logo baru.
 */
class Brand
{
    public const DIR = 'images/brand';

    public const EXTENSIONS = ['svg', 'png', 'webp'];

    /** @var array<string, string|null> */
    protected static array $cache = [];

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
            ? (static::asset('chemsale-logo-light') ?? static::asset('chemsale-logo'))
            : static::asset('chemsale-logo');
    }

    public static function mark(): ?string
    {
        return static::asset('chemsale-mark');
    }

    public static function favicon(): string
    {
        return static::mark() ?? asset('favicon.ico');
    }
}
