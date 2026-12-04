<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('products')->orderBy('nama_kategori')->get();
        $produkTerbaru = Product::with('category')->aktif()->latest()->take(8)->get();
        $produkPopuler = Product::with('category')->aktif()->where('is_populer', true)->take(8)->get();
        $beritaTerbaru = Article::terbit()->orderByDesc('tanggal_terbit')->take(3)->get();
        $toko = Store::aktif()->first();

        // Angka ringkas di hero — dihitung dari database, bukan angka statis.
        $stats = [
            'produk' => Product::aktif()->count(),
            'kategori' => $categories->count(),
            'toko' => Store::aktif()->count(),
        ];

        return view('web.home', compact('categories', 'produkTerbaru', 'produkPopuler', 'beritaTerbaru', 'toko', 'stats'));
    }
}
