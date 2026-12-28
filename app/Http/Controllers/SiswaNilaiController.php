<?php

namespace App\Http\Controllers;

use App\Models\NilaiPraktikum;
use App\Models\PresensiPraktikum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaNilaiController extends Controller
{
    public function index()
    {
        $siswa = Auth::guard('siswa')->user();

        $nilais = NilaiPraktikum::with(['mapel', 'guru', 'jadwal'])
            ->where('siswa_id', $siswa->id)
            ->latest()
            ->get();

        $presensis = PresensiPraktikum::with('jadwal')
            ->where('siswa_id', $siswa->id)
            ->latest()
            ->get();

        $stats = [
            'total_praktikum' => $nilais->count(),
            'rata_rata' => round($nilais->avg('nilai_akhir') ?? 0, 1),
            'kehadiran_persen' => $presensis->count() > 0 
                ? round(($presensis->where('status', 'Hadir')->count() / $presensis->count()) * 100)
                : null,
        ];

        return view('siswa.nilai.index', compact('nilais', 'presensis', 'stats'));
    }

    public function uploadLaporan(Request $request, $id)
    {
        $siswa = Auth::guard('siswa')->user();
        $nilai = NilaiPraktikum::where('id', $id)->where('siswa_id', $siswa->id)->firstOrFail();

        $request->validate([
            'file_laporan' => 'required|file|mimes:pdf,doc,docx|max:10240', // Max 10MB
        ], [
            'file_laporan.required' => 'Pilih file laporan terlebih dahulu.',
            'file_laporan.mimes' => 'Format file laporan harus PDF, DOC, atau DOCX.',
            'file_laporan.max' => 'Ukuran file laporan maksimal 10 MB.',
            'file_laporan.*' => 'File laporan gagal diunggah. Silakan coba lagi.',
        ]);

        if ($request->hasFile('file_laporan')) {
            // Delete old file if exists
            if ($nilai->file_laporan && \Illuminate\Support\Facades\File::exists(public_path('uploads/laporan/' . $nilai->file_laporan))) {
                \Illuminate\Support\Facades\File::delete(public_path('uploads/laporan/' . $nilai->file_laporan));
            }

            $file = $request->file('file_laporan');
            $filename = 'LAPORAN_' . $siswa->nis . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/laporan'), $filename);

            $nilai->update([
                'file_laporan' => $filename,
                'status_laporan' => 'menunggu_koreksi',
                'tgl_pengumpulan' => now(),
            ]);

            \App\Models\ActivityLog::log('siswa', $siswa->nama, 'Upload Laporan Praktikum', "Mengunggah laporan praktikum untuk topik {$nilai->topik_praktikum}", $siswa->id);

            return back()->with('success', 'Laporan praktikum berhasil diunggah dan sedang menunggu penilaian dari Guru.');
        }

        return back()->with('error', 'Gagal mengunggah file laporan.');
    }
}
