<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KelasController extends Controller
{
    public function index()
    {
        $kelases = Kelas::with('waliGuru')->withCount('siswas')->urut()->paginate(10);
        return view('kelas.index', compact('kelases'));
    }

    public function create()
    {
        $gurus = Guru::orderBy('nama')->get();
        return view('kelas.create', compact('gurus'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas',
            'tingkat' => 'required|in:10,11,12',
            'wali_guru_id' => 'nullable|exists:guru,id',
        ]);

        // Sekolah ini tidak memakai jurusan
        Kelas::create($data + ['jurusan' => 'Umum']);

        return redirect()->route('kelas.index')->with('success', 'Data Kelas berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        $gurus = Guru::orderBy('nama')->get();
        return view('kelas.edit', compact('kelas', 'gurus'));
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        $data = $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas,' . $id,
            'tingkat' => 'required|in:10,11,12',
            'wali_guru_id' => 'nullable|exists:guru,id',
        ]);

        DB::transaction(function () use ($kelas, $data) {
            $namaLama = $kelas->nama_kelas;
            $kelas->update($data);

            // Siswa terhubung lewat nama kelas, jadi ikut diganti
            Siswa::where('kelas', $namaLama)->update(['kelas' => $kelas->nama_kelas]);
        });

        return redirect()->route('kelas.index')->with('success', 'Data Kelas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();

        return redirect()->route('kelas.index')->with('success', 'Data Kelas berhasil dihapus.');
    }
}
