@extends('layouts.app')
@section('title', 'Catat Peminjaman Alat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-plus-circle text-primary me-2"></i> Catat Peminjaman Baru
        </h2>
        <p class="text-muted mb-0">Form pencatatan peminjaman alat laboratorium secara langsung oleh Laboran.</p>
    </div>
    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary btn-sm px-3 rounded-pill shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('peminjaman.store') }}" method="POST">
                    @csrf

                    <!-- Pilih Alat -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Alat Laboratorium <span class="text-danger">*</span></label>
                        <select name="alat_id" id="alat_id" class="form-select @error('alat_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Alat --</option>
                            @foreach($alats as $alat)
                                <option value="{{ $alat->id }}" data-stok="{{ $alat->stok_tersedia }}" {{ old('alat_id') == $alat->id ? 'selected' : '' }}>
                                    {{ $alat->kode_alat }} - {{ $alat->nama_alat }} (Tersedia: {{ $alat->stok_tersedia }} Unit)
                                </option>
                            @endforeach
                        </select>
                        @error('alat_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Jenis Peminjam -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tipe Peminjam <span class="text-danger">*</span></label>
                        <select name="peminjam_type" id="peminjam_type" class="form-select @error('peminjam_type') is-invalid @enderror" required>
                            <option value="siswa" {{ old('peminjam_type') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                            <option value="guru" {{ old('peminjam_type') == 'guru' ? 'selected' : '' }}>Guru</option>
                            <option value="umum" {{ old('peminjam_type') == 'umum' ? 'selected' : '' }}>Tamu / Umum / Lainnya</option>
                        </select>
                        @error('peminjam_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Select Siswa -->
                    <div class="mb-3" id="group_siswa">
                        <label class="form-label fw-bold">Pilih Siswa <span class="text-danger">*</span></label>
                        <select name="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror">
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($siswas as $siswa)
                                <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                    {{ $siswa->nis ?? $siswa->nisn ?? '-' }} - {{ $siswa->nama }} ({{ $siswa->kelas ?? 'Kelas N/A' }})
                                </option>
                            @endforeach
                        </select>
                        @error('siswa_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Select Guru -->
                    <div class="mb-3 d-none" id="group_guru">
                        <label class="form-label fw-bold">Pilih Guru <span class="text-danger">*</span></label>
                        <select name="guru_id" class="form-select @error('guru_id') is-invalid @enderror">
                            <option value="">-- Pilih Guru --</option>
                            @foreach($gurus as $guru)
                                <option value="{{ $guru->id }}" {{ old('guru_id') == $guru->id ? 'selected' : '' }}>
                                    {{ $guru->no_induk ?? '-' }} - {{ $guru->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('guru_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Peminjam Umum -->
                    <div class="mb-3 d-none" id="group_umum">
                        <label class="form-label fw-bold">Nama Peminjam / Instansi <span class="text-danger">*</span></label>
                        <input type="text" name="nama_peminjam_luar" class="form-control @error('nama_peminjam_luar') is-invalid @enderror" value="{{ old('nama_peminjam_luar') }}" placeholder="Contoh: Mahasiswa Magang / Tamu...">
                        @error('nama_peminjam_luar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Jumlah & Tanggal -->
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Jumlah Unit <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah_pinjam" class="form-control @error('jumlah_pinjam') is-invalid @enderror" value="{{ old('jumlah_pinjam', 1) }}" min="1" required>
                            @error('jumlah_pinjam')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Tgl Pinjam <span class="text-danger">*</span></label>
                            <input type="date" name="tgl_pinjam" class="form-control @error('tgl_pinjam') is-invalid @enderror" value="{{ old('tgl_pinjam', date('Y-m-d')) }}" required>
                            @error('tgl_pinjam')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Tgl Rencana Kembali <span class="text-danger">*</span></label>
                            <input type="date" name="tgl_kembali_rencana" class="form-control @error('tgl_kembali_rencana') is-invalid @enderror" value="{{ old('tgl_kembali_rencana', date('Y-m-d', strtotime('+3 days'))) }}" required>
                            @error('tgl_kembali_rencana')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Keperluan -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Keperluan / Keterangan Praktikum <span class="text-danger">*</span></label>
                        <textarea name="keperluan" rows="3" class="form-control @error('keperluan') is-invalid @enderror" placeholder="Tuliskan tujuan peminjaman atau judul praktikum..." required>{{ old('keperluan') }}</textarea>
                        @error('keperluan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Catatan Admin -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Catatan Tambahan Laboran</label>
                        <textarea name="catatan_admin" rows="2" class="form-control" placeholder="Contoh: Diserahkan lengkap dengan kabel adapter...">{{ old('catatan_admin') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary-custom rounded-pill px-4 shadow-sm">
                            <i class="fas fa-save me-1"></i> Simpan Peminjaman
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 bg-light p-3">
            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-info-circle text-primary me-2"></i> Ketentuan Peminjaman</h6>
            <ul class="small text-muted ps-3 mb-0">
                <li class="mb-2">Peminjaman langsung oleh Admin/Laboran akan langsung berstatus <strong>Sedang Dipinjam</strong>.</li>
                <li class="mb-2">Stok alat akan otomatis berkurang sesuai jumlah yang dipinjam.</li>
                <li class="mb-2">Pastikan memeriksa kondisi fisik dan kelengkapan alat sebelum diserahkan.</li>
                <li>Pengembalian wajib dicatat melalui tombol <strong>Proses Pengembalian</strong> pada tabel.</li>
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const peminjamType = document.getElementById('peminjam_type');
        const groupSiswa = document.getElementById('group_siswa');
        const groupGuru = document.getElementById('group_guru');
        const groupUmum = document.getElementById('group_umum');

        function togglePeminjam() {
            const val = peminjamType.value;
            groupSiswa.classList.add('d-none');
            groupGuru.classList.add('d-none');
            groupUmum.classList.add('d-none');

            if (val === 'siswa') {
                groupSiswa.classList.remove('d-none');
            } else if (val === 'guru') {
                groupGuru.classList.remove('d-none');
            } else if (val === 'umum') {
                groupUmum.classList.remove('d-none');
            }
        }

        peminjamType.addEventListener('change', togglePeminjam);
        togglePeminjam();
    });
</script>
@endpush
