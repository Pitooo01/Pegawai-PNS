<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pegawai;
use App\Models\Agama;
use App\Models\Golongan;
use App\Models\Eselon;
use App\Models\Jabatan;
use App\Models\UnitKerja;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil data referensi
        $agamas = Agama::all();
        $golongans = Golongan::all();
        $eselons = Eselon::all();
        $jabatans = Jabatan::all();
        $unitKerjas = UnitKerja::all();

        $namaPegawai = [
            'Ahmad Surya', 'Budi Santoso', 'Citra Dewi', 'Dedi Kurniawan', 'Eka Putri',
            'Fajar Ramadhan', 'Gita Sari', 'Hendra Gunawan', 'Indah Permata', 'Joko Widodo',
            'Kartika Sari', 'Lutfi Hakim', 'Maya Sari', 'Nanda Putra', 'Oka Suryana',
            'Putu Wirawan', 'Qoriatul Fitri', 'Rudi Hartono', 'Sari Indah', 'Taufik Rahman',
            'Umi Kalsum', 'Vino Pratama', 'Wati Susanti', 'Xaverius Yudi', 'Yuniarti',
            'Zainal Abidin', 'Abdul Rahman', 'Bella Christina', 'Cahyo Nugroho', 'Dina Marlina',
            'Eko Prasetyo', 'Fina Amelia', 'Gunawan Setia', 'Hesti Wulandari', 'Irfan Hakim',
            'Julianti', 'Krisna Aditya', 'Lina Marlina', 'Muhammad Iqbal', 'Novianti',
            'Oscar Fernando', 'Putri Maharani', 'Rizki Ramadhan', 'Siti Aminah', 'Teguh Santoso',
            'Ulya Zahra', 'Vera Angelica', 'Wahyu Saputra', 'Xenon Yudha', 'Yusuf Maulana',
            'Zahra Putri', 'Adi Nugraha', 'Bunga Melati', 'Candra Kirana', 'Dian Puspita',
            'Erwin Setiawan', 'Fadilah', 'Guntur Pamungkas', 'Hana Fitria', 'Ika Wulandari',
            'Joni Kurniawan', 'Kartini', 'Lukman Hakim', 'Mega Sari', 'Nurul Huda',
            'Oktavia', 'Pandu Wijaya', 'Qomaruddin', 'Rina Amelia', 'Surya Lesmana',
            'Tina Marlina', 'Ujang Suryana', 'Vivi Angelina', 'Wawan Setiawan', 'Xena Yuliana',
            'Yoga Pratama', 'Zara Khairunnisa', 'Ari Wibowo', 'Bintang Kejora', 'Cici Permata',
            'Dodi Setiawan', 'Elisa Putri', 'Firman Hidayat', 'Gina Amelia', 'Hadi Susanto',
            'Intan Permata', 'Jaya Kusuma', 'Kiki Amelia', 'Lia Nurhaliza', 'Maman Sudirman',
            'Nina Rahmawati', 'Omar Bakri', 'Puji Lestari', 'Rudi Setiawan', 'Santi Wulandari',
            'Toni Gunawan', 'Uci Nurhaliza', 'Vicky Prasetyo', 'Widi Astuti', 'Yanti Kusuma'
        ];

        $kotaIndonesia = [
            'Jakarta', 'Surabaya', 'Bandung', 'Medan', 'Semarang', 'Makassar', 'Palembang',
            'Tangerang', 'Depok', 'Bekasi', 'Bogor', 'Yogyakarta', 'Malang', 'Solo', 'Padang',
            'Pekanbaru', 'Banjarmasin', 'Batam', 'Samarinda', 'Denpasar', 'Pontianak', 'Manado',
            'Balikpapan', 'Sukabumi', 'Tasikmalaya', 'Cirebon', 'Kediri', 'Tegal', 'Purwokerto',
            'Madiun', 'Probolinggo', 'Pasuruan', 'Mojokerto', 'Jember', 'Batu', 'Blitar', 'Lumajang',
            'Tuban', 'Lamongan', 'Sidoarjo', 'Gresik', 'Bangkalan', 'Pamekasan', 'Sumenep'
        ];

        // Generate 100 data pegawai
        for ($i = 0; $i < 100; $i++) {
            $nama = $namaPegawai[$i % count($namaPegawai)];
            $nip = '198' . str_pad($i + 1, 3, '0', STR_PAD_LEFT) . '0123456789';

            $tanggalLahir = Carbon::now()->subYears(rand(25, 55))->subDays(rand(0, 365));
            $tanggalMasuk = Carbon::now()->subYears(rand(0, 10))->subDays(rand(0, 365));

            Pegawai::create([
                'nip' => $nip,
                'nama' => $nama,
                'tempat_lahir' => $kotaIndonesia[array_rand($kotaIndonesia)],
                'tgl_lahir' => $tanggalLahir,
                'jenis_kelamin' => rand(0, 1) ? 'L' : 'P',
                'alamat' => 'Jl. ' . ['Sudirman', 'Thamrin', 'Gatot Subroto', 'Ahmad Yani', 'Diponegoro'][rand(0, 4)] . ' No. ' . rand(1, 200) . ', ' . $kotaIndonesia[array_rand($kotaIndonesia)],
                'no_hp' => '08' . rand(1, 9) . str_pad(rand(0, 999999999), 9, '0', STR_PAD_LEFT),
                'npwp' => rand(0, 1) ? str_pad(rand(0, 999999999999), 15, '0', STR_PAD_LEFT) : null,
                'foto' => null, // Tidak ada foto untuk seeder
                'id_agama' => $agamas->random()->id_agama,
                'id_golongan' => $golongans->random()->id_golongan,
                'id_eselon' => $eselons->random()->id_eselon,
                'id_jabatan' => $jabatans->random()->id_jabatan,
                'id_unit_kerja' => $unitKerjas->random()->id_unit_kerja,
                'tempat_tugas' => $unitKerjas->random()->tempat_tugas,
                'created_at' => $tanggalMasuk,
                'updated_at' => now(),
            ]);
        }
    }
}
