<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password - Sistem Aset</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#e6dddd;">

<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="card border-0 shadow-lg" style="width:400px; border-radius:16px;">
        <div class="card-body p-4 text-center">

            <div class="mb-3">
                <div class="bg-danger text-white rounded p-3 d-inline-block">
                    🔐
                </div>
            </div>

            <h6 class="fw-bold">Reset Kata Sandi</h6>
            <p class="text-muted small">
                Masukkan password baru Anda
            </p>

            @if ($errors->any())
                <div class="alert alert-danger small text-start">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.store') }}" class="text-start">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div class="mb-2">
                    <label class="small">Email</label>
                    <input type="email" name="email"
                           class="form-control form-control-sm"
                           required>
                </div>

                <div class="mb-2">
                    <label class="small">Password Baru</label>
                    <input type="password" name="password"
                           class="form-control form-control-sm"
                           required>
                </div>

                <div class="mb-3">
                    <label class="small">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                           class="form-control form-control-sm"
                           required>
                </div>

                <div class="d-grid">
                    <button class="btn btn-danger btn-sm">
                        Reset Password
                    </button>
                </div>
            </form>

            <div class="mt-4 small text-muted">
                ACADEMIC INTERNSHIP PROJECT <br>
                KERJA PRAKTIK © 2026
            </div>

        </div>
    </div>
</div>

</body>
</html>
