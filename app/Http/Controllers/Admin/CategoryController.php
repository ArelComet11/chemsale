<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class CategoryController extends Controller implements HasMiddleware
{
    /**
     * Staff Gudang cuma boleh LIHAT kategori (index), tidak boleh tambah/edit/hapus.
     * Kalau staff maksa akses langsung ke URL create/edit/dll, otomatis kena 403.
     */
    public static function middleware(): array
    {
        return [
            new Middleware('permission:kategori.kelola', only: ['create', 'store', 'edit', 'update', 'destroy']),
        ];
    }
    public function index(Request $request): View
    {
        $categories = Category::search($request->get('q'))
            ->withCount('products')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.kategori.form', ['category' => new Category]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:150', 'unique:categories,nama_kategori'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        Category::create($data);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $kategori): View
    {
        return view('admin.kategori.form', ['category' => $kategori]);
    }

    public function update(Request $request, Category $kategori): RedirectResponse
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:150', 'unique:categories,nama_kategori,'.$kategori->id],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $kategori->update($data);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $kategori): RedirectResponse
    {
        if ($kategori->products()->exists()) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih memiliki produk.');
        }

        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
