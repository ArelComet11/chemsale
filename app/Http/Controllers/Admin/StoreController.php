<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function index(): View
    {
        $stores = Store::latest()->paginate(10);

        return view('admin.toko.index', compact('stores'));
    }

    public function create(): View
    {
        return view('admin.toko.form', ['store' => new Store]);
    }

    public function store(Request $request): RedirectResponse
    {
        Store::create($this->validated($request));

        return redirect()->route('admin.toko.index')->with('success', 'Lokasi toko berhasil ditambahkan.');
    }

    public function edit(Store $toko): View
    {
        return view('admin.toko.form', ['store' => $toko]);
    }

    public function update(Request $request, Store $toko): RedirectResponse
    {
        $toko->update($this->validated($request));

        return redirect()->route('admin.toko.index')->with('success', 'Lokasi toko berhasil diperbarui.');
    }

    public function destroy(Store $toko): RedirectResponse
    {
        $toko->delete();

        return back()->with('success', 'Lokasi toko berhasil dihapus.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'nama_toko' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'kota' => ['required', 'string', 'max:100'],
            'provinsi' => ['required', 'string', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'jam_operasional' => ['nullable', 'string', 'max:150'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
