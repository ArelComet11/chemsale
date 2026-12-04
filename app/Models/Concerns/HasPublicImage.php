<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

trait HasPublicImage
{
    /**
     * Resolve the public URL for the model's `gambar` attribute, falling back to
     * the local placeholder image when missing or absent from public storage.
     */
    public function gambarUrl(): string
    {
        $path = ltrim((string) $this->gambar, '/');

        if ($path === '') {
            return asset('images/product-placeholder.png');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (! Storage::disk('public')->exists($path)) {
            return asset('images/product-placeholder.png');
        }

        return is_file(public_path('storage/'.$path))
            ? asset('storage/'.$path)
            : url('/media/'.$path);
    }
}
