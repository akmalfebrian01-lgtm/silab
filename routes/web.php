<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruDashboardController;
use App\Http\Controllers\SiswaDashboardController;
use App\Http\Controllers\JadwalPraktikumController;
use App\Http\Controllers\ModulPembelajaranController;
use App\Http\Controllers\PeminjamanAlatController;
use App\Http\Controllers\SiswaPeminjamanController;
use App\Http\Controllers\GuruPeminjamanController;
use App\Http\Controllers\KalenderLabController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\PresensiPraktikumController;
use App\Http\Controllers\NilaiPraktikumController;
use App\Http\Controllers\SiswaNilaiController;
use App\Http\Controllers\LaporanKerusakanController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\RekapPemakaianLabController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ReservasiLabController;
use App\Http\Middleware\PertahankanPesan;

Route::get('/', function () {
    return redirect()->route('login');
});

// Admin Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Siswa Protected Routes (MUST BE BEFORE ADMIN RESOURCE ROUTES TO AVOID OVERLAP)
Route::middleware('auth:siswa')->group(function () {
    Route::get('/siswa/dashboard', [SiswaDashboardController::class, 'index'])->name('siswa.dashboard');
    Route::get('/siswa/peminjaman', [SiswaPeminjamanController::class, 'index'])->name('siswa.peminjaman.index');
    Route::get('/siswa/peminjaman/create', [SiswaPeminjamanController::class, 'create'])->name('siswa.peminjaman.create');
    Route::post('/siswa/peminjaman', [SiswaPeminjamanController::class, 'store'])->name('siswa.peminjaman.store');
    Route::get('/siswa/nilai', [SiswaNilaiController::class, 'index'])->name('siswa.nilai.index');
    Route::post('/siswa/laporan/{id}/upload', [SiswaNilaiController::class, 'uploadLaporan'])->name('siswa.laporan.upload');
    Route::resource('siswa/kerusakan', LaporanKerusakanController::class)->only(['index', 'create', 'store'])->names('siswa.kerusakan');
    Route::get('/siswa/reservasi', [ReservasiLabController::class, 'userIndex'])->name('siswa.reservasi.index');
    Route::get('/siswa/reservasi/create', [ReservasiLabController::class, 'create'])->name('siswa.reservasi.create');
    Route::post('/siswa/reservasi', [ReservasiLabController::class, 'store'])->name('siswa.reservasi.store');
});

// Guru Protected Routes (MUST BE BEFORE ADMIN RESOURCE ROUTES TO AVOID OVERLAP)
Route::middleware('auth:guru')->group(function () {
    Route::get('/guru/dashboard', [GuruDashboardController::class, 'index'])->name('guru.dashboard');
    // Guru hanya melihat jadwal; pemakaian lab diajukan lewat booking
    Route::get('/guru/jadwal', [JadwalPraktikumController::class, 'index'])->name('guru.jadwal.index');
    Route::resource('guru/modul', ModulPembelajaranController::class)->except('show')->names([
        'index' => 'guru.modul.index',
        'create' => 'guru.modul.create',
        'store' => 'guru.modul.store',
        'edit' => 'guru.modul.edit',
        'update' => 'guru.modul.update',
        'destroy' => 'guru.modul.destroy',
    ]);
    Route::get('/guru/peminjaman', [GuruPeminjamanController::class, 'index'])->name('guru.peminjaman.index');
    Route::get('/guru/peminjaman/create', [GuruPeminjamanController::class, 'create'])->name('guru.peminjaman.create');
    Route::post('/guru/peminjaman', [GuruPeminjamanController::class, 'store'])->name('guru.peminjaman.store');
    
    // Guru Akademik
    Route::get('/guru/presensi', [PresensiPraktikumController::class, 'index'])->name('guru.presensi.index');
    Route::get('/guru/presensi/create', [PresensiPraktikumController::class, 'create'])->name('guru.presensi.create');
    Route::post('/guru/presensi', [PresensiPraktikumController::class, 'store'])->name('guru.presensi.store');
    Route::resource('guru/nilai', NilaiPraktikumController::class)->except('edit')->names('guru.nilai');
    Route::resource('guru/kerusakan', LaporanKerusakanController::class)->only(['index', 'create', 'store'])->names('guru.kerusakan');
    Route::get('/guru/reservasi', [ReservasiLabController::class, 'userIndex'])->name('guru.reservasi.index');
    Route::get('/guru/reservasi/create', [ReservasiLabController::class, 'create'])->name('guru.reservasi.create');
    Route::post('/guru/reservasi', [ReservasiLabController::class, 'store'])->name('guru.reservasi.store');
});

