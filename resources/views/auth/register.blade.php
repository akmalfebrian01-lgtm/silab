<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - Sistem Informasi Laboratorium</title>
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
            padding: 40px 16px;
        }
        .login-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            overflow: hidden;
            width: 100%;
            max-width: 550px;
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
            body {
                padding: 20px 14px;
            }
            .login-header {
                padding: 24px 16px;
            }
            .login-body {
                padding: 24px 18px;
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
            <h4><i class="bi bi-person-plus"></i> Daftar Akun</h4>
            <div class="small mt-2">Sistem Informasi Laboratorium</div>
        </div>
        <div class="login-body">
            
            <form method="POST" action="{{ route('register.post') }}">
                @csrf
                
                <div class="mb-3">
                    <label for="role" class="form-label text-muted fw-bold">Daftar Sebagai</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                        <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required onchange="toggleRoleFields()">
                            <option value="" disabled selected>Pilih Peran...</option>
                            <option value="siswa" {{ old('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                            <option value="guru" {{ old('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                        </select>
                    </div>
                    @error('role')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="nama" class="form-label text-muted">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') }}" required placeholder="Masukkan nama lengkap Anda">
                    </div>
                    @error('nama')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label text-muted">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-at"></i></span>
                        <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" required placeholder="Buat username untuk login">
                    </div>
                    @error('username')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Kolom Khusus Guru -->
                <div id="guru_fields" style="display: none;">
                    <div class="mb-3">
                        <label for="no_induk" class="form-label text-muted">Nomor Induk Pegawai / Guru</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                            <input type="text" class="form-control @error('no_induk') is-invalid @enderror" id="no_induk" name="no_induk" value="{{ old('no_induk') }}" placeholder="NIP / No Induk">
                        </div>
                        @error('no_induk')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label text-muted">Status</label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                            <option value="PNS" {{ old('status') == 'PNS' ? 'selected' : '' }}>PNS</option>
                            <option value="Honorer" {{ old('status') == 'Honorer' ? 'selected' : '' }}>Honorer</option>
                            <option value="Kontrak" {{ old('status') == 'Kontrak' ? 'selected' : '' }}>Kontrak</option>
                        </select>
                        @error('status')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Kolom Khusus Siswa -->
                <div id="siswa_fields" style="display: none;">
                    <div class="mb-3">
                        <label for="nis" class="form-label text-muted">NIS (Nomor Induk Siswa)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                            <input type="text" class="form-control @error('nis') is-invalid @enderror" id="nis" name="nis" value="{{ old('nis') }}" placeholder="Masukkan NIS Anda">
                        </div>
                        @error('nis')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="kelas" class="form-label text-muted">Kelas</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-building"></i></span>
                            <select class="form-select @error('kelas') is-invalid @enderror" id="kelas" name="kelas">
                                <option value="">{{ $kelases->isEmpty() ? 'Belum ada kelas, hubungi admin' : 'Pilih kelas...' }}</option>
                                @foreach($kelases as $nama)
                                    <option value="{{ $nama }}" @selected(old('kelas') === $nama)>{{ $nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('kelas')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="gender" class="form-label text-muted">Jenis Kelamin</label>
                        <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender" required>
                            <option value="Laki-laki" {{ old('gender') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('gender') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('gender')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="telepon" class="form-label text-muted">Telepon / HP</label>
                        <input type="text" class="form-control @error('telepon') is-invalid @enderror" id="telepon" name="telepon" value="{{ old('telepon') }}" required placeholder="No HP">
                        @error('telepon')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label text-muted">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required placeholder="Buat password">
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label text-muted">Konfirmasi Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-shield-check"></i></span>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required placeholder="Ulangi password">
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary btn-block py-2">
                        Daftar <i class="bi bi-person-plus ms-1"></i>
                    </button>
                </div>
                
                <div class="text-center mt-3">
                    <span class="text-muted small">Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-bold">Login di sini</a></span>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleRoleFields() {
            var role = document.getElementById('role').value;
            var guruFields = document.getElementById('guru_fields');
            var siswaFields = document.getElementById('siswa_fields');
            
            if (role === 'guru') {
                guruFields.style.display = 'block';
                siswaFields.style.display = 'none';
            } else if (role === 'siswa') {
                guruFields.style.display = 'none';
                siswaFields.style.display = 'block';
            } else {
                guruFields.style.display = 'none';
                siswaFields.style.display = 'none';
            }
        }
        
        // Run on page load in case of validation errors
        document.addEventListener("DOMContentLoaded", function() {
            toggleRoleFields();
        });
    </script>
</body>
</html>
