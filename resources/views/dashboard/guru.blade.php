@extends('layouts.app')
@section('title', 'Dashboard Guru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-chalkboard-teacher text-primary me-2"></i> DASHBOARD GURU
        </h2>
        <p class="text-muted mb-0">Selamat datang, <strong>{{ $guru->nama ?? 'Bapak/Ibu Guru' }}</strong>. Kelola pembelajaran dan laboratorium Anda.</p>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0 m-0">
            <li class="breadcrumb-item"><a href="{{ route('guru.dashboard') }}" class="text-decoration-none fw-medium text-primary"><i class="fas fa-home"></i> HOME</a></li>
            <li class="breadcrumb-item active fw-medium" aria-current="page">DASHBOARD</li>
        </ol>
    </nav>
</div>

<!-- Alert Laporan Menunggu Koreksi -->
@if($stats['laporan_menunggu'] > 0)
<div class="alert alert-warning border-0 shadow-sm rounded-4 d-flex justify-content-between align-items-center mb-4 p-3">
    <div class="d-flex align-items-center">
        <div class="bg-warning text-white rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
            <i class="fas fa-file-signature fs-4"></i>
        </div>
        <div>
            <h6 class="mb-0 fw-bold">Ada {{ $stats['laporan_menunggu'] }} Laporan Praktikum Siswa Siap Diperiksa!</h6>
            <small class="text-muted">Beri nilai dan umpan balik (feedback/revisi) pada laporan siswa.</small>
        </div>
    </div>
    <a href="{{ route('guru.nilai.index') }}" class="btn btn-warning text-dark btn-sm rounded-pill px-4 fw-bold shadow-sm">
        Periksa Sekarang <i class="fas fa-arrow-right ms-1"></i>
    </a>
</div>
@endif

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card bg-admin shadow-sm">
            <div>
                <p class="stat-label">JADWAL SAYA</p>
                <h3 class="stat-value">{{ $stats['jadwal'] }}</h3>
            </div>
            <div class="stat-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card bg-modul shadow-sm">
            <div>
                <p class="stat-label">MODUL SAYA</p>
                <h3 class="stat-value">{{ $stats['modul'] }}</h3>
            </div>
            <div class="stat-icon">
                <i class="fas fa-book-reader"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card shadow-sm" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
            <div>
                <p class="stat-label text-white-50">PERLU DINILAI</p>
                <h3 class="stat-value text-white">{{ $stats['laporan_menunggu'] }}</h3>
            </div>
            <div class="stat-icon text-white-50">
                <i class="fas fa-clipboard-check"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card shadow-sm" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);">
            <div>
                <p class="stat-label text-white-50">PINJAM ALAT</p>
                <h3 class="stat-value text-white">{{ $stats['pinjaman_aktif'] }}</h3>
            </div>
            <div class="stat-icon text-white-50">
                <i class="fas fa-hand-holding"></i>
            </div>
        </div>
    </div>
</div>

<!-- Analytics Row (Grafik Analisis Performa Praktikum) -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-chart-bar text-primary me-2"></i> Analisis Rata-rata Nilai per Topik Praktikum</h6>
                    <small class="text-muted">Performa capaian praktikum siswa pada setiap materi</small>
                </div>
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">Skala 0 - 100</span>
            </div>
            <div class="card-body">
                <div style="height: 250px;">
                    <canvas id="chartNilaiGuru"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-chart-pie text-success me-2"></i> Status Laporan Siswa</h6>
                <small class="text-muted">Progres pengumpulan laporan kelas</small>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <div style="height: 200px; width: 100%;">
                    <canvas id="chartStatusLaporanGuru"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Laporan Siswa Menunggu Penilaian -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-file-alt text-warning me-2"></i> Laporan Siswa Masuk</h6>
                <a href="{{ route('guru.nilai.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Siswa</th>
                                <th>Praktikum</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($laporanMenunggu as $lap)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold">{{ $lap->siswa->nama ?? 'Siswa' }}</div>
                                    <small class="text-muted">{{ $lap->siswa->nisn ?? '' }}</small>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 180px;">{{ $lap->jadwalPraktikum->judul ?? '-' }}</div>
                                    <small class="text-muted">{{ $lap->tgl_pengumpulan ? $lap->tgl_pengumpulan->diffForHumans() : '-' }}</small>
                                </td>
                                <td>{!! $lap->status_laporan_badge !!}</td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('guru.nilai.show', $lap->id) }}" class="btn btn-sm btn-primary rounded-pill px-3">
                                        <i class="fas fa-search me-1"></i> Koreksi
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Tidak ada laporan praktikum yang menunggu penilaian.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Shortcuts & Upcoming Schedules -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-bolt text-primary me-2"></i> Akses Cepat</h6>
            </div>
            <div class="card-body pt-0">
                <div class="row g-2">
                    <div class="col-6">
                        <a href="{{ route('guru.presensi.create') }}" class="btn btn-light border w-100 text-start p-3 rounded-3 text-decoration-none h-100">
                            <i class="fas fa-clipboard-check text-success fs-4 d-block mb-2"></i>
                            <strong class="d-block text-dark">Isi Presensi</strong>
                            <small class="text-muted">Catat kehadiran siswa</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('guru.kerusakan.create') }}" class="btn btn-light border w-100 text-start p-3 rounded-3 text-decoration-none h-100">
                            <i class="fas fa-tools text-danger fs-4 d-block mb-2"></i>
                            <strong class="d-block text-dark">Lapor Kerusakan</strong>
                            <small class="text-muted">Alat lab bermasalah</small>
                        </a>
                    </div>
                    <div class="col-12">
                        <a href="{{ route('guru.reservasi.create') }}" class="btn btn-light border w-100 text-start p-3 rounded-3 text-decoration-none d-flex align-items-center">
                            <i class="fas fa-calendar-plus text-primary fs-4 me-3"></i>
                            <div>
                                <strong class="d-block text-dark">Booking / Reservasi Lab</strong>
                                <small class="text-muted">Ajukan jadwal pemakaian Lab Fisika, Kimia, atau Biologi</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-calendar-day text-info me-2"></i> Jadwal Anda Terdekat</h6>
                <a href="{{ route('guru.jadwal.index') }}" class="btn btn-link btn-sm text-decoration-none p-0">Semua</a>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($jadwals as $jadwal)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-3">
                        <div>
                            <strong class="text-dark d-block">{{ $jadwal->judul }}</strong>
                            <small class="text-muted"><i class="far fa-clock me-1"></i> {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') }} ({{ \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H:i') }})</small>
                            @if($jadwal->lokasi)
                                <div class="mt-1">{!! $jadwal->lokasi_badge !!}</div>
                            @endif
                        </div>
                        <span class="badge bg-light text-primary border rounded-pill">{{ $jadwal->kelas->nama_kelas ?? 'Kelas' }}</span>
                    </li>
                    @empty
                    <li class="list-group-item text-center py-4 text-muted">Belum ada jadwal terdekat.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Chart Nilai Bar
        var ctxNilai = document.getElementById('chartNilaiGuru');
        if (ctxNilai) {
            var labels = {!! json_encode($chartNilai->pluck('label')) !!};
            var dataNilai = {!! json_encode($chartNilai->pluck('avg')) !!};

            if (labels.length === 0) {
                labels = ['Praktikum 1', 'Praktikum 2', 'Praktikum 3'];
                dataNilai = [0, 0, 0];
            }

            new Chart(ctxNilai, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Rata-rata Nilai',
                        data: dataNilai,
                        backgroundColor: 'rgba(59, 130, 246, 0.75)',
                        borderColor: '#2563eb',
                        borderWidth: 2,
                        borderRadius: 8,
                        maxBarThickness: 45
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: { stepSize: 20 },
                            grid: { color: '#f3f4f6' }
                        },
                        x: {
                            grid: { display: false }
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Rata-rata: ' + context.parsed.y + ' / 100';
                                }
                            }
                        }
                    }
                }
            });
        }

        // Chart Status Laporan Doughnut
        var ctxStatus = document.getElementById('chartStatusLaporanGuru');
        if (ctxStatus) {
            var dataStatus = [
                {{ $chartStatusLaporan['dinilai'] ?? 0 }},
                {{ $chartStatusLaporan['dikumpulkan'] ?? 0 }},
                {{ $chartStatusLaporan['revisi'] ?? 0 }},
                {{ $chartStatusLaporan['belum'] ?? 0 }}
            ];

            // If empty, show placeholder
            var allZero = dataStatus.every(function(v) { return v === 0; });
            var finalData = allZero ? [1] : dataStatus;
            var finalLabels = allZero ? ['Belum Ada Laporan'] : ['Dinilai', 'Menunggu', 'Revisi', 'Belum'];
            var finalColors = allZero ? ['#e5e7eb'] : ['#10b981', '#f59e0b', '#ef4444', '#9ca3af'];

            new Chart(ctxStatus, {
                type: 'doughnut',
                data: {
                    labels: finalLabels,
                    datasets: [{
                        data: finalData,
                        backgroundColor: finalColors,
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 12,
                                font: { size: 11 }
                            }
                        }
                    },
                    cutout: '70%'
                }
            });
        }
    });
</script>
@endpush
@endsection
