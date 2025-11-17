<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PembayaransSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');

        $reservasis = DB::table('reservasis')->get();

        $rows = [];
        foreach ($reservasis as $r) {
            $totalLayanan = DB::table('layanan_dipesans')
                ->where('reservasi_id', $r->id)
                ->sum('total_harga');

            $totalRoom   = (float) $r->total_bayar; 
            $grandTotal  = $totalRoom + (float) $totalLayanan; 

            $statusReservasi = $r->status;
            $statusBayar = match ($statusReservasi) {
                'pending'    => ($faker->boolean(70) ? 'belum_bayar' : 'menunggu'),
                'confirmed',
                'checkin',
                'selesai'    => 'terverifikasi',
                'dibatalkan' => ($faker->boolean(70) ? 'belum_bayar' : 'ditolak'),
                default      => 'belum_bayar',
            };

            $metode = Arr::random([
                'bayar_lunas_ditempat',
                'bayar_dp_ditempat',
                'transfer_dp',
                'transfer_lunas'
            ]);

            $statusLunas = in_array($statusBayar, ['terverifikasi'])
                && in_array($metode, ['bayar_lunas_ditempat', 'transfer_lunas'])
                ? 'lunas'
                : 'belum_lunas';

            $tglBayar   = null;
            $bukti      = null;

            if (in_array($statusBayar, ['menunggu','terverifikasi','ditolak'], true)) {
                $tglBayar = Carbon::parse($r->tgl_checkin)
                                ->subDays($faker->numberBetween(1, 15))
                                ->toDateString();
                $bukti    = 'bukti/'.$r->id.'_'.Str::random(6).'.jpg';
            }

            $rows[] = [
                'total_bayar'      => $grandTotal,

                'tgl_bayar'        => $tglBayar,
                'bukti_pembayaran' => $bukti,
                'metode'           => $metode,
                'status_lunas'     => $statusLunas,
                'status_bayar'     => $statusBayar,
                'reservasi_id'     => $r->id,
                'created_at'       => now(),
                'updated_at'       => now(),
            ];
        }

        DB::table('pembayarans')->insert($rows);
    }
}
