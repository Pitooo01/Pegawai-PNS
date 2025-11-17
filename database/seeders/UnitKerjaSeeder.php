<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnitKerjaSeeder extends Seeder
{
    public function run(): void
    {
        // parent (level 1)
        $sekretariatUtama = DB::table('unit_kerja')->insertGetId([
            'nama_unit'    => 'Sekretariat Utama',
            'id_parent'    => null,
            'tempat_tugas' => 'Jakarta',
        ]);

        // child (level 2)
        DB::table('unit_kerja')->insert([
            [
                'nama_unit'    => 'Bagian Perencanaan',
                'id_parent'    => $sekretariatUtama,
                'tempat_tugas' => 'Jakarta',
            ],
            [
                'nama_unit'    => 'Bagian Kepegawaian',
                'id_parent'    => $sekretariatUtama,
                'tempat_tugas' => 'Jakarta',
            ],
        ]);
    }
}
