@extends('layouts.app')
@section('title', 'Form Presensi Praktikum')

@section('content')
@php
    $isGuru = Auth::guard('guru')->check();
    $rolePrefix = $isGuru ? 'guru.' : '';
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-user-check text-primary me-2"></i> Form Absensi Praktikum
        </h2>
        <p class="text-muted mb-0">Sesi: <strong>{{ $jadwal->judul }}</strong> ({{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d F Y') }})</p>
    </div>
    <a href="{{ route($rolePrefix . 'presensi.index', ['jadwal_id' => $jadwal->id]) }}" class="btn btn-secondary btn-sm px-3 rounded-pill shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form action="{{ route($rolePrefix . 'presensi.store') }}" method="POST">
            @csrf
            <input type="hidden" name="jadwal_praktikum_id" value="{{ $jadwal->id }}">

            <div class="row mb-4">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Tanggal Praktikum <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal" class="form-control" value="{{ $jadwal->tanggal ?? date('Y-m-d') }}" required>
                </div>
            </div>

            <div class="table-responsive mb-4">
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th width="5%">#</th>
                            <th width="15%">NIS</th>
                            <th width="30%">Nama Siswa</th>
                            <th width="25%">Status Kehadiran</th>
                            <th width="25%">Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($siswas as $index => $siswa)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $siswa->nis ?? '-' }}</td>
                            <td>
                                <strong>{{ $siswa->nama }}</strong>
                                <br>
                                <small class="text-muted">{{ $siswa->kelas ?? '-' }}</small>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="presensi[{{ $siswa->id }}][status]" id="hadir_{{ $siswa->id }}" value="Hadir" checked>
                                        <label class="form-check-label text-success fw-bold" for="hadir_{{ $siswa->id }}">Hadir</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="presensi[{{ $siswa->id }}][status]" id="izin_{{ $siswa->id }}" value="Izin">
                                        <label class="form-check-label text-info fw-bold" for="izin_{{ $siswa->id }}">Izin</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="presensi[{{ $siswa->id }}][status]" id="sakit_{{ $siswa->id }}" value="Sakit">
                                        <label class="form-check-label text-warning fw-bold" for="sakit_{{ $siswa->id }}">Sakit</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="presensi[{{ $siswa->id }}][status]" id="alpa_{{ $siswa->id }}" value="Alpa">
                                        <label class="form-check-label text-danger fw-bold" for="alpa_{{ $siswa->id }}">Alpa</label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <input type="text" name="presensi[{{ $siswa->id }}][catatan]" class="form-control form-control-sm" placeholder="Catatan (opsional)...">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route($rolePrefix . 'presensi.index', ['jadwal_id' => $jadwal->id]) }}" class="btn btn-secondary rounded-pill px-4">Batal</a>
                <button type="submit" class="btn btn-primary-custom rounded-pill px-4 shadow-sm">
                    <i class="fas fa-save me-1"></i> Simpan Presensi Siswa
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
