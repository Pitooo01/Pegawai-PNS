<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Jabatan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $totalPegawai = Pegawai::count();

        // Pegawai aktif: semua pegawai yang belum pensiun (usia < 58 tahun)
        $pegawaiAktif = Pegawai::where('created_at', '>=', now()->subYear())->count();

        // Pegawai baru (dalam 3 bulan terakhir)
        $pegawaiBaru = Pegawai::where('created_at', '>=', now()->subMonths(3))->count();

        // Pegawai pensiun (usia >= 58 tahun)
        $pegawaiPensiun = Pegawai::whereNotNull('tgl_lahir')
            ->whereRaw('TIMESTAMPDIFF(YEAR, tgl_lahir, CURDATE()) >= 58')
            ->count();

        // Aktivitas terbaru (5 pegawai terakhir yang ditambahkan)
        $aktivitasTerbaru = Pegawai::with(['jabatan', 'unitKerja'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Distribusi jabatan untuk chart
        $distribusiJabatan = Jabatan::withCount('pegawais')
            ->get()
            ->map(function ($jabatan) {
                return [
                    'nama_jabatan' => $jabatan->nama_jabatan,
                    'count' => $jabatan->pegawais_count
                ];
            });

        return view('dashboard', compact(
            'totalPegawai',
            'pegawaiAktif',
            'pegawaiBaru',
            'pegawaiPensiun',
            'aktivitasTerbaru',
            'distribusiJabatan'
        ));
    }
}
