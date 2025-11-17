<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Data Pegawai - Data Pegawai PNS</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    <link rel="icon" type="img/images" href="{{ url('img/logo.svg') }}">
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar p-3">
                <div class="d-flex flex-column">
                    <div class="logo-container mb-4">
                        <div class="logo-icon">
                            <img src="{{ asset('img/logo.svg') }}" alt="Logo" width="50" height="50">
                        </div>
                        <h5 class="mb-0 mt-2">DATA PEGAWAI PNS</h5>
                    </div>
                    <hr class="my-3">
                    <ul class="nav flex-column">
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link active" href="#">
                                <i class="fas fa-users me-2"></i>Data Pegawai
                            </a>
                        </li>
                    </ul>
                    <hr class="my-4">
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div
                    class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">
                        Data Pegawai
                    </h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <button type="button" class="btn btn-primary btn-sm me-2" data-bs-toggle="modal"
                            data-bs-target="#tambahPegawaiModal">
                            <i class="fas fa-plus me-1"></i>Tambah Pegawai
                        </button>
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-info btn-sm dropdown-toggle" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="fas fa-file-export me-1"></i>Download
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#" id="downloadPdfBtn">
                                        <i class="fas fa-file-pdf me-2"></i>Download PDF
                                    </a></li>
                                <li><a class="dropdown-item" href="#" id="downloadExcelBtn">
                                        <i class="fas fa-file-excel me-2"></i>Download Excel
                                    </a></li>
                            </ul>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-keluar btn-sm">
                                <i class="fas fa-sign-out-alt me-1"></i>Logout
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <div class="card card-dashboard stat-card">
                            <div class="card-body text-center">
                                <i class="fas fa-users fa-2x mb-2"></i>
                                <h4 class="card-title" id="totalPegawai">{{ number_format($totalPegawai, 0, ',', '.') }}
                                </h4>
                                <p class="card-text">Total Pegawai</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card card-dashboard stat-card blue">
                            <div class="card-body text-center">
                                <i class="fas fa-user-check fa-2x mb-2"></i>
                                <h4 class="card-title" id="pegawaiAktif">{{ number_format($pegawaiAktif, 0, ',', '.') }}</h4>
                                <p class="card-text">Pegawai Aktif</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card card-dashboard stat-card green">
                            <div class="card-body text-center">
                                <i class="fas fa-user-plus fa-2x mb-2"></i>
                                <h4 class="card-title" id="pegawaiBaru">{{ number_format($pegawaiBaru, 0, ',', '.') }}</h4>
                                <p class="card-text">Pegawai Baru</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card card-dashboard stat-card orange">
                            <div class="card-body text-center">
                                <i class="fas fa-user-times fa-2x mb-2"></i>
                                <h4 class="card-title" id="pegawaiPensiun">{{ number_format($pegawaiPensiun, 0, ',', '.') }}</h4>
                                <p class="card-text">Pegawai Pensiun</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters and Search -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card card-dashboard">
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                                            <input type="text" class="form-control" placeholder="Cari Pegawai..."
                                                id="searchInput">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <select class="form-select" id="jabatanFilter">
                                            <option value="">Pilih Jabatan</option>
                                            @foreach ($jabatans as $jabatan)
                                                <option value="{{ $jabatan->nama_jabatan }}">
                                                    {{ $jabatan->nama_jabatan }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <select class="form-select" id="unitFilter">
                                            <option value="">Pilih Unit Kerja</option>
                                            @foreach ($unitKerjas as $unit)
                                                <option value="{{ $unit->nama_unit }}">
                                                    {{ $unit->nama_unit }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <select class="form-select" id="sortBy">
                                            <option value="nama">Urutkan: Nama</option>
                                            <option value="nip">Urutkan: NIP</option>
                                            <option value="jabatan">Urutkan: Jabatan</option>
                                            <option value="tanggal-masuk">Urutkan: Tanggal Masuk</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-outline-secondary w-100"
                                            id="resetFilters">
                                            <i class="fas fa-undo me-1"></i>Reset
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Employee Table -->
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="card card-dashboard">
                            <div class="card-header d-flex justify-content-between align-items-center p-3">
                                <h5 class="mb-0">
                                    Daftar Pegawai
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0" id="pegawaiTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col">
                                                    <input type="checkbox" class="form-check-input" id="selectAll">
                                                </th>
                                                <th scope="col">Foto</th>
                                                <th scope="col">NIP</th>
                                                <th scope="col">Nama</th>
                                                <th scope="col">Jabatan</th>
                                                <th scope="col">Unit Kerja</th>
                                                <th scope="col">Tanggal Masuk</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Data will be loaded via AJAX -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer bg-light">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted">
                                            <span id="selectedCount">0</span> pegawai dipilih
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bulk Actions (shown when items are selected) -->
                <div class="row" id="bulkActions" style="display: none;">
                    <div class="col-12">
                        <div class="card card-dashboard border-warning">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><span id="bulkSelectedCount">0</span> pegawai dipilih</strong>
                                    </div>
                                    <div>
                                        <button type="button" class="btn btn-success btn-sm me-2" id="exportTerpilihBtn">
                                            <i class="fas fa-file-pdf me-1"></i>Export PDF Terpilih
                                        </button>

                                        <button type="button" class="btn btn-danger btn-sm" id="hapusTerpilihBtn">
                                            <i class="fas fa-trash me-1"></i>Hapus Terpilih
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal Detail Pegawai -->
    <div class="modal fade" id="detailPegawaiModal" tabindex="-1" aria-labelledby="detailPegawaiModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content shadow-lg border-0" style="border-radius: 15px; overflow: hidden;">
                <div class="modal-header bg-gradient-info text-white"
                    style="background: linear-gradient(135deg, #0080ff 0%, #162c38 100%);">
                    <h5 class="modal-title fw-bold" id="detailPegawaiModalLabel">
                        Detail Pegawai
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div id="detailContent">
                        <!-- Content will be loaded here -->
                        <div class="text-center">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Memuat data...</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0" style="border-radius: 0 0 15px 15px;">
                    <button type="button" class="btn btn-outline-secondary px-4 py-2 fw-semibold"
                        data-bs-dismiss="modal" style="border-radius: 8px;">
                        <i class="fas fa-times me-1"></i>Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Pegawai -->
    <div class="modal fade" id="editPegawaiModal" tabindex="-1" aria-labelledby="editPegawaiModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content shadow-lg border-0" style="border-radius: 15px; overflow: hidden;">
                <div class="modal-header bg-gradient-warning text-white"
                    style="background: linear-gradient(135deg, #0080ff 0%, #162c38 100%);">
                    <h5 class="modal-title fw-bold" id="editPegawaiModalLabel">
                        Edit Pegawai
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="editPegawaiForm" enctype="multipart/form-data">
                        <input type="hidden" id="edit_pegawai_id" name="id_pegawai">
                        <!-- Informasi Pribadi -->
                        <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
                            <div class="card-header bg-light border-0" style="border-radius: 10px 10px 0 0;">
                                <h6 class="mb-0 text-primary fw-bold">
                                    <i class="fas fa-id-card me-2"></i>Informasi Pribadi
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_nip" class="form-label fw-semibold">
                                            NIP
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-id-badge"></i></span>
                                            <input type="text" class="form-control border-start-0" id="edit_nip"
                                                name="nip" placeholder="Masukkan NIP"
                                                style="border-radius: 0 8px 8px 0;">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_nama" class="form-label fw-semibold">
                                            Nama Lengkap
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-signature"></i></span>
                                            <input type="text" class="form-control border-start-0" id="edit_nama"
                                                name="nama" placeholder="Masukkan nama lengkap"
                                                style="border-radius: 0 8px 8px 0;">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_tempat_lahir" class="form-label fw-semibold">
                                            Tempat Lahir
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i class="fas fa-city"></i></span>
                                            <input type="text" class="form-control border-start-0"
                                                id="edit_tempat_lahir" name="tempat_lahir"
                                                placeholder="Masukkan tempat lahir"
                                                style="border-radius: 0 8px 8px 0;">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_tgl_lahir" class="form-label fw-semibold">
                                            Tanggal Lahir
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-birthday-cake"></i></span>
                                            <input type="date" class="form-control border-start-0" id="edit_tgl_lahir"
                                                name="tgl_lahir" style="border-radius: 0 8px 8px 0;">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_jenis_kelamin" class="form-label fw-semibold">
                                            Jenis Kelamin
                                        </label>
                                        <div class="d-flex gap-4 ps-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="jenis_kelamin"
                                                    id="edit_jenis_kelamin_l" value="L">
                                                <label class="form-check-label fw-medium" for="edit_jenis_kelamin_l">
                                                    Laki-laki
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="jenis_kelamin"
                                                    id="edit_jenis_kelamin_p" value="P">
                                                <label class="form-check-label fw-medium" for="edit_jenis_kelamin_p">
                                                    Perempuan
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_id_agama" class="form-label fw-semibold">
                                            Agama
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-place-of-worship"></i></span>
                                            <select class="form-select border-start-0" id="edit_id_agama" name="id_agama"
                                                style="border-radius: 0 8px 8px 0;">
                                                <option value="">Pilih Agama</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Kepegawaian -->
                        <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
                            <div class="card-header bg-light border-0" style="border-radius: 10px 10px 0 0;">
                                <h6 class="mb-0 text-success fw-bold">
                                    <i class="fas fa-briefcase me-2"></i>Informasi Kepegawaian
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_id_golongan" class="form-label fw-semibold">
                                            Golongan
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-award"></i></span>
                                            <select class="form-select border-start-0" id="edit_id_golongan"
                                                name="id_golongan" style="border-radius: 0 8px 8px 0;">
                                                <option value="">Pilih Golongan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_id_eselon" class="form-label fw-semibold">
                                            Eselon
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-crown"></i></span>
                                            <select class="form-select border-start-0" id="edit_id_eselon"
                                                name="id_eselon" style="border-radius: 0 8px 8px 0;">
                                                <option value="">Pilih Eselon</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_id_jabatan" class="form-label fw-semibold">
                                            Jabatan
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-briefcase"></i></span>
                                            <select class="form-select border-start-0" id="edit_id_jabatan"
                                                name="id_jabatan" style="border-radius: 0 8px 8px 0;">
                                                <option value="">Pilih Jabatan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_id_unit_kerja" class="form-label fw-semibold">
                                            Unit Kerja
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-briefcase"></i></span>
                                            <select class="form-select border-start-0" id="edit_id_unit_kerja"
                                                name="id_unit_kerja" style="border-radius: 0 8px 8px 0;">
                                                <option value="">Pilih Unit Kerja</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <label for="edit_tempat_tugas" class="form-label fw-semibold">
                                        Tempat Tugas
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i
                                                class="fas fa-map-marker-alt"></i></span>
                                        <input type="text" class="form-control border-start-0" id="edit_tempat_tugas"
                                            name="tempat_tugas"
                                            placeholder="Otomatis Tampil Setelah Memilih Unit Kerja"
                                            style="border-radius: 0 8px 8px 0;" disabled>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Kontak & Tambahan -->
                        <div class="card border-0 shadow-sm" style="border-radius: 10px;">
                            <div class="card-header bg-light border-0" style="border-radius: 10px 10px 0 0;">
                                <h6 class="mb-0 text-info fw-bold">
                                    <i class="fas fa-address-book me-2"></i>Kontak & Informasi Tambahan
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_no_hp" class="form-label fw-semibold">
                                            No. HP
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-mobile-alt"></i></span>
                                            <input type="tel" class="form-control border-start-0" id="edit_no_hp"
                                                name="no_hp" placeholder="Masukkan nomor HP"
                                                style="border-radius: 0 8px 8px 0;">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_npwp" class="form-label fw-semibold">
                                            NPWP
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-receipt"></i></span>
                                            <input type="text" class="form-control border-start-0" id="edit_npwp"
                                                name="npwp" placeholder="Masukkan NPWP"
                                                style="border-radius: 0 8px 8px 0;">
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_alamat" class="form-label fw-semibold">
                                        Alamat
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i
                                                class="fas fa-map-marked-alt"></i></span>
                                        <textarea class="form-control border-start-0" id="edit_alamat" name="alamat" rows="3"
                                            placeholder="Masukkan alamat lengkap" style="border-radius: 0 8px 8px 0; resize: vertical;"></textarea>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_foto" class="form-label fw-semibold">
                                        Foto
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-image"></i></span>
                                        <input type="file" class="form-control border-start-0" id="edit_foto"
                                            name="foto" accept="image/*" style="border-radius: 0 8px 8px 0;">
                                        <label class="input-group-text bg-light" for="edit_foto">
                                            <i class="fas fa-upload"></i>
                                        </label>
                                    </div>
                                    <div class="form-text">Format: JPG, PNG, GIF. Maksimal 2MB. Kosongkan jika tidak ingin mengubah foto.</div>
                                    <div id="currentFotoContainer" class="mt-2" style="display: none;">
                                        <small class="text-muted">Foto saat ini:</small><br>
                                        <img id="currentFoto" src="" alt="Foto saat ini" class="rounded" width="100" height="100" style="object-fit: cover;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light border-0" style="border-radius: 0 0 15px 15px;">
                    <button type="button" class="btn btn-outline-secondary px-4 py-2 fw-semibold"
                        data-bs-dismiss="modal" style="border-radius: 8px;">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="button" class="btn btn-warning px-4 py-2 fw-semibold" id="updatePegawaiBtn"
                        style="border-radius: 8px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                        <i class="fas fa-save me-1"></i>Update
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Pegawai -->
    <div class="modal fade" id="tambahPegawaiModal" tabindex="-1" aria-labelledby="tambahPegawaiModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content shadow-lg border-0" style="border-radius: 15px; overflow: hidden;">
                <div class="modal-header bg-gradient-primary text-white"
                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="modal-title fw-bold" id="tambahPegawaiModalLabel">
                        Tambah Pegawai Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="tambahPegawaiForm" enctype="multipart/form-data">
                        <!-- Informasi Pribadi -->
                        <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
                            <div class="card-header bg-light border-0" style="border-radius: 10px 10px 0 0;">
                                <h6 class="mb-0 text-primary fw-bold">
                                    <i class="fas fa-id-card me-2"></i>Informasi Pribadi
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="nip" class="form-label fw-semibold">
                                            NIP
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-id-badge"></i></span>
                                            <input type="text" class="form-control border-start-0" id="nip"
                                                name="nip" placeholder="Masukkan NIP"
                                                style="border-radius: 0 8px 8px 0;">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="nama" class="form-label fw-semibold">
                                            Nama Lengkap
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-signature"></i></span>
                                            <input type="text" class="form-control border-start-0" id="nama"
                                                name="nama" placeholder="Masukkan nama lengkap"
                                                style="border-radius: 0 8px 8px 0;">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="tempat_lahir" class="form-label fw-semibold">
                                            Tempat Lahir
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i class="fas fa-city"></i></span>
                                            <input type="text" class="form-control border-start-0"
                                                id="tempat_lahir" name="tempat_lahir"
                                                placeholder="Masukkan tempat lahir"
                                                style="border-radius: 0 8px 8px 0;">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="tgl_lahir" class="form-label fw-semibold">
                                            Tanggal Lahir
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-birthday-cake"></i></span>
                                            <input type="date" class="form-control border-start-0" id="tgl_lahir"
                                                name="tgl_lahir" style="border-radius: 0 8px 8px 0;">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="jenis_kelamin" class="form-label fw-semibold">
                                            Jenis Kelamin
                                        </label>
                                        <div class="d-flex gap-4 ps-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="jenis_kelamin"
                                                    id="jenis_kelamin_l" value="L">
                                                <label class="form-check-label fw-medium" for="jenis_kelamin_l">
                                                    Laki-laki
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="jenis_kelamin"
                                                    id="jenis_kelamin_p" value="P">
                                                <label class="form-check-label fw-medium" for="jenis_kelamin_p">
                                                    Perempuan
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="id_agama" class="form-label fw-semibold">
                                            Agama
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-place-of-worship"></i></span>
                                            <select class="form-select border-start-0" id="id_agama" name="id_agama"
                                                style="border-radius: 0 8px 8px 0;">
                                                <option value="">Pilih Agama</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Kepegawaian -->
                        <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
                            <div class="card-header bg-light border-0" style="border-radius: 10px 10px 0 0;">
                                <h6 class="mb-0 text-success fw-bold">
                                    <i class="fas fa-briefcase me-2"></i>Informasi Kepegawaian
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="id_golongan" class="form-label fw-semibold">
                                            Golongan
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-award"></i></span>
                                            <select class="form-select border-start-0" id="id_golongan"
                                                name="id_golongan" style="border-radius: 0 8px 8px 0;">
                                                <option value="">Pilih Golongan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="id_eselon" class="form-label fw-semibold">
                                            Eselon
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-crown"></i></span>
                                            <select class="form-select border-start-0" id="id_eselon"
                                                name="id_eselon" style="border-radius: 0 8px 8px 0;">
                                                <option value="">Pilih Eselon</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="id_jabatan" class="form-label fw-semibold">
                                            Jabatan
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-briefcase"></i></span>
                                            <select class="form-select border-start-0" id="id_jabatan"
                                                name="id_jabatan" style="border-radius: 0 8px 8px 0;">
                                                <option value="">Pilih Jabatan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="id_unit_kerja" class="form-label fw-semibold">
                                            Unit Kerja
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-briefcase"></i></span>
                                            <select class="form-select border-start-0" id="id_unit_kerja"
                                                name="id_unit_kerja" style="border-radius: 0 8px 8px 0;">
                                                <option value="">Pilih Unit Kerja</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                {{-- <div class="row"> --}}
                                <div class="row">
                                    <label for="tempat_tugas" class="form-label fw-semibold">
                                        Tempat Tugas
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i
                                                class="fas fa-map-marker-alt"></i></span>
                                        <input type="text" class="form-control border-start-0" id="tempat_tugas"
                                            name="tempat_tugas"
                                            placeholder="Otomatis Tampil Setelah Memilih Unit Kerja"
                                            style="border-radius: 0 8px 8px 0;" disabled>
                                    </div>
                                </div>
                                {{-- </div> --}}
                            </div>
                        </div>

                        <!-- Informasi Kontak & Tambahan -->
                        <div class="card border-0 shadow-sm" style="border-radius: 10px;">
                            <div class="card-header bg-light border-0" style="border-radius: 10px 10px 0 0;">
                                <h6 class="mb-0 text-info fw-bold">
                                    <i class="fas fa-address-book me-2"></i>Kontak & Informasi Tambahan
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="no_hp" class="form-label fw-semibold">
                                            No. HP
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-mobile-alt"></i></span>
                                            <input type="tel" class="form-control border-start-0" id="no_hp"
                                                name="no_hp" placeholder="Masukkan nomor HP"
                                                style="border-radius: 0 8px 8px 0;">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="npwp" class="form-label fw-semibold">
                                            NPWP
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-receipt"></i></span>
                                            <input type="text" class="form-control border-start-0" id="npwp"
                                                name="npwp" placeholder="Masukkan NPWP"
                                                style="border-radius: 0 8px 8px 0;">
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="alamat" class="form-label fw-semibold">
                                        Alamat
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i
                                                class="fas fa-map-marked-alt"></i></span>
                                        <textarea class="form-control border-start-0" id="alamat" name="alamat" rows="3"
                                            placeholder="Masukkan alamat lengkap" style="border-radius: 0 8px 8px 0; resize: vertical;"></textarea>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="foto" class="form-label fw-semibold">
                                        Foto
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-image"></i></span>
                                        <input type="file" class="form-control border-start-0" id="foto"
                                            name="foto" accept="image/*" style="border-radius: 0 8px 8px 0;">
                                        <label class="input-group-text bg-light" for="foto">
                                            <i class="fas fa-upload"></i>
                                        </label>
                                    </div>
                                    <div class="form-text">Format: JPG, PNG, GIF. Maksimal 2MB.</div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light border-0" style="border-radius: 0 0 15px 15px;">
                    <button type="button" class="btn btn-outline-secondary px-4 py-2 fw-semibold"
                        data-bs-dismiss="modal" style="border-radius: 8px;">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="button" class="btn btn-primary px-4 py-2 fw-semibold" id="simpanPegawaiBtn"
                        style="border-radius: 8px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                        <i class="fas fa-save me-1"></i>Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .card {
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
        }

        .form-control,
        .form-select {
            transition: border-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .input-group-text {
            border: 1px solid #ced4da;
            border-right: none;
        }

        .btn:hover {
            transform: translateY(-1px);
            transition: all 0.2s ease-in-out;
        }

        /* Custom pagination styles */
        .pagination {
            margin-bottom: 0;
            justify-content: center;
        }

        .pagination-container .pagination {
            margin-bottom: 0;
            justify-content: flex-end !important;
        }

        .pagination-container .pagination .page-link {
            padding: 4px 8px !important;
            font-size: 12px !important;
            min-width: 28px !important;
        }

        .pagination-container .pagination .page-item .page-link[aria-label="Previous"],
        .pagination-container .pagination .page-item .page-link[aria-label="Next"] {
            padding: 4px 6px !important;
        }

        .pagination .page-link {
            color: #667eea;
            border-color: #dee2e6;
            border-radius: 4px !important;
            margin: 0 1px;
            padding: 6px 10px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s ease;
            min-width: 35px;
            text-align: center;
        }

        .pagination .page-item.active .page-link {
            background-color: #667eea;
            color: white;
            border-color: #667eea;
            box-shadow: 0 2px 4px rgba(102, 126, 234, 0.3);
        }

        .pagination .page-link:hover {
            color: #5a67d8;
            background-color: #f7fafc;
            border-color: #cbd5e0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .pagination .page-item.disabled .page-link {
            color: #a0aec0;
            background-color: #f7fafc;
            border-color: #e2e8f0;
            cursor: not-allowed;
        }

        .pagination .page-item:first-child .page-link {
            border-top-left-radius: 6px !important;
            border-bottom-left-radius: 6px !important;
        }

        .pagination .page-item:last-child .page-link {
            border-top-right-radius: 6px !important;
            border-bottom-right-radius: 6px !important;
        }

        /* Previous/Next button specific styles */
        .pagination .page-item .page-link[aria-label="Previous"],
        .pagination .page-item .page-link[aria-label="Next"] {
            font-weight: 600;
            padding: 6px 12px;
        }

        /* Responsive pagination */
        @media (max-width: 576px) {
            .pagination {
                flex-wrap: wrap;
                justify-content: center;
            }

            .pagination .page-link {
                padding: 4px 6px;
                font-size: 12px;
                min-width: 30px;
            }

            .pagination .page-item .page-link[aria-label="Previous"],
            .pagination .page-item .page-link[aria-label="Next"] {
                padding: 4px 8px;
            }
        }
    </style>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- jQuery (required for DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const downloadPdfBtn = document.getElementById('downloadPdfBtn');
            const downloadExcelBtn = document.getElementById('downloadExcelBtn');

            if (downloadPdfBtn) {
                downloadPdfBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Konfirmasi Unduhan',
                        text: "Apakah Anda yakin ingin mengunduh seluruh data pegawai dalam format PDF?",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, Unduh!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Jika pengguna setuju, arahkan ke route download
                            // Gunakan fungsi route() Laravel untuk memastikan URL benar
                            const downloadUrl = "{{ route('pegawai.exportPdf') }}";
                            window.location.href = downloadUrl;

                            // Opsional: Tampilkan pesan sukses setelah download dimulai
                            Swal.fire({
                                title: 'Mengunduh!',
                                text: 'Proses unduhan dimulai. File akan tersedia di folder lokal Anda.',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }
                    });
                });
            }

            if (downloadExcelBtn) {
                downloadExcelBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Konfirmasi Unduhan',
                        text: "Apakah Anda yakin ingin mengunduh seluruh data pegawai dalam format Excel?",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#28a745',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, Unduh!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Jika pengguna setuju, arahkan ke route download
                            const downloadUrl = "{{ route('pegawai.exportExcel') }}";
                            window.location.href = downloadUrl;

                            // Opsional: Tampilkan pesan sukses setelah download dimulai
                            Swal.fire({
                                title: 'Mengunduh!',
                                text: 'Proses unduhan dimulai. File akan tersedia di folder lokal Anda.',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }
                    });
                });
            }
        });

        // Function to show detail modal
        function showDetailModal(pegawaiId) {
            const modal = new bootstrap.Modal(document.getElementById('detailPegawaiModal'));
            const detailContent = document.getElementById('detailContent');

            // Show loading state
            detailContent.innerHTML = `
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Memuat data...</p>
                </div>
            `;

            modal.show();

            // Fetch pegawai detail
            fetch(`/pegawai/${pegawaiId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const pegawai = data.data;
                        detailContent.innerHTML = generateDetailHTML(pegawai);
                    } else {
                        detailContent.innerHTML = `
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Gagal memuat data pegawai.
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    detailContent.innerHTML = `
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Terjadi kesalahan saat memuat data.
                        </div>
                    `;
                });
        }

        // Function to generate detail HTML
        function generateDetailHTML(pegawai) {
            const formatDate = (dateString) => {
                if (!dateString) return '-';
                const date = new Date(dateString);
                return date.toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                });
            };

            const formatValue = (value) => value || '-';

            return `
                <div class="row">
                    <!-- Foto dan Info Dasar -->
                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 10px;">
                            <div class="card-body text-center">
                                <img src="${pegawai.foto ? '/storage/' + pegawai.foto : '/img/logo.svg'}"
                                     alt="${pegawai.nama}"
                                     class="rounded-circle mb-3"
                                     width="120" height="120"
                                     style="object-fit: cover; border: 3px solid #e9ecef;">
                                <h5 class="card-title mb-1">${pegawai.nama}</h5>
                                <p class="text-muted mb-3">${pegawai.nip}</p>
                                <div class="badge bg-primary fs-6 px-3 py-2">
                                    <i class="fas fa-briefcase me-1"></i>
                                    ${formatValue(pegawai.jabatan?.nama_jabatan)}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Pribadi -->
                    <div class="col-md-8">
                        <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
                            <div class="card-header bg-light border-0" style="border-radius: 10px 10px 0 0;">
                                <h6 class="mb-0 text-primary fw-bold">
                                    <i class="fas fa-id-card me-2"></i>Informasi Pribadi
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex justify-content-between">
                                            <strong>NIP:</strong>
                                            <span>${pegawai.nip}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex justify-content-between">
                                            <strong>Nama:</strong>
                                            <span>${pegawai.nama}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex justify-content-between">
                                            <strong>Tempat Lahir:</strong>
                                            <span>${formatValue(pegawai.tempat_lahir)}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex justify-content-between">
                                            <strong>Tanggal Lahir:</strong>
                                            <span>${formatDate(pegawai.tgl_lahir)}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex justify-content-between">
                                            <strong>Jenis Kelamin:</strong>
                                            <span>${pegawai.jenis_kelamin === 'L' ? 'Laki-laki' : pegawai.jenis_kelamin === 'P' ? 'Perempuan' : '-'}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex justify-content-between">
                                            <strong>Agama:</strong>
                                            <span>${formatValue(pegawai.agama?.nama_agama)}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Kepegawaian -->
                        <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
                            <div class="card-header bg-light border-0" style="border-radius: 10px 10px 0 0;">
                                <h6 class="mb-0 text-success fw-bold">
                                    <i class="fas fa-briefcase me-2"></i>Informasi Kepegawaian
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex justify-content-between">
                                            <strong>Golongan:</strong>
                                            <span>${formatValue(pegawai.golongan?.nama_golongan)}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex justify-content-between">
                                            <strong>Eselon:</strong>
                                            <span>${formatValue(pegawai.eselon?.nama_eselon)}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex justify-content-between">
                                            <strong>Jabatan:</strong>
                                            <span>${formatValue(pegawai.jabatan?.nama_jabatan)}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex justify-content-between">
                                            <strong>Unit Kerja:</strong>
                                            <span>${formatValue(pegawai.unit_kerja?.nama_unit)}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex justify-content-between">
                                            <strong>Tempat Tugas:</strong>
                                            <span>${formatValue(pegawai.tempat_tugas)}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Kontak -->
                        <div class="card border-0 shadow-sm" style="border-radius: 10px;">
                            <div class="card-header bg-light border-0" style="border-radius: 10px 10px 0 0;">
                                <h6 class="mb-0 text-info fw-bold">
                                    <i class="fas fa-address-book me-2"></i>Kontak & Informasi Tambahan
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex justify-content-between">
                                            <strong>No. HP:</strong>
                                            <span>${formatValue(pegawai.no_hp)}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex justify-content-between">
                                            <strong>NPWP:</strong>
                                            <span>${formatValue(pegawai.npwp)}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <strong class="me-3">Alamat:</strong>
                                            <span class="text-end">${formatValue(pegawai.alamat)}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }

        // Initialize DataTables
        $(document).ready(function() {
            $('#pegawaiTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('pegawai.data') }}',
                    type: 'GET'
                },
                columns: [{
                        data: 'checkbox',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'foto',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'nip',
                        orderable: true
                    },
                    {
                        data: 'nama',
                        orderable: true
                    },
                    {
                        data: 'jabatan',
                        orderable: true
                    },
                    {
                        data: 'unit_kerja',
                        orderable: true
                    },
                    {
                        data: 'tanggal_masuk',
                        orderable: true
                    },
                    {
                        data: 'aksi',
                        orderable: false,
                        searchable: false
                    }
                ],
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
                },
                responsive: true,
                dom: '<"row px-3 py-2"<"col-sm-12 col-md-6"><"col-sm-12 col-md-6 text-end"l>>rt<"row px-3 py-2"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                autoWidth: false,
                drawCallback: function() {
                    updateSelectedCount();
                }
            });

            // Custom filter functionality
            const searchInput = document.getElementById('searchInput');
            const jabatanFilter = document.getElementById('jabatanFilter');
            const unitFilter = document.getElementById('unitFilter');
            const sortBy = document.getElementById('sortBy');
            const resetFilters = document.getElementById('resetFilters');

            // Function to apply filters
            function applyFilters() {
                const table = $('#pegawaiTable').DataTable();
                const searchTerm = searchInput.value;
                const jabatanValue = jabatanFilter.value;
                const unitValue = unitFilter.value;
                const sortValue = sortBy.value;

                // Apply search
                table.search(searchTerm).draw();

                // Apply custom filters via AJAX
                table.ajax.url('{{ route('pegawai.data') }}?' +
                    'jabatan=' + encodeURIComponent(jabatanValue) +
                    '&unit=' + encodeURIComponent(unitValue) +
                    '&sort=' + encodeURIComponent(sortValue)
                ).load();
            }

            // Event listeners for filters
            searchInput.addEventListener('input', function() {
                applyFilters();
            });

            jabatanFilter.addEventListener('change', function() {
                applyFilters();
            });

            unitFilter.addEventListener('change', function() {
                applyFilters();
            });

            sortBy.addEventListener('change', function() {
                applyFilters();
            });

            resetFilters.addEventListener('click', function() {
                searchInput.value = '';
                jabatanFilter.value = '';
                unitFilter.value = '';
                sortBy.value = 'nama';
                applyFilters();
            });

            // Table functionality
            const selectAllCheckbox = document.getElementById('selectAll');
            const bulkActions = document.getElementById('bulkActions');
            const selectedCount = document.getElementById('selectedCount');
            const bulkSelectedCount = document.getElementById('bulkSelectedCount');

            // Select all functionality
            selectAllCheckbox.addEventListener('change', function() {
                const rowCheckboxes = document.querySelectorAll('.row-checkbox');
                rowCheckboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
                updateSelectedCount();
            });

            // Event listener for individual checkboxes
            $(document).on('change', '.row-checkbox', function() {
                updateSelectedCount();
            });

            function updateSelectedCount() {
                const checkedBoxes = document.querySelectorAll('.row-checkbox:checked');
                const count = checkedBoxes.length;
                selectedCount.textContent = count;
                if (bulkSelectedCount) {
                    bulkSelectedCount.textContent = count;
                }

                if (count > 0) {
                    if (bulkActions) {
                        bulkActions.style.display = 'block';
                    }
                } else {
                    if (bulkActions) {
                        bulkActions.style.display = 'none';
                    }
                }
            }

            // Event listener for detail buttons
            $(document).on('click', '.btn-lihat-detail', function(e) {
                e.preventDefault();
                const pegawaiId = $(this).data('id');
                if (pegawaiId) {
                    showDetailModal(pegawaiId);
                }
            });

            // Event listener for edit buttons
            $(document).on('click', '.btn-edit', function(e) {
                e.preventDefault();
                const pegawaiId = $(this).data('id');
                if (pegawaiId) {
                    showEditModal(pegawaiId);
                }
            });

            // Event listener for delete buttons
            $(document).on('click', '.btn-hapus', function(e) {
                e.preventDefault();
                const pegawaiId = $(this).data('id');
                const pegawaiNama = $(this).data('nama');

                if (pegawaiId && pegawaiNama) {
                    hapusPegawai(pegawaiId, pegawaiNama);
                }
            });

            // Event listener for bulk delete button
            document.getElementById('hapusTerpilihBtn').addEventListener('click', function() {
                const selectedCheckboxes = document.querySelectorAll('.row-checkbox:checked');
                if (selectedCheckboxes.length === 0) {
                    Swal.fire('Peringatan!', 'Pilih setidaknya satu pegawai untuk dihapus.', 'warning');
                    return;
                }

                const selectedIds = Array.from(selectedCheckboxes).map(cb => cb.getAttribute('data-id'));
                hapusPegawaiBulk(selectedIds);
            });

            // Event listener for export selected PDF
            document.getElementById('exportTerpilihBtn').addEventListener('click', function(e) {
                e.preventDefault();
                exportSelectedData('pdf');
            });

            function exportSelectedData(format) {
                const selectedCheckboxes = document.querySelectorAll('.row-checkbox:checked');
                if (selectedCheckboxes.length === 0) {
                    Swal.fire('Peringatan!', 'Pilih setidaknya satu pegawai untuk diekspor.', 'warning');
                    return;
                }

                const selectedIds = Array.from(selectedCheckboxes).map(cb => cb.getAttribute('data-id'));
                const formatText = format === 'pdf' ? 'PDF' : 'Excel';
                const routeName = format === 'pdf' ? 'pegawai.exportSelectedPdf' : 'pegawai.exportSelectedExcel';

                Swal.fire({
                    title: 'Konfirmasi Export',
                    text: `Apakah Anda yakin ingin mengekspor ${selectedIds.length} data pegawai yang dipilih ke ${formatText}?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Export!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loading
                        Swal.fire({
                            title: 'Mengekspor...',
                            text: 'Mohon tunggu sebentar',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            willOpen: () => {
                                Swal.showLoading();
                            }
                        });


                        const form = document.createElement('form');
                        form.method = 'POST';
                        if (format === 'pdf') {
                            form.action = '{{ route('pegawai.exportSelectedPdf') }}';
                        } else {
                            form.action = '{{ route('pegawai.exportSelectedExcel') }}';
                        }

                        // Add CSRF token
                        const csrfToken = document.createElement('input');
                        csrfToken.type = 'hidden';
                        csrfToken.name = '_token';
                        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content');
                        form.appendChild(csrfToken);

                        // Add selected IDs
                        selectedIds.forEach(id => {
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = 'ids[]';
                            input.value = id;
                            form.appendChild(input);
                        });

                        document.body.appendChild(form);
                        form.submit();
                        document.body.removeChild(form);

                        // Close loading after a short delay
                        setTimeout(() => {
                            Swal.close();
                        }, 1000);
                    }
                });
            }

            // Modal functionality for Edit Pegawai
            const editPegawaiModal = document.getElementById('editPegawaiModal');
            const editPegawaiForm = document.getElementById('editPegawaiForm');
            const updatePegawaiBtn = document.getElementById('updatePegawaiBtn');

            // Function to show edit modal
            function showEditModal(pegawaiId) {
                const modal = new bootstrap.Modal(editPegawaiModal);
                const form = editPegawaiForm;

                // Reset form
                form.reset();

                // Show loading state
                const modalBody = editPegawaiModal.querySelector('.modal-body');
                modalBody.innerHTML = `
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Memuat data...</p>
                    </div>
                `;

                modal.show();

                // Fetch pegawai data
                fetch(`/pegawai/${pegawaiId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const pegawai = data.data;
                            populateEditForm(pegawai);
                        } else {
                            modalBody.innerHTML = `
                                <div class="alert alert-danger">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Gagal memuat data pegawai.
                                </div>
                            `;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        modalBody.innerHTML = `
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Terjadi kesalahan saat memuat data.
                            </div>
                        `;
                    });
            }

            // Function to populate edit form
            function populateEditForm(pegawai) {
                // Reset modal body to original form
                const modalBody = editPegawaiModal.querySelector('.modal-body');
                modalBody.innerHTML = `
                    <form id="editPegawaiForm" enctype="multipart/form-data">
                        <input type="hidden" id="edit_pegawai_id" name="id_pegawai" value="${pegawai.id_pegawai}">
                        <!-- Informasi Pribadi -->
                        <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
                            <div class="card-header bg-light border-0" style="border-radius: 10px 10px 0 0;">
                                <h6 class="mb-0 text-primary fw-bold">
                                    <i class="fas fa-id-card me-2"></i>Informasi Pribadi
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_nip" class="form-label fw-semibold">
                                            NIP
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-id-badge"></i></span>
                                            <input type="text" class="form-control border-start-0" id="edit_nip"
                                                name="nip" placeholder="Masukkan NIP" value="${pegawai.nip || ''}"
                                                style="border-radius: 0 8px 8px 0;">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_nama" class="form-label fw-semibold">
                                            Nama Lengkap
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-signature"></i></span>
                                            <input type="text" class="form-control border-start-0" id="edit_nama"
                                                name="nama" placeholder="Masukkan nama lengkap" value="${pegawai.nama || ''}"
                                                style="border-radius: 0 8px 8px 0;">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_tempat_lahir" class="form-label fw-semibold">
                                            Tempat Lahir
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i class="fas fa-city"></i></span>
                                            <input type="text" class="form-control border-start-0"
                                                id="edit_tempat_lahir" name="tempat_lahir"
                                                placeholder="Masukkan tempat lahir" value="${pegawai.tempat_lahir || ''}"
                                                style="border-radius: 0 8px 8px 0;">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_tgl_lahir" class="form-label fw-semibold">
                                            Tanggal Lahir
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-birthday-cake"></i></span>
                                            <input type="date" class="form-control border-start-0" id="edit_tgl_lahir"
                                                name="tgl_lahir" value="${pegawai.tgl_lahir || ''}" style="border-radius: 0 8px 8px 0;">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_jenis_kelamin" class="form-label fw-semibold">
                                            Jenis Kelamin
                                        </label>
                                        <div class="d-flex gap-4 ps-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="jenis_kelamin"
                                                    id="edit_jenis_kelamin_l" value="L" ${pegawai.jenis_kelamin === 'L' ? 'checked' : ''}>
                                                <label class="form-check-label fw-medium" for="edit_jenis_kelamin_l">
                                                    Laki-laki
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="jenis_kelamin"
                                                    id="edit_jenis_kelamin_p" value="P" ${pegawai.jenis_kelamin === 'P' ? 'checked' : ''}>
                                                <label class="form-check-label fw-medium" for="edit_jenis_kelamin_p">
                                                    Perempuan
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_id_agama" class="form-label fw-semibold">
                                            Agama
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-place-of-worship"></i></span>
                                            <select class="form-select border-start-0" id="edit_id_agama" name="id_agama"
                                                style="border-radius: 0 8px 8px 0;">
                                                <option value="">Pilih Agama</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Kepegawaian -->
                        <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
                            <div class="card-header bg-light border-0" style="border-radius: 10px 10px 0 0;">
                                <h6 class="mb-0 text-success fw-bold">
                                    <i class="fas fa-briefcase me-2"></i>Informasi Kepegawaian
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_id_golongan" class="form-label fw-semibold">
                                            Golongan
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-award"></i></span>
                                            <select class="form-select border-start-0" id="edit_id_golongan"
                                                name="id_golongan" style="border-radius: 0 8px 8px 0;">
                                                <option value="">Pilih Golongan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_id_eselon" class="form-label fw-semibold">
                                            Eselon
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-crown"></i></span>
                                            <select class="form-select border-start-0" id="edit_id_eselon"
                                                name="id_eselon" style="border-radius: 0 8px 8px 0;">
                                                <option value="">Pilih Eselon</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_id_jabatan" class="form-label fw-semibold">
                                            Jabatan
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-briefcase"></i></span>
                                            <select class="form-select border-start-0" id="edit_id_jabatan"
                                                name="id_jabatan" style="border-radius: 0 8px 8px 0;">
                                                <option value="">Pilih Jabatan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_id_unit_kerja" class="form-label fw-semibold">
                                            Unit Kerja
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-briefcase"></i></span>
                                            <select class="form-select border-start-0" id="edit_id_unit_kerja"
                                                name="id_unit_kerja" style="border-radius: 0 8px 8px 0;">
                                                <option value="">Pilih Unit Kerja</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <label for="edit_tempat_tugas" class="form-label fw-semibold">
                                        Tempat Tugas
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i
                                                class="fas fa-map-marker-alt"></i></span>
                                        <input type="text" class="form-control border-start-0" id="edit_tempat_tugas"
                                            name="tempat_tugas"
                                            placeholder="Otomatis Tampil Setelah Memilih Unit Kerja" value="${pegawai.tempat_tugas || ''}"
                                            style="border-radius: 0 8px 8px 0;" disabled>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Kontak & Tambahan -->
                        <div class="card border-0 shadow-sm" style="border-radius: 10px;">
                            <div class="card-header bg-light border-0" style="border-radius: 10px 10px 0 0;">
                                <h6 class="mb-0 text-info fw-bold">
                                    <i class="fas fa-address-book me-2"></i>Kontak & Informasi Tambahan
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_no_hp" class="form-label fw-semibold">
                                            No. HP
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-mobile-alt"></i></span>
                                            <input type="tel" class="form-control border-start-0" id="edit_no_hp"
                                                name="no_hp" placeholder="Masukkan nomor HP" value="${pegawai.no_hp || ''}"
                                                style="border-radius: 0 8px 8px 0;">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="edit_npwp" class="form-label fw-semibold">
                                            NPWP
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i
                                                    class="fas fa-receipt"></i></span>
                                            <input type="text" class="form-control border-start-0" id="edit_npwp"
                                                name="npwp" placeholder="Masukkan NPWP" value="${pegawai.npwp || ''}"
                                                style="border-radius: 0 8px 8px 0;">
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_alamat" class="form-label fw-semibold">
                                        Alamat
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i
                                                class="fas fa-map-marked-alt"></i></span>
                                        <textarea class="form-control border-start-0" id="edit_alamat" name="alamat" rows="3"
                                            placeholder="Masukkan alamat lengkap" style="border-radius: 0 8px 8px 0; resize: vertical;">${pegawai.alamat || ''}</textarea>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_foto" class="form-label fw-semibold">
                                        Foto
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-image"></i></span>
                                        <input type="file" class="form-control border-start-0" id="edit_foto"
                                            name="foto" accept="image/*" style="border-radius: 0 8px 8px 0;">
                                        <label class="input-group-text bg-light" for="edit_foto">
                                            <i class="fas fa-upload"></i>
                                        </label>
                                    </div>
                                    <div class="form-text">Format: JPG, PNG, GIF. Maksimal 2MB. Kosongkan jika tidak ingin mengubah foto.</div>
                                    <div id="currentFotoContainer" class="mt-2" style="display: ${pegawai.foto ? 'block' : 'none'};">
                                        <small class="text-muted">Foto saat ini:</small><br>
                                        <img id="currentFoto" src="${pegawai.foto ? '/storage/' + pegawai.foto : ''}" alt="Foto saat ini" class="rounded" width="100" height="100" style="object-fit: cover;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                `;

                // Load dropdown data and populate selects
                loadEditDropdownData(pegawai);
            }

            // Function to load dropdown data for edit modal
            function loadEditDropdownData(pegawai) {
                fetch('/pegawai/dropdown-data')
                    .then(response => response.json())
                    .then(data => {
                        // Populate Agama dropdown
                        const agamaSelect = document.getElementById('edit_id_agama');
                        agamaSelect.innerHTML = '<option value="">Pilih Agama</option>';
                        data.agama.forEach(agama => {
                            agamaSelect.innerHTML +=
                                `<option value="${agama.id_agama}" ${pegawai.id_agama == agama.id_agama ? 'selected' : ''}>${agama.nama_agama}</option>`;
                        });

                        // Populate Golongan dropdown
                        const golonganSelect = document.getElementById('edit_id_golongan');
                        golonganSelect.innerHTML = '<option value="">Pilih Golongan</option>';
                        data.golongan.forEach(golongan => {
                            golonganSelect.innerHTML +=
                                `<option value="${golongan.id_golongan}" ${pegawai.id_golongan == golongan.id_golongan ? 'selected' : ''}>${golongan.nama_golongan} - ${golongan.keterangan}</option>`;
                        });

                        // Populate Eselon dropdown
                        const eselonSelect = document.getElementById('edit_id_eselon');
                        eselonSelect.innerHTML = '<option value="">Pilih Eselon</option>';
                        data.eselon.forEach(eselon => {
                            eselonSelect.innerHTML +=
                                `<option value="${eselon.id_eselon}" ${pegawai.id_eselon == eselon.id_eselon ? 'selected' : ''}>${eselon.nama_eselon} - ${eselon.keterangan}</option>`;
                        });

                        // Populate Jabatan dropdown
                        const jabatanSelect = document.getElementById('edit_id_jabatan');
                        jabatanSelect.innerHTML = '<option value="">Pilih Jabatan</option>';
                        data.jabatan.forEach(jabatan => {
                            jabatanSelect.innerHTML +=
                                `<option value="${jabatan.id_jabatan}" ${pegawai.id_jabatan == jabatan.id_jabatan ? 'selected' : ''}>${jabatan.nama_jabatan}</option>`;
                        });

                        // Populate Unit Kerja dropdown
                        const unitKerjaSelect = document.getElementById('edit_id_unit_kerja');
                        unitKerjaSelect.innerHTML = '<option value="">Pilih Unit Kerja</option>';
                        data.unit_kerja.forEach(unit => {
                            unitKerjaSelect.innerHTML +=
                                `<option value="${unit.id_unit_kerja}" data-tempat-tugas="${unit.tempat_tugas}" ${pegawai.id_unit_kerja == unit.id_unit_kerja ? 'selected' : ''}>${unit.nama_unit}</option>`;
                        });

                        // Add event listener to Unit Kerja select
                        unitKerjaSelect.addEventListener('change', function() {
                            const selectedOption = this.options[this.selectedIndex];
                            const tempatTugas = selectedOption.getAttribute('data-tempat-tugas') || '';
                            document.getElementById('edit_tempat_tugas').value = tempatTugas;
                        });
                    })
                    .catch(error => {
                        console.error('Error loading dropdown data:', error);
                        alert('Gagal memuat data dropdown. Silakan coba lagi.');
                    });
            }

            // Submit form via AJAX for edit
            $(document).on('click', '#updatePegawaiBtn', function() {
                const form = document.getElementById('editPegawaiForm');
                if (form.checkValidity()) {
                    // Tampilkan konfirmasi SweetAlert sebelum mengirim data
                    Swal.fire({
                        title: 'Konfirmasi Update Data',
                        text: "Apakah Anda yakin ingin memperbarui data pegawai ini?",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#f39c12',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, Update!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Lanjutkan proses penyimpanan jika dikonfirmasi

                            // Show loading state
                            const btn = document.getElementById('updatePegawaiBtn');
                            btn.disabled = true;
                            btn.innerHTML =
                                '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Mengupdate...';

                            const formData = new FormData(form);
                            const pegawaiId = document.getElementById('edit_pegawai_id').value;

                            fetch(`/pegawai/${pegawaiId}`, {
                                    method: 'POST',
                                    body: formData,
                                    headers: {
                                        'X-HTTP-Method-Override': 'PUT',
                                        'X-CSRF-TOKEN': document.querySelector(
                                                'meta[name="csrf-token"]')
                                            ?.getAttribute('content') || ''
                                    }
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        // Tampilkan SweetAlert sukses dengan auto close (misalnya, setelah 1500ms atau 1.5 detik)
                                        Swal.fire({
                                            title: 'Berhasil!',
                                            text: data.message ||
                                                'Data pegawai berhasil diperbarui.',
                                            icon: 'success',
                                            // --- Penambahan untuk Auto Close ---
                                            timer: 1500, // Durasi dalam milidetik (1.5 detik)
                                            showConfirmButton: false, // Sembunyikan tombol OK
                                            timerProgressBar: true, // Tampilkan progress bar hitungan mundur
                                            // --- Akhir Penambahan ---
                                        }).then((result) => {
                                            // Callback ini akan dipanggil setelah timer selesai (atau jika ditutup secara manual)
                                            // Reload DataTable instead of full page reload
                                            $('#pegawaiTable').DataTable().ajax
                                                .reload();

                                            const modal = bootstrap.Modal.getInstance(editPegawaiModal);
                                            modal.hide();
                                        });

                                    } else {
                                        // Tampilkan SweetAlert kegagalan
                                        Swal.fire(
                                            'Gagal!',
                                            'Gagal memperbarui data: ' + (data.message ||
                                                'Terjadi kesalahan.'),
                                            'error'
                                        );
                                    }
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                    // Tampilkan SweetAlert error koneksi/fetch
                                    Swal.fire(
                                        'Error Jaringan!',
                                        'Terjadi kesalahan saat mengirim data. Silakan cek koneksi atau coba lagi.',
                                        'error'
                                    );
                                })
                                .finally(() => {
                                    // Reset loading state
                                    btn.disabled = false;
                                    btn.innerHTML = '<i class="fas fa-save me-1"></i>Update';
                                });
                        }
                    });

                } else {
                    // Tampilkan validasi form bawaan browser
                    form.reportValidity();
                    // Opsional: Tampilkan SweetAlert jika ada field yang kosong
                    // Swal.fire('Perhatian!', 'Harap lengkapi semua bidang yang wajib diisi.', 'warning');
                }
            });

            // Modal functionality for Tambah Pegawai
            const tambahPegawaiModal = document.getElementById('tambahPegawaiModal');
            const tambahPegawaiForm = document.getElementById('tambahPegawaiForm');
            const simpanPegawaiBtn = document.getElementById('simpanPegawaiBtn');

            // Load dropdown data when modal is shown
            tambahPegawaiModal.addEventListener('show.bs.modal', function() {
                const form = document.getElementById('tambahPegawaiForm');
                form.reset();
                loadDropdownData();
            });

            // Function to load dropdown data
            function loadDropdownData() {
                fetch('/pegawai/dropdown-data')
                    .then(response => response.json())
                    .then(data => {
                        // Populate Agama dropdown
                        const agamaSelect = document.getElementById('id_agama');
                        agamaSelect.innerHTML = '<option value="">Pilih Agama</option>';
                        data.agama.forEach(agama => {
                            agamaSelect.innerHTML +=
                                `<option value="${agama.id_agama}">${agama.nama_agama}</option>`;
                        });

                        // Populate Golongan dropdown
                        const golonganSelect = document.getElementById('id_golongan');
                        golonganSelect.innerHTML = '<option value="">Pilih Golongan</option>';
                        data.golongan.forEach(golongan => {
                            golonganSelect.innerHTML +=
                                `<option value="${golongan.id_golongan}">${golongan.nama_golongan} - ${golongan.keterangan}</option>`;
                        });

                        // Populate Eselon dropdown
                        const eselonSelect = document.getElementById('id_eselon');
                        eselonSelect.innerHTML = '<option value="">Pilih Eselon</option>';
                        data.eselon.forEach(eselon => {
                            eselonSelect.innerHTML +=
                                `<option value="${eselon.id_eselon}">${eselon.nama_eselon} - ${eselon.keterangan}</option>`;
                        });

                        // Populate Jabatan dropdown
                        const jabatanSelect = document.getElementById('id_jabatan');
                        jabatanSelect.innerHTML = '<option value="">Pilih Jabatan</option>';
                        data.jabatan.forEach(jabatan => {
                            jabatanSelect.innerHTML +=
                                `<option value="${jabatan.id_jabatan}">${jabatan.nama_jabatan}</option>`;
                        });

                        // Populate Unit Kerja dropdown
                        const unitKerjaSelect = document.getElementById('id_unit_kerja');
                        unitKerjaSelect.innerHTML = '<option value="">Pilih Unit Kerja</option>';
                        data.unit_kerja.forEach(unit => {
                            unitKerjaSelect.innerHTML +=
                                `<option value="${unit.id_unit_kerja}" data-tempat-tugas="${unit.tempat_tugas}">${unit.nama_unit}</option>`;
                        });

                        // Add event listener to Unit Kerja select
                        unitKerjaSelect.addEventListener('change', function() {
                            const selectedOption = this.options[this.selectedIndex];
                            const tempatTugas = selectedOption.getAttribute('data-tempat-tugas') || '';
                            document.getElementById('tempat_tugas').value = tempatTugas;
                        });
                    })
                    .catch(error => {
                        console.error('Error loading dropdown data:', error);
                        alert('Gagal memuat data dropdown. Silakan coba lagi.');
                    });
            }

            // function loadPegawaiData() {
            //     // console.log("Fungsi memuat ulang data tabel dipanggil...");
            //     // --- TEMPATKAN LOGIKA UNTUK MEMUAT ULANG TABEL ANDA DI SINI ---
            //     Contoh: $('#tabel-pegawai').DataTable().ajax.reload();
            // }

            // Submit form via AJAX
            simpanPegawaiBtn.addEventListener('click', function() {
                if (tambahPegawaiForm.checkValidity()) {
                    // Tampilkan konfirmasi SweetAlert sebelum mengirim data
                    Swal.fire({
                        title: 'Konfirmasi Simpan Data',
                        text: "Apakah Anda yakin ingin menyimpan data pegawai ini?",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, Simpan!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Lanjutkan proses penyimpanan jika dikonfirmasi

                            // Show loading state
                            simpanPegawaiBtn.disabled = true;
                            simpanPegawaiBtn.innerHTML =
                                '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Menyimpan...';

                            const formData = new FormData(tambahPegawaiForm);

                            fetch('/pegawai/store', {
                                    method: 'POST',
                                    body: formData,
                                    headers: {
                                        'X-CSRF-TOKEN': document.querySelector(
                                                'meta[name="csrf-token"]')
                                            ?.getAttribute('content') || ''
                                    }
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        // Tampilkan SweetAlert sukses dengan auto close (misalnya, setelah 1500ms atau 1.5 detik)
                                        Swal.fire({
                                            title: 'Berhasil!',
                                            text: data.message ||
                                                'Data pegawai berhasil disimpan.',
                                            icon: 'success',
                                            // --- Penambahan untuk Auto Close ---
                                            timer: 1500, // Durasi dalam milidetik (1.5 detik)
                                            showConfirmButton: false, // Sembunyikan tombol OK
                                            timerProgressBar: true, // Tampilkan progress bar hitungan mundur
                                            // --- Akhir Penambahan ---
                                        }).then((result) => {
                                            // Callback ini akan dipanggil setelah timer selesai (atau jika ditutup secara manual)
                                            // Reload DataTable instead of full page reload
                                            $('#pegawaiTable').DataTable().ajax
                                                .reload();

                                            tambahPegawaiForm.reset();
                                            const modal = bootstrap.Modal.getInstance(
                                                tambahPegawaiModal);
                                            modal.hide();
                                        });

                                    } else {
                                        // Tampilkan SweetAlert kegagalan
                                        Swal.fire(
                                            'Gagal!',
                                            'Gagal menyimpan data: ' + (data.message ||
                                                'Terjadi kesalahan.'),
                                            'error'
                                        );
                                    }
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                    // Tampilkan SweetAlert error koneksi/fetch
                                    Swal.fire(
                                        'Error Jaringan!',
                                        'Terjadi kesalahan saat mengirim data. Silakan cek koneksi atau coba lagi.',
                                        'error'
                                    );
                                })
                                .finally(() => {
                                    // Reset loading state
                                    simpanPegawaiBtn.disabled = false;
                                    simpanPegawaiBtn.innerHTML = 'Simpan';
                                });
                        }
                    });

                } else {
                    // Tampilkan validasi form bawaan browser
                    tambahPegawaiForm.reportValidity();
                    // Opsional: Tampilkan SweetAlert jika ada field yang kosong
                    // Swal.fire('Perhatian!', 'Harap lengkapi semua bidang yang wajib diisi.', 'warning');
                }
            });

            // Function to delete single pegawai
            function hapusPegawai(id, nama) {
                Swal.fire({
                    title: 'Konfirmasi Hapus',
                    text: `Apakah Anda yakin ingin menghapus data pegawai "${nama}"?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loading
                        Swal.fire({
                            title: 'Menghapus...',
                            text: 'Mohon tunggu sebentar',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            willOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        fetch(`/pegawai/${id}`, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                        ?.getAttribute('content') || '',
                                    'Content-Type': 'application/json'
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    Swal.fire({
                                        title: 'Berhasil!',
                                        text: data.message,
                                        icon: 'success',
                                        timer: 1500,
                                        showConfirmButton: false
                                    }).then(() => {
                                        $('#pegawaiTable').DataTable().ajax.reload();
                                    });
                                } else {
                                    Swal.fire('Gagal!', data.message, 'error');
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                Swal.fire('Error!', 'Terjadi kesalahan saat menghapus data.', 'error');
                            });
                    }
                });
            }

            // Function to delete multiple pegawai
            function hapusPegawaiBulk(ids) {
                Swal.fire({
                    title: 'Konfirmasi Hapus Massal',
                    text: `Apakah Anda yakin ingin menghapus ${ids.length} data pegawai yang dipilih?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus Semua!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loading
                        Swal.fire({
                            title: 'Menghapus...',
                            text: 'Mohon tunggu sebentar',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            willOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        // Delete pegawai one by one
                        let successCount = 0;
                        let errorCount = 0;
                        const total = ids.length;

                        const deletePromises = ids.map(id =>
                            fetch(`/pegawai/${id}`, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector(
                                            'meta[name="csrf-token"]')?.getAttribute('content') ||
                                        '',
                                    'Content-Type': 'application/json'
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    successCount++;
                                } else {
                                    errorCount++;
                                }
                            })
                            .catch(error => {
                                console.error('Error deleting pegawai', id, ':', error);
                                errorCount++;
                            })
                        );

                        Promise.all(deletePromises).then(() => {
                            if (errorCount === 0) {
                                Swal.fire({
                                    title: 'Berhasil!',
                                    text: `Berhasil menghapus ${successCount} data pegawai.`,
                                    icon: 'success',
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    $('#pegawaiTable').DataTable().ajax.reload();
                                });
                            } else {
                                Swal.fire({
                                    title: 'Selesai dengan Peringatan',
                                    text: `Berhasil menghapus ${successCount} data, gagal ${errorCount} data.`,
                                    icon: 'warning',
                                    timer: 2000,
                                    showConfirmButton: false
                                }).then(() => {
                                    $('#pegawaiTable').DataTable().ajax.reload();
                                });
                            }
                        });
                    }
                });
            }
        });
    </script>
</body>

</html>
