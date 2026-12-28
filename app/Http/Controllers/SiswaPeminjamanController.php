<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Alat;
use App\Models\PeminjamanAlat;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaPeminjamanController extends Controller
{
    public function index()
    {
        $siswa = Auth::guard('siswa')->user();
        $peminjamans = PeminjamanAlat::with('alat')
            ->where('siswa_id', $siswa->id)
            ->latest()
            ->get();

        return view('siswa.peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $alats = Alat::where('kondisi', 'Bagus')->where('jumlah', '>', 0)->get();
        return view('siswa.peminjaman.create', compact('alats'));
    }

    public function store(Request $request)
    {
        $siswa = Auth::guard('siswa')->user();

        $request->validate([
            'alat_id' => 'required|exists:alats,id',
            'jumlah_pinjam' => 'required|integer|min:1',
            'tgl_pinjam' => 'required|date|after_or_equal:today',
            'tgl_kembali_rencana' => 'required|date|after_or_equal:tgl_pinjam',
            'keperluan' => 'required|string|max:500',
        ]);

        $alat = Alat::findOrFail($request->alat_id);

        $sisa = $alat->stokUntukPeriode($request->tgl_pinjam, $request->tgl_kembali_rencana);
        if ($sisa < $request->jumlah_pinjam) {
            return back()->withInput()->with('error', "Stok alat '{$alat->nama_alat}' tidak mencukupi pada tanggal itu. Tersedia: {$sisa}. Sebagian stok mungkin sudah dijanjikan untuk booking lab.");
        }

        $datePrefix = Carbon::now()->format('Ymd');
        $random = strtoupper(substr(uniqid(), -4));
        $kodePeminjaman = 'PJ-SISWA-' . $datePrefix . '-' . $random;

        PeminjamanAlat::create([
            'kode_peminjaman' => $kodePeminjaman,
            'alat_id' => $request->alat_id,
            'peminjam_type' => 'siswa',
            'siswa_id' => $siswa->id,
            'jumlah_pinjam' => $request->jumlah_pinjam,
            'tgl_pinjam' => $request->tgl_pinjam,
            'tgl_kembali_rencana' => $request->tgl_kembali_rencana,
            'status' => 'menunggu',
            'kondisi_pinjam' => 'Bagus',
            'keperluan' => $request->keperluan,
        ]);

        ActivityLog::log('siswa', $siswa->nama, 'Ajukan Peminjaman Alat', "Mengajukan peminjaman {$kodePeminjaman}: {$alat->nama_alat} ({$request->jumlah_pinjam} unit)", $siswa->id);

        return redirect()->route('siswa.peminjaman.index')->with('success', 'Pengajuan peminjaman berhasil dikirim. Menunggu persetujuan laboran/admin.');
    }
}
