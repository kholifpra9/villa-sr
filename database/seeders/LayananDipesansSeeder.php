<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class LayananDipesansSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');

        $reservasis = DB::table('reservasis')->get();
        $layananList = DB::table('layanan_tambahans')->select('id','tarif_layanan')->get()->keyBy('id');

        if ($layananList->isEmpty()) {
            return;
        }

        $rows = [];
        foreach ($reservasis as $reservasi) {
            
            // Hanya reservasi yang bukan dibatalkan yang pesan layanan
            if ($reservasi->status === 'dibatalkan') {
                continue;
            }

            // 60% reservasi pesan layanan, 40% tidak pesan
            $pesanLayanan = $faker->boolean(60);
            
            if (!$pesanLayanan) {
                continue;
            }

            // Jumlah layanan yang dipesan: 1-3 layanan
            $jumlahLayanan = $faker->numberBetween(1, min(3, $layananList->count()));
            
            // Pilih layanan random tanpa duplikat
            $layananKeys = $layananList->keys()->all();
            $dipilih = $faker->randomElements($layananKeys, $jumlahLayanan);

            foreach ($dipilih as $layananId) {
                // Jumlah item layanan (misal: 2 extra bed, 3 BBQ package, dll)
                $jumlah = $faker->numberBetween(1, $reservasi->jumlah_tamu > 3 ? 3 : 2);
                $tarif  = (float) $layananList[$layananId]->tarif_layanan;
                $total  = $jumlah * $tarif;

                $rows[] = [
                    'jumlah'              => $jumlah,
                    'total_harga'         => $total,
                    'reservasi_id'        => $reservasi->id,
                    'layanan_tambahan_id' => $layananId,
                    'created_at'          => $reservasi->created_at,
                    'updated_at'          => $reservasi->created_at,
                ];
            }
        }

        if (!empty($rows)) {
            DB::table('layanan_dipesans')->insert($rows);
        }
    }
}