<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Agama;
use App\Models\Golongan;
use App\Models\Eselon;
use App\Models\Jabatan;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;

class PegawaiController extends Controller
{
    public function index()
    {
        $jabatans = Jabatan::select('id_jabatan', 'nama_jabatan')->get();
        $unitKerjas = UnitKerja::select('id_unit_kerja', 'nama_unit')->get();
        $totalPegawai = Pegawai::count();

        // Hitung pegawai aktif (misalnya yang belum pensiun atau masih aktif)
        // Asumsi ada kolom status_pegawai atau bisa berdasarkan created_at dalam 1 tahun terakhir
        $pegawaiAktif = Pegawai::where('created_at', '>=', now()->subYear())->count();

        // Hitung pegawai baru (dalam 3 bulan terakhir)
        $pegawaiBaru = Pegawai::where('created_at', '>=', now()->subMonths(3))->count();

        // Hitung pegawai pensiun (asumsi ada kolom status atau berdasarkan usia)
        // Untuk sementara, kita anggap pegawai dengan usia > 58 tahun sebagai pensiun
        $pegawaiPensiun = Pegawai::whereNotNull('tgl_lahir')
            ->whereRaw('TIMESTAMPDIFF(YEAR, tgl_lahir, CURDATE()) >= 58')
            ->count();

        return view('pegawai', compact('totalPegawai', 'pegawaiAktif', 'pegawaiBaru', 'pegawaiPensiun', 'jabatans', 'unitKerjas'));
    }

