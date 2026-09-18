<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('products')->orderBy('nama_kategori')->get();
        $produkTerbaru = Product::aktif()->latest()->take(8)->get();
        $produkPopuler = Product::aktif()->where('is_populer', true)->take(8)->get();

        return view('web.home', compact('categories', 'produkTerbaru', 'produkPopuler'));
    }
}
