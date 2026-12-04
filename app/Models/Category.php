<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama_kategori',
        'slug',
        'deskripsi',
    ];

    protected static function booted(): void
    {
        static::saving(function (Category $category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->nama_kategori).'-'.Str::random(5);
            }
        });
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Scope pencarian sederhana untuk fitur Searching di menu Kategori.
     */
    public function scopeSearch($query, ?string $term)
    {
        return $term
            ? $query->where('nama_kategori', 'like', "%{$term}%")
            : $query;
    }
}
