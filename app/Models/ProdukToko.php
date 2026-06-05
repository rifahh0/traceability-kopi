<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdukToko extends Model
{
    protected $table = 'produk_toko';
    protected $fillable = ['kode_produk', 'toko_id', 'roast_id', 'tanggal_kemas', 'lokasi_rak', 'harga', 'status', 'qr_path'];

    // Relasi: Mengetahui toko mana yang menjual
    public function toko()
    {
        return $this->belongsTo(User::class, 'toko_id');
    }

    // Relasi: Mengetahui asal sangrai biji kopinya
    public function roast()
    {
        return $this->belongsTo(BatchRoast::class, 'roast_id');
    }
}