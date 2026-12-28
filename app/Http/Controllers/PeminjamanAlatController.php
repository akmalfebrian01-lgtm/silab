<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Alat;
use App\Models\Guru;
use App\Models\PeminjamanAlat;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanAlatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PeminjamanAlat::with(['alat', 'siswa', 'guru', 'approver', 'reservasiLab'])->latest();

        // Filter by status if requested
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Auto update overdue status if tgl_kembali_rencana is past and still dipinjam
        PeminjamanAlat::where('status', 'dipinjam')
            ->whereDate('tgl_kembali_rencana', '<', Carbon::today())
            ->update(['status' => 'terlambat']);

        $peminjamans = $query->get();

        // Statistics
        $stats = [
            'total' => PeminjamanAlat::count(),
            'menunggu' => PeminjamanAlat::where('status', 'menunggu')->count(),
            'dipinjam' => PeminjamanAlat::whereIn('status', ['dipinjam', 'terlambat'])->count(),
            'dikembalikan' => PeminjamanAlat::where('status', 'dikembalikan')->count(),
        ];

        return view('peminjaman.index', compact('peminjamans', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $alats = Alat::where('kondisi', 'Bagus')->where('jumlah', '>', 0)->get();
        $siswas = Siswa::orderBy('nama')->get();
        $gurus = Guru::orderBy('nama')->get();

        return view('peminjaman.create', compact('alats', 'siswas', 'gurus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'alat_id' => 'required|exists:alats,id',
            'peminjam_type' => 'required|in:siswa,guru,umum',
            'siswa_id' => 'nullable|required_if:peminjam_type,siswa|exists:siswas,id',
            'guru_id' => 'nullable|required_if:peminjam_type,guru|exists:guru,id',
            'nama_peminjam_luar' => 'nullable|required_if:peminjam_type,umum|string|max:255',
            'jumlah_pinjam' => 'required|integer|min:1',
            'tgl_pinjam' => 'required|date',
            'tgl_kembali_rencana' => 'required|date|after_or_equal:tgl_pinjam',
            'keperluan' => 'required|string|max:500',
        ]);

        $alat = Alat::findOrFail($request->alat_id);

        // Dicatat admin berarti alat langsung keluar, jadi dihitung mulai hari ini
        $sisa = $alat->stokUntukPeriode(now(), $request->tgl_kembali_rencana);
        if ($sisa < $request->jumlah_pinjam) {
            return back()->withInput()->with('error', "Stok alat '{$alat->nama_alat}' tidak mencukupi. Tersedia: {$sisa}. Sebagian stok mungkin sudah dijanjikan untuk booking lab.");
        }

        // Generate kode transaksi
        $datePrefix = Carbon::now()->format('Ymd');
        $random = strtoupper(substr(uniqid(), -4));
        $kodePeminjaman = 'PJ-' . $datePrefix . '-' . $random;

        $peminjaman = PeminjamanAlat::create([
            'kode_peminjaman' => $kodePeminjaman,
            'alat_id' => $request->alat_id,
            'peminjam_type' => $request->peminjam_type,
            'siswa_id' => $request->peminjam_type === 'siswa' ? $request->siswa_id : null,
            'guru_id' => $request->peminjam_type === 'guru' ? $request->guru_id : null,
            'nama_peminjam_luar' => $request->peminjam_type === 'umum' ? $request->nama_peminjam_luar : null,
            'user_id' => Auth::id(),
            'jumlah_pinjam' => $request->jumlah_pinjam,
            'tgl_pinjam' => $request->tgl_pinjam,
            'tgl_kembali_rencana' => $request->tgl_kembali_rencana,
            'status' => 'dipinjam', // Created directly by Admin/Laboran is marked dipinjam
            'kondisi_pinjam' => 'Bagus',
            'keperluan' => $request->keperluan,
            'catatan_admin' => $request->catatan_admin,
        ]);

        $this->catatLog('Catat Peminjaman Alat', 'Mencatat', $peminjaman);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman alat berhasil dicatat.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $peminjaman = PeminjamanAlat::with(['alat', 'siswa', 'guru', 'approver'])->findOrFail($id);
        return view('peminjaman.show', compact('peminjaman'));
    }

    /**
     * Approve borrowing request.
     */
    public function approve(Request $request, $id)
    {
        $peminjaman = PeminjamanAlat::with('alat')->findOrFail($id);

        if ($peminjaman->status !== 'menunggu') {
            return back()->with('error', 'Peminjaman ini sudah diproses sebelumnya.');
        }

        if ($peminjaman->reservasi_lab_id) {
            return back()->with('error', 'Alat ini bagian dari booking lab. Setujui lewat Pengajuan Booking.');
        }

        if (!$peminjaman->stokCukup()) {
            return back()->with('error', "Stok alat tidak mencukupi untuk menyetujui peminjaman ini. Tersedia: {$peminjaman->sisaStok()}. Sebagian stok mungkin sudah dijanjikan untuk booking lab.");
        }

        $peminjaman->update([
            'status' => 'dipinjam',
            'user_id' => Auth::id(),
            'catatan_admin' => $request->catatan_admin ?? $peminjaman->catatan_admin,
        ]);

        $peminjaman->beritahuPeminjam('disetujui', 'Peminjaman alat disetujui', 'Kembalikan paling lambat ' . $peminjaman->tgl_kembali_rencana->translatedFormat('d M Y') . '.');

        $this->catatLog('Setujui Peminjaman Alat', 'Menyetujui', $peminjaman);

        return back()->with('success', 'Permohonan peminjaman berhasil disetujui & alat diserahkan.');
    }

    /**
     * Serahkan alat dari booking lab yang sudah disetujui. Stok berkurang mulai dari sini.
     */
    public function serahkan($id)
    {
        $peminjaman = PeminjamanAlat::with('alat')->findOrFail($id);

        if ($peminjaman->status !== 'disetujui') {
            return back()->with('error', 'Alat ini tidak dalam status siap diserahkan.');
        }

        if (!$peminjaman->stokCukup()) {
            return back()->with('error', "Stok {$peminjaman->alat->nama_alat} saat ini tidak cukup. Tersedia: {$peminjaman->alat->stok_tersedia}.");
        }

        $peminjaman->update(['status' => 'dipinjam', 'user_id' => Auth::id()]);

        $this->catatLog('Serahkan Alat', 'Menyerahkan alat untuk', $peminjaman);

        return back()->with('success', "Alat {$peminjaman->alat->nama_alat} sudah diserahkan ke {$peminjaman->nama_peminjam}.");
    }

    /**
     * Reject borrowing request.
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'catatan_admin' => 'required|string|max:500',
        ]);

        $peminjaman = PeminjamanAlat::findOrFail($id);

        if (!in_array($peminjaman->status, ['menunggu', 'disetujui'])) {
            return back()->with('error', 'Peminjaman ini sudah diproses sebelumnya.');
        }

        $peminjaman->update([
            'status' => 'ditolak',
            'user_id' => Auth::id(),
            'catatan_admin' => $request->catatan_admin,
        ]);

        $peminjaman->beritahuPeminjam('ditolak', 'Peminjaman alat ditolak', 'Alasan: ' . $request->catatan_admin);

        $this->catatLog('Tolak Peminjaman Alat', 'Menolak', $peminjaman);

        return back()->with('success', 'Permohonan peminjaman telah ditolak.');
    }

    /**
     * Return process for borrowed equipment.
     */
    public function kembalikan(Request $request, $id)
    {
        $request->validate([
            'kondisi_kembali' => 'required|in:Bagus,Rusak,Hilang',
            'denda' => 'nullable|numeric|min:0',
            'catatan_admin' => 'nullable|string|max:500',
        ]);

        $peminjaman = DB::transaction(function () use ($id, $request) {
            // Baris dikunci supaya klik dua kali tidak mengurangi stok dua kali
            $peminjaman = PeminjamanAlat::with('alat')->lockForUpdate()->findOrFail($id);

            if (!in_array($peminjaman->status, ['dipinjam', 'terlambat'])) {
                return null;
            }

            $peminjaman->update([
                'status' => 'dikembalikan',
                'tgl_kembali_aktual' => Carbon::now(),
                'kondisi_kembali' => $request->kondisi_kembali,
                'denda' => $request->denda ?? 0,
                'catatan_admin' => $request->catatan_admin,
                'user_id' => Auth::id(),
            ]);

            // If item returned damaged or lost, we can adjust total count or note it
            if ($request->kondisi_kembali === 'Rusak' || $request->kondisi_kembali === 'Hilang') {
                $alat = $peminjaman->alat;
                if ($alat && $alat->jumlah >= $peminjaman->jumlah_pinjam) {
                    $alat->decrement('jumlah', $peminjaman->jumlah_pinjam);
                }
            }

            return $peminjaman;
        });

        if (!$peminjaman) {
            return back()->with('error', 'Alat ini tidak sedang dipinjam, jadi pengembaliannya tidak bisa diproses.');
        }

        $this->catatLog('Pengembalian Alat', "Menerima pengembalian (kondisi {$request->kondisi_kembali})", $peminjaman);

        return back()->with('success', 'Pengembalian alat berhasil diproses.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $peminjaman = PeminjamanAlat::findOrFail($id);
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus.');
    }

    private function catatLog(string $aksi, string $kata, PeminjamanAlat $peminjaman): void
    {
        $namaAlat = $peminjaman->alat->nama_alat ?? '-';

        ActivityLog::log(
            'admin',
            Auth::user()->name ?? 'Admin',
            $aksi,
            "{$kata} peminjaman {$peminjaman->kode_peminjaman}: {$namaAlat} ({$peminjaman->jumlah_pinjam} unit) oleh {$peminjaman->nama_peminjam}",
            Auth::id()
        );
    }
}
