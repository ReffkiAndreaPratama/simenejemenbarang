<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lupa Password - Sistem Aset</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#e6dddd;">

<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card border-0 shadow-lg" style="width:400px; border-radius:16px;">
        <div class="card-body p-4 text-center">

            <!-- ICON -->
            <div class="mb-3">
                <div class="bg-warning text-white rounded p-3 d-inline-block">
                    🔒
                </div>
            </div>

            <h6 class="fw-bold">Lupa Kata Sandi</h6>
            <p class="text-muted small">
                Masukkan email Anda. Kami akan mengirimkan link reset password.
            </p>

            <!-- STATUS SUCCESS -->
            @if (session('status'))
                <div class="alert alert-success small text-start">
                    {{ session('status') }}
                </div>
            @endif

            <!-- ERROR -->
            @if ($errors->any())
                <div class="alert alert-danger small text-start">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="text-start">
                @csrf

                <div class="mb-3">
                    <label class="small">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control form-control-sm"
                           required>
                </div>

                <div class="d-grid mb-3">
                    <button class="btn btn-warning btn-sm text-white">
                        Kirim Link Reset
                    </button>
                </div>
            </form>

            <div class="small text-center">
                <a href="{{ route('login') }}" class="text-decoration-none">
                    ← Kembali ke Login
                </a>
            </div>

            <div class="mt-4 small text-muted text-center">
                ACADEMIC INTERNSHIP PROJECT <br>
                KERJA PRAKTIK © 2026
            </div>

        </div>
    </div>
</div>

</body>
</html>
