@extends('layouts.app')
@section('title', 'Rekap Pemakaian Lab')

@push('styles')
<style>
    .metric-card {
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .metric-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.08) !important;
    }
    .icon-shape {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }
    .table-rekap thead th {
        background-color: #0b86c8;
        color: #ffffff;
        font-weight: 600;
        vertical-align: middle;
        border-color: #0a77b2;
    }
    @media print {
        #sidebar, #topbar, .filter-card, .btn-action-group, .nav-tabs, footer, .alert {
            display: none !important;
        }
        #content {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .container-fluid {
            padding: 0 !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        .print-header {
            display: block !important;
        }
        .table-rekap thead th {
            background-color: #f1f5f9 !important;
            color: #000 !important;
            border: 1px solid #cbd5e1 !important;
        }
        .table-rekap td {
            border: 1px solid #cbd5e1 !important;
        }
    }
    .print-header {
        display: none;
    }
</style>
@endpush

@section('content')
<!-- Header Page -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-file-excel text-success me-2"></i> REKAP PEMAKAIAN LABORATORIUM
        </h2>
        <p class="text-muted mb-0 small">
            Laporan bulanan pemanfaatan ruangan laboratorium, sesi praktikum, dan peminjaman alat.
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2 btn-action-group">
        <!-- Export XLSX (Spreadsheet Utama) -->
        <a href="{{ route('rekap.export', ['bulan' => $bulan, 'tahun' => $tahun, 'lokasi' => $lokasiFilter, 'format' => 'xlsx']) }}" 
           class="btn btn-success rounded-pill px-3 shadow-sm d-flex align-items-center gap-2">
            <i class="fas fa-file-excel fs-6"></i>
            <span class="fw-semibold">Export Spreadsheet (.xlsx)</span>
        </a>

        <!-- Export CSV -->
        <a href="{{ route('rekap.export', ['bulan' => $bulan, 'tahun' => $tahun, 'lokasi' => $lokasiFilter, 'format' => 'csv']) }}" 
           class="btn btn-outline-secondary rounded-pill px-3 shadow-sm d-flex align-items-center gap-2">
            <i class="fas fa-file-csv fs-6"></i>
            <span>Export CSV</span>
        </a>

        <!-- Print PDF / Kertas -->
        <button type="button" onclick="window.print()" class="btn btn-light rounded-pill px-3 shadow-sm border d-flex align-items-center gap-2">
            <i class="fas fa-print"></i>
            <span>Cetak</span>
        </button>
    </div>
</div>

<!-- Header Khusus Mode Cetak (Print View) -->
<div class="print-header mb-4 text-center border-bottom pb-3">
    <h3 class="fw-bold mb-1">SISTEM INFORMASI LABORATORIUM (SILAB)</h3>
    <h4 class="fw-bold mb-1">LAPORAN REKAPITULASI PEMAKAIAN LABORATORIUM</h4>
    <p class="mb-0 text-muted">
        Periode: <strong>{{ $namaBulan }} {{ $tahun }}</strong> | 
        Lokasi: <strong>{{ $lokasiFilter !== 'Semua' ? $lokasiFilter : 'Semua Laboratorium' }}</strong> |
        Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }} WIB
    </p>
</div>

