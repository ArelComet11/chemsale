<?php

namespace App\Models;

use App\Models\Concerns\HasPublicImage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory, HasPublicImage;

    protected $fillable = [
        'judul',
        'slug',
        'ringkasan',
        'konten',
        'gambar',
        'user_id',
        'tanggal_terbit',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_terbit' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Article $article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->judul).'-'.Str::random(5);
            }
        });
    }

    public function penulis()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeTerbit($query)
    {
        return $query->where('status', 'terbit')
            ->where(function ($q) {
                $q->whereNull('tanggal_terbit')
                    ->orWhere('tanggal_terbit', '<=', now());
            });
    }

    public function scopeSearch($query, ?string $term)
    {
        return $term ? $query->where('judul', 'like', "%{$term}%") : $query;
    }
}
