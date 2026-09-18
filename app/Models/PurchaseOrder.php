<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PurchaseOrder extends Model
{
    /** @use HasFactory<\Database\Factories\PurchaseOrderFactory> */
    use HasFactory;

    protected $fillable = [
        'nomor_po',
        'supplier_id',
        'user_id',
        'tanggal',
        'total',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'total' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (PurchaseOrder $po) {
            if (empty($po->nomor_po)) {
                $po->nomor_po = static::generateNomorPo();
            }
        });
    }

    /**
     * Format nomor PO: PO/2026/07/0001 (reset urut per bulan).
     */
    public static function generateNomorPo(): string
    {
        $prefix = 'PO/'.now()->format('Y/m').'/';
        $last = static::where('nomor_po', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('nomor_po');

        $urut = $last ? ((int) Str::afterLast($last, '/')) + 1 : 1;

        return $prefix.str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    /**
     * Recalculate & simpan total dari items — dipanggil dari Service saat item berubah.
     */
    public function recalculateTotal(): void
    {
        $this->update(['total' => $this->items()->sum('subtotal')]);
    }
}
