@extends('layouts.app')
@section('title', 'Nilai Praktikum & Presensi Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-star text-primary me-2"></i> Transkrip Nilai Praktikum Saya
        </h2>
        <p class="text-muted mb-0">Pantau capaian nilai praktikum dan rekap kehadiran Anda di laboratorium.</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline-primary btn-sm px-3 rounded-pill shadow-sm">
        <i class="fas fa-print me-1"></i> Cetak Transkrip
    </button>
</div>

@error('file_laporan')
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-1"></i> Laporan belum terkirim. {{ $message }}</div>
@enderror

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary me-3">
                    <i class="fas fa-flask fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Praktikum Diikuti</span>
                    <h4 class="mb-0 fw-bold">{{ $stats['total_praktikum'] }} Modul</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success me-3">
                    <i class="fas fa-award fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Rata-rata Nilai</span>
                    <h4 class="mb-0 fw-bold text-success">{{ $stats['rata_rata'] }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-info bg-opacity-10 text-info me-3">
                    <i class="fas fa-clipboard-check fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Tingkat Kehadiran Lab</span>
                    <h4 class="mb-0 fw-bold text-info">{{ $stats['kehadiran_persen'] === null ? 'Belum ada data' : $stats['kehadiran_persen'] . '%' }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tab Navigasi Nilai & Presensi -->
<ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active rounded-pill px-4" id="pills-nilai-tab" data-bs-toggle="pill" data-bs-target="#pills-nilai" type="button" role="tab">
            <i class="fas fa-table me-1"></i> Nilai Praktikum
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link rounded-pill px-4" id="pills-presensi-tab" data-bs-toggle="pill" data-bs-target="#pills-presensi" type="button" role="tab">
            <i class="fas fa-calendar-check me-1"></i> Rekap Presensi Lab
        </button>
    </li>
</ul>

<div class="tab-content" id="pills-tabContent">
    <!-- Tab 1: Nilai -->
    <div class="tab-pane fade show active" id="pills-nilai" role="tabpanel">
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 py-3" style="border-radius: 12px 12px 0 0;">
                <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-list-ol me-2"></i> Rincian Nilai Praktikum</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle datatable w-100">
                        <thead class="bg-light">
                            <tr>
                                <th width="5%">#</th>
                                <th>Mata Pelajaran & Topik</th>
                                <th>Status Laporan</th>
                                <th>Pretest (25%)</th>
                                <th>Keterampilan (40%)</th>
                                <th>Laporan (35%)</th>
                                <th>Nilai Akhir</th>
                                <th>Predikat</th>
                                <th width="15%" class="text-center">Aksi Laporan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($nilais as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong class="text-primary">{{ $item->mapel->nama_mapel ?? 'Praktikum' }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $item->topik_praktikum }}</small>
                                </td>
                                <td>
                                    {!! $item->status_laporan_badge !!}
                                    @if($item->tgl_pengumpulan)
                                        <br><small class="text-muted"><i class="fas fa-calendar-alt me-1"></i>{{ $item->tgl_pengumpulan->translatedFormat('d M H:i') }}</small>
                                    @endif
                                    @if($item->feedback_guru)
                                        <div class="alert alert-warning py-1 px-2 mb-0 mt-1 small">
                                            <strong>Catatan Guru:</strong> {{ $item->feedback_guru }}
                                        </div>
                                    @endif
                                </td>
                                <td>{{ number_format($item->nilai_pretest, 1) }}</td>
                                <td>{{ number_format($item->nilai_keterampilan, 1) }}</td>
                                <td>{{ number_format($item->nilai_laporan, 1) }}</td>
                                <td><strong class="text-dark fs-6">{{ number_format($item->nilai_akhir, 1) }}</strong></td>
                                <td>{!! $item->predikat_badge !!}</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-primary rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#modalUploadLaporan{{ $item->id }}">
                                        <i class="fas fa-upload me-1"></i> {{ $item->file_laporan ? 'Unggah Ulang' : 'Upload Laporan' }}
                                    </button>

                                    @if($item->file_laporan)
                                        <a href="{{ asset('uploads/laporan/' . $item->file_laporan) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill mt-1" title="Lihat Laporan Saya">
                                            <i class="fas fa-file-pdf me-1"></i> File
                                        </a>
                                    @endif

                                    <!-- Modal Upload Laporan -->
                                    <div class="modal fade text-start" id="modalUploadLaporan{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content rounded-4 border-0 shadow">
                                                <form action="{{ route('siswa.laporan.upload', $item->id) }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="modal-header bg-primary text-white rounded-top-4">
                                                        <h5 class="modal-title"><i class="fas fa-upload me-2"></i> Upload Laporan Praktikum</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="alert alert-info py-2 small mb-3">
                                                            <strong>Topik:</strong> {{ $item->topik_praktikum }}<br>
                                                            <strong>Guru Pengampu:</strong> {{ $item->guru->nama ?? 'Guru' }}
                                                        </div>

                                                        @if($item->feedback_guru)
                                                        <div class="alert alert-warning py-2 small mb-3">
                                                            <strong><i class="fas fa-comment-dots me-1"></i> Catatan/Revisi dari Guru:</strong><br>
                                                            {{ $item->feedback_guru }}
                                                        </div>
                                                        @endif

                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Pilih File Laporan (PDF/DOCX) <span class="text-danger">*</span></label>
                                                            <input type="file" name="file_laporan" class="form-control" accept=".pdf,.doc,.docx" required>
                                                            <small class="text-muted">Maksimal ukuran file: 10MB.</small>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary-custom rounded-pill px-4">Kirim Laporan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab 2: Presensi -->
    <div class="tab-pane fade" id="pills-presensi" role="tabpanel">
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 py-3" style="border-radius: 12px 12px 0 0;">
                <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-history me-2"></i> Log Kehadiran Praktikum Saya</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle datatable w-100">
                        <thead class="bg-light">
                            <tr>
                                <th width="5%">#</th>
                                <th>Sesi Praktikum</th>
                                <th>Tanggal</th>
                                <th>Status Kehadiran</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($presensis as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $item->jadwal->judul ?? 'Sesi Praktikum' }}</strong></td>
                                <td>{{ $item->tanggal->translatedFormat('d F Y') }}</td>
                                <td>{!! $item->status_badge !!}</td>
                                <td><small class="text-muted">{{ $item->catatan ?: '-' }}</small></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
