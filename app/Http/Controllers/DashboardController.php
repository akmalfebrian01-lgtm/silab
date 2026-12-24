<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Bahan;
use App\Models\Guru;
use App\Models\JadwalPraktikum;
use App\Models\ModulPembelajaran;
use App\Models\PeminjamanAlat;
use App\Models\ReservasiLab;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::guard('guru')->check()) {
            return redirect()->route('guru.dashboard');
        }
        if (Auth::guard('siswa')->check()) {
            return redirect()->route('siswa.dashboard');
        }

        $allBahans = Bahan::all();
        $bahanMenipis = $allBahans->filter(fn($b) => $b->is_stok_menipis);
        $bahanKadaluarsa = $allBahans->filter(fn($b) => $b->is_kadaluarsa);

        $stats = [
            'admin' => User::where('role', 'admin')->count(),
            'guru' => Guru::count(),
            'siswa' => Siswa::count(),
            'alat' => Alat::count(),
            'bahan' => Bahan::count(),
            'modul' => ModulPembelajaran::count(),
            'peminjaman_aktif' => PeminjamanAlat::whereIn('status', ['dipinjam', 'terlambat'])->count(),
            'peminjaman_menunggu' => PeminjamanAlat::where('status', 'menunggu')->count(),
            'reservasi_menunggu' => ReservasiLab::where('status', 'menunggu')->count(),
            'kerusakan_menunggu' => \App\Models\LaporanKerusakan::where('status', 'menunggu')->count(),
            'bahan_menipis' => $bahanMenipis->count(),
            'bahan_kadaluarsa' => $bahanKadaluarsa->count(),
        ];

        $recentPeminjamans = PeminjamanAlat::with(['alat', 'siswa', 'guru'])
            ->latest()
            ->take(5)
            ->get();

        $recentKerusakans = \App\Models\LaporanKerusakan::with(['alat', 'guru', 'siswa'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact('stats', 'recentPeminjamans', 'recentKerusakans', 'bahanMenipis', 'bahanKadaluarsa'));
    }
}
