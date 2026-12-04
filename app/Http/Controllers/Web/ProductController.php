<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    /** Opsi pengurutan katalog: key => label */
    public const SORTS = [
        'terbaru' => 'Terbaru',
        'harga_terendah' => 'Harga terendah',
        'harga_tertinggi' => 'Harga tertinggi',
        'nama' => 'Nama (A–Z)',
        'stok' => 'Stok terbanyak',
    ];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer'],
            'min_harga' => ['nullable', 'numeric', 'min:0'],
            'max_harga' => ['nullable', 'numeric', 'min:0'],
            'sort' => ['nullable', 'in:'.implode(',', array_keys(self::SORTS))],
            'tersedia' => ['nullable', 'boolean'],
        ]);

        $query = Product::with('category')
            ->aktif()
            ->search($filters['q'] ?? null)
            ->kategori(isset($filters['category_id']) ? (int) $filters['category_id'] : null)
            ->when(isset($filters['min_harga']), fn ($q) => $q->where('harga', '>=', $filters['min_harga']))
            ->when(isset($filters['max_harga']), fn ($q) => $q->where('harga', '<=', $filters['max_harga']))
            ->when(! empty($filters['tersedia']), fn ($q) => $q->where('stok', '>', 0));

        match ($filters['sort'] ?? 'terbaru') {
            'harga_terendah' => $query->orderBy('harga'),
            'harga_tertinggi' => $query->orderByDesc('harga'),
            'nama' => $query->orderBy('nama_produk'),
            'stok' => $query->orderByDesc('stok'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::query()
            ->withCount(['products' => fn ($q) => $q->where('status', 'aktif')])
            ->orderBy('nama_kategori')
            ->get();

        $activeCategory = isset($filters['category_id'])
            ? $categories->firstWhere('id', (int) $filters['category_id'])
            : null;

        return view('web.produk-index', [
            'products' => $products,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'sorts' => self::SORTS,
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->status === 'aktif', 404);

        $product->load('category');

        $related = Product::with('category')
            ->aktif()
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->latest()
            ->take(4)
            ->get();

        return view('web.produk-show', compact('product', 'related'));
    }
}
