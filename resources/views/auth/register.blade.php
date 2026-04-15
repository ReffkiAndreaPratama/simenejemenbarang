<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Sistem Aset</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#e6dddd;">

<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card border-0 shadow-lg" style="width:400px; border-radius:16px;">
        <div class="card-body p-4 text-center">

            <!-- ICON -->
            <div class="mb-3">
                <div class="bg-success text-white rounded p-3 d-inline-block">
                    <i class="bi bi-person-plus"></i>
                </div>
            </div>

            <h6 class="fw-bold">Registrasi Pengguna Sistem</h6>
            <p class="text-muted small">Buat akun untuk mengakses sistem</p>

            @if ($errors->any())
                <div class="alert alert-danger text-start small">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="text-start">
                @csrf

                <div class="mb-2">
                    <label class="small">Nama Lengkap</label>
                    <input type="text" name="name"
                           class="form-control form-control-sm"
                           required>
                </div>

                <div class="mb-2">
                    <label class="small">Email</label>
                    <input type="email" name="email"
                           class="form-control form-control-sm"
                           required>
                </div>

                <div class="mb-2">
                    <label class="small">Kata Sandi</label>
                    <input type="password" name="password"
                           class="form-control form-control-sm"
                           required>
                </div>

                <div class="mb-3">
                    <label class="small">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation"
                           class="form-control form-control-sm"
                           required>
                </div>

                <div class="d-grid">
                    <button class="btn btn-success btn-sm">
                        Daftar Sekarang
                    </button>
                </div>
            </form>

            <div class="mt-4 small text-muted text-center">
                ACADEMIC INTERNSHIP PROJECT <br>
                KERJA PRAKTIK © 2026
            </div>

            <div class="mt-2 small text-center">
                <a href="{{ route('login') }}">Sudah punya akun? Login</a>
            </div>

        </div>
    </div>
</div>

</body>
</html>
