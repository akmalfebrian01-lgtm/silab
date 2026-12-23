<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Sistem Informasi Laboratorium</title>
    <!-- Core CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .login-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            overflow: hidden;
            width: 100%;
            max-width: 450px;
        }
        .login-header {
            background-color: #4e73df;
            padding: 30px 20px;
            text-align: center;
            color: #fff;
        }
        .login-header h4 {
            font-weight: 600;
            margin-bottom: 0;
        }
        .login-body {
            padding: 40px 30px;
            background-color: #fff;
        }
        @media (max-width: 576px) {
            .login-header {
                padding: 24px 16px;
            }
            .login-body {
                padding: 24px 20px;
            }
        }
        .btn-primary {
            background-color: #4e73df;
            border-color: #4e73df;
        }
        .btn-primary:hover {
            background-color: #2e59d9;
            border-color: #2653d4;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <h4><i class="bi bi-flask"></i> SILAB</h4>
            <div class="small mt-2">Sistem Informasi Laboratorium</div>
        </div>
        <div class="login-body">
            
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-3">
                    <label for="login_id" class="form-label text-muted">Username / NIP / NIS / Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control @error('login_id') is-invalid @enderror" id="login_id" name="login_id" value="{{ old('login_id') }}" required autofocus placeholder="Username, NIP, NIS, atau Email">
                    </div>
                    @error('login_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label text-muted">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required placeholder="Masukkan password Anda">
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label text-muted small" for="remember">Ingat Saya</label>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary btn-block py-2">
                        Login <i class="bi bi-box-arrow-in-right ms-1"></i>
                    </button>
                </div>

                <!-- Info Kredensial Demo Akun -->
                <div class="card bg-light border-0 rounded-3 mt-4 p-2 small">
                    <div class="fw-bold text-muted mb-1"><i class="bi bi-info-circle me-1"></i> Akun Login Default:</div>
                    <div class="row g-1 text-muted" style="font-size: 11px;">
                        <div class="col-12"><strong>Admin:</strong> <code>test@example.com</code> / <code>password</code></div>
                        <div class="col-12"><strong>Guru:</strong> <code>guru</code> atau <code>akmalfebrian</code> / <code>password</code></div>
                        <div class="col-12"><strong>Siswa:</strong> <code>siswa</code> / <code>password</code></div>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <span class="text-muted small">Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none fw-bold">Daftar di sini</a></span>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
