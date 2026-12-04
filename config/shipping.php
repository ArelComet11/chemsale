<?php

/*
|--------------------------------------------------------------------------
| Tarif Pengiriman
|--------------------------------------------------------------------------
| Ongkos kirim kini DIHITUNG DI SERVER berdasarkan kurir yang dipilih,
| bukan diisi sendiri oleh pelanggan (sebelumnya pelanggan bisa mengisi 0).
|
| Atur tarif flat per kurir lewat .env, contoh:
|   SHIPPING_RATE_JNE=25000
|   SHIPPING_RATE_JNT=23000
|   SHIPPING_RATE_SICEPAT=22000
|
| Nilai default 0 menjaga perilaku lama (ongkir 0) sampai tarif diisi.
| Untuk tarif per kota/berat, ganti App\Support\ShippingRates::for().
*/

return [
    'couriers' => [
        'JNE' => [
            'label' => 'JNE',
            'rate' => (int) env('SHIPPING_RATE_JNE', 0),
        ],
        'J&T' => [
            'label' => 'J&T Express',
            'rate' => (int) env('SHIPPING_RATE_JNT', 0),
        ],
        'SiCepat' => [
            'label' => 'SiCepat',
            'rate' => (int) env('SHIPPING_RATE_SICEPAT', 0),
        ],
    ],
];
