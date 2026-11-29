<?php

namespace App\Http\Controllers;

use App\Models\ModulPembelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ModulPembelajaranController extends Controller
{
    public function index()
    {
        $moduls = ModulPembelajaran::latest()->get();
        return view('modul.index', compact('moduls'));
    }

    public function create()
    {
        return view('modul.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file_modul' => 'required|file|mimes:pdf,doc,docx,ppt,pptx|max:10240', // max 10MB
        ]);

        $filePath = $request->file('file_modul')->store('modul_pembelajaran', 'public');

        ModulPembelajaran::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file_path' => $filePath,
        ]);

        return redirect()->route('modul.index')->with('success', 'Modul Pembelajaran berhasil diunggah.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(ModulPembelajaran $modul)
    {
        return view('modul.edit', compact('modul'));
    }

    public function update(Request $request, ModulPembelajaran $modul)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file_modul' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx|max:10240',
        ]);

        $data = [
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ];

        if ($request->hasFile('file_modul')) {
            if (Storage::disk('public')->exists($modul->file_path)) {
                Storage::disk('public')->delete($modul->file_path);
            }
            $data['file_path'] = $request->file('file_modul')->store('modul_pembelajaran', 'public');
        }

        $modul->update($data);

        return redirect()->route('modul.index')->with('success', 'Modul Pembelajaran berhasil diperbarui.');
    }

    public function destroy(ModulPembelajaran $modul)
    {
        if (Storage::disk('public')->exists($modul->file_path)) {
            Storage::disk('public')->delete($modul->file_path);
        }
        $modul->delete();
        return redirect()->route('modul.index')->with('success', 'Modul Pembelajaran berhasil dihapus.');
    }
}
