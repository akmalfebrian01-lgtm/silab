@extends('layouts.app')
@section('title', 'Input Nilai Praktikum')

@section('content')
@php
    $isGuru = Auth::guard('guru')->check();
    $rolePrefix = $isGuru ? 'guru.' : '';
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1 text-dark fw-bold">
            <i class="fas fa-plus-circle text-primary me-2"></i> Input Penilaian Praktikum Siswa
        </h2>
        <p class="text-muted mb-0">Form evaluasi performa praktikum siswa di laboratorium.</p>
    </div>
    <a href="{{ route($rolePrefix . 'nilai.index') }}" class="btn btn-secondary btn-sm px-3 rounded-pill shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route($rolePrefix . 'nilai.store') }}" method="POST">
                    @csrf

                    <!-- Pilih Siswa -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Siswa <span class="text-danger">*</span></label>
                        <select name="siswa_id" id="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($siswas as $siswa)
                                <option value="{{ $siswa->id }}" data-kelas="{{ $siswa->kelas }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                    {{ $siswa->nis ?? '-' }} - {{ $siswa->nama }} ({{ $siswa->kelas ?? 'Kelas N/A' }})
                                </option>
                            @endforeach
                        </select>
                        @error('siswa_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Mata Pelajaran</label>
                            <select name="mata_pelajaran_id" class="form-select @error('mata_pelajaran_id') is-invalid @enderror">
                                <option value="">-- Pilih Mata Pelajaran --</option>
                                @foreach($mapels as $mapel)
                                    <option value="{{ $mapel->id }}" {{ old('mata_pelajaran_id') == $mapel->id ? 'selected' : '' }}>
                                        {{ $mapel->kode_mapel }} - {{ $mapel->nama_mapel }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Sesi Jadwal Praktikum @if($isGuru)<span class="text-danger">*</span>@endif</label>
                            <select name="jadwal_praktikum_id" id="jadwal_praktikum_id" class="form-select @error('jadwal_praktikum_id') is-invalid @enderror" {{ $isGuru ? 'required' : '' }}>
                                <option value="">{{ $isGuru ? '-- Pilih Jadwal Anda --' : '-- Terkait Sesi Jadwal (Opsional) --' }}</option>
                                @foreach($jadwals as $jadwal)
                                    <option value="{{ $jadwal->id }}" data-kelas="{{ $jadwal->kelas?->nama_kelas }}" {{ old('jadwal_praktikum_id') == $jadwal->id ? 'selected' : '' }}>
                                        {{ $jadwal->judul }}{{ $jadwal->kelas ? ' - ' . $jadwal->kelas->nama_kelas : '' }} ({{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d/m/Y') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('jadwal_praktikum_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if($isGuru && $jadwals->isEmpty())
                                <small class="text-danger">Belum ada jadwal dengan Anda sebagai guru pengampu. Hubungi admin.</small>
                            @endif
                        </div>
                    </div>

                    <!-- Topik Praktikum -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul / Topik Praktikum <span class="text-danger">*</span></label>
                        <input type="text" name="topik_praktikum" class="form-control @error('topik_praktikum') is-invalid @enderror" value="{{ old('topik_praktikum') }}" placeholder="Contoh: Pengujian Larutan Asam Basa dengan Indikator Alami" required>
                        @error('topik_praktikum')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- 3 Komponen Nilai -->
                    <div class="card bg-light border-0 rounded-3 p-3 mb-3">
                        <h6 class="fw-bold text-dark mb-3"><i class="fas fa-calculator text-primary me-2"></i> Komponen Nilai Praktikum (0 - 100)</h6>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">1. Pre-Test / Responsi (25%) <span class="text-danger">*</span></label>
                                <input type="number" step="0.1" name="nilai_pretest" id="nilai_pretest" class="form-control @error('nilai_pretest') is-invalid @enderror" value="{{ old('nilai_pretest', 80) }}" min="0" max="100" required>
                                <small class="text-muted">Pemahaman teori awal</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">2. Keterampilan & K3 (40%) <span class="text-danger">*</span></label>
                                <input type="number" step="0.1" name="nilai_keterampilan" id="nilai_keterampilan" class="form-control @error('nilai_keterampilan') is-invalid @enderror" value="{{ old('nilai_keterampilan', 85) }}" min="0" max="100" required>
                                <small class="text-muted">Prosedur, skill & SOP lab</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">3. Laporan Praktikum (35%) <span class="text-danger">*</span></label>
                                <input type="number" step="0.1" name="nilai_laporan" id="nilai_laporan" class="form-control @error('nilai_laporan') is-invalid @enderror" value="{{ old('nilai_laporan', 80) }}" min="0" max="100" required>
                                <small class="text-muted">Analisis data & laporan</small>
                            </div>
                        </div>

                        <!-- Live Preview Nilai Akhir -->
                        <div class="alert alert-primary py-2 px-3 mb-0 d-flex justify-content-between align-items-center">
                            <span>Estimasi Nilai Akhir:</span>
                            <strong id="preview_nilai_akhir" class="fs-5">82.00 (Predikat B)</strong>
                        </div>
                    </div>

                    <!-- Catatan / Evaluasi Guru -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Catatan & Saran Evaluasi Guru</label>
                        <textarea name="catatan" rows="3" class="form-control" placeholder="Contoh: Pengamatan data sangat cermat, tingkatkan ketelitian dalam pembersihan alat lab...">{{ old('catatan') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route($rolePrefix . 'nilai.index') }}" class="btn btn-secondary rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary-custom rounded-pill px-4 shadow-sm">
                            <i class="fas fa-save me-1"></i> Simpan Penilaian
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 bg-light p-3">
            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-info-circle text-primary me-2"></i> Skema Penilaian Praktikum</h6>
            <p class="small text-muted mb-2">Nilai Akhir dihitung secara otomatis dengan rumus:</p>
            <div class="p-2 bg-white rounded border small fw-mono mb-3">
                <strong>(Pretest × 25%) + (K3 × 40%) + (Laporan × 35%)</strong>
            </div>
            <h6 class="fw-bold text-dark small mb-2">Pedoman Predikat:</h6>
            <ul class="small text-muted ps-3 mb-0">
                <li><strong>A (Sangat Baik):</strong> Nilai ≥ 85.00</li>
                <li><strong>B (Baik):</strong> 75.00 ≤ Nilai &lt; 85.00</li>
                <li><strong>C (Cukup):</strong> 60.00 ≤ Nilai &lt; 75.00</li>
                <li><strong>D (Kurang):</strong> Nilai &lt; 60.00</li>
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const pre = document.getElementById('nilai_pretest');
        const ket = document.getElementById('nilai_keterampilan');
        const lap = document.getElementById('nilai_laporan');
        const preview = document.getElementById('preview_nilai_akhir');

        function updatePreview() {
            const vPre = parseFloat(pre.value) || 0;
            const vKet = parseFloat(ket.value) || 0;
            const vLap = parseFloat(lap.value) || 0;

            const akhir = (vPre * 0.25) + (vKet * 0.40) + (vLap * 0.35);
            let predikat = 'D';
            if (akhir >= 85) predikat = 'A';
            else if (akhir >= 75) predikat = 'B';
            else if (akhir >= 60) predikat = 'C';

            preview.innerText = akhir.toFixed(2) + ' (Predikat ' + predikat + ')';
        }

        // Setelah jadwal dipilih, tampilkan hanya siswa di kelas jadwal itu
        const jadwal = document.getElementById('jadwal_praktikum_id');
        const siswa = document.getElementById('siswa_id');

        function saringSiswa() {
            const kelas = jadwal.selectedOptions[0]?.dataset.kelas;
            for (const opsi of siswa.options) {
                const cocok = !kelas || !opsi.value || opsi.dataset.kelas === kelas;
                opsi.hidden = opsi.disabled = !cocok;
                if (!cocok && opsi.selected) siswa.value = '';
            }
        }
        jadwal.addEventListener('change', saringSiswa);
        saringSiswa();

        [pre, ket, lap].forEach(el => el.addEventListener('input', updatePreview));
        updatePreview();
    });
</script>
@endpush
