<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Data Pegawai PNS</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ url('css/login.css') }}" rel="stylesheet">
    <link rel="icon" type="img/images" href="{{ url('img/logo.svg') }}">
</head>
<body>
    <div class="login-container">
        <div class="login-form-section">
            <div class="login-form-container">
                <div class="text-center mb-4">
                    <div class="logo-container">
                        <i class="fas fa-building logo-icon"></i>
                    </div>
                    <h2 class="login-title">Selamat Datang</h2>
                    <p class="login-subtitle">Sistem Informasi Data Pegawai PNS</p>
                </div>

                <form method="POST" action="{{ route('login.post') }}" class="login-form" id="loginForm">
                    @csrf

                    <div class="input-group-custom">
                        <label for="username" class="input-label">
                            <i class="fas fa-user input-icon"></i>
                            Username
                        </label>
                        <div class="input-wrapper">
                            <input type="text" class="form-control-custom" id="username" name="username" placeholder="Masukkan username Anda" required>
                        </div>
                    </div>

                    <div class="input-group-custom">
                        <label for="password" class="input-label">
                            <i class="fas fa-lock input-icon"></i>
                            Password
                        </label>
                        <div class="input-wrapper">
                            <input type="password" class="form-control-custom" id="password" name="password" placeholder="Masukkan password Anda" required>
                        </div>
                    </div>

                    <div class="form-options">
                        <div class="form-check-custom">
                            <input type="checkbox" class="form-check-input-custom" id="remember" name="remember">
                            <label class="form-check-label-custom" for="remember">Ingat saya</label>
                        </div>
                    </div>

                    <button type="submit" class="btn-login-custom">
                        <span class="btn-text">Masuk ke Sistem</span>
                        <i class="fas fa-arrow-right btn-icon"></i>
                    </button>
                </form>

                @if ($errors->any())
                    <div class="alert alert-danger mt-3">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="login-footer">
                    <p>&copy; 2025 Sistem Data Pegawai PNS. All rights reserved.</p>
                </div>
            </div>
        </div>

        <div class="login-image-section">
            <img src="https://images.unsplash.com/photo-1762715461167-69eaae9758d6?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Data Pegawai PNS" class="background-image">
            <div class="image-overlay">
                <div class="welcome-content">
                    <h3>Kelola Data Pegawai dengan Efisien</h3>
                    <p>Akses sistem informasi pegawai PNS untuk pengelolaan data yang terintegrasi dan aman.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/your-font-awesome-kit.js" crossorigin="anonymous"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;

            // Disable button and show loading
            submitButton.disabled = true;
            submitButton.innerHTML = '<span class="btn-text"><i class="fas fa-spinner fa-spin"></i> Memproses...</span>';

            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success SweetAlert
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
                        // Redirect after alert closes
                        window.location.href = data.redirect;
                    });
                } else {
                    // Show error SweetAlert
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: data.message,
                        confirmButtonText: 'Coba Lagi'
                    });

                    // Re-enable button
                    submitButton.disabled = false;
                    submitButton.innerHTML = originalText;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan!',
                    text: 'Terjadi kesalahan saat memproses login. Silakan coba lagi.',
                    confirmButtonText: 'Coba Lagi'
                });

                // Re-enable button
                submitButton.disabled = false;
                submitButton.innerHTML = originalText;
            });
        });
    </script>
</body>
</html>
