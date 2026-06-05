<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BatchRoast extends Model
{
    protected $table = 'batch_roast';
    protected $fillable = ['kode_batch', 'roaster_id', 'panen_id', 'level_sangrai', 'tanggal_roast', 'suhu_roast', 'catatan'];

    // Relasi: Mengetahui siapa roaster-nya
    public function roaster()
    {
        return $this->belongsTo(User::class, 'roaster_id');
    }

    // Relasi: Mengetahui asal batch panennya
    public function panen()
    {
        return $this->belongsTo(BatchPanen::class, 'panen_id');
    }
}