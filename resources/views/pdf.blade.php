<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Pegawai</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        /* CSS Khusus untuk PDF */
        body {
            font-family: Arial, sans-serif;
            font-size: 8pt; /* Font kecil untuk banyak kolom */
        }
        /* PENTING: Mengatur orientasi kertas menjadi Landscape */
        @page {
            size: A4 landscape;
        }
        h1 {
            text-align: center;
            font-size: 14pt;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 3px 5px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
        }
        /* Mengatur lebar kolom agar totalnya mendekati 100% */
        .col-no { width: 3%; }
        .col-nip { width: 8%; }
        .col-nama { width: 12%; }
        .col-tempat { width: 6%; }
        .col-alamat { width: 14%; }
        .col-tgl { width: 7%; }
        .col-jk { width: 6%; }
        .col-gol { width: 4%; }
        .col-eselon { width: 4%; }
        .col-jabatan { width: 9%; }
        .col-tugas { width: 8%; }
        .col-agama { width: 5%; }
        .col-unit { width: 8%; }
        .col-hp { width: 4%; }
        .col-npwp { width: 8%; }
    </style>
</head>
<body>

    <h1>DAFTAR DATA PEGAWAI</h1>

    <table>
        <thead>
            <tr>
                <th class="col-no">No.</th>
                <th class="col-nip">NIP</th>
                <th class="col-nama">Nama Pegawai</th>
                <th class="col-tempat">Tempat Lahir</th>
                <th class="col-alamat">Alamat</th>
                <th class="col-tgl">Tanggal Lahir</th>
                <th class="col-jk">Jenis Kelamin</th>
                <th class="col-gol">Gol</th>
                <th class="col-eselon">Eselon</th>
                <th class="col-jabatan">Jabatan</th>
                <th class="col-tugas">Tempat Tugas</th>
                <th class="col-agama">Agama</th>
                <th class="col-unit">Unit Kerja</th>
                <th class="col-hp">No. Hp</th>
                <th class="col-npwp">NPWP</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            {{-- Loop melalui variabel $pegawais yang dikirim dari controller --}}
            @foreach ($pegawais as $data)
            <tr>
                <td class="col-no" style="text-align: center;">{{ $no++ }}</td>
                <td class="col-nip">{{ $data->nip }}</td>
                <td class="col-nama">{{ $data->nama }}</td>
                <td class="col-tempat">{{ $data->tempat_lahir }}</td>
                <td class="col-alamat">{{ $data->alamat }}</td>
                <td class="col-tgl">{{ date('d-m-Y', strtotime($data->tgl_lahir)) }}</td>
                <td class="col-jk">{{ $data->jenis_kelamin }}</td>
                {{-- Mengakses data melalui relasi (Pastikan nama kolom relasi sudah benar) --}}
                <td class="col-gol">{{ optional($data->golongan)->nama_golongan }}</td>
                <td class="col-eselon">{{ optional($data->eselon)->nama_eselon }}</td>
                <td class="col-jabatan">{{ optional($data->jabatan)->nama_jabatan }}</td>
                <td class="col-tugas">{{ $data->tempat_tugas }}</td>
                <td class="col-agama">{{ optional($data->agama)->nama_agama }}</td>
                <td class="col-unit">{{ optional($data->unitKerja)->nama_unit }}</td>
                <td class="col-hp">{{ $data->no_hp }}</td>
                <td class="col-npwp">{{ $data->npwp }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
