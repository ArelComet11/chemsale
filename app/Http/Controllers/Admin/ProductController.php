<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ProductsExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Imports\ProductsImport;
use App\Models\Category;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with('category')
            ->search($request->get('q'))
            ->kategori($request->integer('category_id') ?: null)
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->get('status')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('nama_kategori')->get();

        return view('admin.produk.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        return view('admin.produk.form', [
            'product' => new Product,
            'categories' => Category::orderBy('nama_kategori')->get(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_populer'] = $request->boolean('is_populer');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $produk): View
    {
        return view('admin.produk.form', [
            'product' => $produk,
            'categories' => Category::orderBy('nama_kategori')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $produk): RedirectResponse
    {
        $data = $request->validated();
        $data['is_populer'] = $request->boolean('is_populer');

        if ($request->hasFile('gambar')) {
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('products', 'public');
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $produk): RedirectResponse
    {
        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function exportPdf()
    {
        $products = Product::with('category')->latest()->get();

        return Pdf::loadView('admin.produk.export-pdf', compact('products'))
            ->download('daftar-produk-'.now()->format('Ymd-His').'.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(new ProductsExport, 'daftar-produk-'.now()->format('Ymd-His').'.xlsx');
    }

    public function importExcel(Request $request): RedirectResponse
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,xls,csv']]);

        Excel::import(new ProductsImport, $request->file('file'));

        return back()->with('success', 'Produk berhasil diimpor dari Excel.');
    }
}
