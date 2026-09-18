<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'kode_produk',
        'nama_produk',
        'slug',
        'deskripsi',
        'spesifikasi',
        'harga',
        'stok',
        'satuan',
        'gambar',
        'status',
        'is_populer',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok' => 'integer',
            'is_populer' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Product $product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->nama_produk).'-'.Str::random(5);
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function gambarUrl(): string
    {
        // PENTING: fallback ini SENGAJA diarahkan ke aset di server Laravel
        // sendiri (public/images/product-placeholder.png), BUKAN ke layanan
        // pihak ketiga seperti picsum.photos. Ini supaya gambar produk tetap
        // muncul walau device (emulator/HP) tidak punya akses internet
        // keluar sama sekali — cukup bisa menjangkau server lokal ini saja,
        // yang mana sudah pasti bisa karena API lain juga lewat jalur yang sama.
        return $this->gambar
            ? asset('storage/'.$this->gambar)
            : asset('images/product-placeholder.png');
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopeSearch($query, ?string $term)
    {
        return $term
            ? $query->where(function ($q) use ($term) {
                $q->where('nama_produk', 'like', "%{$term}%")
                    ->orWhere('kode_produk', 'like', "%{$term}%")
                    ->orWhere('deskripsi', 'like', "%{$term}%");
            })
            : $query;
    }

    public function scopeKategori($query, ?int $categoryId)
    {
        return $categoryId ? $query->where('category_id', $categoryId) : $query;
    }

    public function scopeTerlaris($query, int $limit = 10)
    {
        return $query->withSum('orderItems as total_terjual', 'qty')
            ->orderByDesc('total_terjual')
            ->limit($limit);
    }
}
