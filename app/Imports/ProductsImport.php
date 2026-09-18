<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ProductsImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * Format kolom Excel yang diharapkan (heading row, huruf kecil, spasi jadi underscore):
     * kode_produk | nama_produk | kategori | harga | stok | satuan | status
     */
    public function model(array $row)
    {
        $category = Category::firstOrCreate(
            ['nama_kategori' => $row['kategori']],
            ['slug' => Str::slug($row['kategori'])]
        );

        return new Product([
            'category_id' => $category->id,
            'kode_produk' => $row['kode_produk'],
            'nama_produk' => $row['nama_produk'],
            'slug' => Str::slug($row['nama_produk']).'-'.Str::random(5),
            'harga' => $row['harga'],
            'stok' => $row['stok'],
            'satuan' => $row['satuan'] ?? 'kg',
            'status' => $row['status'] ?? 'aktif',
        ]);
    }

    public function rules(): array
    {
        return [
            'kode_produk' => ['required', 'distinct', 'unique:products,kode_produk'],
            'nama_produk' => ['required'],
            'kategori' => ['required'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
        ];
    }
}
