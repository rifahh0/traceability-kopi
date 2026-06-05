<?php

namespace App\Http\Controllers;

use App\Models\BatchRoast;
use App\Models\BatchPanen;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RoastController extends Controller
{
    public function index()
    {
        $items = BatchRoast::where('roaster_id', auth()->id())->with('panen')->get();
        $daftarPanen = BatchPanen::all();
        return view('roast.index', compact('items', 'daftarPanen'));
    }

    public function create()
    {
        return redirect()->route('roast.index');
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'panen_id' => 'required|exists:batch_panen,id', 
            'level_sangrai' => 'required|string',           
            'tanggal_roast' => 'required|date',
            'suhu_roast' => 'nullable|integer',
            'catatan' => 'nullable|string',
        ]);

        $data['roaster_id'] = auth()->id();
        $data['kode_batch'] = 'ROAST-' . strtoupper(Str::random(6));

        BatchRoast::create($data);

        return redirect()->route('roast.index')->with('success', 'Data penyangraian berhasil dicatat!');
    }
}