@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-home text-primary me-2"></i> DASHBOARD
        </h2>
        <p class="text-muted mb-0">Selamat datang di Sistem Informasi Laboratorium (SILAB).</p>
    </div>
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('rekap.index') }}" class="btn btn-success btn-sm rounded-pill shadow-sm px-3 d-flex align-items-center gap-1">
            <i class="fas fa-file-excel"></i> Rekap Pemakaian Lab
        </a>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 m-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none fw-medium text-primary"><i class="fas fa-home"></i> HOME</a></li>
                <li class="breadcrumb-item active fw-medium" aria-current="page">DASHBOARD</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Alert Banners Grid -->
<div class="row g-3 mb-4">
    @if($stats['peminjaman_menunggu'] > 0)
    <div class="col-md-4">
        <div class="alert alert-warning border-0 shadow-sm rounded-4 d-flex align-items-center justify-content-between p-3 mb-0 h-100">
            <div class="d-flex align-items-center">
                <div class="bg-warning text-white rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                    <i class="fas fa-hand-holding fs-5"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-bold">{{ $stats['peminjaman_menunggu'] }} Pinjaman Perlu Tinjauan</h6>
                    <small class="text-muted">Menunggu persetujuan Admin</small>
                </div>
            </div>
            <a href="{{ route('peminjaman.index') }}" class="btn btn-sm btn-warning text-dark rounded-pill fw-bold">Tinjau</a>
        </div>
    </div>
    @endif

    @if(($stats['reservasi_menunggu'] ?? 0) > 0)
    <div class="col-md-4">
        <div class="alert alert-primary border-0 shadow-sm rounded-4 d-flex align-items-center justify-content-between p-3 mb-0 h-100">
            <div class="d-flex align-items-center">
                <div class="bg-primary text-white rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                    <i class="fas fa-calendar-check fs-5"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-bold">{{ $stats['reservasi_menunggu'] }} Booking Lab Menunggu</h6>
                    <small class="text-muted">Perlu konfirmasi jadwal lab</small>
                </div>
            </div>
            <a href="{{ route('reservasi.index') }}" class="btn btn-sm btn-primary rounded-pill fw-bold">Tinjau</a>
        </div>
    </div>
    @endif

    @if($stats['kerusakan_menunggu'] > 0)
    <div class="col-md-4">
        <div class="alert alert-danger border-0 shadow-sm rounded-4 d-flex align-items-center justify-content-between p-3 mb-0 h-100">
            <div class="d-flex align-items-center">
                <div class="bg-danger text-white rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                    <i class="fas fa-tools fs-5"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-bold">{{ $stats['kerusakan_menunggu'] }} Tiket Kerusakan Baru</h6>
                    <small class="text-muted">Perlu tindakan perbaikan</small>
                </div>
            </div>
            <a href="{{ route('kerusakan.index') }}" class="btn btn-sm btn-danger rounded-pill fw-bold">Periksa</a>
        </div>
    </div>
    @endif

    @if($stats['bahan_menipis'] > 0 || $stats['bahan_kadaluarsa'] > 0)
    <div class="col-md-4">
        <div class="alert alert-info border-0 shadow-sm rounded-4 d-flex align-items-center justify-content-between p-3 mb-0 h-100">
            <div class="d-flex align-items-center">
                <div class="bg-info text-white rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                    <i class="fas fa-exclamation-triangle fs-5"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-bold">{{ $stats['bahan_menipis'] }} Bahan Menipis / {{ $stats['bahan_kadaluarsa'] }} Kadaluarsa</h6>
                    <small class="text-muted">Peringatan stok lab</small>
                </div>
            </div>
            <a href="{{ route('bahan.index') }}" class="btn btn-sm btn-info text-white rounded-pill fw-bold">Kelola</a>
        </div>
    </div>
    @endif
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card bg-admin shadow-sm">
            <div>
                <p class="stat-label">ADMIN</p>
                <h3 class="stat-value">{{ $stats['admin'] }}</h3>
            </div>
            <div class="stat-icon">
                <i class="fas fa-user-shield"></i>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card bg-guru shadow-sm">
            <div>
                <p class="stat-label">GURU</p>
                <h3 class="stat-value">{{ $stats['guru'] }}</h3>
            </div>
            <div class="stat-icon">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card bg-siswa shadow-sm">
            <div>
                <p class="stat-label">SISWA</p>
                <h3 class="stat-value">{{ $stats['siswa'] }}</h3>
            </div>
            <div class="stat-icon">
                <i class="fas fa-user-graduate"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card bg-alat shadow-sm">
            <div>
                <p class="stat-label">TOTAL ALAT</p>
                <h3 class="stat-value">{{ $stats['alat'] }}</h3>
            </div>
            <div class="stat-icon">
                <i class="fas fa-toolbox"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card bg-bahan shadow-sm">
            <div>
                <p class="stat-label">BAHAN LABOR</p>
                <h3 class="stat-value">{{ $stats['bahan'] }}</h3>
            </div>
            <div class="stat-icon">
                <i class="fas fa-vial"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card bg-modul shadow-sm">
            <div>
                <p class="stat-label">MODUL BELAJAR</p>
                <h3 class="stat-value">{{ $stats['modul'] }}</h3>
            </div>
            <div class="stat-icon">
                <i class="fas fa-book-reader"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card shadow-sm" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);">
            <div>
                <p class="stat-label text-white-50">SEDANG DIPINJAM</p>
                <h3 class="stat-value text-white">{{ $stats['peminjaman_aktif'] }}</h3>
            </div>
            <div class="stat-icon text-white-50">
                <i class="fas fa-hand-holding"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card shadow-sm" style="background: linear-gradient(135deg, #e11d48 0%, #be123c 100%);">
            <div>
                <p class="stat-label text-white-50">TIKET KERUSAKAN</p>
                <h3 class="stat-value text-white">{{ $stats['kerusakan_menunggu'] }}</h3>
            </div>
            <div class="stat-icon text-white-50">
                <i class="fas fa-tools"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Peminjaman Terbaru -->
    <div class="col-lg-6">
        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-history text-primary me-2"></i> Peminjaman Alat Terbaru</h6>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                    Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Kode</th>
                                <th>Peminjam</th>
                                <th>Alat</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentPeminjamans as $pinjam)
                            <tr>
                                <td class="ps-4">
                                    <a href="{{ route('peminjaman.show', $pinjam->id) }}" class="fw-bold text-decoration-none">
                                        {{ $pinjam->kode_peminjaman }}
                                    </a>
                                </td>
                                <td>{{ $pinjam->nama_peminjam }}</td>
                                <td>{{ $pinjam->alat->nama_alat ?? '-' }} ({{ $pinjam->jumlah_pinjam }})</td>
                                <td>{!! $pinjam->status_badge !!}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada aktivitas peminjaman.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Laporan Kerusakan Terbaru -->
    <div class="col-lg-6">
        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-tools text-danger me-2"></i> Tiket Kerusakan Alat</h6>
                <a href="{{ route('kerusakan.index') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                    Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Kode</th>
                                <th>Alat</th>
                                <th>Pelapor</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentKerusakans as $kerusakan)
                            <tr>
                                <td class="ps-4 fw-bold text-primary">{{ $kerusakan->kode_laporan }}</td>
                                <td>{{ $kerusakan->alat->nama_alat ?? '-' }}</td>
                                <td>{{ $kerusakan->nama_pelapor }} <small class="text-muted">({{ ucfirst($kerusakan->pelapor_type) }})</small></td>
                                <td>{!! $kerusakan->status_badge !!}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada tiket kerusakan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
