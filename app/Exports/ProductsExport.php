<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Product::with('category')->get();
    }

    public function headings(): array
    {
        return ['Kode Produk', 'Nama Produk', 'Kategori', 'Harga', 'Stok', 'Satuan', 'Status'];
    }

    public function map($product): array
    {
        return [
            $product->kode_produk,
            $product->nama_produk,
            $product->category?->nama_kategori,
            $product->harga,
            $product->stok,
            $product->satuan,
            $product->status,
        ];
    }
}
