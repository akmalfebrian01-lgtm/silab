<?php

namespace App\Http\Controllers;

use App\Models\JadwalPraktikum;
use App\Models\Kelas;
use App\Models\KelompokPraktikum;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KelompokPraktikumController extends Controller
{
    public function index(Request $request)
    {
        $query = KelompokPraktikum::with(['kelas', 'jadwal', 'ketua', 'anggotas'])->latest();

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        $kelompoks = $query->paginate(10)->withQueryString();
        $kelases = Kelas::orderBy('nama_kelas')->get();

        return view('kelompok.index', compact('kelompoks', 'kelases'));
    }

    public function create()
    {
        $kelases = Kelas::orderBy('nama_kelas')->get();
        $jadwals = JadwalPraktikum::latest()->get();
        $siswas = Siswa::orderBy('nama')->get();

        return view('kelompok.create', compact('kelases', 'jadwals', 'siswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelompok' => 'required|string|max:100',
            'kelas_id' => 'required|exists:kelas,id',
            'jadwal_praktikum_id' => 'nullable|exists:jadwal_praktikums,id',
            'ketua_siswa_id' => 'nullable|exists:siswas,id',
            'siswa_ids' => 'nullable|array',
            'siswa_ids.*' => 'exists:siswas,id',
            'keterangan' => 'nullable|string',
        ]);

        $kelompok = KelompokPraktikum::create([
            'nama_kelompok' => $request->nama_kelompok,
            'kelas_id' => $request->kelas_id,
            'jadwal_praktikum_id' => $request->jadwal_praktikum_id,
            'ketua_siswa_id' => $request->ketua_siswa_id,
            'keterangan' => $request->keterangan,
        ]);

        if ($request->filled('siswa_ids')) {
            $kelompok->anggotas()->sync($request->siswa_ids);
        }

        $rolePrefix = Auth::guard('guru')->check() ? 'guru.' : '';
        return redirect()->route($rolePrefix . 'kelompok.index')->with('success', 'Kelompok Praktikum berhasil dibentuk.');
    }

    public function show($id)
    {
        $kelompok = KelompokPraktikum::with(['kelas', 'jadwal', 'ketua', 'anggotas'])->findOrFail($id);
        return view('kelompok.show', compact('kelompok'));
    }

    public function destroy($id)
    {
        $kelompok = KelompokPraktikum::findOrFail($id);
        $kelompok->delete();

        $rolePrefix = Auth::guard('guru')->check() ? 'guru.' : '';
        return redirect()->route($rolePrefix . 'kelompok.index')->with('success', 'Kelompok Praktikum berhasil dihapus.');
    }
}
