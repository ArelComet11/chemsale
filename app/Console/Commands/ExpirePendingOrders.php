<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Membatalkan pesanan 'pending' yang tidak pernah dibayar (belum ada transaksi Midtrans)
 * setelah batas waktu, dan mengembalikan stok yang sudah dipesan saat checkout.
 */
class ExpirePendingOrders extends Command
{
    protected $signature = 'orders:expire-pending {--hours= : Batas umur pesanan dalam jam (default config orders.pending_expire_hours)} {--dry-run : Hanya tampilkan, tanpa membatalkan}';

    protected $description = 'Batalkan pesanan pending tanpa pembayaran yang sudah kedaluwarsa & kembalikan stok';

    public function handle(OrderService $orderService): int
    {
        $hours = (int) ($this->option('hours') ?: config('orders.pending_expire_hours', 24));
        $cutoff = now()->subHours(max(1, $hours));

        $orders = Order::query()
            ->where('status', Order::STATUS_PENDING)
            ->where('tanggal', '<', $cutoff)
            ->whereDoesntHave('payments', fn ($q) => $q->whereNotNull('midtrans_order_id'))
            ->pluck('id');

        if ($orders->isEmpty()) {
            $this->info('Tidak ada pesanan pending yang kedaluwarsa.');

            return self::SUCCESS;
        }

        $cancelled = 0;
        foreach ($orders as $id) {
            if ($this->option('dry-run')) {
                $this->line("[dry-run] Order #{$id} akan dibatalkan.");

                continue;
            }

            DB::transaction(function () use ($id, $orderService, &$cancelled) {
                $order = Order::lockForUpdate()->find($id);
                if (! $order || $order->status !== Order::STATUS_PENDING) {
                    return;
                }

                $orderService->restoreStock($order);
                $order->update(['status' => Order::STATUS_DIBATALKAN]);
                $cancelled++;
            });
        }

        Log::info('[orders:expire-pending] Pesanan kedaluwarsa dibatalkan', ['jumlah' => $cancelled, 'batas_jam' => $hours]);
        $this->info("{$cancelled} pesanan dibatalkan dan stoknya dikembalikan.");

        return self::SUCCESS;
    }
}
