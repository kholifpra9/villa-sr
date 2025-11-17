<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Properti extends Model
{
    protected $fillable = [
        'kode_properti','nama_properti','deskripsi_properti','gambar_properti',
        'tipe_properti','tarif_weekend','tarif_weekday','jumlah_unit', 'kapasitas','status',
    ];

    public function reservasis()
    {
        return $this->hasMany(Reservasi::class, 'properti_id');
    }

    public function getStatusBadgeClassesAttribute(): string
    {
        return match($this->status){
            'tersedia'        => 'bg-emerald-100 text-emerald-700',
            'tidak_tersedia'  => 'bg-rose-100 text-rose-700',
            default           => 'bg-slate-100 text-slate-700',
        };
    }
    
}
