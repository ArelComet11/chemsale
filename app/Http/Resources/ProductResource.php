<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category' => [
                'id' => $this->category?->id,
                'nama_kategori' => $this->category?->nama_kategori,
            ],
            'kode_produk' => $this->kode_produk,
            'nama_produk' => $this->nama_produk,
            'slug' => $this->slug,
            'deskripsi' => $this->deskripsi,
            'spesifikasi' => $this->spesifikasi,
            'harga' => (float) $this->harga,
            'stok' => $this->stok,
            'satuan' => $this->satuan,
            'gambar_url' => $this->gambarUrl(),
            'status' => $this->status,
            'is_populer' => $this->is_populer,
        ];
    }
}
