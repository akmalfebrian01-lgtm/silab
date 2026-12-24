@extends('layouts.app')
@section('title', 'Dashboard Siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-user-graduate text-primary me-2"></i> DASHBOARD SISWA
        </h2>
        <p class="text-muted mb-0">Selamat datang, <strong>{{ $siswa->nama ?? 'Siswa' }}</strong>. Pantau jadwal praktikum, unduh modul, dan kumpulkan laporan lab Anda.</p>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0 m-0">
            <li class="breadcrumb-item"><a href="{{ route('siswa.dashboard') }}" class="text-decoration-none fw-medium text-primary"><i class="fas fa-home"></i> HOME</a></li>
            <li class="breadcrumb-item active fw-medium" aria-current="page">DASHBOARD</li>
        </ol>
    </nav>
</div>

<!-- Alert Notifikasi Pinjaman Terlambat / Revisi -->
@if(($stats['pinjaman_terlambat'] ?? 0) > 0)
<div class="alert alert-danger border-0 shadow-sm rounded-4 d-flex justify-content-between align-items-center mb-3 p-3">
    <div class="d-flex align-items-center">
        <div class="bg-danger text-white rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
            <i class="fas fa-exclamation-triangle fs-4"></i>
        </div>
        <div>
            <h6 class="mb-0 fw-bold">Peringatan: Ada {{ $stats['pinjaman_terlambat'] ?? 0 }} Peminjaman Alat yang Melewati Batas Waktu!</h6>
            <small class="text-muted">Harap segera mengembalikan alat ke laboratorium atau hubungi pengelola lab.</small>
        </div>
    </div>
    <a href="{{ route('siswa.peminjaman.index') }}" class="btn btn-danger btn-sm rounded-pill px-4 fw-bold shadow-sm">
        Cek Peminjaman <i class="fas fa-arrow-right ms-1"></i>
    </a>
</div>
@endif

@if(($stats['revisi_count'] ?? 0) > 0)
<div class="alert alert-warning border-0 shadow-sm rounded-4 d-flex justify-content-between align-items-center mb-4 p-3">
    <div class="d-flex align-items-center">
        <div class="bg-warning text-white rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
            <i class="fas fa-edit fs-4"></i>
        </div>
        <div>
            <h6 class="mb-0 fw-bold">Perhatian: Ada {{ $stats['revisi_count'] ?? 0 }} Laporan Praktikum Memerlukan Revisi!</h6>
            <small class="text-muted">Guru telah memberikan catatan perbaikan pada laporan praktikum Anda.</small>
        </div>
    </div>
    <a href="{{ route('siswa.nilai.index') }}" class="btn btn-warning text-dark btn-sm rounded-pill px-4 fw-bold shadow-sm">
        Perbaiki Sekarang <i class="fas fa-arrow-right ms-1"></i>
    </a>
</div>
@endif

<!-- Quick Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4 col-sm-6">
        <div class="stat-card bg-siswa shadow-sm">
            <div>
                <p class="stat-label">LAPORAN PRAKTIKUM</p>
                <h3 class="stat-value">{{ $stats['total_laporan'] ?? 0 }}</h3>
            </div>
            <div class="stat-icon">
                <i class="fas fa-file-alt"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="stat-card shadow-sm" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
            <div>
                <p class="stat-label text-white-50">SUDAH DINILAI</p>
                <h3 class="stat-value text-white">{{ $stats['laporan_dinilai'] ?? 0 }}</h3>
            </div>
            <div class="stat-icon text-white-50">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-12">
        <div class="stat-card shadow-sm" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);">
            <div>
                <p class="stat-label text-white-50">PINJAM ALAT AKTIF</p>
                <h3 class="stat-value text-white">{{ $stats['pinjaman_aktif'] ?? 0 }}</h3>
            </div>
            <div class="stat-icon text-white-50">
                <i class="fas fa-hand-holding"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Jadwal Praktikum Kelas -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-calendar-alt text-primary me-2"></i> Jadwal Praktikum Mendatang</h6>
            </div>
            <div class="card-body p-0">
                @if($jadwals->count() > 0)
                <ul class="list-group list-group-flush">
                    @foreach($jadwals as $jadwal)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-3">
                        <div>
                            <h6 class="mb-1 fw-bold text-dark">{{ $jadwal->judul }}</h6>
                            <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d F Y') }} &bull; <i class="far fa-clock me-1"></i> {{ \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H:i') }}</small>
                            @if($jadwal->lokasi)
                                <div class="mt-1">{!! $jadwal->lokasi_badge !!}</div>
                            @endif
                            @if($jadwal->deskripsi)
                                <div class="text-secondary small mt-1">{{ Str::limit($jadwal->deskripsi, 60) }}</div>
                            @endif
                        </div>
                        <span class="badge bg-light text-primary border rounded-pill">{{ $jadwal->mataPelajaran->nama_mapel ?? 'Praktikum' }}</span>
                    </li>
                    @endforeach
                </ul>
                @else
                <p class="text-muted text-center my-4 py-3">Belum ada jadwal praktikum yang akan datang.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Modul Pembelajaran -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-book-reader text-info me-2"></i> Modul Pembelajaran Tersedia</h6>
            </div>
            <div class="card-body p-0">
                @if($moduls->count() > 0)
                <ul class="list-group list-group-flush">
                    @foreach($moduls as $modul)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-3">
                        <div>
                            <h6 class="mb-1 fw-bold text-dark">{{ $modul->judul }}</h6>
                            <small class="text-muted">{{ Str::limit($modul->deskripsi, 50) }}</small>
                        </div>
                        <a href="{{ Storage::url($modul->file_path) }}" target="_blank" class="btn btn-outline-info btn-sm rounded-pill px-3 shadow-sm">
                            <i class="fas fa-download me-1"></i> Unduh
                        </a>
                    </li>
                    @endforeach
                </ul>
                @else
                <p class="text-muted text-center my-4 py-3">Belum ada modul pembelajaran yang tersedia.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Shortcuts Section -->
