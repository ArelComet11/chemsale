<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'invoice' => $this->invoice,
            'tanggal' => $this->tanggal->toDateTimeString(),
            'subtotal' => (float) $this->subtotal,
            'ongkir' => (float) $this->ongkir,
            'total' => (float) $this->total,
            'status' => $this->status,
            'items' => $this->items->map(fn ($item) => [
                'product_id' => $item->product_id,
                'nama_produk' => $item->product->nama_produk,
                'qty' => $item->qty,
                'harga' => (float) $item->harga,
                'subtotal' => (float) $item->subtotal,
            ]),
            'shipping' => $this->shipping ? [
                'alamat' => $this->shipping->alamat,
                'kota' => $this->shipping->kota,
                'provinsi' => $this->shipping->provinsi,
                'kurir' => $this->shipping->kurir,
                'resi' => $this->shipping->resi,
            ] : null,
            'payment' => $this->latestPayment ? [
                'status' => $this->latestPayment->status,
                'payment_type' => $this->latestPayment->payment_type,
                'snap_token' => $this->latestPayment->snap_token,
                'paid_at' => $this->latestPayment->paid_at?->toDateTimeString(),
            ] : null,
        ];
    }
}
