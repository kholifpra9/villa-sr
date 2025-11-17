<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'total_bayar','tgl_bayar','bukti_pembayaran',
        'metode','status_lunas','status_bayar','reservasi_id',
    ];

    protected $casts = [
        'tgl_bayar'   => 'date',
        'total_bayar' => 'decimal:2',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class);
    }

    public function pelunasan()
    {
        return $this->hasOne(Pelunasan::class, 'pembayaran_id');
    }

    /**
     * Helper: apakah metode pembayaran ini DP?
     */
    public function isDpMethod(): bool
    {
        return in_array($this->metode, ['bayar_dp_ditempat','transfer_dp'], true);
    }

    /**
     * Nominal DP 50% dari total_bayar.
     */
    public function getNominalDpAttribute(): float
    {
        if (! $this->isDpMethod()) {
            return 0;
        }

        return (float) $this->total_bayar / 2;
    }

    /**
     * Nominal sisa pelunasan = total - DP.
     */
    public function getNominalPelunasanAttribute(): float
    {
        if (! $this->isDpMethod()) {
            return 0;
        }

        return (float) $this->total_bayar - $this->nominal_dp;
    }
}
