<?php

namespace App\Http\Controllers;

use App\Models\JadwalPraktikum;
use App\Models\PeminjamanAlat;
use App\Services\SpreadsheetExportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RekapPemakaianLabController extends Controller
{
    protected SpreadsheetExportService $spreadsheetService;

    public function __construct(SpreadsheetExportService $spreadsheetService)
    {
        $this->spreadsheetService = $spreadsheetService;
    }

    protected function getMonthNames(): array
    {
        return [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
    }

    /**
     * Prepare data for recap display and export
     */
    protected function prepareRecapData(Request $request): array
    {
        $currentDate = Carbon::now();
        $bulan = (int)$request->input('bulan', $currentDate->month);
        $tahun = (int)$request->input('tahun', $currentDate->year);
        $lokasiFilter = $request->input('lokasi', 'Semua');

        $monthNames = $this->getMonthNames();
        $namaBulan = $monthNames[$bulan] ?? 'Bulan ' . $bulan;

        // Query Jadwal Praktikum
        $jadwalQuery = JadwalPraktikum::with(['guru', 'kelas', 'mataPelajaran', 'presensiPraktikums'])
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan);

        if ($lokasiFilter !== 'Semua' && !empty($lokasiFilter)) {
            $jadwalQuery->where('lokasi', $lokasiFilter);
        }

        $rawJadwals = $jadwalQuery->orderBy('tanggal', 'asc')->orderBy('waktu_mulai', 'asc')->get();

        // Query Peminjaman Alat pada bulan yang sama
        $peminjamanQuery = PeminjamanAlat::with(['alat', 'siswa', 'guru'])
            ->whereYear('tgl_pinjam', $tahun)
            ->whereMonth('tgl_pinjam', $bulan);

        $rawPeminjamans = $peminjamanQuery->orderBy('tgl_pinjam', 'asc')->get();

        // Process Jadwal Data
        $jadwals = [];
        $totalDurasiMenit = 0;
        $totalKehadiran = 0;
        $guruCount = [];
        $kelasCount = [];

        foreach ($rawJadwals as $j) {
            $tgl = Carbon::parse($j->tanggal);
            $mulai = Carbon::parse($j->waktu_mulai);
            $selesai = Carbon::parse($j->waktu_selesai);
            
            $durasi = $mulai->diffInMinutes($selesai);
            if ($durasi <= 0) {
                $durasi = 90; // Default 1.5 jam jika waktu tidak berurutan
            }
            $totalDurasiMenit += $durasi;

            // Hitung siswa hadir
            $hadirCount = $j->presensiPraktikums ? $j->presensiPraktikums->where('status', 'Hadir')->count() : 0;
            if ($hadirCount === 0 && $j->presensiPraktikums && $j->presensiPraktikums->count() > 0) {
                $hadirCount = $j->presensiPraktikums->count();
            }
            // Jika belum ada presensi spesifik, fallback ke perkiraan jumlah siswa kelas atau default
            if ($hadirCount === 0 && $j->kelas) {
                $hadirCount = $j->kelas->siswas ? $j->kelas->siswas->count() : 30;
                if ($hadirCount === 0) $hadirCount = 30;
            }
            $totalKehadiran += $hadirCount;

            $guruNama = $j->guru->nama ?? 'Guru Pengampu';
            $kelasNama = $j->kelas->nama_kelas ?? 'Kelas';

            $guruCount[$guruNama] = ($guruCount[$guruNama] ?? 0) + 1;
            $kelasCount[$kelasNama] = ($kelasCount[$kelasNama] ?? 0) + 1;

            $lokasiNama = !empty($j->lokasi) ? $j->lokasi : ($j->mataPelajaran->kategori_lab ? 'Laboratorium ' . $j->mataPelajaran->kategori_lab : 'Laboratorium Utama');

            $jadwals[] = [
                'id' => $j->id,
                'tanggal' => $tgl->format('Y-m-d'),
                'tanggal_formatted' => $tgl->translatedFormat('l, d F Y'),
                'waktu_mulai' => $mulai->format('H:i'),
                'waktu_selesai' => $selesai->format('H:i'),
                'jam_formatted' => $mulai->format('H:i') . ' - ' . $selesai->format('H:i'),
                'durasi_menit' => $durasi,
                'lokasi' => $lokasiNama,
                'mapel' => $j->mataPelajaran->nama_mapel ?? ($j->judul ?? 'Praktikum'),
                'kelas' => $j->kelas->nama_kelas ?? '-',
                'guru' => $j->guru->nama ?? '-',
                'judul' => $j->judul,
                'siswa_hadir' => $hadirCount,
                'deskripsi' => $j->deskripsi ?? 'Kegiatan praktikum terlaksana dengan baik',
            ];
        }

        // Process Peminjaman Data
        $peminjamans = [];
        foreach ($rawPeminjamans as $p) {
            $namaPeminjam = '-';
            if ($p->peminjam_type === 'siswa' && $p->siswa) {
                $namaPeminjam = $p->siswa->nama . ' (' . ($p->siswa->nis ?? '') . ')';
            } elseif ($p->peminjam_type === 'guru' && $p->guru) {
                $namaPeminjam = $p->guru->nama;
            } elseif (!empty($p->nama_peminjam_luar)) {
                $namaPeminjam = $p->nama_peminjam_luar;
            }

            $peminjamans[] = [
                'kode_peminjaman' => $p->kode_peminjaman,
                'nama_alat' => $p->alat->nama_alat ?? 'Alat Laboratorium',
                'peminjam_type' => $p->peminjam_type,
                'nama_peminjam' => $namaPeminjam,
                'jumlah_pinjam' => $p->jumlah_pinjam,
                'tgl_pinjam' => $p->tgl_pinjam ? Carbon::parse($p->tgl_pinjam)->translatedFormat('d M Y') : '-',
                'tgl_kembali_rencana' => $p->tgl_kembali_rencana ? Carbon::parse($p->tgl_kembali_rencana)->translatedFormat('d M Y') : '-',
                'tgl_kembali_aktual' => $p->tgl_kembali_aktual ? Carbon::parse($p->tgl_kembali_aktual)->translatedFormat('d M Y H:i') : '-',
                'status' => $p->status,
                'keperluan' => $p->keperluan ?? '-',
            ];
        }

        // Stats summary
        arsort($guruCount);
        arsort($kelasCount);
        $guruTeraktif = !empty($guruCount) ? array_key_first($guruCount) . ' (' . reset($guruCount) . 'x)' : '-';
        $kelasTeraktif = !empty($kelasCount) ? array_key_first($kelasCount) . ' (' . reset($kelasCount) . 'x)' : '-';

        $stats = [
            'total_sesi' => count($jadwals),
            'total_durasi_menit' => $totalDurasiMenit,
            'total_jam' => round($totalDurasiMenit / 60, 1),
            'total_kehadiran' => $totalKehadiran,
            'total_peminjaman' => count($peminjamans),
            'guru_teraktif' => $guruTeraktif,
            'kelas_teraktif' => $kelasTeraktif,
        ];

        // Available locations for filter
        $availableLokasi = JadwalPraktikum::whereNotNull('lokasi')
            ->where('lokasi', '!=', '')
            ->distinct()
            ->pluck('lokasi')
            ->toArray();

        $defaultLabs = [
            'Laboratorium Komputer',
            'Laboratorium Kimia',
            'Laboratorium Biologi',
            'Laboratorium Fisika',
            'Laboratorium Multimedia',
        ];
        $allLokasi = array_unique(array_merge($defaultLabs, $availableLokasi));
        sort($allLokasi);

        // Available years
        $years = range($currentDate->year - 3, $currentDate->year + 1);
        rsort($years);

        return [
            'bulan' => $bulan,
            'tahun' => $tahun,
            'namaBulan' => $namaBulan,
            'lokasiFilter' => $lokasiFilter,
            'monthNames' => $monthNames,
            'years' => $years,
            'allLokasi' => $allLokasi,
            'jadwals' => $jadwals,
            'peminjamans' => $peminjamans,
            'stats' => $stats,
        ];
    }

    /**
     * Show report preview page
     */
    public function index(Request $request)
    {
        $data = $this->prepareRecapData($request);
        return view('rekap.index', $data);
    }

    /**
     * Export recap to spreadsheet (XLSX or CSV)
     */
    public function export(Request $request)
    {
        $data = $this->prepareRecapData($request);
        $format = strtolower($request->input('format', 'xlsx'));
        $adminName = Auth::user()->name ?? 'Administrator Lab';

        $safeBulan = str_replace(' ', '_', $data['namaBulan']);
        $safeLokasi = $data['lokasiFilter'] !== 'Semua' ? '_' . str_replace(' ', '_', $data['lokasiFilter']) : '';
        $baseFilename = "Rekap_Pemakaian_Lab_{$safeBulan}_{$data['tahun']}{$safeLokasi}";

        if ($format === 'csv') {
            $csvContent = $this->spreadsheetService->exportLabUsageCsv(
                $data['jadwals'],
                $data['namaBulan'],
                $data['tahun'],
                $data['lokasiFilter'],
                $data['stats'],
                $adminName
            );

            return response($csvContent, 200, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$baseFilename}.csv\"",
                'Pragma' => 'no-cache',
                'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
                'Expires' => '0',
            ]);
        }

        // Default XLSX
        $tempXlsxPath = $this->spreadsheetService->exportLabUsageXlsx(
            $data['jadwals'],
            $data['peminjamans'],
            $data['bulan'],
            $data['tahun'],
            $data['namaBulan'],
            $data['lokasiFilter'],
            $data['stats'],
            $adminName
        );

        return response()->download($tempXlsxPath, "{$baseFilename}.xlsx", [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
}
