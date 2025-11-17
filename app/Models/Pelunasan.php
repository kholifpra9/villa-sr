<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelunasan extends Model
{
    protected $fillable = [
        'bayar_sisa',
        'tgl_pelunasan',
        'bukti_pelunasan',
        'metode',
        'pembayaran_id',
    ];

    protected $casts = [
        'tgl_pelunasan' => 'date',
        'bayar_sisa'    => 'decimal:2',
    ];

    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class, 'pembayaran_id');
    }
}
