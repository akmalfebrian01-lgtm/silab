<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Alat;
use App\Models\PeminjamanAlat;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruPeminjamanController extends Controller
{
    public function index()
    {
        $guru = Auth::guard('guru')->user();
        $peminjamans = PeminjamanAlat::with('alat')
            ->where('guru_id', $guru->id)
            ->latest()
            ->get();

        return view('guru.peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $alats = Alat::where('kondisi', 'Bagus')->where('jumlah', '>', 0)->get();
        return view('guru.peminjaman.create', compact('alats'));
    }

    public function store(Request $request)
    {
        $guru = Auth::guard('guru')->user();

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
        $kodePeminjaman = 'PJ-GURU-' . $datePrefix . '-' . $random;

        PeminjamanAlat::create([
            'kode_peminjaman' => $kodePeminjaman,
            'alat_id' => $request->alat_id,
            'peminjam_type' => 'guru',
            'guru_id' => $guru->id,
            'jumlah_pinjam' => $request->jumlah_pinjam,
            'tgl_pinjam' => $request->tgl_pinjam,
            'tgl_kembali_rencana' => $request->tgl_kembali_rencana,
            'status' => 'menunggu',
            'kondisi_pinjam' => 'Bagus',
            'keperluan' => $request->keperluan,
        ]);

        ActivityLog::log('guru', $guru->nama, 'Ajukan Peminjaman Alat', "Mengajukan peminjaman {$kodePeminjaman}: {$alat->nama_alat} ({$request->jumlah_pinjam} unit)", $guru->id);

        return redirect()->route('guru.peminjaman.index')->with('success', 'Pengajuan peminjaman alat berhasil dikirim.');
    }
}
