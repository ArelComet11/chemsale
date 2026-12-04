<?php

namespace App\Services;

use App\Models\Product;
use App\Models\PurchaseOrder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseOrderService
{
    /**
     * Aturan transisi status Purchase Order yang sah.
     * PO yang sudah 'diterima' atau 'dibatalkan' bersifat final untuk mencegah duplikasi stok.
     */
    public const ALLOWED_TRANSITIONS = [
        'draft' => ['dipesan', 'diterima', 'dibatalkan'],
        'dipesan' => ['diterima', 'dibatalkan'],
        'diterima' => [],
        'dibatalkan' => [],
    ];

    public function create(array $data): PurchaseOrder
    {
        return DB::transaction(function () use ($data) {
            $po = PurchaseOrder::create([
                'supplier_id' => $data['supplier_id'],
                'user_id' => auth()->id(),
                'tanggal' => $data['tanggal'],
                'status' => 'draft',
                'catatan' => $data['catatan'] ?? null,
            ]);

            $this->syncItems($po, $data['items']);
            $po->recalculateTotal();

            return $po->load('items.product', 'supplier');
        });
    }

    public function update(PurchaseOrder $po, array $data): PurchaseOrder
    {
        return DB::transaction(function () use ($po, $data) {
            $lockedPo = PurchaseOrder::lockForUpdate()->findOrFail($po->id);

            if (in_array($lockedPo->status, ['diterima', 'dibatalkan'], true)) {
                throw ValidationException::withMessages([
                    'status' => "PO berstatus '{$lockedPo->status}' tidak dapat diubah lagi.",
                ]);
            }

            $lockedPo->update([
                'supplier_id' => $data['supplier_id'],
                'tanggal' => $data['tanggal'],
                'catatan' => $data['catatan'] ?? null,
            ]);

            $lockedPo->items()->delete();
            $this->syncItems($lockedPo, $data['items']);
            $lockedPo->recalculateTotal();

            return $lockedPo->load('items.product', 'supplier');
        });
    }

    protected function syncItems(PurchaseOrder $po, array $items): void
    {
        foreach ($items as $item) {
            $po->items()->create([
                'product_id' => $item['product_id'],
                'qty' => $item['qty'],
                'harga' => $item['harga'],
                'subtotal' => $item['qty'] * $item['harga'],
            ]);
        }
    }

    /**
     * Ubah status PO secara transaksional dengan row locking.
     * Jika berubah menjadi 'diterima' untuk pertama kalinya, stok produk otomatis ditambah.
     */
    public function updateStatus(PurchaseOrder $po, string $status): PurchaseOrder
    {
        return DB::transaction(function () use ($po, $status) {
            $lockedPo = PurchaseOrder::lockForUpdate()->with('items')->findOrFail($po->id);

            if ($lockedPo->status === $status) {
                return $lockedPo;
            }

            $allowed = self::ALLOWED_TRANSITIONS[$lockedPo->status] ?? [];
            if (! in_array($status, $allowed, true)) {
                throw ValidationException::withMessages([
                    'status' => "Transisi status PO dari '{$lockedPo->status}' ke '{$status}' tidak diizinkan.",
                ]);
            }

            if ($status === 'diterima') {
                if ($lockedPo->items->isEmpty()) {
                    throw ValidationException::withMessages([
                        'items' => 'PO tidak dapat diterima karena belum memiliki item produk.',
                    ]);
                }

                foreach ($lockedPo->items as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item->product_id);
                    $product->increment('stok', $item->qty);
                }
            }

            $lockedPo->update(['status' => $status]);

            return $lockedPo->fresh(['items.product', 'supplier']);
        });
    }
}
