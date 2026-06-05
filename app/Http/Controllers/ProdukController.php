<?php

namespace App\Http\Controllers;

use App\Models\ProdukToko;
use App\Models\BatchRoast;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    public function index()
    {
        $items = ProdukToko::where('toko_id', auth()->id())->with('roast')->get();
        $daftarRoast = BatchRoast::all();
        return view('produk.index', compact('items', 'daftarRoast'));
    }

    public function create()
    {
        return redirect()->route('produk.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'roast_id' => 'required|exists:batch_roast,id',
            'tanggal_kemas' => 'required|date',
            'lokasi_rak' => 'required|string',
            'harga' => 'required|numeric',
        ]);

        $data['toko_id'] = auth()->id();
        $data['kode_produk'] = 'PROD-' . strtoupper(Str::random(8));

        ProdukToko::create($data);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil didaftarkan!');
    }

    // Fungsi QR Code baru menggunakan API Online (Aman & Ringan)
    public function generateQr($id)
    {
        $produk = ProdukToko::findOrFail($id);
        
        // Membuat link scan konsumen
        $urlToken = route('trace.show', ['kode' => $produk->kode_produk]);

        // Kita buat link gambar QR otomatis lewat API GoQR
        $apiQrCode = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($urlToken);

        // Simpan langsung link API tersebut ke database
        $produk->update(['qr_path' => $apiQrCode]);

        return back()->with('success', 'QR Code berhasil dibuat!');
    }
}