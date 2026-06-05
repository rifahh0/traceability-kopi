<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BatchPanen extends Model
{
    protected $table = 'batch_panen';
    protected $fillable = ['kode_batch', 'petani_id', 'varietas', 'lokasi', 'tanggal_panen', 'catatan'];
    public function petani()
    {
        return $this->belongsTo(User::class, 'petani_id');
    }
}