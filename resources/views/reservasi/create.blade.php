@extends('layouts.app')
@section('title', 'Ajukan Booking Lab')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0 text-dark fw-bold">
        <i class="fas fa-calendar-plus text-primary me-2"></i> AJUKAN BOOKING LAB
    </h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent p-0 m-0">
            <li class="breadcrumb-item"><a href="{{ route($routePrefix . '.dashboard') }}" class="text-decoration-none fw-medium text-primary">HOME</a></li>
            <li class="breadcrumb-item"><a href="{{ route($routePrefix . '.reservasi.index') }}" class="text-decoration-none fw-medium text-primary">BOOKING LAB</a></li>
            <li class="breadcrumb-item active fw-medium" aria-current="page">AJUKAN</li>
        </ol>
    </nav>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-body p-4">
                <form action="{{ route($routePrefix . '.reservasi.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label class="form-label fw-bold text-secondary">Judul / Kegiatan Praktikum <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-heading text-primary"></i></span>
                                <input type="text" name="judul" class="form-control border-start-0 bg-light @error('judul') is-invalid @enderror" value="{{ old('judul') }}" required placeholder="Contoh: Latihan Olimpiade Biologi">
                            </div>
                            @error('judul') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="form-label fw-bold text-secondary">Laboratorium yang Dipakai <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-flask text-primary"></i></span>
                                <select id="lokasiInput" name="lokasi" class="form-select border-start-0 bg-light @error('lokasi') is-invalid @enderror" required>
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
                                <input id="tanggalInput" type="date" name="tanggal" min="{{ date('Y-m-d') }}" class="form-control border-start-0 bg-light @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $isian['tanggal'] ?? date('Y-m-d')) }}" required>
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

                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary">Keperluan / Keterangan Tambahan</label>
                        <textarea name="keperluan" class="form-control bg-light @error('keperluan') is-invalid @enderror" rows="3" placeholder="Jelaskan keperluan penggunaan lab, alat yang dibutuhkan, atau jumlah peserta">{{ old('keperluan') }}</textarea>
                        @error('keperluan') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary">Alat yang Dibutuhkan <span class="fw-normal">(opsional)</span></label>
                        <div id="alatRows"></div>
                        <button type="button" id="tambahAlat" class="btn btn-outline-primary btn-sm rounded-pill px-3"><i class="fas fa-plus me-1"></i> Tambah Alat</button>
                        @foreach(collect($errors->get('alat'))->merge(collect($errors->get('alat.*'))->flatten())->unique() as $pesan)
                            <div class="text-danger small mt-1">{{ $pesan }}</div>
                        @endforeach
                        <template id="alatRowTemplate">
                            <div class="d-flex gap-2 mb-2" data-alat-row>
                                <select class="form-select bg-light" data-field="alat_id" required aria-label="Alat">
                                    <option value="">-- Pilih Alat --</option>
                                    @foreach($alats as $alat)
                                        <option value="{{ $alat->id }}">{{ $alat->nama_alat }} (Total: {{ $alat->jumlah }})</option>
                                    @endforeach
                                </select>
                                <input type="number" min="1" value="1" class="form-control bg-light" style="max-width: 90px;" data-field="jumlah" required aria-label="Jumlah">
                                <button type="button" class="btn btn-outline-danger" data-hapus title="Hapus alat"><i class="fas fa-times"></i></button>
                            </div>
                        </template>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route($routePrefix . '.reservasi.index') }}" class="btn btn-light rounded-pill px-4 shadow-sm border">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm"><i class="fas fa-paper-plane me-1"></i> Kirim Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Live Schedule Check Panel -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-clock text-info me-2"></i> Jadwal Terisi pada Lab &amp; Tanggal Ini</h6>
                <small class="text-muted">Jam yang sudah terisi tidak dapat dibooking di lab yang sama, namun masih bisa di jam lain atau lab lain.</small>
            </div>
            <div class="card-body pt-0" id="availabilityBox">
                <p class="text-muted small mb-0">Pilih laboratorium dan tanggal untuk melihat jam yang sudah terisi.</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const lokasiEl = document.getElementById('lokasiInput');
    const tanggalEl = document.getElementById('tanggalInput');
    const box = document.getElementById('availabilityBox');

    function checkSlots() {
        const lokasi = lokasiEl.value;
        const tanggal = tanggalEl.value;
        if (!lokasi || !tanggal) {
            box.innerHTML = '<p class="text-muted small mb-0">Pilih laboratorium dan tanggal untuk melihat jam yang sudah terisi.</p>';
            return;
        }
        box.innerHTML = '<div class="text-muted small"><i class="fas fa-spinner fa-spin me-1"></i> Memeriksa ketersediaan jadwal...</div>';

        fetch(`{{ route('reservasi.cekJadwal') }}?lokasi=${encodeURIComponent(lokasi)}&tanggal=${encodeURIComponent(tanggal)}`)
            .then(r => r.json())
            .then(data => {
                if (!data.slots || data.slots.length === 0) {
                    box.innerHTML = '<div class="alert alert-success border-0 small mb-0"><i class="fas fa-check-circle me-1"></i> Semua jam masih tersedia pada tanggal ini!</div>';
                    return;
                }
                let html = '<ul class="list-group list-group-flush">';
                data.slots.forEach(s => {
                    const badgeClass = s.sumber === 'Jadwal Resmi' ? 'bg-danger' : 'bg-warning text-dark';
                    html += `<li class="list-group-item px-0 py-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-light text-dark border font-monospace">${escapeHtml(s.waktu_mulai)} - ${escapeHtml(s.waktu_selesai)}</span>
                            <span class="badge ${badgeClass}">${escapeHtml(s.sumber)}</span>
                        </div>
                        <div class="small fw-semibold text-dark mt-1">${escapeHtml(s.judul)}</div>
                    </li>`;
                });
                html += '</ul>';
                box.innerHTML = html;
            })
            .catch(() => {
                box.innerHTML = '<p class="text-muted small mb-0">Gagal memuat jadwal terisi.</p>';
            });
    }

    // Baris alat (opsional), termasuk isian lama kalau validasi gagal
    const alatRows = document.getElementById('alatRows');
    const alatTemplate = document.getElementById('alatRowTemplate');
    let alatIndex = 0;

    function tambahAlat(isi = {}) {
        const row = alatTemplate.content.cloneNode(true).querySelector('[data-alat-row]');
        row.querySelectorAll('[data-field]').forEach(el => {
            el.name = `alat[${alatIndex}][${el.dataset.field}]`;
            if (isi[el.dataset.field]) el.value = isi[el.dataset.field];
        });
        row.querySelector('[data-hapus]').addEventListener('click', () => row.remove());
        alatRows.appendChild(row);
        alatIndex++;
    }

    document.getElementById('tambahAlat').addEventListener('click', () => tambahAlat());
    Object.values({{ Js::from((array) old('alat', [])) }}).forEach(isi => tambahAlat(isi));

    lokasiEl.addEventListener('change', checkSlots);
    tanggalEl.addEventListener('change', checkSlots);
    if (lokasiEl.value && tanggalEl.value) checkSlots();
});
</script>
@endpush
@endsection
