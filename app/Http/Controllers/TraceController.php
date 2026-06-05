<?php

namespace App\Http\Controllers;

use App\Models\ProdukToko;

class TraceController extends Controller
{
    public function show($kode)
    {
        // Mencari produk berdasarkan kode unik, sekalian mengambil data roasting dan panen (JOIN)
        $produk = ProdukToko::where('kode_produk', $kode)
                            ->with('roast.panen')
                            ->firstOrFail();

        return view('trace.show', compact('produk'));
    }
}