<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesAndUsersSeeder::class,
            // PropertisSeeder::class,
            LayananTambahansSeeder::class,
            // ReservasisSeeder::class,
            // LayananDipesansSeeder::class,
            // PembayaransSeeder::class,
        ]);
    }
}