    public function getData(Request $request)
    {
        $draw = $request->get('draw');
        $start = $request->get('start', 0);
        $length = $request->get('length', 10);
        $search = $request->get('search')['value'] ?? '';
        $orderColumn = $request->get('order')[0]['column'] ?? 0;
        $orderDir = $request->get('order')[0]['dir'] ?? 'asc';

        $columns = ['nip', 'nama', 'jabatan.nama_jabatan', 'unitKerja.nama_unit', 'created_at'];

        $query = Pegawai::with(['agama', 'golongan', 'eselon', 'jabatan', 'unitKerja']);

        // Handle custom filters
        if ($request->has('jabatan') && !empty($request->jabatan)) {
            $query->whereHas('jabatan', function($q) use ($request) {
                $q->where('nama_jabatan', $request->jabatan);
            });
        }

        if ($request->has('unit') && !empty($request->unit)) {
            $query->whereHas('unitKerja', function($q) use ($request) {
                $q->where('nama_unit', $request->unit);
            });
        }

        if ($request->has('sort') && !empty($request->sort)) {
            $sortField = $request->sort;
            if ($sortField === 'jabatan') {
                $query->join('jabatan', 'pegawai.id_jabatan', '=', 'jabatan.id_jabatan')
                      ->orderBy('jabatan.nama_jabatan');
            } elseif ($sortField === 'tanggal-masuk') {
                $query->orderBy('created_at');
            } else {
                $query->orderBy($sortField);
            }
        }

        // Apply search
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('nip', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%")
                  ->orWhereHas('jabatan', function($jq) use ($search) {
                      $jq->where('nama_jabatan', 'like', "%{$search}%");
                  })
                  ->orWhereHas('unitKerja', function($uq) use ($search) {
                      $uq->where('nama_unit', 'like', "%{$search}%");
                  });
            });
        }

        // Apply ordering
        if (isset($columns[$orderColumn])) {
            $query->orderBy($columns[$orderColumn], $orderDir);
        }

        $totalRecords = $query->count();
        $pegawais = $query->skip($start)->take($length)->get();

        $data = [];
        foreach ($pegawais as $pegawai) {
            $data[] = [
                'checkbox' => '<input type="checkbox" class="form-check-input row-checkbox" data-id="' . $pegawai->id_pegawai . '">',
                'foto' => '<img src="' . ($pegawai->foto ? asset('storage/' . $pegawai->foto) : asset('img/logo.svg')) . '" alt="' . $pegawai->nama . '" class="rounded-circle" width="40" height="40">',
                'nip' => $pegawai->nip,
                'nama' => '<strong>' . $pegawai->nama . '</strong>',
                'jabatan' => $pegawai->jabatan->nama_jabatan ?? 'N/A',
                'unit_kerja' => $pegawai->unitKerja->nama_unit ?? 'N/A',
                'tanggal_masuk' => '<span class="badge bg-warning">' . \Carbon\Carbon::parse($pegawai->created_at)->format('d M Y') . '</span>',
                'aksi' => '<div class="btn-group" role="group">
                    <button type="button" class="btn btn-sm btn-outline-primary btn-lihat-detail" title="Lihat Detail" data-id="' . $pegawai->id_pegawai . '">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-warning btn-edit" title="Edit" data-id="' . $pegawai->id_pegawai . '">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger btn-hapus" title="Hapus" data-id="' . $pegawai->id_pegawai . '" data-nama="' . $pegawai->nama . '">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>'
            ];
        }

        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data' => $data
        ]);
    }

    public function show($id)
    {
        $pegawai = Pegawai::with(['agama', 'golongan', 'eselon', 'jabatan', 'unitKerja'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $pegawai
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nip' => 'required|string|max:20|unique:pegawai,nip',
            'nama' => 'required|string|max:100',
            'tempat_lahir' => 'nullable|string|max:50',
            'tgl_lahir' => 'nullable|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
            'npwp' => 'nullable|string|max:30',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'id_agama' => 'nullable|exists:agama,id_agama',
            'id_golongan' => 'nullable|exists:golongan,id_golongan',
            'id_eselon' => 'nullable|exists:eselon,id_eselon',
            'id_jabatan' => 'nullable|exists:jabatan,id_jabatan',
            'id_unit_kerja' => 'nullable|exists:unit_kerja,id_unit_kerja',
            'tempat_tugas' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->all();

        // Auto-populate tempat_tugas from selected unit_kerja
        if (!empty($data['id_unit_kerja'])) {
            $unitKerja = UnitKerja::find($data['id_unit_kerja']);
            if ($unitKerja && $unitKerja->tempat_tugas) {
                $data['tempat_tugas'] = $unitKerja->tempat_tugas;
            }
        }

        $foto_path = null;

        // Handle file upload
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $filename = $foto->hashName();

            // --- PERBAIKI BARIS INI ---
            // Gunakan folder tujuan ('foto_pegawai') dan secara eksplisit sebutkan disk 'public'
            $foto_path = $foto->storeAs('foto_pegawai', $filename, 'public');

            // Path yang disimpan di DB (relatif terhadap storage/app/public)
            $data['foto'] = 'foto_pegawai/' . $filename;
        }

        try {
            $pegawai = Pegawai::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Data pegawai berhasil disimpan',
                'data' => $pegawai->load(['agama', 'golongan', 'eselon', 'jabatan', 'unitKerja'])
            ]);
        } catch (\Exception $e) {

            // MODIFIKASI 3: Rollback (hapus) file foto jika penyimpanan database gagal
            if ($foto_path) {
                Storage::delete($foto_path);
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan data pegawai. Detail: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getDropdownData()
    {
        $kotaIndonesia = [
            'Jakarta', 'Surabaya', 'Bandung', 'Medan', 'Semarang', 'Makassar', 'Palembang', 'Tangerang',
            'Depok', 'Bekasi', 'Bogor', 'Yogyakarta', 'Malang', 'Solo', 'Padang', 'Pekanbaru',
            'Banjarmasin', 'Batam', 'Samarinda', 'Denpasar', 'Pontianak', 'Manado', 'Balikpapan',
            'Sukabumi', 'Tasikmalaya', 'Cirebon', 'Kediri', 'Tegal', 'Purwokerto', 'Madiun',
            'Probolinggo', 'Pasuruan', 'Mojokerto', 'Jember', 'Batu', 'Blitar', 'Kediri', 'Lumajang',
            'Tuban', 'Lamongan', 'Sidoarjo', 'Gresik', 'Bangkalan', 'Pamekasan', 'Sumenep'
        ];

        return response()->json([
            'agama' => Agama::select('id_agama', 'nama_agama')->get(),
            'golongan' => Golongan::select('id_golongan', 'nama_golongan', 'keterangan')->get(),
            'eselon' => Eselon::select('id_eselon', 'nama_eselon', 'keterangan')->get(),
            'jabatan' => Jabatan::with('eselon')->select('id_jabatan', 'nama_jabatan', 'id_eselon')->get(),
            'unit_kerja' => UnitKerja::select('id_unit_kerja', 'nama_unit', 'tempat_tugas')->get(),
            'kota_indonesia' => $kotaIndonesia,
        ]);
    }

    public function exportPdf()
    {
        $pegawais = Pegawai::with(['agama', 'golongan', 'eselon', 'jabatan', 'unitKerja'])->get();
        // ... logika pengambilan data ...
        $pdf = Pdf::loadView('pdf', compact('pegawais'));

        // Ini yang akan memicu proses download di browser setelah konfirmasi SweetAlert
        return $pdf->download('Data_Pegawai_' . date('Ymd_His') . '.pdf');
    }

    public function exportExcel()
    {
        $pegawais = Pegawai::with(['agama', 'golongan', 'eselon', 'jabatan', 'unitKerja'])->get();

        // Create Excel file using PHPExcel or similar library
        // For now, we'll return a simple CSV response
        $filename = 'Data_Pegawai_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($pegawais) {
            $file = fopen('php://output', 'w');

            // CSV headers
            fputcsv($file, [
                'NIP',
                'Nama',
                'Tempat Lahir',
                'Tanggal Lahir',
                'Jenis Kelamin',
                'Agama',
                'Golongan',
                'Eselon',
                'Jabatan',
                'Unit Kerja',
                'Tempat Tugas',
                'No HP',
                'NPWP',
                'Alamat'
            ]);

            // CSV data
            foreach ($pegawais as $pegawai) {
                fputcsv($file, [
                    $pegawai->nip,
                    $pegawai->nama,
                    $pegawai->tempat_lahir,
                    $pegawai->tgl_lahir,
                    $pegawai->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                    $pegawai->agama ? $pegawai->agama->nama_agama : '',
                    $pegawai->golongan ? $pegawai->golongan->nama_golongan : '',
                    $pegawai->eselon ? $pegawai->eselon->nama_eselon : '',
                    $pegawai->jabatan ? $pegawai->jabatan->nama_jabatan : '',
                    $pegawai->unitKerja ? $pegawai->unitKerja->nama_unit : '',
                    $pegawai->tempat_tugas,
                    $pegawai->no_hp,
                    $pegawai->npwp,
                    $pegawai->alamat
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportSelectedPdf(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids)) {
            return response()->json(['success' => false, 'message' => 'Tidak ada data yang dipilih untuk diekspor.'], 400);
        }

        $pegawais = Pegawai::with(['agama', 'golongan', 'eselon', 'jabatan', 'unitKerja'])
            ->whereIn('id_pegawai', $ids)
            ->get();

        if ($pegawais->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Data pegawai tidak ditemukan.'], 404);
        }

        $pdf = Pdf::loadView('pdf', compact('pegawais'));

        return $pdf->download('Data_Pegawai_Terpilih_' . date('Ymd_His') . '.pdf');
    }

    public function exportSelectedExcel(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids)) {
            return response()->json(['success' => false, 'message' => 'Tidak ada data yang dipilih untuk diekspor.'], 400);
        }

        $pegawais = Pegawai::with(['agama', 'golongan', 'eselon', 'jabatan', 'unitKerja'])
            ->whereIn('id_pegawai', $ids)
            ->get();

        if ($pegawais->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Data pegawai tidak ditemukan.'], 404);
        }

        // Create Excel file using PHPExcel or similar library
        // For now, we'll return a simple CSV response
        $filename = 'Data_Pegawai_Terpilih_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($pegawais) {
            $file = fopen('php://output', 'w');

            // CSV headers
            fputcsv($file, [
                'NIP',
                'Nama',
                'Tempat Lahir',
                'Tanggal Lahir',
                'Jenis Kelamin',
                'Agama',
                'Golongan',
                'Eselon',
                'Jabatan',
                'Unit Kerja',
                'Tempat Tugas',
                'No HP',
                'NPWP',
                'Alamat'
            ]);

            // CSV data
            foreach ($pegawais as $pegawai) {
                fputcsv($file, [
                    $pegawai->nip,
                    $pegawai->nama,
                    $pegawai->tempat_lahir,
                    $pegawai->tgl_lahir,
                    $pegawai->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                    $pegawai->agama ? $pegawai->agama->nama_agama : '',
                    $pegawai->golongan ? $pegawai->golongan->nama_golongan : '',
                    $pegawai->eselon ? $pegawai->eselon->nama_eselon : '',
                    $pegawai->jabatan ? $pegawai->jabatan->nama_jabatan : '',
                    $pegawai->unitKerja ? $pegawai->unitKerja->nama_unit : '',
                    $pegawai->tempat_tugas,
                    $pegawai->no_hp,
                    $pegawai->npwp,
                    $pegawai->alamat
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nip' => 'required|string|max:20|unique:pegawai,nip,' . $id . ',id_pegawai',
            'nama' => 'required|string|max:100',
            'tempat_lahir' => 'nullable|string|max:50',
            'tgl_lahir' => 'nullable|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
            'npwp' => 'nullable|string|max:30',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'id_agama' => 'nullable|exists:agama,id_agama',
            'id_golongan' => 'nullable|exists:golongan,id_golongan',
            'id_eselon' => 'nullable|exists:eselon,id_eselon',
            'id_jabatan' => 'nullable|exists:jabatan,id_jabatan',
            'id_unit_kerja' => 'nullable|exists:unit_kerja,id_unit_kerja',
            'tempat_tugas' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $pegawai = Pegawai::findOrFail($id);
        $data = $request->all();

        // Auto-populate tempat_tugas from selected unit_kerja
        if (!empty($data['id_unit_kerja'])) {
            $unitKerja = UnitKerja::find($data['id_unit_kerja']);
            if ($unitKerja && $unitKerja->tempat_tugas) {
                $data['tempat_tugas'] = $unitKerja->tempat_tugas;
            }
        }

        // Handle file upload
        if ($request->hasFile('foto')) {
            // Delete old foto if exists
            if ($pegawai->foto) {
                Storage::disk('public')->delete($pegawai->foto);
            }

            $foto = $request->file('foto');
            $filename = $foto->hashName();
            $foto_path = $foto->storeAs('foto_pegawai', $filename, 'public');
            $data['foto'] = 'foto_pegawai/' . $filename;
        }

        try {
            $pegawai->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Data pegawai berhasil diperbarui',
                'data' => $pegawai->load(['agama', 'golongan', 'eselon', 'jabatan', 'unitKerja'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data pegawai: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $pegawai = Pegawai::findOrFail($id);

            // Hapus file foto jika ada
            if ($pegawai->foto) {
                $fotoPath = storage_path('app/public/' . $pegawai->foto);
                if (file_exists($fotoPath)) {
                    unlink($fotoPath);
                }
            }

            // Hapus data pegawai
            $pegawai->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data pegawai berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data pegawai: ' . $e->getMessage()
            ], 500);
        }
    }
}
