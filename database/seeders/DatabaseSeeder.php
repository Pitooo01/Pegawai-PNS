<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AgamaSeeder::class,
            GolonganSeeder::class,
            EselonSeeder::class,
            UnitKerjaSeeder::class,
            JabatanSeeder::class,
            PegawaiSeeder::class,
        ]);
    }
}
