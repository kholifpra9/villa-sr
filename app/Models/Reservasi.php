<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $fillable = [
        'tgl_checkin','tgl_checkout','jumlah_malam','jumlah_tamu',
        'total_bayar','status', 'nama_tamu','user_id','properti_id',
    ];

    protected $casts = [
        'tgl_checkin'  => 'date',
        'tgl_checkout' => 'date',
        'total_bayar'  => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function properti()
    {
        return $this->belongsTo(Properti::class, 'properti_id');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'reservasi_id');
    }

    public function layananDipesan()
    {
        return $this->hasMany(LayananDipesan::class, 'reservasi_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getStatusBayarAttribute(): string
    {
        return optional($this->pembayaran)->status_bayar ?? 'belum_bayar';
    }

    public function getStatusLunasAttribute(): string
    {
        return optional($this->pembayaran)->status_lunas ?? 'belum_lunas';
    }

    public function getTotalLayananAttribute(): float
    {
        if ($this->relationLoaded('layananDipesan')) {
            return (float) $this->layananDipesan->sum('total_harga');
        }

        return (float) $this->layananDipesan()->sum('total_harga');
    }

    public function getTotalTagihanAttribute(): float
    {
        // kalau sudah ada pembayaran dan total_bayar di-set di sana → pakai itu
        if ($this->relationLoaded('pembayaran') && $this->pembayaran) {
            return (float) $this->pembayaran->total_bayar;
        }

        return (float) $this->total_bayar + (float) $this->total_layanan;
    }

    public function getNamaTamuDisplayAttribute(): string
    {
        if (!empty($this->nama_tamu)) {
            return $this->nama_tamu;
        }

        return $this->user?->name ?? '-';
    }

    /**
     * Helper: ambil metode pembayaran saat ini (bisa null).
     */
    public function getMetodeBayarAttribute(): ?string
    {
        return optional($this->pembayaran)->metode;
    }

    /**
     * Helper: apakah metode saat ini adalah DP?
     * (bayar di tempat DP atau transfer DP)
     */
    public function isMetodeDp(): bool
    {
        $metode = $this->metode_bayar;

        return in_array($metode, ['bayar_dp_ditempat', 'transfer_dp'], true);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeStatus(Builder $q, $status = null): Builder
    {
        if ($status && in_array($status, ['pending','confirmed','checkin','selesai', 'dibatalkan'])) {
            $q->where('status', $status);
        }
        return $q;
    }

    public function scopeDateBetween(Builder $q, $from = null, $to = null): Builder
    {
        if ($from) $q->whereDate('tgl_checkin', '>=', $from);
        if ($to)   $q->whereDate('tgl_checkout','<=', $to);
        return $q;
    }

    /*
    |--------------------------------------------------------------------------
    | STATE MACHINE / GUARDS
    |--------------------------------------------------------------------------
    */

    public function canConfirm(): bool
    {
        return $this->status === 'pending'
            && $this->status_bayar === 'terverifikasi';
    }

    public function canCancel(): bool
    {
        if ($this->status === 'dibatalkan') {
            return false;
        }

        // (pending & belum_bayar) ATAU (status_bayar sudah ditolak)
        return (
                $this->status === 'pending'
                && $this->status_bayar === 'belum_bayar'
            )
            || $this->status_bayar === 'ditolak';
    }

    public function canCheckin(): bool
    {
        return $this->status === 'confirmed'
            && $this->status_bayar === 'terverifikasi';
    }

    public function canSelesai(): bool
    {
        // Basic rule: hanya boleh selesai kalau sudah checkin & terverifikasi
        if ($this->status !== 'checkin' || $this->status_bayar !== 'terverifikasi') {
            return false;
        }

        // kalau metode DP (bayar_dp_ditempat / transfer_dp)
        // dan masih belum lunas → TIDAK boleh selesai
        if ($this->isMetodeDp() && $this->status_lunas !== 'lunas') {
            return false;
        }

        return true;
    }

    public function getNominalDpAttribute(): float
    {
        if (! $this->pembayaran || ! $this->isMetodeDp()) {
            return 0;
        }

        return (float) $this->pembayaran->total_bayar / 2;
    }

    public function getNominalPelunasanAttribute(): float
    {
        if (! $this->pembayaran || ! $this->isMetodeDp()) {
            return 0;
        }

        return (float) $this->pembayaran->total_bayar - $this->nominal_dp;
    }
}
