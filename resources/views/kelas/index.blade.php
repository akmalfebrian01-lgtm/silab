@extends('layouts.app')
@section('title', 'Data Kelas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-door-open text-primary me-2"></i> Data Kelas
        </h2>
        <p class="text-muted mb-0">Kelola data rombel / kelas dan wali kelas laboratorium.</p>
    </div>
    <a href="{{ route('kelas.create') }}" class="btn btn-primary-custom px-3 rounded-pill shadow-sm">
        <i class="fas fa-plus-circle me-1"></i> Tambah Kelas
    </a>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 py-3" style="border-radius: 12px 12px 0 0;">
        <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-list me-2"></i> Daftar Kelas</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle datatable w-100">
                <thead class="bg-light">
                    <tr>
                        <th width="5%">#</th>
                        <th>Nama Kelas</th>
                        <th>Tingkat</th>
                        <th>Jurusan</th>
                        <th>Wali Kelas</th>
                        <th>Jumlah Siswa</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kelases as $index => $kelas)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-bold text-primary">{{ $kelas->nama_kelas }}</td>
                        <td>Kelas {{ $kelas->tingkat }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $kelas->jurusan }}</span></td>
                        <td>{{ $kelas->waliGuru->nama ?? '-' }}</td>
                        <td>
                            <span class="badge bg-info text-dark">{{ $kelas->siswas_count ?? 0 }} Siswa</span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('kelas.edit', $kelas->id) }}" class="btn btn-warning btn-sm text-white rounded shadow-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn btn-danger btn-sm rounded shadow-sm" title="Hapus" onclick="confirmDelete('{{ $kelas->id }}')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                            <form id="delete-form-{{ $kelas->id }}" action="{{ route('kelas.destroy', $kelas->id) }}" method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada data kelas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $kelases->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
