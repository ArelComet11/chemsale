<?php

return [
    /*
    | Pesanan 'pending' yang TIDAK PERNAH membuka pembayaran Midtrans akan dibatalkan
    | otomatis setelah sekian jam, lalu stoknya dikembalikan.
    | (Pesanan yang sudah membuka Snap dibatalkan oleh webhook 'expire' dari Midtrans.)
    | Jalankan scheduler: `php artisan schedule:run` via cron/Task Scheduler setiap menit.
    */
    'pending_expire_hours' => (int) env('ORDER_PENDING_EXPIRE_HOURS', 24),
];
