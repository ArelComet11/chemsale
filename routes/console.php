<?php

use Illuminate\Support\Facades\Schedule;

// Batalkan pesanan pending tanpa pembayaran yang sudah kedaluwarsa (kembalikan stok).
Schedule::command('orders:expire-pending')->hourly()->withoutOverlapping();