<!-- Filter Box -->
<div class="card border-0 shadow-sm mb-4 filter-card" style="border-radius: 12px;">
    <div class="card-body p-3 p-md-4">
        <form method="GET" action="{{ route('rekap.index') }}" class="row g-3 align-items-end">
            <!-- Bulan -->
            <div class="col-md-3 col-sm-6">
                <label class="form-label fw-semibold text-secondary small mb-1">
                    <i class="fas fa-calendar-alt text-primary me-1"></i> Bulan
                </label>
                <select name="bulan" class="form-select border-1 shadow-none">
                    @foreach($monthNames as $num => $name)
                        <option value="{{ $num }}" {{ $bulan == $num ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Tahun -->
            <div class="col-md-3 col-sm-6">
                <label class="form-label fw-semibold text-secondary small mb-1">
                    <i class="fas fa-calendar text-primary me-1"></i> Tahun
                </label>
                <select name="tahun" class="form-select border-1 shadow-none">
                    @foreach($years as $y)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Lokasi Lab -->
            <div class="col-md-4 col-sm-8">
                <label class="form-label fw-semibold text-secondary small mb-1">
                    <i class="fas fa-map-marker-alt text-primary me-1"></i> Lokasi / Laboratorium
                </label>
                <select name="lokasi" class="form-select border-1 shadow-none">
                    <option value="Semua" {{ $lokasiFilter == 'Semua' ? 'selected' : '' }}>Semua Laboratorium</option>
                    @foreach($allLokasi as $lab)
                        <option value="{{ $lab }}" {{ $lokasiFilter == $lab ? 'selected' : '' }}>
                            {{ $lab }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Submit Button -->
            <div class="col-md-2 col-sm-4 d-grid">
                <button type="submit" class="btn btn-primary rounded-3 shadow-sm py-2">
                    <i class="fas fa-filter me-1"></i> Tampilkan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Metric KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm metric-card p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Total Sesi Praktikum</span>
                    <h3 class="fw-bold mb-0 text-primary mt-1">{{ $stats['total_sesi'] }}</h3>
                    <small class="text-muted">sesi pemakaian lab</small>
                </div>
                <div class="icon-shape bg-primary-subtle text-primary">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm metric-card p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Total Jam Pemakaian</span>
                    <h3 class="fw-bold mb-0 text-info mt-1">{{ $stats['total_jam'] }} <span class="fs-6 fw-normal text-muted">Jam</span></h3>
                    <small class="text-muted">({{ $stats['total_durasi_menit'] }} menit total)</small>
                </div>
                <div class="icon-shape bg-info-subtle text-info">
                    <i class="fas fa-hourglass-half"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm metric-card p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Total Siswa Terlayani</span>
                    <h3 class="fw-bold mb-0 text-success mt-1">{{ number_format($stats['total_kehadiran'], 0, ',', '.') }}</h3>
                    <small class="text-muted">peserta hadir praktikum</small>
                </div>
                <div class="icon-shape bg-success-subtle text-success">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm metric-card p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Peminjaman Alat</span>
                    <h3 class="fw-bold mb-0 text-warning mt-1">{{ $stats['total_peminjaman'] }}</h3>
                    <small class="text-muted">transaksi dalam periode</small>
                </div>
                <div class="icon-shape bg-warning-subtle text-warning">
                    <i class="fas fa-tools"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Table Card with Tabs -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header bg-white border-bottom-0 pt-3 px-4">
        <ul class="nav nav-tabs card-header-tabs" id="rekapTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-semibold text-primary" id="jadwal-tab" data-bs-toggle="tab" data-bs-target="#jadwal-pane" type="button" role="tab">
                    <i class="fas fa-list-alt me-1"></i> Sesi Pemakaian Lab 
                    <span class="badge bg-primary rounded-pill ms-1">{{ count($jadwals) }}</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold text-secondary" id="pinjam-tab" data-bs-toggle="tab" data-bs-target="#pinjam-pane" type="button" role="tab">
                    <i class="fas fa-hand-holding me-1"></i> Peminjaman Alat Terkait
                    <span class="badge bg-secondary rounded-pill ms-1">{{ count($peminjamans) }}</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold text-secondary" id="ringkasan-tab" data-bs-toggle="tab" data-bs-target="#ringkasan-pane" type="button" role="tab">
                    <i class="fas fa-info-circle me-1"></i> Lembar Pengesahan &amp; Statistik
                </button>
            </li>
        </ul>
    </div>

    <div class="card-body p-0">
        <div class="tab-content" id="rekapTabContent">
            <!-- TAB 1: Jadwal Pemakaian Lab -->
            <div class="tab-pane fade show active p-4" id="jadwal-pane" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0 text-dark">
                        Rekapitulasi Pemakaian Laboratorium Periode {{ $namaBulan }} {{ $tahun }}
                    </h5>
                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                        Filter: {{ $lokasiFilter !== 'Semua' ? $lokasiFilter : 'Semua Lokasi Lab' }}
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle table-rekap mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">No</th>
                                <th>Hari, Tanggal</th>
                                <th>Jam Sesi</th>
                                <th class="text-center">Durasi</th>
                                <th>Lokasi Lab</th>
                                <th>Mata Pelajaran</th>
                                <th>Kelas</th>
                                <th>Guru Pengampu</th>
                                <th>Topik / Judul Praktikum</th>
                                <th class="text-center">Siswa Hadir</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jadwals as $item)
                            <tr>
                                <td class="text-center fw-medium">{{ $loop->iteration }}</td>
                                <td class="fw-medium text-nowrap">{{ $item['tanggal_formatted'] }}</td>
                                <td class="text-nowrap">
                                    <span class="badge bg-light text-dark border font-monospace">
                                        {{ $item['jam_formatted'] }}
                                    </span>
                                </td>
                                <td class="text-center text-nowrap">{{ $item['durasi_menit'] }} menit</td>
                                <td>
                                    <span class="badge bg-info-subtle text-info fw-semibold">
                                        <i class="fas fa-map-marker-alt me-1"></i>{{ $item['lokasi'] }}
                                    </span>
                                </td>
                                <td>{{ $item['mapel'] }}</td>
                                <td><span class="badge bg-secondary-subtle text-secondary">{{ $item['kelas'] }}</span></td>
                                <td class="fw-medium">{{ $item['guru'] }}</td>
                                <td class="fw-semibold text-primary">{{ $item['judul'] }}</td>
                                <td class="text-center">
                                    @if($item['siswa_hadir'] === null)
                                    <span class="badge bg-light text-muted border px-2 py-1">Belum diisi</span>
                                    @else
                                    <span class="badge bg-success-subtle text-success fw-bold px-2 py-1">
                                        {{ $item['siswa_hadir'] }} Siswa
                                    </span>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ Str::limit($item['deskripsi'], 40) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="11" class="text-center py-5 text-muted">
                                    <i class="fas fa-calendar-times fa-3x mb-3 text-light"></i>
                                    <h6 class="fw-bold">Tidak ada sesi pemakaian lab pada bulan {{ $namaBulan }} {{ $tahun }}</h6>
                                    <p class="small text-muted mb-0">Silakan pilih bulan lain atau tambahkan jadwal praktikum baru.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                        @if(count($jadwals) > 0)
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="3" class="text-end">TOTAL KESELURUHAN:</td>
                                <td class="text-center">{{ $stats['total_durasi_menit'] }} mnt ({{ $stats['total_jam'] }} Jam)</td>
                                <td colspan="5" class="text-muted small text-center">{{ count($jadwals) }} Sesi Praktikum</td>
                                <td class="text-center text-success">{{ number_format($stats['total_kehadiran'], 0, ',', '.') }} Siswa</td>
                                <td>-</td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>

            <!-- TAB 2: Peminjaman Alat -->
            <div class="tab-pane fade p-4" id="pinjam-pane" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0 text-dark">
                        Data Peminjaman Alat Laboratorium Periode {{ $namaBulan }} {{ $tahun }}
                    </h5>
                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                        Total: {{ count($peminjamans) }} Transaksi
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle table-rekap mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">No</th>
                                <th>Kode Pinjam</th>
                                <th>Nama Alat</th>
                                <th>Peminjam</th>
                                <th class="text-center">Jumlah</th>
                                <th>Tgl Pinjam</th>
                                <th>Rencana Kembali</th>
                                <th>Aktual Kembali</th>
                                <th class="text-center">Status</th>
                                <th>Keperluan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peminjamans as $pinjam)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="font-monospace fw-bold text-primary">{{ $pinjam['kode_peminjaman'] }}</td>
                                <td class="fw-medium">{{ $pinjam['nama_alat'] }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border me-1">{{ ucfirst($pinjam['peminjam_type']) }}</span>
                                    {{ $pinjam['nama_peminjam'] }}
                                </td>
                                <td class="text-center fw-bold">{{ $pinjam['jumlah_pinjam'] }}</td>
                                <td class="text-nowrap">{{ $pinjam['tgl_pinjam'] }}</td>
                                <td class="text-nowrap">{{ $pinjam['tgl_kembali_rencana'] }}</td>
                                <td class="text-nowrap small">{{ $pinjam['tgl_kembali_aktual'] }}</td>
                                <td class="text-center">
                                    @php
                                        $badgeColor = match($pinjam['status']) {
                                            'dipinjam' => 'warning text-dark',
                                            'dikembalikan' => 'success',
                                            'terlambat' => 'danger',
                                            'disetujui' => 'primary',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $badgeColor }} px-2 py-1 text-capitalize">
                                        {{ $pinjam['status'] }}
                                    </span>
                                </td>
                                <td class="small">{{ $pinjam['keperluan'] }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted">
                                    <i class="fas fa-toolbox fa-3x mb-3 text-light"></i>
                                    <h6 class="fw-bold">Tidak ada riwayat peminjaman alat pada bulan {{ $namaBulan }} {{ $tahun }}</h6>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TAB 3: Lembar Pengesahan & Info -->
            <div class="tab-pane fade p-4" id="ringkasan-pane" role="tabpanel">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card border bg-light h-100">
                            <div class="card-body">
                                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-chart-pie text-primary me-2"></i> Statistik Teraktif Periode Ini</h6>
                                <ul class="list-group list-group-flush bg-transparent">
                                    <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0">
                                        <span class="text-muted">Guru Paling Aktif Praktikum:</span>
                                        <span class="fw-bold text-primary">{{ $stats['guru_teraktif'] }}</span>
                                    </li>
                                    <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0">
                                        <span class="text-muted">Kelas Paling Sering Menggunakan Lab:</span>
                                        <span class="fw-bold text-success">{{ $stats['kelas_teraktif'] }}</span>
                                    </li>
                                    <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0">
                                        <span class="text-muted">Rata-rata Durasi Tiap Sesi:</span>
                                        <span class="fw-bold">
                                            {{ $stats['total_sesi'] > 0 ? round($stats['total_durasi_menit'] / $stats['total_sesi']) : 0 }} Menit
                                        </span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border bg-light h-100">
                            <div class="card-body">
                                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-file-signature text-primary me-2"></i> Format Pengesahan Laporan</h6>
                                <p class="small text-muted">
                                    Laporan ini dapat dicetak langsung atau diekspor ke dalam berkas Spreadsheet Excel (.xlsx) resmi untuk keperluan administrasi dan arsip sekolah.
                                </p>
                                <div class="row text-center mt-4">
                                    <div class="col-6">
                                        <p class="small text-muted mb-4">Mengetahui,<br><strong>Kepala Laboratorium</strong></p>
                                        <p class="mb-0 fw-bold border-top pt-2 mx-3 text-secondary">( .................................... )</p>
                                    </div>
                                    <div class="col-6">
                                        <p class="small text-muted mb-4">Dicetak oleh,<br><strong>Petugas Laboran / Admin</strong></p>
                                        <p class="mb-0 fw-bold border-top pt-2 mx-3 text-primary">({{ Auth::user()->name ?? 'Administrator' }})</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
