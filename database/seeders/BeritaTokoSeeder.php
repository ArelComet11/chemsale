<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;

class BeritaTokoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        Article::firstOrCreate(
            ['judul' => 'Molecora Resmi Meluncurkan Platform Penjualan Bahan Kimia Online'],
            [
                'slug' => 'molecora-resmi-meluncurkan-platform-online',
                'ringkasan' => 'Kini pelanggan dapat memesan bahan kimia industri, laboratorium, dan pertanian secara daring dengan proses yang lebih cepat dan transparan.',
                'konten' => "Kami dengan bangga mengumumkan peluncuran platform penjualan online Molecora, yang dirancang khusus untuk memudahkan pelanggan industri, laboratorium, dan pertanian dalam memperoleh bahan kimia berkualitas.\n\nMelalui platform ini, pelanggan dapat menelusuri katalog produk lengkap dengan spesifikasi teknis, memeriksa ketersediaan stok secara real-time, dan melakukan pembayaran secara aman melalui integrasi Midtrans.\n\nKami berkomitmen untuk terus meningkatkan layanan demi kenyamanan seluruh pelanggan setia Molecora.",
                'user_id' => $admin?->id,
                'tanggal_terbit' => now()->subDays(3),
                'status' => 'terbit',
            ]
        );

        Article::firstOrCreate(
            ['judul' => 'Tips Menyimpan Bahan Kimia dengan Aman di Gudang'],
            [
                'slug' => 'tips-menyimpan-bahan-kimia-dengan-aman',
                'ringkasan' => 'Penyimpanan yang tepat adalah kunci keselamatan kerja. Simak beberapa panduan dasar penyimpanan bahan kimia industri.',
                'konten' => "Penyimpanan bahan kimia yang tidak tepat dapat menimbulkan risiko keselamatan yang serius. Berikut beberapa panduan dasar yang perlu diperhatikan:\n\n1. Pisahkan bahan kimia berdasarkan sifat reaktifnya (asam, basa, oksidator, mudah terbakar).\n2. Simpan pada suhu ruangan yang stabil dan hindari paparan sinar matahari langsung.\n3. Pastikan label dan Material Safety Data Sheet (MSDS) selalu tersedia dan mudah diakses.\n4. Gunakan rak dan wadah yang sesuai standar keselamatan.\n5. Lakukan inspeksi berkala terhadap kondisi kemasan.\n\nDengan menerapkan praktik penyimpanan yang baik, risiko kecelakaan kerja dapat diminimalkan secara signifikan.",
                'user_id' => $admin?->id,
                'tanggal_terbit' => now()->subDay(),
                'status' => 'terbit',
            ]
        );

        Store::firstOrCreate(
            ['nama_toko' => 'Molecora Store — Medan'],
            [
                'alamat' => 'Jl. Industri Kimia No. 10',
                'kota' => 'Medan',
                'provinsi' => 'Sumatera Utara',
                'telepon' => '061-8800123',
                'jam_operasional' => 'Senin–Sabtu, 08.00–17.00 WIB',
                'latitude' => 3.5951956,
                'longitude' => 98.6722227,
                'is_active' => true,
            ]
        );
    }
}
