<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LayananTambahansSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['nama_layanan' => 'Breakfast',      'tarif_layanan' =>  50000, 'deskripsi' => 'Sarapan untuk 1 pax'],
            ['nama_layanan' => 'Extra Bed',      'tarif_layanan' => 120000, 'deskripsi' => 'Kasur tambahan'],
            ['nama_layanan' => 'BBQ Set',        'tarif_layanan' => 200000, 'deskripsi' => 'Sewa peralatan BBQ'],
            ['nama_layanan' => 'Airport Pickup', 'tarif_layanan' => 300000, 'deskripsi' => 'Jemput bandara'],
            ['nama_layanan' => 'Romantic Setup', 'tarif_layanan' => 250000, 'deskripsi' => 'Dekorasi spesial'],
        ];

        foreach ($rows as &$r) { $r['created_at'] = now(); $r['updated_at'] = now(); }
        DB::table('layanan_tambahans')->insert($rows);
    }
}
