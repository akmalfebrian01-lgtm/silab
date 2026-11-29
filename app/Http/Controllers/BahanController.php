<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bahan;
use Illuminate\Support\Facades\Storage;

class BahanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bahans = Bahan::latest()->get();
        $stats = [
            'total' => $bahans->count(),
            'menipis' => $bahans->filter(fn($b) => $b->is_stok_menipis)->count(),
            'kadaluarsa' => $bahans->filter(fn($b) => $b->is_kadaluarsa)->count(),
            'hampir_kadaluarsa' => $bahans->filter(fn($b) => $b->is_hampir_kadaluarsa)->count(),
        ];
        return view('bahan.index', compact('bahans', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('bahan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'kode_bahan' => 'required|string|unique:bahans,kode_bahan',
            'nama_bahan' => 'required|string',
            'jumlah' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:1',
            'satuan' => 'required|string|max:50',
            'tgl_kadaluarsa' => 'nullable|date',
            'kondisi' => 'required|in:Bagus,Rusak',
            'keterangan' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validatedData['foto'] = $request->file('foto')->store('bahan-foto', 'public');
        }

        Bahan::create($validatedData);

        return redirect()->route('bahan.index')->with('success', 'Data Bahan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bahan $bahan)
    {
        return view('bahan.edit', compact('bahan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Bahan $bahan)
    {
        $validatedData = $request->validate([
            'kode_bahan' => 'required|string|unique:bahans,kode_bahan,' . $bahan->id,
            'nama_bahan' => 'required|string',
            'jumlah' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:1',
            'satuan' => 'required|string|max:50',
            'tgl_kadaluarsa' => 'nullable|date',
            'kondisi' => 'required|in:Bagus,Rusak',
            'keterangan' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($bahan->foto && Storage::disk('public')->exists($bahan->foto)) {
                Storage::disk('public')->delete($bahan->foto);
            }
            $validatedData['foto'] = $request->file('foto')->store('bahan-foto', 'public');
        }

        $bahan->update($validatedData);

        return redirect()->route('bahan.index')->with('success', 'Data Bahan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bahan $bahan)
    {
        if ($bahan->foto && Storage::disk('public')->exists($bahan->foto)) {
            Storage::disk('public')->delete($bahan->foto);
        }
        $bahan->delete();

        return redirect()->route('bahan.index')->with('success', 'Data Bahan berhasil dihapus.');
    }
}