<div class="row g-3">
    <div class="col-md-3 col-sm-6">
        <a href="{{ route('siswa.nilai.index') }}" class="btn btn-white border shadow-sm w-100 text-start p-3 rounded-4 text-decoration-none d-flex align-items-center h-100">
            <div class="bg-primary text-white rounded-3 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                <i class="fas fa-file-upload fs-4"></i>
            </div>
            <div>
                <strong class="d-block text-dark">Kumpul Laporan</strong>
                <small class="text-muted">Upload PDF / DOCX laporan</small>
            </div>
        </a>
    </div>
    <div class="col-md-3 col-sm-6">
        <a href="{{ route('siswa.reservasi.create') }}" class="btn btn-white border shadow-sm w-100 text-start p-3 rounded-4 text-decoration-none d-flex align-items-center h-100">
            <div class="bg-success text-white rounded-3 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                <i class="fas fa-calendar-plus fs-4"></i>
            </div>
            <div>
                <strong class="d-block text-dark">Booking Lab</strong>
                <small class="text-muted">Reservasi jadwal ruang lab</small>
            </div>
        </a>
    </div>
    <div class="col-md-3 col-sm-6">
        <a href="{{ route('siswa.peminjaman.create') }}" class="btn btn-white border shadow-sm w-100 text-start p-3 rounded-4 text-decoration-none d-flex align-items-center h-100">
            <div class="bg-info text-white rounded-3 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                <i class="fas fa-hand-holding fs-4"></i>
            </div>
            <div>
                <strong class="d-block text-dark">Pinjam Alat Lab</strong>
                <small class="text-muted">Ajukan pinjam alat</small>
            </div>
        </a>
    </div>
    <div class="col-md-3 col-sm-6">
        <a href="{{ route('siswa.kerusakan.create') }}" class="btn btn-white border shadow-sm w-100 text-start p-3 rounded-4 text-decoration-none d-flex align-items-center h-100">
            <div class="bg-danger text-white rounded-3 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                <i class="fas fa-tools fs-4"></i>
            </div>
            <div>
                <strong class="d-block text-dark">Lapor Kerusakan</strong>
                <small class="text-muted">Laporkan kendala alat</small>
            </div>
        </a>
    </div>
</div>
@endsection
