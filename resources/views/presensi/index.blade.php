@extends('layouts.app')
@section('title', 'Presensi Kehadiran Siswa di Lab')

@section('content')
@php
    $isGuru = Auth::guard('guru')->check();
    $rolePrefix = $isGuru ? 'guru.' : '';
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-clipboard-check text-primary me-2"></i> Presensi Kehadiran Siswa di Lab
        </h2>
        <p class="text-muted mb-0">Catat dan pantau kehadiran siswa untuk setiap sesi jadwal praktikum.</p>
    </div>
    @if($selectedJadwal)
    <a href="{{ route($rolePrefix . 'presensi.create', ['jadwal_id' => $selectedJadwal->id]) }}" class="btn btn-primary-custom px-3 rounded-pill shadow-sm">
        <i class="fas fa-user-check me-1"></i> Isi Absensi Sesi Ini
    </a>
    @endif
</div>

<!-- Select Jadwal Filter Card -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
        <form action="{{ route($rolePrefix . 'presensi.index') }}" method="GET" class="row align-items-center g-3">
            <div class="col-md-8">
                <label class="form-label fw-bold mb-1">Pilih Sesi Jadwal Praktikum:</label>
                <select name="jadwal_id" class="form-select" onchange="this.form.submit()">
                    @forelse($jadwals as $j)
                        <option value="{{ $j->id }}" {{ (request('jadwal_id') ?? $selectedJadwal?->id) == $j->id ? 'selected' : '' }}>
                            {{ $j->judul }}{{ $j->kelas ? ' (' . $j->kelas->nama_kelas . ')' : '' }} - {{ \Carbon\Carbon::parse($j->tanggal)->translatedFormat('d F Y') }} ({{ $j->waktu_mulai }} s/d {{ $j->waktu_selesai }})
                        </option>
                    @empty
                        <option value="">Belum ada jadwal praktikum dibuat</option>
                    @endforelse
                </select>
            </div>
            <div class="col-md-4 text-md-end mt-md-4">
                <button type="submit" class="btn btn-outline-primary rounded-pill px-4">
                    <i class="fas fa-filter me-1"></i> Tampilkan Rekap
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center" style="border-radius: 12px 12px 0 0;">
        <h5 class="mb-0 fw-bold text-dark">
            <i class="fas fa-list-check me-2"></i> Rekap Presensi: {{ $selectedJadwal->judul ?? 'Pilih Jadwal' }}
        </h5>
        @if($selectedJadwal)
            <span class="badge bg-primary px-3 py-2"><i class="fas fa-calendar-day me-1"></i> {{ \Carbon\Carbon::parse($selectedJadwal->tanggal)->translatedFormat('d M Y') }}</span>
        @endif
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle datatable w-100">
                <thead class="bg-light">
                    <tr>
                        <th width="5%">#</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Status Kehadiran</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($presensis as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-medium">{{ $item->siswa->nis ?? '-' }}</td>
                        <td class="fw-bold text-dark">{{ $item->siswa->nama ?? 'Siswa Dihapus' }}</td>
                        <td>{{ $item->siswa->kelas ?? '-' }}</td>
                        <td>{!! $item->status_badge !!}</td>
                        <td><small class="text-muted">{{ $item->catatan ?: '-' }}</small></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="fas fa-user-clock fa-3x mb-3 d-block text-secondary"></i>
                            Belum ada catatan presensi untuk sesi praktikum ini.
                            @if($selectedJadwal)
                                <div class="mt-2">
                                    <a href="{{ route($rolePrefix . 'presensi.create', ['jadwal_id' => $selectedJadwal->id]) }}" class="btn btn-sm btn-primary rounded-pill px-3">
                                        Mulai Absensi Sekarang
                                    </a>
                                </div>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
