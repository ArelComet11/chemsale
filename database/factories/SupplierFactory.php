<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SupplierFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_supplier' => 'PT '.$this->faker->company(),
            'telepon' => $this->faker->numerify('08##########'),
            'email' => $this->faker->unique()->companyEmail(),
            'alamat' => $this->faker->streetAddress(),
            'kota' => $this->faker->city(),
            'provinsi' => $this->faker->randomElement([
                'Sumatera Utara', 'DKI Jakarta', 'Jawa Barat', 'Jawa Timur', 'Banten',
            ]),
        ];
    }
}
