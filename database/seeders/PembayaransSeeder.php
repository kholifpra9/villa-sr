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
        $now = Carbon::now(); // 22 Januari 2026

        $rows = [];
        foreach ($reservasis as $r) {
            $totalLayanan = DB::table('layanan_dipesans')
                ->where('reservasi_id', $r->id)
                ->sum('total_harga');

            $totalRoom   = (float) $r->total_bayar; 
            $grandTotal  = $totalRoom + (float) $totalLayanan; 

            $checkin  = Carbon::parse($r->tgl_checkin);
            $checkout = Carbon::parse($r->tgl_checkout);
            $bookingDate = Carbon::parse($r->created_at);

            // ========== LOGIKA PEMBAYARAN REALISTIS ==========
            
            $statusBayar = 'belum_bayar';
            $metode = null;
            $statusLunas = 'belum_lunas';
            $tglBayar = null;
            $bukti = null;

            // 1. RESERVASI YANG SUDAH SELESAI
            if ($r->status === 'selesai') {
                // Pasti sudah bayar lunas dan terverifikasi
                $statusBayar = 'terverifikasi';
                $statusLunas = 'lunas';
                
                // Metode: 70% bayar di tempat, 30% transfer
                if ($faker->boolean(70)) {
                    $metode = 'bayar_lunas_ditempat';
                    // Bayar saat check-in
                    $tglBayar = $checkin->toDateString();
                } else {
                    $metode = 'transfer_lunas';
                    // Bayar 3-7 hari sebelum check-in
                    $tglBayar = $checkin->copy()->subDays($faker->numberBetween(3, 7))->toDateString();
                    $bukti = 'bukti/'.$r->id.'_'.Str::random(6).'.jpg';
                }
            }
            
            // 2. RESERVASI SEDANG CHECKIN (sedang menginap)
            elseif ($r->status === 'checkin') {
                // Sudah bayar (bisa DP atau lunas)
                $statusBayar = 'terverifikasi';
                
                // 60% lunas, 40% DP
                if ($faker->boolean(60)) {
                    $statusLunas = 'lunas';
                    $metode = $faker->boolean(60) ? 'bayar_lunas_ditempat' : 'transfer_lunas';
                    $tglBayar = $checkin->toDateString();
                } else {
                    $statusLunas = 'belum_lunas';
                    $metode = $faker->boolean(50) ? 'bayar_dp_ditempat' : 'transfer_dp';
                    $tglBayar = $checkin->copy()->subDays($faker->numberBetween(1, 5))->toDateString();
                }
                
                if (str_contains($metode, 'transfer')) {
                    $bukti = 'bukti/'.$r->id.'_'.Str::random(6).'.jpg';
                }
            }
            
            // 3. RESERVASI CONFIRMED (sudah konfirmasi, belum check-in)
            elseif ($r->status === 'confirmed') {
                // Mayoritas sudah bayar DP atau lunas
                $bayarDulu = $faker->boolean(85); // 85% sudah bayar
                
                if ($bayarDulu) {
                    $statusBayar = 'terverifikasi';
                    
                    // 30% lunas di awal, 70% DP
                    if ($faker->boolean(30)) {
                        $statusLunas = 'lunas';
                        $metode = 'transfer_lunas';
                    } else {
                        $statusLunas = 'belum_lunas';
                        $metode = 'transfer_dp';
                    }
                    
                    // Bayar 1-10 hari setelah booking
                    $tglBayar = $bookingDate->copy()->addDays($faker->numberBetween(1, 10))->toDateString();
                    
                    // Pastikan tgl bayar tidak lebih dari sekarang
                    if (Carbon::parse($tglBayar)->gt($now)) {
                        $tglBayar = $now->copy()->subDays($faker->numberBetween(1, 3))->toDateString();
                    }
                    
                    $bukti = 'bukti/'.$r->id.'_'.Str::random(6).'.jpg';
                } else {
                    // 15% belum bayar (akan bayar di tempat) - set default metode
                    $statusBayar = 'belum_bayar';
                    $statusLunas = 'belum_lunas';
                    $metode = 'bayar_lunas_ditempat'; // Set default metode
                }
            }
            
            // 4. RESERVASI PENDING (baru booking, belum konfirmasi)
            elseif ($r->status === 'pending') {
                // 50% sudah upload bukti (menunggu verifikasi), 50% belum bayar
                if ($faker->boolean(50)) {
                    $statusBayar = 'menunggu'; // Menunggu verifikasi
                    $statusLunas = 'belum_lunas';
                    $metode = 'transfer_dp';
                    
                    // Upload bukti 1-3 hari setelah booking
                    $tglBayar = $bookingDate->copy()->addDays($faker->numberBetween(1, 3))->toDateString();
                    
                    if (Carbon::parse($tglBayar)->gt($now)) {
                        $tglBayar = $now->toDateString();
                    }
                    
                    $bukti = 'bukti/'.$r->id.'_'.Str::random(6).'.jpg';
                } else {
                    $statusBayar = 'belum_bayar';
                    $statusLunas = 'belum_lunas';
                    $metode = 'transfer_dp'; // Set default metode
                }
            }
            
            // 5. RESERVASI DIBATALKAN
            elseif ($r->status === 'dibatalkan') {
                // 80% belum bayar, 20% sudah bayar tapi ditolak/batal
                if ($faker->boolean(20)) {
                    $statusBayar = 'ditolak';
                    $statusLunas = 'belum_lunas';
                    $metode = 'transfer_dp';
                    $tglBayar = $bookingDate->copy()->addDays($faker->numberBetween(1, 5))->toDateString();
                    $bukti = 'bukti/'.$r->id.'_'.Str::random(6).'.jpg';
                } else {
                    $statusBayar = 'belum_bayar';
                    $statusLunas = 'belum_lunas';
                    $metode = 'transfer_dp'; // Set default metode
                }
            }

            $rows[] = [
                'total_bayar'      => $grandTotal,
                'tgl_bayar'        => $tglBayar,
                'bukti_pembayaran' => $bukti,
                'metode'           => $metode,
                'status_lunas'     => $statusLunas,
                'status_bayar'     => $statusBayar,
                'reservasi_id'     => $r->id,
                'created_at'       => $r->created_at,
                'updated_at'       => $tglBayar ? Carbon::parse($tglBayar) : $r->created_at,
            ];
        }

        DB::table('pembayarans')->insert($rows);
    }
}