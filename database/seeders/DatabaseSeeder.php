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
            RoleSeeder::class,
            MasterReferensiSeeder::class,
            UserSeeder::class,
            PendudukSeeder::class,
            AkunPengurusUjiSeeder::class,
            JenisLayananSeeder::class,
            InventarisSeeder::class,
            PengaduanSeeder::class,
            PeminjamanSeeder::class,
            KegiatanSeeder::class,
            KontenDanPengaturanSeeder::class,
        ]);
    }
}
