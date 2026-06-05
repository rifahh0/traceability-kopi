<?php

namespace App\Http\Controllers;

use App\Models\BatchPanen;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PanenController extends Controller
{
    // Menampilkan daftar panen milik petani yang sedang login
    public function index()
    {
        $items = BatchPanen::where('petani_id', auth()->id())->get();
        return view('panen.index', compact('items'));
    }

    // Menampilkan form tambah data
    public function create()
    {
    return redirect()->route('panen.index');
    }

    // Menyimpan data ke database
    public function store(Request $request)
    {
        $data = $request->validate([
            'varietas' => 'required|string',
            'lokasi' => 'required|string',
            'tanggal_panen' => 'required|date',
            'catatan' => 'nullable|string',
        ]);

        $data['petani_id'] = auth()->id();
        $data['kode_batch'] = 'PANEN-' . strtoupper(Str::random(6));

        BatchPanen::create($data);

        return redirect()->route('panen.index')->with('success', 'Batch panen berhasil dicatat!');
    }
}