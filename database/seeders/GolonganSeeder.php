<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GolonganSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('golongan')->insert([
            ['nama_golongan' => 'I/a', 'keterangan' => 'Juru Muda'],
            ['nama_golongan' => 'II/a', 'keterangan' => 'Pengatur Muda'],
            ['nama_golongan' => 'III/a', 'keterangan' => 'Penata Muda'],
            ['nama_golongan' => 'IV/e', 'keterangan' => 'Pembina Utama'],
        ]);
    }
}
