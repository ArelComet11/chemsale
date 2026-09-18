<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $bahan = $this->faker->randomElement([
            'Asam Sulfat', 'Natrium Hidroksida', 'Etanol', 'Metanol', 'Aseton',
            'Kalsium Karbonat', 'Asam Klorida', 'Natrium Klorida', 'Gliserin',
            'Formaldehyde', 'Kalium Hidroksida', 'Amonium Sulfat',
        ]);
        $nama = $bahan.' Teknis '.$this->faker->randomFloat(0, 90, 99).'%';

        return [
            'category_id' => Category::factory(),
            'kode_produk' => 'CHM-'.$this->faker->unique()->numerify('#####'),
            'nama_produk' => $nama,
            'slug' => Str::slug($nama).'-'.Str::random(5),
            'deskripsi' => $this->faker->paragraph(3),
            'spesifikasi' => "Kemurnian: {$this->faker->randomFloat(1, 90, 99)}%\nKemasan: Drum/Jerigen\nMSDS tersedia atas permintaan.",
            'harga' => $this->faker->numberBetween(15000, 2500000),
            'stok' => $this->faker->numberBetween(0, 500),
            'satuan' => $this->faker->randomElement(['kg', 'liter', 'drum', 'botol', 'karung']),
            'gambar' => null,
            'status' => $this->faker->randomElement(['aktif', 'aktif', 'aktif', 'nonaktif']),
            'is_populer' => $this->faker->boolean(20),
        ];
    }
}
