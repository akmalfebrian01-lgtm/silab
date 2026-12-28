<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Alat;
use App\Models\LaporanKerusakan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class LaporanKerusakanController extends Controller
{
    public function index()
    {
        $currentRole = 'admin';
        $currentUser = Auth::user();

        if (Auth::guard('guru')->check()) {
            $currentRole = 'guru';
            $currentUser = Auth::guard('guru')->user();
        } elseif (Auth::guard('siswa')->check()) {
            $currentRole = 'siswa';
            $currentUser = Auth::guard('siswa')->user();
        }

        $query = LaporanKerusakan::with(['alat', 'guru', 'siswa', 'petugas'])->latest();

        if ($currentRole === 'guru') {
            $query->where('guru_id', $currentUser->id);
        } elseif ($currentRole === 'siswa') {
            $query->where('siswa_id', $currentUser->id);
        }

        $laporans = $query->get();

        $stats = [
            'total' => LaporanKerusakan::count(),
            'menunggu' => LaporanKerusakan::where('status', 'menunggu')->count(),
            'perbaikan' => LaporanKerusakan::where('status', 'dalam_perbaikan')->count(),
            'selesai' => LaporanKerusakan::where('status', 'selesai')->count(),
        ];

        return view('kerusakan.index', compact('laporans', 'stats', 'currentRole'));
    }

    public function create()
    {
        $alats = Alat::orderBy('nama_alat')->get();
        return view('kerusakan.create', compact('alats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alat_id' => 'required|exists:alats,id',
            'deskripsi_kerusakan' => 'required|string|max:1000',
            'lokasi_lab' => 'nullable|string|max:255',
            'tingkat_urgensi' => 'required|in:Rendah,Sedang,Tinggi',
            'foto_bukti' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $currentRole = 'admin';
        $guruId = null;
        $siswaId = null;
        $userName = 'Admin';
        $userId = Auth::id();

        if (Auth::guard('guru')->check()) {
            $currentRole = 'guru';
            $guru = Auth::guard('guru')->user();
            $guruId = $guru->id;
            $userName = $guru->nama;
            $userId = $guru->id;
        } elseif (Auth::guard('siswa')->check()) {
            $currentRole = 'siswa';
            $siswa = Auth::guard('siswa')->user();
            $siswaId = $siswa->id;
            $userName = $siswa->nama;
            $userId = $siswa->id;
        } elseif ($user = Auth::user()) {
            $userName = $user->name;
        }

        $foto = null;
        if ($request->hasFile('foto_bukti')) {
            $file = $request->file('foto_bukti');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/kerusakan'), $filename);
            $foto = $filename;
        }

        $datePrefix = Carbon::now()->format('Ymd');
        $random = strtoupper(substr(uniqid(), -4));
        $kodeLaporan = 'TR-' . $datePrefix . '-' . $random;

        $laporan = LaporanKerusakan::create([
            'kode_laporan' => $kodeLaporan,
            'alat_id' => $request->alat_id,
            'pelapor_type' => $currentRole,
            'guru_id' => $guruId,
            'siswa_id' => $siswaId,
            'deskripsi_kerusakan' => $request->deskripsi_kerusakan,
            'lokasi_lab' => $request->lokasi_lab,
            'foto_bukti' => $foto,
            'tingkat_urgensi' => $request->tingkat_urgensi,
            'status' => 'menunggu',
        ]);

        $alat = Alat::find($request->alat_id);
        ActivityLog::log($currentRole, $userName, 'Lapor Kerusakan Alat', "Melaporkan kerusakan alat {$alat->nama_alat} (Kode: {$kodeLaporan})", $userId);

        $redirectRoute = match($currentRole) {
            'guru' => 'guru.kerusakan.index',
            'siswa' => 'siswa.kerusakan.index',
            default => 'kerusakan.index',
        };

        return redirect()->route($redirectRoute)->with('success', 'Laporan kerusakan alat berhasil dikirim.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:dalam_perbaikan,selesai,dihapus_inventaris',
            'tindakan_petugas' => 'required|string|max:1000',
            'biaya_perbaikan' => 'nullable|numeric|min:0',
        ]);

        $laporan = LaporanKerusakan::with('alat')->findOrFail($id);

        $sudahDihapus = $laporan->status === 'dihapus_inventaris';

        $laporan->update([
            'status' => $request->status,
            'tindakan_petugas' => $request->tindakan_petugas,
            'biaya_perbaikan' => $request->biaya_perbaikan ?? 0,
            'user_id' => Auth::id(),
        ]);

        // If marked as removed from inventory (totally damaged), adjust tool count once
        if ($request->status === 'dihapus_inventaris' && !$sudahDihapus) {
            $alat = $laporan->alat;
            if ($alat && $alat->jumlah > 0) {
                $alat->decrement('jumlah', 1);
            }
        }

        ActivityLog::log('admin', Auth::user()->name ?? 'Admin', 'Update Status Kerusakan', "Menindaklanjuti laporan kerusakan {$laporan->kode_laporan} menjadi status {$request->status}", Auth::id());

        return back()->with('success', 'Status laporan kerusakan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $laporan = LaporanKerusakan::findOrFail($id);
        if ($laporan->foto_bukti && File::exists(public_path('uploads/kerusakan/' . $laporan->foto_bukti))) {
            File::delete(public_path('uploads/kerusakan/' . $laporan->foto_bukti));
        }
        $laporan->delete();

        return back()->with('success', 'Laporan kerusakan berhasil dihapus.');
    }
}
