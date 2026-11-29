@extends('layouts.app')
@section('title', 'Kelompok Praktikum Laboratorium')

@section('content')
@php
    $isGuru = Auth::guard('guru')->check();
    $rolePrefix = $isGuru ? 'guru.' : '';
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-users-cog text-primary me-2"></i> Kelompok Praktikum Laboratorium
        </h2>
        <p class="text-muted mb-0">Manajemen pembagian meja kelompok kerja dan PIC alat meja praktikum.</p>
    </div>
    <a href="{{ route($rolePrefix . 'kelompok.create') }}" class="btn btn-primary-custom px-3 rounded-pill shadow-sm">
        <i class="fas fa-plus-circle me-1"></i> Buat Kelompok
    </a>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center" style="border-radius: 12px 12px 0 0;">
        <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-table me-2"></i> Daftar Kelompok Meja Lab</h5>
        <form action="{{ route($rolePrefix . 'kelompok.index') }}" method="GET" class="d-flex align-items-center gap-2">
            <select name="kelas_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Filter Semua Kelas --</option>
                @foreach($kelases as $k)
                    <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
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
                        <th>Nama Kelompok / Meja</th>
                        <th>Kelas</th>
                        <th>Ketua / PIC Meja</th>
                        <th>Jumlah Anggota</th>
                        <th>Sesi Praktikum</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kelompoks as $index => $kelompok)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <a href="{{ route($rolePrefix . 'kelompok.show', $kelompok->id) }}" class="fw-bold text-primary text-decoration-none">
                                {{ $kelompok->nama_kelompok }}
                            </a>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $kelompok->kelas->nama_kelas ?? '-' }}</span></td>
                        <td>
                            @if($kelompok->ketua)
                                <i class="fas fa-user-check text-success me-1"></i> {{ $kelompok->ketua->nama }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-2 py-1">
                                {{ $kelompok->anggotas->count() }} Anggota
                            </span>
                        </td>
                        <td>{{ $kelompok->jadwal->judul ?? 'Umum / Semua Sesi' }}</td>
                        <td class="text-center">
                            <a href="{{ route($rolePrefix . 'kelompok.show', $kelompok->id) }}" class="btn btn-info btn-sm text-white rounded shadow-sm" title="Lihat Anggota">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button type="button" class="btn btn-danger btn-sm rounded shadow-sm" title="Hapus" onclick="confirmDelete('{{ $kelompok->id }}')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                            <form id="delete-form-{{ $kelompok->id }}" action="{{ route($rolePrefix . 'kelompok.destroy', $kelompok->id) }}" method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada data kelompok praktikum.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $kelompoks->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
