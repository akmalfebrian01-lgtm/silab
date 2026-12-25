@extends('layouts.app')
@section('title', 'Lembar Penilaian Praktikum')

@section('content')
@php
    $isGuru = Auth::guard('guru')->check();
    $rolePrefix = $isGuru ? 'guru.' : '';
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-file-invoice text-primary me-2"></i> Lembar Penilaian Praktikum
        </h2>
        <p class="text-muted mb-0">Siswa: <span class="fw-bold text-dark">{{ $nilai->siswa->nama ?? '-' }}</span> ({{ $nilai->siswa->kelas ?? '-' }})</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route($rolePrefix . 'nilai.index') }}" class="btn btn-secondary btn-sm px-3 rounded-pill shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
        <button onclick="window.print()" class="btn btn-outline-primary btn-sm px-3 rounded-pill shadow-sm">
            <i class="fas fa-print me-1"></i> Cetak Lembar Nilai
        </button>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                    <div>
                        <span class="text-muted small">Mata Pelajaran</span>
                        <h5 class="fw-bold text-primary mb-0">{{ $nilai->mapel->nama_mapel ?? 'Praktikum Umum' }}</h5>
                    </div>
                    <div class="text-end">
                        <span class="text-muted small">Predikat Capaian</span>
                        <div>{!! $nilai->predikat_badge !!}</div>
                    </div>
                </div>

                <div class="mb-4">
                    <span class="text-muted small d-block">Topik / Modul Praktikum:</span>
                    <h5 class="fw-bold text-dark">{{ $nilai->topik_praktikum }}</h5>
                </div>

                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-table text-primary me-2"></i> Rincian Skor Komponen</h6>
                <div class="table-responsive">
                <table class="table table-bordered align-middle mb-4">
                    <thead class="bg-light">
                        <tr>
                            <th>Aspek Penilaian</th>
                            <th class="text-center">Bobot</th>
                            <th class="text-center">Skor Diperoleh</th>
                            <th class="text-center">Kontribusi Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong>1. Pre-Test / Responsi Awal</strong>
                                <br><small class="text-muted">Penguasaan dasar teori praktikum</small>
                            </td>
                            <td class="text-center">25%</td>
                            <td class="text-center fw-bold">{{ number_format($nilai->nilai_pretest, 2) }}</td>
                            <td class="text-center">{{ number_format($nilai->nilai_pretest * 0.25, 2) }}</td>
                        </tr>
                        <tr>
                            <td>
                                <strong>2. Keterampilan Praktikum & K3 Laboratorium</strong>
                                <br><small class="text-muted">Kerapian, ketelitian, prosedur keselamatan lab</small>
                            </td>
                            <td class="text-center">40%</td>
                            <td class="text-center fw-bold">{{ number_format($nilai->nilai_keterampilan, 2) }}</td>
                            <td class="text-center">{{ number_format($nilai->nilai_keterampilan * 0.40, 2) }}</td>
                        </tr>
                        <tr>
                            <td>
                                <strong>3. Laporan Hasil Praktikum</strong>
                                <br><small class="text-muted">Analisis data, pembahasan, & kesimpulan</small>
                            </td>
                            <td class="text-center">35%</td>
                            <td class="text-center fw-bold">{{ number_format($nilai->nilai_laporan, 2) }}</td>
                            <td class="text-center">{{ number_format($nilai->nilai_laporan * 0.35, 2) }}</td>
                        </tr>
                        <tr class="bg-light">
                            <td colspan="2" class="fw-bold text-end">Nilai Akhir Praktikum:</td>
                            <td colspan="2" class="text-center">
                                <span class="fs-4 fw-bold text-primary">{{ number_format($nilai->nilai_akhir, 2) }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
                </div>

                <!-- Laporan Praktikum Siswa -->
                <div class="card border rounded-3 p-3 mb-4 bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold text-dark mb-1"><i class="fas fa-file-pdf text-danger me-2"></i> File Laporan Praktikum Siswa</h6>
                            <span class="small text-muted">Status:</span> {!! $nilai->status_laporan_badge !!}
                            @if($nilai->tgl_pengumpulan)
                                <small class="text-muted ms-2"><i class="fas fa-clock me-1"></i>Dikumpulkan: {{ $nilai->tgl_pengumpulan->translatedFormat('d M Y H:i') }} WIB</small>
                            @endif
                        </div>
                        <div>
                            @if($nilai->file_laporan)
                                <a href="{{ asset('uploads/laporan/' . $nilai->file_laporan) }}" target="_blank" class="btn btn-sm btn-outline-danger rounded-pill px-3 shadow-sm">
                                    <i class="fas fa-external-link-alt me-1"></i> Buka Dokumen PDF
                                </a>
                            @else
                                <span class="badge bg-secondary">Belum ada file diunggah siswa</span>
                            @endif
                        </div>
                    </div>
                </div>

                <h6 class="fw-bold text-dark mb-2"><i class="fas fa-comment-dots text-primary me-2"></i> Catatan & Feedback Evaluasi Guru</h6>
                <div class="p-3 bg-light rounded-3 text-dark mb-4">
                    @if($nilai->feedback_guru)
                        <div class="alert alert-warning py-2 mb-2 small">
                            <strong><i class="fas fa-pencil-alt me-1"></i> Catatan Revisi untuk Siswa:</strong><br>
                            {{ $nilai->feedback_guru }}
                        </div>
                    @endif
                    <p class="mb-0">{{ $nilai->catatan ?: 'Tidak ada catatan evaluasi umum.' }}</p>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="button" class="btn btn-primary-custom rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalKoreksiNilai">
                        <i class="fas fa-edit me-1"></i> Koreksi Skor & Beri Feedback Laporan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="fw-bold text-dark mb-0"><i class="fas fa-user-graduate text-primary me-2"></i> Data Siswa</h6>
            </div>
            <div class="card-body">
                <p class="mb-1 text-muted small">Nama Lengkap</p>
                <p class="fw-bold text-dark mb-3">{{ $nilai->siswa->nama ?? '-' }}</p>

                <p class="mb-1 text-muted small">NIS / NISN</p>
                <p class="fw-medium text-dark mb-3">{{ $nilai->siswa->nis ?? $nilai->siswa->nisn ?? '-' }}</p>

                <p class="mb-1 text-muted small">Kelas</p>
                <p class="fw-medium text-dark mb-0">{{ $nilai->siswa->kelas ?? '-' }}</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="fw-bold text-dark mb-0"><i class="fas fa-chalkboard-teacher text-primary me-2"></i> Guru Penilai</h6>
            </div>
            <div class="card-body">
                <p class="mb-1 text-muted small">Nama Guru</p>
                <p class="fw-bold text-dark mb-3">{{ $nilai->guru->nama ?? 'Guru Pengampu' }}</p>

                <p class="mb-1 text-muted small">Waktu Penilaian</p>
                <p class="fw-medium text-dark mb-0">{{ $nilai->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>
        </div>
    </div>
</div>

<!-- Modal Koreksi Nilai & Feedback Guru -->
<div class="modal fade" id="modalKoreksiNilai" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="{{ route($rolePrefix . 'nilai.update', $nilai->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header bg-primary text-white rounded-top-4">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i> Koreksi Penilaian & Review Laporan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Pretest (25%) <span class="text-danger">*</span></label>
                            <input type="number" step="0.1" name="nilai_pretest" class="form-control" value="{{ old('nilai_pretest', $nilai->nilai_pretest) }}" min="0" max="100" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Keterampilan K3 (40%) <span class="text-danger">*</span></label>
                            <input type="number" step="0.1" name="nilai_keterampilan" class="form-control" value="{{ old('nilai_keterampilan', $nilai->nilai_keterampilan) }}" min="0" max="100" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Laporan (35%) <span class="text-danger">*</span></label>
                            <input type="number" step="0.1" name="nilai_laporan" class="form-control" value="{{ old('nilai_laporan', $nilai->nilai_laporan) }}" min="0" max="100" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Status Verifikasi Laporan <span class="text-danger">*</span></label>
                        <select name="status_laporan" class="form-select" required>
                            <option value="selesai" {{ $nilai->status_laporan == 'selesai' ? 'selected' : '' }}>Selesai / Laporan Diterima</option>
                            <option value="perlu_revisi" {{ $nilai->status_laporan == 'perlu_revisi' ? 'selected' : '' }}>Perlu Revisi (Minta siswa mengunggah ulang)</option>
                            <option value="menunggu_koreksi" {{ $nilai->status_laporan == 'menunggu_koreksi' ? 'selected' : '' }}>Sedang Ditinjau</option>
                            <option value="belum_mengumpulkan" {{ $nilai->status_laporan == 'belum_mengumpulkan' ? 'selected' : '' }}>Belum Mengumpulkan</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Catatan Revisi / Feedback Laporan (Dapat Dilihat Siswa)</label>
                        <textarea name="feedback_guru" class="form-control" rows="2" placeholder="Contoh: Pembahasan bab 4 grafik perlu diperbaiki...">{{ old('feedback_guru', $nilai->feedback_guru) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Catatan Umum Evaluasi Siswa</label>
                        <textarea name="catatan" class="form-control" rows="2">{{ old('catatan', $nilai->catatan) }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom rounded-pill px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
