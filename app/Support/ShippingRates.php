<?php

namespace App\Support;

class ShippingRates
{
    /**
     * @return array<string, array{label: string, rate: int}>
     */
    public static function couriers(): array
    {
        return config('shipping.couriers', []);
    }

    public static function exists(?string $courier): bool
    {
        return $courier !== null && array_key_exists($courier, static::couriers());
    }

    /** Ongkos kirim untuk kurir terpilih (0 bila kurir tidak dikenal / tidak diisi). */
    public static function for(?string $courier): float
    {
        return static::exists($courier)
            ? (float) static::couriers()[$courier]['rate']
            : 0.0;
    }
}
