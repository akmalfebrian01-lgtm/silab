@extends('layouts.app')
@section('title', 'Tambah Jadwal Praktikum')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0 text-dark fw-bold">
        <i class="fas fa-plus-circle text-primary me-2"></i> TAMBAH JADWAL
    </h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0 m-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none fw-medium text-primary">HOME</a></li>
            <li class="breadcrumb-item"><a href="{{ route('jadwal.index') }}" class="text-decoration-none fw-medium text-primary">JADWAL</a></li>
            <li class="breadcrumb-item active fw-medium" aria-current="page">TAMBAH</li>
        </ol>
    </nav>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-body p-4">
        <form action="{{ route('jadwal.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-7 mb-3">
                    <label class="form-label fw-bold text-secondary">Judul Praktikum <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-heading text-primary"></i></span>
                        <input type="text" name="judul" class="form-control border-start-0 bg-light @error('judul') is-invalid @enderror" value="{{ old('judul') }}" required placeholder="Masukkan judul praktikum">
                    </div>
                    @error('judul') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-5 mb-3">
                    <label class="form-label fw-bold text-secondary">Laboratorium yang Dipakai <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-flask text-primary"></i></span>
                        <select id="jadwalLokasiInput" name="lokasi" class="form-select border-start-0 bg-light @error('lokasi') is-invalid @enderror" required>
                            <option value="" disabled {{ old('lokasi', $isian['lokasi'] ?? null) ? '' : 'selected' }}>-- Pilih Laboratorium --</option>
                            @foreach($labOptions as $value => $label)
                                <option value="{{ $value }}" {{ old('lokasi', $isian['lokasi'] ?? null) === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('lokasi') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold text-secondary">Tanggal <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-calendar-alt text-primary"></i></span>
                        <input id="jadwalTanggalInput" type="date" name="tanggal" class="form-control border-start-0 bg-light @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $isian['tanggal'] ?? null) }}" required>
                    </div>
                    @error('tanggal') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold text-secondary">Waktu Mulai <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-clock text-primary"></i></span>
                        <input type="time" name="waktu_mulai" class="form-control border-start-0 bg-light @error('waktu_mulai') is-invalid @enderror" value="{{ old('waktu_mulai', $isian['waktu_mulai'] ?? null) }}" required>
                    </div>
                    @error('waktu_mulai') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold text-secondary">Waktu Selesai <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-clock text-primary"></i></span>
                        <input type="time" name="waktu_selesai" class="form-control border-start-0 bg-light @error('waktu_selesai') is-invalid @enderror" value="{{ old('waktu_selesai', $isian['waktu_selesai'] ?? null) }}" required>
                    </div>
                    @error('waktu_selesai') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold text-secondary">Kelas</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-door-open text-primary"></i></span>
                    <select name="kelas_id" class="form-select border-start-0 bg-light @error('kelas_id') is-invalid @enderror">
                        <option value="">-- Tanpa kelas tertentu --</option>
                        @foreach($kelases as $kelas)
                            <option value="{{ $kelas->id }}" {{ (string) old('kelas_id') === (string) $kelas->id ? 'selected' : '' }}>{{ $kelas->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <small class="text-muted">Presensi dan nilai hanya menampilkan siswa di kelas ini.</small>
                @error('kelas_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold text-secondary">Guru Pengampu</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-chalkboard-teacher text-primary"></i></span>
                    <select name="guru_id" class="form-select border-start-0 bg-light @error('guru_id') is-invalid @enderror">
                        <option value="">-- Tanpa guru pengampu --</option>
                        @foreach($gurus as $guru)
                            <option value="{{ $guru->id }}" {{ (string) old('guru_id') === (string) $guru->id ? 'selected' : '' }}>{{ $guru->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <small class="text-muted">Jadwal akan muncul di dashboard guru yang dipilih.</small>
                @error('guru_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold text-secondary">Deskripsi Singkat</label>
                <textarea name="deskripsi" class="form-control bg-light @error('deskripsi') is-invalid @enderror" rows="4" placeholder="Tambahkan deskripsi atau instruksi tambahan (opsional)">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div id="jadwalAvailabilityBox" class="mb-3 d-none"></div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('jadwal.index') }}" class="btn btn-light rounded-pill px-4 shadow-sm border">Batal</a>
                <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm"><i class="fas fa-save me-1"></i> Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const lokasiEl = document.getElementById('jadwalLokasiInput');
    const tanggalEl = document.getElementById('jadwalTanggalInput');
    const box = document.getElementById('jadwalAvailabilityBox');

    function checkSlots() {
        const lokasi = lokasiEl.value;
        const tanggal = tanggalEl.value;
        if (!lokasi || !tanggal) {
            box.classList.add('d-none');
            return;
        }
        box.classList.remove('d-none');
        box.innerHTML = '<div class="alert alert-light border small mb-0"><i class="fas fa-spinner fa-spin me-1"></i> Mengecek jadwal terisi...</div>';

        fetch(`{{ route('reservasi.cekJadwal') }}?lokasi=${encodeURIComponent(lokasi)}&tanggal=${encodeURIComponent(tanggal)}`)
            .then(r => r.json())
            .then(data => {
                if (!data.slots || data.slots.length === 0) {
                    box.innerHTML = '<div class="alert alert-success border-0 small mb-0"><i class="fas fa-check-circle me-1"></i> Semua jam pada lab dan tanggal ini masih kosong.</div>';
                    return;
                }
                const items = data.slots.map(s => `<span class="badge bg-white text-dark border me-1 mb-1">${escapeHtml(s.waktu_mulai)}-${escapeHtml(s.waktu_selesai)} (${escapeHtml(s.judul)})</span>`).join('');
                box.innerHTML = `<div class="alert alert-warning border-0 small mb-0"><div class="fw-bold mb-1"><i class="fas fa-exclamation-circle me-1"></i> Jam yang sudah terisi di ${escapeHtml(lokasi)}:</div>${items}</div>`;
            })
            .catch(() => box.classList.add('d-none'));
    }

    lokasiEl.addEventListener('change', checkSlots);
    tanggalEl.addEventListener('change', checkSlots);
    if (lokasiEl.value && tanggalEl.value) checkSlots();
});
</script>
@endpush
@endsection
