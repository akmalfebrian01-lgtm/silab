@extends('layouts.app')
@section('title', 'Penilaian Praktikum Laboratorium')

@section('content')
@php
    $isGuru = Auth::guard('guru')->check();
    $rolePrefix = $isGuru ? 'guru.' : '';
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-star text-primary me-2"></i> Penilaian Praktikum Laboratorium
        </h2>
        <p class="text-muted mb-0">Evaluasi performa praktikum siswa: Pre-test (25%), Keterampilan K3 (40%), dan Laporan (35%).</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route($rolePrefix . 'nilai.create') }}" class="btn btn-primary-custom px-3 rounded-pill shadow-sm">
            <i class="fas fa-plus-circle me-1"></i> Input Nilai Siswa
        </a>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary me-3">
                    <i class="fas fa-graduation-cap fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Total Siswa Dinilai</span>
                    <h4 class="mb-0 fw-bold">{{ $stats['total_dinilai'] }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-info bg-opacity-10 text-info me-3">
                    <i class="fas fa-chart-line fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Rata-rata Nilai</span>
                    <h4 class="mb-0 fw-bold text-info">{{ $stats['rata_rata'] }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success me-3">
                    <i class="fas fa-award fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Predikat A (Sangat Baik)</span>
                    <h4 class="mb-0 fw-bold text-success">{{ $stats['predikat_a'] }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-warning bg-opacity-10 text-warning me-3">
                    <i class="fas fa-medal fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Predikat B (Baik)</span>
                    <h4 class="mb-0 fw-bold text-warning">{{ $stats['predikat_b'] }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center" style="border-radius: 12px 12px 0 0;">
        <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-list-ol me-2"></i> Rekap Nilai Praktikum Siswa</h5>
        <form action="{{ route($rolePrefix . 'nilai.index') }}" method="GET" class="d-flex align-items-center gap-2">
            <select name="mata_pelajaran_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Filter Mata Pelajaran --</option>
                @foreach($mapels as $m)
                    <option value="{{ $m->id }}" {{ request('mata_pelajaran_id') == $m->id ? 'selected' : '' }}>{{ $m->nama_mapel }}</option>
                @endforeach
            </select>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle datatable w-100">
                <thead class="bg-light">
                    <tr>
                        <th width="5%">#</th>
                        <th>Siswa</th>
                        <th>Mata Pelajaran & Topik</th>
                        <th>Status Laporan</th>
                        <th>Pretest</th>
                        <th>Keterampilan</th>
                        <th>Laporan</th>
                        <th>Nilai Akhir</th>
                        <th>Predikat</th>
                        <th width="12%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($nilais as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $item->siswa->nama ?? 'Siswa Dihapus' }}</strong>
                            <br>
                            <small class="text-muted">{{ $item->siswa->kelas ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="fw-semibold text-primary">{{ $item->mapel->nama_mapel ?? 'Praktikum Umum' }}</span>
                            <br>
                            <small class="text-muted">{{ $item->topik_praktikum }}</small>
                        </td>
                        <td>
                            {!! $item->status_laporan_badge !!}
                            @if($item->file_laporan)
                                <a href="{{ asset('uploads/laporan/' . $item->file_laporan) }}" target="_blank" class="small text-danger d-block mt-1">
                                    <i class="fas fa-file-pdf me-1"></i>Lihat File
                                </a>
                            @endif
                        </td>
                        <td>{{ number_format($item->nilai_pretest, 1) }}</td>
                        <td>{{ number_format($item->nilai_keterampilan, 1) }}</td>
                        <td>{{ number_format($item->nilai_laporan, 1) }}</td>
                        <td>
                            <strong class="text-dark fs-6">{{ number_format($item->nilai_akhir, 1) }}</strong>
                        </td>
                        <td>{!! $item->predikat_badge !!}</td>
                        <td class="text-center">
                            <a href="{{ route($rolePrefix . 'nilai.show', $item->id) }}" class="btn btn-info btn-sm text-white rounded shadow-sm" title="Lihat Lembar Nilai & Review">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button type="button" class="btn btn-danger btn-sm rounded shadow-sm" title="Hapus" onclick="confirmDelete('{{ $item->id }}')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                            <form id="delete-form-{{ $item->id }}" action="{{ route($rolePrefix . 'nilai.destroy', $item->id) }}" method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
