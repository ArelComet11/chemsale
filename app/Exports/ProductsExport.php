<?php

namespace App\Exports;

use App\Models\Product;
use App\Support\Brand;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithProperties;
use Maatwebsite\Excel\Concerns\WithTitle;

class ProductsExport implements FromCollection, WithHeadings, WithMapping, WithProperties, WithTitle
{
    /** Metadata file Excel (Properties) dengan identitas MOLECORA. */
    public function properties(): array
    {
        return [
            'creator' => Brand::NAME,
            'lastModifiedBy' => Brand::NAME,
            'company' => Brand::NAME,
            'title' => 'Daftar Produk — '.Brand::NAME,
            'description' => Brand::NAME.' | '.Brand::TAGLINE,
        ];
    }

    public function title(): string
    {
        return 'Daftar Produk';
    }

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
