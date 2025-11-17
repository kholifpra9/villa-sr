<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayananDipesan extends Model
{
    protected $fillable = ['jumlah', 'total_harga','reservasi_id','layanan_tambahan_id'];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'reservasi_id');
    }

    public function layananTambahan()
    {
        return $this->belongsTo(LayananTambahan::class, 'layanan_tambahan_id');
    }
}
