<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PropertisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');

        $tipeList = ['Villa', 'Kabin', 'Kamar', 'Glamping', 'Pondok', 'Suite'];
        $rows = [];
        for ($i = 1; $i <= 6; $i++) {
            $weekday = $faker->numberBetween(350000, 1200000);
            $weekend = (int) round($weekday * $faker->randomFloat(2, 1.1, 1.5));

            $rows[] = [
                'kode_properti'      => 'SR-'.str_pad($i, 3, '0', STR_PAD_LEFT),
                'nama_properti'      => 'Sindang '.$tipeList[$i-1].' #'.$i,
                'deskripsi_properti' => $faker->sentence(12),
                'gambar_properti'    => 'images/properti/sr_'.$i.'.jpg',
                'tipe_properti'      => $tipeList[$i-1],
                'tarif_weekend'      => $weekend,
                'tarif_weekday'      => $weekday,
                'jumlah_unit'        => $faker->numberBetween(2, 12),
                'kapasitas'        => $faker->numberBetween(2, 20),
                'status'             => $faker->boolean(85) ? 'tersedia' : 'tidak_tersedia',
                'created_at'         => now(),
                'updated_at'         => now(),
            ];
        }

        DB::table('propertis')->insert($rows);
    }
}
