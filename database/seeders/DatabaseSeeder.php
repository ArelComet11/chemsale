<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
        ]);

        // Data dummy untuk development/demo. Hapus/skip di production.
        $categories = Category::factory()->count(6)->create();

        $categories->each(function (Category $category) {
            Product::factory()
                ->count(random_int(4, 10))
                ->create(['category_id' => $category->id]);
        });

        Supplier::factory()->count(5)->create();
    }
}
