<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EselonSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('eselon')->insert([
            ['nama_eselon' => 'I', 'keterangan' => 'Pimpinan Tinggi Madya'],
            ['nama_eselon' => 'II', 'keterangan' => 'Pimpinan Tinggi Pratama'],
            ['nama_eselon' => 'III', 'keterangan' => 'Administrator'],
            ['nama_eselon' => 'IV', 'keterangan' => 'Pengawas'],
        ]);
    }
}
