<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JabatanSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('jabatan')->insert([
            ['nama_jabatan' => 'Kepala Sekretariat Utama', 'id_eselon' => 1],
            ['nama_jabatan' => 'Kepala Bagian Perencanaan', 'id_eselon' => 2],
            ['nama_jabatan' => 'Kepala Bagian Kepegawaian', 'id_eselon' => 2],
            ['nama_jabatan' => 'Penyusun Laporan Keuangan', 'id_eselon' => 3],
        ]);
    }
}
