@extends('layouts.app')
@section('title', 'Log Aktivitas Sistem (Audit Trail)')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-history text-primary me-2"></i> Log Aktivitas Sistem (Audit Trail)
        </h2>
        <p class="text-muted mb-0">Catatan kronologis aktivitas dan riwayat transaksi semua pengguna SILAB.</p>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary me-3">
                    <i class="fas fa-stream fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Total Aktivitas</span>
                    <h4 class="mb-0 fw-bold">{{ $stats['total'] }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-dark bg-opacity-10 text-dark me-3">
                    <i class="fas fa-user-shield fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Aksi Admin/Laboran</span>
                    <h4 class="mb-0 fw-bold text-dark">{{ $stats['admin'] }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-info bg-opacity-10 text-info me-3">
                    <i class="fas fa-chalkboard-teacher fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Aksi Guru</span>
                    <h4 class="mb-0 fw-bold text-info">{{ $stats['guru'] }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success me-3">
                    <i class="fas fa-user-graduate fa-2x"></i>
                </div>
                <div>
                    <span class="text-muted small fw-medium">Aksi Siswa</span>
                    <h4 class="mb-0 fw-bold text-success">{{ $stats['siswa'] }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center" style="border-radius: 12px 12px 0 0;">
        <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-list me-2"></i> Riwayat Audit Log</h5>
        <form action="{{ route('activity-log.index') }}" method="GET" class="d-flex align-items-center gap-2">
            <select name="user_type" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Role --</option>
                <option value="admin" {{ request('user_type') == 'admin' ? 'selected' : '' }}>Admin / Laboran</option>
                <option value="guru" {{ request('user_type') == 'guru' ? 'selected' : '' }}>Guru</option>
                <option value="siswa" {{ request('user_type') == 'siswa' ? 'selected' : '' }}>Siswa</option>
            </select>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle datatable w-100">
                <thead class="bg-light">
                    <tr>
                        <th width="5%">#</th>
                        <th>Waktu (WIB)</th>
                        <th>Role</th>
                        <th>Nama Pengguna</th>
                        <th>Aksi</th>
                        <th>Rincian Deskripsi</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $index => $log)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $log->created_at->format('d/m/Y') }}</strong>
                            <br><small class="text-muted">{{ $log->created_at->format('H:i:s') }}</small>
                        </td>
                        <td>{!! $log->user_type_badge !!}</td>
                        <td class="fw-semibold text-dark">{{ $log->user_name }}</td>
                        <td>
                            <span class="badge bg-light text-primary border">{{ $log->action }}</span>
                        </td>
                        <td>{{ $log->description }}</td>
                        <td><small class="text-muted font-monospace">{{ $log->ip_address ?: '127.0.0.1' }}</small></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
