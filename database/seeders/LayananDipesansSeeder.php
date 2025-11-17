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

        $reservasiIds = DB::table('reservasis')->pluck('id')->all();
        $layananList  = DB::table('layanan_tambahans')->select('id','tarif_layanan')->get()->keyBy('id');

        $rows = [];
        foreach ($reservasiIds as $reservasiId) {
            
            $n = $faker->numberBetween(0, 3);
            if ($n === 0) continue;

            $dipilih = Arr::random($layananList->keys()->all(), $n, $preserveKeys = false);

            foreach ((array) $dipilih as $layananId) {
                $jumlah = $faker->numberBetween(1, 3);
                $tarif  = (float) $layananList[$layananId]->tarif_layanan;
                $total  = $jumlah * $tarif;

                $rows[] = [
                    'jumlah'              => $jumlah,
                    'total_harga'         => $total,
                    'reservasi_id'        => $reservasiId,
                    'layanan_tambahan_id' => $layananId,
                    'created_at'          => now(),
                    'updated_at'          => now(),
                ];
            }
        }

        if (!empty($rows)) {
            DB::table('layanan_dipesans')->insert($rows);
        }
    }
}
