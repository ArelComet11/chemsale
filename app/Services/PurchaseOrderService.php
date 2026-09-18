<?php

namespace App\Services;

use App\Models\Product;
use App\Models\PurchaseOrder;
use Illuminate\Support\Facades\DB;

class PurchaseOrderService
{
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
            $po->update([
                'supplier_id' => $data['supplier_id'],
                'tanggal' => $data['tanggal'],
                'catatan' => $data['catatan'] ?? null,
            ]);

            $po->items()->delete();
            $this->syncItems($po, $data['items']);
            $po->recalculateTotal();

            return $po->load('items.product', 'supplier');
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
     * Ubah status PO. Jika berubah menjadi 'diterima', stok produk otomatis ditambah
     * sesuai qty tiap item (barang benar-benar masuk gudang).
     */
    public function updateStatus(PurchaseOrder $po, string $status): PurchaseOrder
    {
        return DB::transaction(function () use ($po, $status) {
            if ($status === 'diterima' && $po->status !== 'diterima') {
                foreach ($po->items as $item) {
                    Product::whereKey($item->product_id)->increment('stok', $item->qty);
                }
            }

            $po->update(['status' => $status]);

            return $po;
        });
    }
}
