<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->aktif()
            ->kategori($request->integer('category_id') ?: null)
            ->latest()
            ->paginate(min(max($request->integer('per_page', 15), 1), 100));

        return ProductResource::collection($products);
    }

    public function show(int $id)
    {
        $product = Product::with('category')->aktif()->findOrFail($id);

        return new ProductResource($product);
    }

    public function search(Request $request)
    {
        $request->validate(['q' => ['required', 'string', 'min:1']]);

        $products = Product::with('category')
            ->aktif()
            ->search($request->string('q'))
            ->paginate(min(max($request->integer('per_page', 15), 1), 100));

        return ProductResource::collection($products);
    }

    public function byCategory(int $id, Request $request)
    {
        $products = Product::with('category')
            ->aktif()
            ->where('category_id', $id)
            ->paginate(min(max($request->integer('per_page', 15), 1), 100));

        return ProductResource::collection($products);
    }
}
