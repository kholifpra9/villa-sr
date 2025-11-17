<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayananTambahan extends Model
{
    protected $fillable = ['nama_layanan', 'tarif_layanan', 'deskripsi'];

    public function layananDipesan()
    {
        return $this->hasMany(LayananDipesan::class, 'layanan_tambahan_id');
    }
}
