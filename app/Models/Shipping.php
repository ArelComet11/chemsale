<?php

namespace App\Models;

use Database\Factories\ShippingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipping extends Model
{
    /** @use HasFactory<ShippingFactory> */
    use HasFactory;

    protected $table = 'shipping';

    protected $fillable = [
        'order_id',
        'alamat',
        'kota',
        'provinsi',
        'kode_pos',
        'kurir',
        'resi',
        'dikirim_at',
        'diterima_at',
    ];

    protected function casts(): array
    {
        return [
            'dikirim_at' => 'datetime',
            'diterima_at' => 'datetime',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
