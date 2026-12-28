<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alat;
use Illuminate\Support\Facades\Storage;

class AlatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $alats = Alat::latest()->get();
        return view('alat.index', compact('alats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('alat.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'kode_alat' => 'required|string|unique:alats,kode_alat',
            'nama_alat' => 'required|string',
            'jumlah' => 'required|integer|min:0',
            'kondisi' => 'required|in:Bagus,Rusak',
            'keterangan' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validatedData['foto'] = $request->file('foto')->store('alat-foto', 'public');
        }

        Alat::create($validatedData);

        return redirect()->route('alat.index')->with('success', 'Data Alat berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Alat $alat)
    {
        return view('alat.edit', compact('alat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Alat $alat)
    {
        $validatedData = $request->validate([
            'kode_alat' => 'required|string|unique:alats,kode_alat,' . $alat->id,
            'nama_alat' => 'required|string',
            'jumlah' => 'required|integer|min:0',
            'kondisi' => 'required|in:Bagus,Rusak',
            'keterangan' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($alat->foto && Storage::disk('public')->exists($alat->foto)) {
                Storage::disk('public')->delete($alat->foto);
            }
            $validatedData['foto'] = $request->file('foto')->store('alat-foto', 'public');
        }

        $alat->update($validatedData);

        return redirect()->route('alat.index')->with('success', 'Data Alat berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Alat $alat)
    {
        // Riwayat ikut terhapus bersama alatnya (cascade), jadi alat yang pernah dipakai tidak boleh dihapus
        if ($alat->peminjamans()->exists() || $alat->laporanKerusakans()->exists()) {
            return back()->with('error', "Alat '{$alat->nama_alat}' tidak bisa dihapus karena punya riwayat peminjaman atau laporan kerusakan. Kalau sudah tidak dipakai, ubah kondisinya menjadi Rusak.");
        }

        if ($alat->foto && Storage::disk('public')->exists($alat->foto)) {
            Storage::disk('public')->delete($alat->foto);
        }
        $alat->delete();

        return redirect()->route('alat.index')->with('success', 'Data Alat berhasil dihapus.');
    }
}
