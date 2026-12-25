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
        <p class="text-muted mb-0">Sesi: <strong>{{ $jadwal->judul }}</strong> ({{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d F Y') }}){{ $jadwal->kelas ? ', kelas ' . $jadwal->kelas->nama_kelas : '' }}</p>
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

            @error('presensi.*') <div class="alert alert-danger">{{ $message }}</div> @enderror
            @unless($jadwal->kelas)
                <div class="alert alert-info">Jadwal ini tidak punya kelas, jadi semua siswa ditampilkan. Pilih status hanya untuk siswa yang ikut.</div>
            @endunless

            <div class="table-responsive mb-4">
                <table class="table table-hover align-middle tabel-presensi">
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
                        @forelse($siswas as $index => $siswa)
                        <tr>
                            <td class="kolom-nomor">{{ $index + 1 }}</td>
                            <td>{{ $siswa->nis ?? '-' }}</td>
                            <td>
                                <strong>{{ $siswa->nama }}</strong>
                                <br>
                                <small class="text-muted">{{ $siswa->kelas ?? '-' }}</small>
                            </td>
                            <td>
                                @php $terpilih = old("presensi.{$siswa->id}.status", $tersimpan->get($siswa->id)?->status ?? $statusAwal); @endphp
                                <div class="d-flex gap-2 pilihan-status">
                                    @foreach(['Hadir' => 'success', 'Izin' => 'info', 'Sakit' => 'warning', 'Alpa' => 'danger'] as $status => $warna)
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="presensi[{{ $siswa->id }}][status]" id="{{ strtolower($status) }}_{{ $siswa->id }}" value="{{ $status }}" @checked($terpilih === $status)>
                                        <label class="form-check-label text-{{ $warna }} fw-bold" for="{{ strtolower($status) }}_{{ $siswa->id }}">{{ $status }}</label>
                                    </div>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <input type="text" name="presensi[{{ $siswa->id }}][catatan]" class="form-control form-control-sm" value="{{ old("presensi.{$siswa->id}.catatan", $tersimpan->get($siswa->id)?->catatan) }}" placeholder="Catatan (opsional)...">
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada siswa di kelas ini. Isi kelasnya lewat Data Siswa.</td></tr>
                        @endforelse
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
