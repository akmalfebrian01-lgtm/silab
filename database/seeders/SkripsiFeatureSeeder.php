<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bahan;
use App\Models\Alat;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\JadwalPraktikum;
use App\Models\NilaiPraktikum;
use App\Models\LaporanKerusakan;
use App\Models\ActivityLog;
use Carbon\Carbon;

class SkripsiFeatureSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Bahan Laboratorium (Dengan variasi stok menipis dan hampir kadaluarsa)
        $bahans = [
            [
                'kode_bahan' => 'BHN-001',
                'nama_bahan' => 'Asam Klorida (HCl 1M)',
                'jumlah' => 2,
                'satuan' => 'Liter',
                'stok_minimum' => 5,
                'tgl_kadaluarsa' => Carbon::now()->addMonths(8)->toDateString(),
                'keterangan' => 'Reagen asam kuat untuk praktikum titrasi asam-basa.',
            ],
            [
                'kode_bahan' => 'BHN-002',
                'nama_bahan' => 'Larutan Indikator Fenolftalein (PP)',
                'jumlah' => 1,
                'satuan' => 'Botol 100ml',
                'stok_minimum' => 3,
                'tgl_kadaluarsa' => Carbon::now()->addDays(12)->toDateString(), // Hampir kadaluarsa (< 30 hari)
                'keterangan' => 'Indikator pH untuk uji asam basa.',
            ],
            [
                'kode_bahan' => 'BHN-003',
                'nama_bahan' => 'Etanol 96% (Alkohol Teknis)',
                'jumlah' => 12,
                'satuan' => 'Liter',
                'stok_minimum' => 4,
                'tgl_kadaluarsa' => Carbon::now()->addYears(2)->toDateString(),
                'keterangan' => 'Pelarut organik dan sterilisasi alat laboratorium.',
            ],
            [
                'kode_bahan' => 'BHN-004',
                'nama_bahan' => 'Reagen Biuret',
                'jumlah' => 4,
                'satuan' => 'Botol 250ml',
                'stok_minimum' => 2,
                'tgl_kadaluarsa' => Carbon::now()->addMonths(6)->toDateString(),
                'keterangan' => 'Reagen uji kandungan ikatan peptida / protein.',
            ],
            [
                'kode_bahan' => 'BHN-005',
                'nama_bahan' => 'Larutan Iodin / Lugol',
                'jumlah' => 0,
                'satuan' => 'Botol 100ml',
                'stok_minimum' => 2,
                'tgl_kadaluarsa' => Carbon::now()->subDays(5)->toDateString(), // Kadaluarsa
                'keterangan' => 'Uji karbohidrat / amilum pada uji fotosintesis Sachs.',
            ],
        ];

        foreach ($bahans as $b) {
            Bahan::updateOrCreate(['kode_bahan' => $b['kode_bahan']], $b);
        }

        // 2. Data Alat Tambahan
        $alats = [
            [
                'kode_alat' => 'ALT-001',
                'nama_alat' => 'Mikroskop Binokuler Olympus CX23',
                'jumlah' => 12,
                'kondisi' => 'Bagus',
                'keterangan' => 'Mikroskop optik binokuler untuk pengamatan sel dan mikroorganisme.',
            ],
            [
                'kode_alat' => 'ALT-002',
                'nama_alat' => 'Buret Asam & Basa 50 ml',
                'jumlah' => 20,
                'kondisi' => 'Bagus',
                'keterangan' => 'Dilengkapi kran teflon presisi untuk titrasi volumetri.',
            ],
            [
                'kode_alat' => 'ALT-003',
                'nama_alat' => 'Gelas Beaker Pyrex 250 ml',
                'jumlah' => 6,
                'kondisi' => 'Rusak',
                'keterangan' => 'Terdapat retak rambut pada bibir gelas akibat pemanasan berlebih.',
            ],
            [
                'kode_alat' => 'ALT-004',
                'nama_alat' => 'Jangka Sorong Digital 150mm',
                'jumlah' => 15,
                'kondisi' => 'Bagus',
                'keterangan' => 'Pengukuran dimensi panjang, tebal, dan diameter dalam presisi 0.01mm.',
            ],
        ];

        foreach ($alats as $a) {
            Alat::updateOrCreate(['kode_alat' => $a['kode_alat']], $a);
        }

        // Ambil relasi guru, siswa, kelas, jadwal
        $guru = Guru::first();
        $siswa = Siswa::first();
        $alatRetak = Alat::where('kode_alat', 'ALT-003')->first();
        $alatMikroskop = Alat::where('kode_alat', 'ALT-001')->first();

        // 3. Data Laporan Kerusakan Alat (Trouble Ticket)
        if ($alatRetak) {
            LaporanKerusakan::firstOrCreate(
                ['kode_laporan' => 'DMG-202610-001'],
                [
                    'alat_id' => $alatRetak->id,
                    'pelapor_type' => 'guru',
                    'guru_id' => $guru ? $guru->id : null,
                    'lokasi_lab' => 'Laboratorium Kimia Dasar',
                    'tingkat_urgensi' => 'Sedang',
                    'deskripsi_kerusakan' => 'Gelas beaker mengalami retak pada dinding saat praktikum pemanasan larutan.',
                    'tindakan_petugas' => 'Menunggu penggantian unit baru oleh pihak pengadaan laboratorium.',
                    'status' => 'menunggu',
                    'biaya_perbaikan' => 0,
                ]
            );
        }

        if ($alatMikroskop) {
            LaporanKerusakan::firstOrCreate(
                ['kode_laporan' => 'DMG-202610-002'],
                [
                    'alat_id' => $alatMikroskop->id,
                    'pelapor_type' => 'guru',
                    'guru_id' => $guru ? $guru->id : null,
                    'lokasi_lab' => 'Laboratorium Biologi',
                    'tingkat_urgensi' => 'Tinggi',
                    'deskripsi_kerusakan' => 'Lensa objektif 40x buram dan memerlukan pembersihan cairan khusus minyak imersi.',
                    'tindakan_petugas' => 'Sedang dalam proses pembersihan optik oleh asisten laboran.',
                    'status' => 'dalam_perbaikan',
                    'biaya_perbaikan' => 50000,
                ]
            );
        }

        // 4. Update & Buat Data Jadwal Praktikum & Nilai / Laporan Siswa
        $jadwal = JadwalPraktikum::first();
        $mapel = MataPelajaran::first();
        if ($jadwal && $siswa && $guru) {
            // Laporan 1: Menunggu koreksi Guru
            NilaiPraktikum::updateOrCreate(
                [
                    'jadwal_praktikum_id' => $jadwal->id,
                    'siswa_id' => $siswa->id,
                ],
                [
                    'guru_id' => $guru->id,
                    'mata_pelajaran_id' => $mapel ? $mapel->id : ($jadwal->mata_pelajaran_id ?? 1),
                    'topik_praktikum' => $jadwal->judul ?? 'Praktikum Uji Asam Basa',
                    'status_laporan' => 'menunggu_koreksi',
                    'file_laporan' => 'laporan-dummy.pdf',
                    'tgl_pengumpulan' => Carbon::now()->subHours(2),
                    'nilai_pretest' => 85,
                    'nilai_keterampilan' => 90,
                    'nilai_laporan' => 0,
                    'nilai_akhir' => 0,
                    'predikat' => 'B',
                    'feedback_guru' => null,
                ]
            );
        }

        // Buat jadwal kedua untuk grafik performa kelas
        $jadwal2 = JadwalPraktikum::updateOrCreate(
            ['judul' => 'Praktikum Uji Titrasi Asam-Basa'],
            [
                'tanggal' => Carbon::now()->subDays(5)->toDateString(),
                'waktu_mulai' => '08:00:00',
                'waktu_selesai' => '10:00:00',
                'deskripsi' => 'Menentukan konsentrasi NaOH dengan larutan baku asam klorida HCl.',
            ]
        );

        if ($guru && $mapel) {
            // Tambahkan nilai siswa yang sudah selesai dinilai
            $allSiswa = Siswa::take(3)->get();
            $scores = [88, 92, 78];
            foreach ($allSiswa as $idx => $s) {
                $pre = $scores[$idx] - 5;
                $ket = $scores[$idx];
                $lap = $scores[$idx] + 2;
                $akhir = NilaiPraktikum::hitungNilaiAkhir($pre, $ket, $lap);
                $pred = NilaiPraktikum::tentukanPredikat($akhir);

                NilaiPraktikum::updateOrCreate(
                    [
                        'jadwal_praktikum_id' => $jadwal2->id,
                        'siswa_id' => $s->id,
                    ],
                    [
                        'guru_id' => $guru->id,
                        'mata_pelajaran_id' => $mapel->id,
                        'topik_praktikum' => $jadwal2->judul,
                        'status_laporan' => 'selesai',
                        'file_laporan' => 'laporan-titrasi.pdf',
                        'tgl_pengumpulan' => Carbon::now()->subDays(3),
                        'nilai_pretest' => $pre,
                        'nilai_keterampilan' => $ket,
                        'nilai_laporan' => $lap,
                        'nilai_akhir' => $akhir,
                        'predikat' => $pred,
                        'feedback_guru' => 'Analisis data kurva titrasi sangat baik dan pembahasannya detail.',
                    ]
                );
            }
        }

        // 5. Activity Log (Audit Trail)
        ActivityLog::log(
            'admin',
            'Admin Laboratorium',
            'update',
            'Melakukan pembaruan batas stok minimum dan tanggal kadaluarsa bahan kimia.'
        );

        ActivityLog::log(
            'guru',
            $guru ? $guru->nama : 'Guru Kimia',
            'create',
            'Mengajukan tiket laporan kerusakan alat Gelas Beaker 250 ml (DMG-202610-001).'
        );

        ActivityLog::log(
            'siswa',
            $siswa ? $siswa->nama : 'Siswa Praktikan',
            'upload',
            'Mengunggah file laporan akhir praktikum pada materi Praktikum Uji Asam Basa.'
        );
    }
}
