<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

    public const STATUS_PACKING = 'packing';

    public const STATUS_DIKIRIM = 'dikirim';

    public const STATUS_SELESAI = 'selesai';

    public const STATUS_DIBATALKAN = 'dibatalkan';

    protected $fillable = [
        'invoice',
        'customer_id',
        'tanggal',
        'subtotal',
        'ongkir',
        'total',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'datetime',
            'subtotal' => 'decimal:2',
            'ongkir' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->invoice)) {
                $order->invoice = static::generateInvoice();
            }
        });
    }

    /**
     * Format invoice: INV-2026-07-0001 (reset urut per bulan).
     * PENTING: pakai strip (-), BUKAN slash (/) — karena invoice ini dipakai sebagai
     * segmen URL lewat route model binding {order:invoice}. Kalau pakai slash,
     * Laravel akan membaca tiap slash sebagai pemisah segmen URL baru dan
     * menyebabkan 404 Not Found.
     */
    public static function generateInvoice(): string
    {
        $prefix = 'INV-'.now()->format('Y-m').'-';
        $last = static::where('invoice', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('invoice');

        $urut = $last ? ((int) Str::afterLast($last, '-')) + 1 : 1;

        return $prefix.str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment()
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function shipping()
    {
        return $this->hasOne(Shipping::class);
    }

    public function scopeStatus($query, ?string $status)
    {
        return $status ? $query->where('status', $status) : $query;
    }
}
