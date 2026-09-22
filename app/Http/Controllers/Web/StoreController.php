<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function index(): View
    {
        $stores = Store::aktif()->orderBy('nama_toko')->get();

        return view('web.toko', compact('stores'));
    }
}
