<?php

namespace App\Http\Controllers;

use App\Models\JadwalPraktikum;
use App\Models\LaporanKerusakan;
use App\Models\ModulPembelajaran;
use App\Models\NilaiPraktikum;
use App\Models\PeminjamanAlat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruDashboardController extends Controller
{
    public function index()
    {
        $guru = Auth::guard('guru')->user();
        $guruId = $guru ? $guru->id : null;

        $jadwals = JadwalPraktikum::where('guru_id', $guruId)
            ->where('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal', 'asc')
            ->orderBy('waktu_mulai', 'asc')
            ->take(5)
            ->get();

        $moduls = ModulPembelajaran::latest()->take(5)->get();

        $laporanMenunggu = NilaiPraktikum::with(['siswa', 'jadwalPraktikum'])
            ->where(function($q) use ($guruId) {
                $q->where('guru_id', $guruId)
                  ->orWhereHas('jadwalPraktikum', function ($q2) use ($guruId) {
                      $q2->where('guru_id', $guruId);
                  });
            })
            ->where('status_laporan', 'menunggu_koreksi')
            ->latest('tgl_pengumpulan')
            ->take(5)
            ->get();

        $pinjamanSaya = PeminjamanAlat::where('guru_id', $guruId)
            ->whereIn('status', ['dipinjam', 'menunggu', 'disetujui', 'terlambat'])
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'jadwal' => JadwalPraktikum::where('guru_id', $guruId)->count(),
            'modul' => ModulPembelajaran::count(),
            'laporan_menunggu' => NilaiPraktikum::where(function($q) use ($guruId) {
                $q->where('guru_id', $guruId)
                  ->orWhereHas('jadwalPraktikum', fn($q2) => $q2->where('guru_id', $guruId));
            })->where('status_laporan', 'menunggu_koreksi')->count(),
            'pinjaman_aktif' => PeminjamanAlat::where('guru_id', $guruId)->whereIn('status', ['dipinjam', 'terlambat'])->count(),
        ];

        // Analisis & Statistik Nilai Praktikum per Jadwal untuk Grafik
        $chartNilai = JadwalPraktikum::where('guru_id', $guruId)
            ->with('nilaiPraktikums')
            ->latest('tanggal')
            ->take(6)
            ->get()
            ->reverse()
            ->map(function ($j) {
                $avg = $j->nilaiPraktikums->whereNotNull('nilai_akhir')->avg('nilai_akhir') ?? 0;
                return [
                    'label' => \Illuminate\Support\Str::limit($j->judul, 18),
                    'avg' => round($avg, 1)
                ];
            });

        // Status Pengumpulan Laporan Siswa
        $queryNilai = NilaiPraktikum::where(function($q) use ($guruId) {
            $q->where('guru_id', $guruId)
              ->orWhereHas('jadwalPraktikum', fn($q2) => $q2->where('guru_id', $guruId));
        });
        $chartStatusLaporan = [
            'dinilai' => (clone $queryNilai)->where('status_laporan', 'selesai')->count(),
            'dikumpulkan' => (clone $queryNilai)->where('status_laporan', 'menunggu_koreksi')->count(),
            'revisi' => (clone $queryNilai)->where('status_laporan', 'perlu_revisi')->count(),
            'belum' => (clone $queryNilai)->where('status_laporan', 'belum_mengumpulkan')->count(),
        ];

        return view('dashboard.guru', compact(
            'guru',
            'jadwals',
            'moduls',
            'laporanMenunggu',
            'pinjamanSaya',
            'stats',
            'chartNilai',
            'chartStatusLaporan'
        ));
    }
}

