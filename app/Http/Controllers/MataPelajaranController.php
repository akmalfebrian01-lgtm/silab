<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $query = MataPelajaran::with('guru')->latest();

        if ($request->filled('kategori_lab')) {
            $query->where('kategori_lab', $request->kategori_lab);
        }

        $mapels = $query->paginate(10)->withQueryString();
        return view('mapel.index', compact('mapels'));
    }

    public function create()
    {
        $gurus = Guru::orderBy('nama')->get();
        return view('mapel.create', compact('gurus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'required|string|max:20|unique:mata_pelajarans,kode_mapel',
            'nama_mapel' => 'required|string|max:100',
            'kategori_lab' => 'required|in:Kimia,Biologi,Fisika,Komputer,Lainnya',
            'guru_id' => 'nullable|exists:guru,id',
            'deskripsi' => 'nullable|string',
        ]);

        MataPelajaran::create($request->all());

        return redirect()->route('mapel.index')->with('success', 'Mata Pelajaran berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $mapel = MataPelajaran::findOrFail($id);
        $gurus = Guru::orderBy('nama')->get();
        return view('mapel.edit', compact('mapel', 'gurus'));
    }

    public function update(Request $request, $id)
    {
        $mapel = MataPelajaran::findOrFail($id);

        $request->validate([
            'kode_mapel' => 'required|string|max:20|unique:mata_pelajarans,kode_mapel,' . $id,
            'nama_mapel' => 'required|string|max:100',
            'kategori_lab' => 'required|in:Kimia,Biologi,Fisika,Komputer,Lainnya',
            'guru_id' => 'nullable|exists:guru,id',
            'deskripsi' => 'nullable|string',
        ]);

        $mapel->update($request->all());

        return redirect()->route('mapel.index')->with('success', 'Mata Pelajaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $mapel = MataPelajaran::findOrFail($id);
        $mapel->delete();

        return redirect()->route('mapel.index')->with('success', 'Mata Pelajaran berhasil dihapus.');
    }
}
