<?php

namespace App\Http\Controllers;

use App\Models\JadwalPraktikum;
use App\Models\ModulPembelajaran;
use App\Models\NilaiPraktikum;
use App\Models\PeminjamanAlat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaDashboardController extends Controller
{
    public function index()
    {
        $siswa = Auth::guard('siswa')->user();
        $siswaId = $siswa ? $siswa->id : null;

        $jadwals = JadwalPraktikum::where('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal', 'asc')
            ->orderBy('waktu_mulai', 'asc')
            ->take(5)
            ->get();

        $moduls = ModulPembelajaran::latest()->take(5)->get();

        $pinjamanSaya = PeminjamanAlat::with('alat')
            ->where('siswa_id', $siswaId)
            ->latest()
            ->take(5)
            ->get();

        $laporanSaya = NilaiPraktikum::with('jadwalPraktikum')
            ->where('siswa_id', $siswaId)
            ->latest()
            ->take(5)
            ->get();

        $pinjamanTerlambat = PeminjamanAlat::where('siswa_id', $siswaId)
            ->where('status', 'dipinjam')
            ->where('tgl_kembali_rencana', '<', now()->toDateString())
            ->count();

        $revisiCount = NilaiPraktikum::where('siswa_id', $siswaId)
            ->where('status_laporan', 'perlu_revisi')
            ->count();

        $stats = [
            'total_laporan' => NilaiPraktikum::where('siswa_id', $siswaId)->count(),
            'laporan_dinilai' => NilaiPraktikum::where('siswa_id', $siswaId)->where('status_laporan', 'selesai')->count(),
            'pinjaman_aktif' => PeminjamanAlat::where('siswa_id', $siswaId)->whereIn('status', ['dipinjam', 'menunggu', 'disetujui'])->count(),
            'pinjaman_terlambat' => $pinjamanTerlambat,
            'revisi_count' => $revisiCount,
        ];

        return view('dashboard.siswa', compact('siswa', 'jadwals', 'moduls', 'pinjamanSaya', 'laporanSaya', 'stats'));
    }
}

