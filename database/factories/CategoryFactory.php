<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $nama = $this->faker->randomElement([
            'Bahan Kimia Industri', 'Bahan Kimia Laboratorium', 'Pupuk & Pertanian',
            'Bahan Pembersih', 'Pelarut (Solvent)', 'Asam & Basa', 'Cat & Coating',
            'Food Grade Chemical', 'Water Treatment',
        ]).' '.$this->faker->unique()->numerify('##');

        return [
            'nama_kategori' => $nama,
            'slug' => Str::slug($nama),
            'deskripsi' => $this->faker->sentence(12),
        ];
    }
}