// Lonceng Notifikasi Guru & Siswa
Route::middleware('auth:guru,siswa')->group(function () {
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index')->middleware(PertahankanPesan::class);
    Route::post('/notifikasi/dibaca', [NotifikasiController::class, 'tandaiDibaca'])->name('notifikasi.dibaca')->middleware(PertahankanPesan::class);
});

// Shared Protected Routes (Admin & Guru)
Route::middleware('auth:web,guru')->group(function () {
    Route::resource('siswa', \App\Http\Controllers\SiswaController::class)->except('show');
    Route::resource('alat', \App\Http\Controllers\AlatController::class)->except('show');
    Route::resource('bahan', \App\Http\Controllers\BahanController::class)->except('show');
    Route::resource('modul', ModulPembelajaranController::class)->except('show');

    // Akademik
    Route::get('/presensi', [PresensiPraktikumController::class, 'index'])->name('presensi.index');
    Route::get('/presensi/create', [PresensiPraktikumController::class, 'create'])->name('presensi.create');
    Route::post('/presensi', [PresensiPraktikumController::class, 'store'])->name('presensi.store');
    Route::resource('nilai', NilaiPraktikumController::class)->except('edit');
});

// Admin & Dashboard Routes
Route::middleware('auth:web,guru,siswa')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/kalender-lab', [KalenderLabController::class, 'index'])->name('kalender.index');
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::get('/reservasi/cek-jadwal', [ReservasiLabController::class, 'checkAvailability'])->name('reservasi.cekJadwal')->middleware(PertahankanPesan::class);
});

// Admin Protected Routes
Route::middleware('auth:web')->group(function () {
    // Peminjaman Alat Admin
    Route::resource('peminjaman', PeminjamanAlatController::class)->except(['edit', 'update']);
    Route::post('/peminjaman/{id}/approve', [PeminjamanAlatController::class, 'approve'])->name('peminjaman.approve');
    Route::post('/peminjaman/{id}/serahkan', [PeminjamanAlatController::class, 'serahkan'])->name('peminjaman.serahkan');
    Route::post('/peminjaman/{id}/reject', [PeminjamanAlatController::class, 'reject'])->name('peminjaman.reject');
    Route::post('/peminjaman/{id}/kembalikan', [PeminjamanAlatController::class, 'kembalikan'])->name('peminjaman.kembalikan');

    // Kerusakan & Perbaikan Alat Admin
    Route::resource('kerusakan', LaporanKerusakanController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::post('/kerusakan/{id}/status', [LaporanKerusakanController::class, 'updateStatus'])->name('kerusakan.updateStatus');
    Route::post('/kerusakan/{id}/update-status', [LaporanKerusakanController::class, 'updateStatus'])->name('kerusakan.status');

    // Audit Log Aktivitas
    Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activity-log.index');

    // Kelola Jadwal Praktikum (Admin Only)
    Route::resource('jadwal', JadwalPraktikumController::class)->except('show');

    // Data Kelas & Mata Pelajaran (Admin Only)
    Route::resource('kelas', KelasController::class)->except('show');
    Route::resource('mapel', MataPelajaranController::class)->except('show');

    // Manajemen Akun Admin (Admin Only)
    Route::resource('admin', AdminController::class)->except('show');

    // Manajemen Data Guru (Admin Only)
    Route::post('/guru/{guru}/approve', [GuruController::class, 'approve'])->name('guru.approve');
    Route::resource('guru', GuruController::class)->except('show');

    // Rekapitulasi Pemakaian Lab (Spreadsheet Export)
    Route::get('/rekap-pemakaian-lab', [RekapPemakaianLabController::class, 'index'])->name('rekap.index');
    Route::get('/rekap-pemakaian-lab/export', [RekapPemakaianLabController::class, 'export'])->name('rekap.export');

    // Reservasi / Booking Lab & Notifikasi Admin
    Route::get('/reservasi', [ReservasiLabController::class, 'adminIndex'])->name('reservasi.index');
    Route::post('/reservasi/{id}/approve', [ReservasiLabController::class, 'approve'])->name('reservasi.approve');
    Route::post('/reservasi/{id}/reject', [ReservasiLabController::class, 'reject'])->name('reservasi.reject');
    Route::get('/admin/notifikasi-reservasi', [ReservasiLabController::class, 'adminNotifications'])->name('admin.notifikasi.reservasi')->middleware(PertahankanPesan::class);
});
