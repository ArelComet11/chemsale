<?php

namespace App\Models;

use Database\Factories\CustomerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    /** @use HasFactory<CustomerFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama',
        'email',
        'telepon',
        'alamat',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Total transaksi berhasil (untuk kolom "Jumlah Pembelian" di menu Customer).
     */
    public function getJumlahPembelianAttribute(): int
    {
        return $this->orders()->where('status', '!=', 'dibatalkan')->count();
    }

    /**
     * Total belanja akumulatif dari order yang sudah "selesai"/"paid" ke atas.
     */
    public function getTotalBelanjaAttribute(): float
    {
        return (float) $this->orders()
            ->whereIn('status', ['paid', 'packing', 'dikirim', 'selesai'])
            ->sum('total');
    }
}
