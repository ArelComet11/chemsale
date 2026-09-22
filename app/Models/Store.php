<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_toko',
        'alamat',
        'kota',
        'provinsi',
        'telepon',
        'jam_operasional',
        'latitude',
        'longitude',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'is_active' => 'boolean',
        ];
    }

    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * URL embed Google Maps tanpa perlu API key (pakai format "q=lat,lng").
     * Dipakai langsung di src="" pada <iframe>.
     */
    public function mapsEmbedUrl(): string
    {
        return "https://www.google.com/maps?q={$this->latitude},{$this->longitude}&output=embed";
    }

    /**
     * Link "buka di Google Maps" untuk tombol arah/navigasi.
     */
    public function mapsDirectionUrl(): string
    {
        return "https://www.google.com/maps/dir/?api=1&destination={$this->latitude},{$this->longitude}";
    }
}
