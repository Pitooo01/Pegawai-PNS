<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Data Pegawai PNS</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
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
                    <hr class="my-4">
                    <ul class="nav flex-column">
                        <li class="nav-item mb-2">
                            <a class="nav-link active" href="#">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="{{ route('pegawai') }}">
                                <i class="fas fa-users me-2"></i>Data Pegawai
                            </a>
                        </li>
                    </ul>
                    <hr class="my-4">
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">
                        </i>Dashboard
                    </h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-toolbar mb-2 mb-md-0">
                        {{-- <button type="button" class="btn btn-info btn-sm me-2">
                            <i class="fas fa-file-export me-1"></i>Download PDF
                        </button> --}}
                        <button type="button" class="btn btn-keluar btn-sm" onclick="confirmLogout()">
                            <i class="fas fa-sign-out-alt me-1"></i>Logout
                        </button>
                    </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="card card-dashboard stat-card">
                            <div class="card-body text-center">
                                <i class="fas fa-users fa-2x mb-2"></i>
                                <h4 class="card-title">{{ number_format($totalPegawai) }}</h4>
                                <p class="card-text">Total Pegawai</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card card-dashboard stat-card blue">
                            <div class="card-body text-center">
                                <i class="fas fa-user-plus fa-2x mb-2"></i>
                                <h4 class="card-title">{{ number_format($pegawaiAktif, 0, ',', '.') }}</h4>
                                <p class="card-text">Pegawai Aktif</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card card-dashboard stat-card green">
                            <div class="card-body text-center">
                                <i class="fas fa-user-check fa-2x mb-2"></i>
                                <h4 class="card-title">{{ number_format($pegawaiBaru) }}</h4>
                                <p class="card-text">Pegawai Baru</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card card-dashboard stat-card orange">
                            <div class="card-body text-center">
                                <i class="fas fa-user-times fa-2x mb-2"></i>
                                <h4 class="card-title">{{ number_format($pegawaiPensiun) }}</h4>
                                <p class="card-text">Pegawai Pensiun</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activities -->
                <div class="row">
                    <div class="col-md-8 mb-4">
                        <div class="card card-dashboard">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-clock me-2"></i>Aktivitas Terbaru
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="list-group list-group-flush">
                                    @forelse($aktivitasTerbaru as $pegawai)
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>{{ $pegawai->nama }}</strong> ditambahkan ke database
                                            <br><small class="text-muted">{{ $pegawai->created_at->diffForHumans() }}</small>
                                        </div>
                                        <span class="badge bg-success">Baru</span>
                                    </div>
                                    @empty
                                    <div class="list-group-item">
                                        <em class="text-muted">Belum ada aktivitas terbaru</em>
                                    </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="card card-dashboard">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-chart-pie me-2"></i>Distribusi Jabatan
                                </h5>
                            </div>
                            <div class="card-body">
                                <div id="jabatanChart" style="width: 100%; height: 300px;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AmCharts -->
    <script src="https://cdn.amcharts.com/lib/4/core.js"></script>
    <script src="https://cdn.amcharts.com/lib/4/charts.js"></script>
    <script src="https://cdn.amcharts.com/lib/4/themes/animated.js"></script>
    <script src="https://cdn.amcharts.com/lib/4/themes/material.js"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Check for success message and show SweetAlert
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session("success") }}',
                timer: 3000,
                timerProgressBar: true,
                showConfirmButton: false
            });
        @endif

        // Function to confirm logout
        function confirmLogout() {
            Swal.fire({
                title: 'Konfirmasi Logout',
                text: 'Apakah Anda yakin ingin keluar dari sistem?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Sedang logout dari sistem',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Send AJAX request for logout
                    fetch('{{ route("logout") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: data.message,
                                timer: 3000,
                                timerProgressBar: true,
                                showConfirmButton: false,
                                allowOutsideClick: false,
                                allowEscapeKey: false
                            }).then(() => {
                                window.location.href = '{{ route("login") }}';
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: 'Terjadi kesalahan saat logout. Silakan coba lagi.',
                                confirmButtonText: 'Coba Lagi'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan!',
                            text: 'Terjadi kesalahan saat memproses logout. Silakan coba lagi.',
                            confirmButtonText: 'Coba Lagi'
                        });
                    });
                }
            });
        }

        // AmCharts Pie Chart for jabatan distribution
        am4core.ready(function() {
            // Themes begin
            am4core.useTheme(am4themes_animated);
            am4core.useTheme(am4themes_material);
            // Themes end

            // Create chart instance
            var chart = am4core.create("jabatanChart", am4charts.PieChart);
            window.chart = chart; // Store reference for cleanup

            // Add data
            const jabatanData = @json($distribusiJabatan);
            console.log('Jabatan Data:', jabatanData); // Debug log
            if (jabatanData && jabatanData.length > 0) {
                chart.data = jabatanData.map(item => ({
                    "jabatan": item.nama_jabatan,
                    "count": parseInt(item.pegawais_count || item.count)
                }));

                // Add and configure Series
                var pieSeries = chart.series.push(new am4charts.PieSeries());
                pieSeries.dataFields.value = "count";
                pieSeries.dataFields.category = "jabatan";
                pieSeries.slices.template.stroke = am4core.color("#fff");
                pieSeries.slices.template.strokeWidth = 2;
                pieSeries.slices.template.strokeOpacity = 1;

                // Add labels
                pieSeries.labels.template.text = "{value}";
                pieSeries.labels.template.fontSize = 12;
                pieSeries.labels.template.disabled = true; // Disable labels to avoid clutter

                // This creates initial animation
                pieSeries.hiddenState.properties.opacity = 1;
                pieSeries.hiddenState.properties.endAngle = -90;
                pieSeries.hiddenState.properties.startAngle = -90;

                // Add legend
                chart.legend = new am4charts.Legend();
                chart.legend.position = "bottom";

                // Make chart responsive
                chart.responsive.enabled = true;

                console.log('Chart created successfully'); // Debug log
            } else {
                console.log('No data available for chart');
                // Show message when no data
                var message = chart.createChild(am4core.Label);
                message.text = "Tidak ada data jabatan";
                message.align = "center";
                message.valign = "middle";
                message.fontSize = 16;
            }
        });

        // Cleanup function to dispose chart when page unloads
        window.addEventListener('beforeunload', function() {
            if (window.chart) {
                window.chart.dispose();
            }
        });
    </script>
</body>
</html>
