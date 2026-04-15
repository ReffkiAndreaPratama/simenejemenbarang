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
            AdminSeeder::class,
            StaffSeeder::class,
            PimpinanSeeder::class,
            KategoriSeeder::class,
            BarangSeeder::class,
            RuanganSeeder::class,
            KondisiSeeder::class,
            AsetSeeder::class,
            BarangMasukSeeder::class,
            BarangKeluarSeeder::class
        ]);
    }
}
