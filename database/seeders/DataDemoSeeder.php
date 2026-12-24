<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\Bahan;
use App\Models\Guru;
use App\Models\JadwalPraktikum;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\NilaiPraktikum;
use App\Models\PeminjamanAlat;
use App\Models\PresensiPraktikum;
use App\Models\ReservasiLab;
use App\Models\Siswa;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Data uji (fiktif) untuk demo. Hanya menambah data, tidak mengubah atau menghapus yang sudah ada.
 *
 * Jalankan: php artisan db:seed --class=DataDemoSeeder
 */
class DataDemoSeeder extends Seeder
{
    /** Hanya untuk demo di komputer sendiri. Ganti kalau aplikasinya dipasang online. */
    public const PASSWORD = 'demo12345';

    /** Jam untuk kelas kedua, menurut jam mulai kelas pertama */
    private const JAM_KELAS_KEDUA = ['08:00' => ['10:00', '11:30'], '10:00' => ['13:00', '14:30'], '13:00' => ['14:45', '16:15']];

    private const KIMIA = 'Laboratorium Kimia';
    private const FISIKA = 'Laboratorium Fisika';
    private const BIOLOGI = 'Laboratorium Biologi';

    /** @var Collection<string, Guru> */
    private Collection $guru;

    /** @var Collection<string, MataPelajaran> mata pelajaran per username guru */
    private Collection $mapel;

    /** @var Collection<string, Kelas> */
    private Collection $kelas;

    /** @var Collection<string, Collection<int, Siswa>> siswa per kelas */
    private Collection $siswa;

    /** @var Collection<string, Alat> */
    private Collection $alat;

    private ?int $adminId;

    public function run(): void
    {
        if (Guru::where('username', 'ratna.wulandari')->exists()) {
            $this->command?->warn('Data demo sudah ada, tidak ada yang ditambahkan.');

            return;
        }

        DB::transaction(function () {
            $this->adminId = User::where('role', 'admin')->value('id');
            $this->isiGuru();
            $this->isiSiswa();
            $this->isiAlatDanBahan();
            $this->isiJadwal();
            $this->isiPeminjaman($this->isiBooking());
        });

        $this->command?->info('Data demo berhasil ditambahkan. Password semua akun demo: ' . self::PASSWORD);
    }

    private function isiGuru(): void
    {
        $this->guru = collect();
        $this->mapel = collect();

        foreach ([
            ['Ratna Wulandari', 'Perempuan', 'PNS', 'DEMO-KIM-1', 'Kimia Kelas 11', 'Kimia'],
            ['Hendra Saputra', 'Laki-laki', 'PNS', 'DEMO-FIS-1', 'Fisika Kelas 12', 'Fisika'],
            ['Dewi Anggraini', 'Perempuan', 'PNS', 'DEMO-BIO-1', 'Biologi Kelas 10', 'Biologi'],
            ['Fajar Nugroho', 'Laki-laki', 'Honorer', 'DEMO-KIM-2', 'Kimia Kelas 10', 'Kimia'],
            ['Lestari Handayani', 'Perempuan', 'Kontrak', 'DEMO-FIS-2', 'Fisika Kelas 11', 'Fisika'],
        ] as $i => [$nama, $gender, $status, $kode, $mapel, $lab]) {
            $username = Str::slug($nama, '.');
            $this->guru[$username] = Guru::create([
                'no_induk' => sprintf('9900%04d', $i + 1),
                'nama' => $nama,
                'username' => $username,
                'password' => self::PASSWORD,
                'gender' => $gender,
                'status' => $status,
                'status_akun' => 'disetujui',
                'telepon' => sprintf('08000001%04d', $i + 1),
            ]);
            $this->mapel[$username] = MataPelajaran::create([
                'kode_mapel' => $kode,
                'nama_mapel' => $mapel,
                'kategori_lab' => $lab,
                'guru_id' => $this->guru[$username]->id,
            ]);
        }
    }

    private function isiSiswa(): void
    {
        $this->kelas = collect();
        $this->siswa = collect();
        $no = 0;

        // Selang-seling laki-laki dan perempuan
        foreach ([
            '10.1' => ['Dimas Pratama', 'Aulia Rahmawati', 'Yohanes Kristianto', 'Maria Angelina', 'Bagas Setiawan'],
            '10.2' => ['Intan Permata', 'I Made Wirawan', 'Theresia Wulandari', 'Kevin Wijaya', 'Citra Lestari'],
            '11.1' => ['Arif Hidayat', 'Salsabila Putri', 'Ilham Maulana', 'Ni Luh Ayu Pratiwi', 'Reza Kurniawan'],
            '11.2' => ['Mega Puspita', 'Michael Simanjuntak', 'Felicia Tanuwijaya', 'Stefanus Adi Nugroho', 'Grace Manullang'],
            '12.1' => ['Andreas Siregar', 'Nabila Zahra', 'Surya Gunawan', 'Veronica Halim', 'Ketut Aditya Putra'],
            '12.2' => ['Clara Natalia', 'Gilang Mahendra', 'Vina Amelia', 'Vincent Gunawan', 'Laras Ayuningtyas'],
        ] as $namaKelas => $daftar) {
            $this->kelas[$namaKelas] = Kelas::firstOrCreate(['nama_kelas' => $namaKelas], ['tingkat' => Str::before($namaKelas, '.'), 'jurusan' => 'Umum']);
            $this->siswa[$namaKelas] = collect($daftar)->map(function ($nama) use (&$no, $namaKelas) {
                $no++;

                return Siswa::create([
                    'nis' => sprintf('9926%04d', $no),
                    'nama' => $nama,
                    'username' => Str::slug($nama, '.'),
                    'password' => self::PASSWORD,
                    'gender' => $no % 2 ? 'Laki-laki' : 'Perempuan',
                    'kelas' => $namaKelas,
                    'telepon' => sprintf('08000002%04d', $no),
                ]);
            });
        }
    }

    private function isiAlatDanBahan(): void
    {
        $this->alat = collect();

        foreach ([
            ['Mikroskop Monokuler', 10, 'Bagus'], ['Gelas Ukur 100 ml', 20, 'Bagus'], ['Labu Ukur 250 ml', 12, 'Bagus'],
            ['Tabung Reaksi', 60, 'Bagus'], ['Rak Tabung Reaksi', 12, 'Bagus'], ['Pipet Tetes', 40, 'Bagus'],
            ['Corong Kaca', 15, 'Bagus'], ['Kaki Tiga dan Kawat Kasa', 10, 'Bagus'], ['Termometer 100 °C', 15, 'Bagus'],
            ['Neraca Ohaus', 5, 'Bagus'], ['Multimeter Digital', 8, 'Bagus'], ['Catu Daya DC', 6, 'Bagus'],
            ['Lensa Cembung', 10, 'Bagus'], ['Statif dan Klem', 12, 'Bagus'], ['Osiloskop', 1, 'Rusak'],
        ] as $i => [$nama, $jumlah, $kondisi]) {
            $this->alat[$nama] = Alat::create(['kode_alat' => sprintf('DEMO-A%02d', $i + 1), 'nama_alat' => $nama,
                'jumlah' => $jumlah, 'kondisi' => $kondisi]);
        }

        // Dua bahan stoknya di bawah minimum supaya peringatan stok terlihat
        foreach ([
            ['Natrium Hidroksida (NaOH)', 6, 2, 'Botol', 14], ['Asam Sulfat (H2SO4 1M)', 4, 2, 'Liter', 12],
            ['Asam Asetat (CH3COOH)', 5, 2, 'Liter', 10], ['Tembaga Sulfat (CuSO4)', 1, 3, 'Botol', 18],
            ['Metilen Biru', 3, 2, 'Botol', 8], ['Larutan Benedict', 4, 2, 'Botol', 9],
            ['Kertas Lakmus', 25, 10, 'Pak', 20], ['Akuades', 30, 10, 'Liter', 24],
            ['Garam Dapur (NaCl)', 8, 3, 'Kg', 30], ['Spiritus', 2, 5, 'Liter', 15],
        ] as $i => [$nama, $jumlah, $minimum, $satuan, $bulan]) {
            Bahan::create(['kode_bahan' => sprintf('DEMO-B%02d', $i + 1), 'nama_bahan' => $nama, 'jumlah' => $jumlah,
                'stok_minimum' => $minimum, 'satuan' => $satuan, 'kondisi' => 'Bagus',
                'tgl_kadaluarsa' => today()->addMonths($bulan)]);
        }
    }

    private function isiJadwal(): void
    {
        // [hari kerja dari sekarang, judul, lab, jam, guru, tingkat]. Tiap baris dipakai dua kelas bergantian.
        foreach ([
            [-10, 'Titrasi Asam Basa', self::KIMIA, '08:00', '09:30', 'ratna.wulandari', '11'],
            [-8, 'Pengamatan Sel Bawang Merah', self::BIOLOGI, '10:00', '11:30', 'dewi.anggraini', '10'],
            [-6, 'Hukum Ohm', self::FISIKA, '08:00', '09:30', 'hendra.saputra', '12'],
            [-4, 'Pengenalan Alat Lab dan K3', self::KIMIA, '13:00', '14:30', 'fajar.nugroho', '10'],
            [-3, 'Elastisitas dan Hukum Hooke', self::FISIKA, '10:00', '11:30', 'lestari.handayani', '11'],
            [-1, 'Rangkaian Seri dan Paralel', self::FISIKA, '08:00', '09:30', 'hendra.saputra', '12'],
            [1, 'Laju Reaksi', self::KIMIA, '08:00', '09:30', 'ratna.wulandari', '11'],
            [3, 'Uji Kandungan Makanan', self::BIOLOGI, '10:00', '11:30', 'dewi.anggraini', '10'],
            [6, 'Pembiasan Cahaya pada Lensa', self::FISIKA, '08:00', '09:30', 'hendra.saputra', '12'],
        ] as $urutan => [$hari, $judul, $lab, $mulai, $selesai, $guru, $tingkat]) {
            $jam = [[$mulai, $selesai], self::JAM_KELAS_KEDUA[$mulai]];

            foreach (["{$tingkat}.1", "{$tingkat}.2"] as $i => $kelas) {
                [$mulai, $selesai] = $jam[$i];
                $jadwal = JadwalPraktikum::create([
                    'judul' => $judul,
                    'lokasi' => $lab,
                    'tanggal' => $this->tanggalKosong($hari, $lab, $mulai, $selesai),
                    'waktu_mulai' => $mulai,
                    'waktu_selesai' => $selesai,
                    'guru_id' => $this->guru[$guru]->id,
                    'kelas_id' => $this->kelas[$kelas]->id,
                    'mata_pelajaran_id' => $this->mapel[$guru]->id,
                ]);

                if ($hari < 0) {
                    $this->isiPresensiDanNilai($jadwal, $this->siswa[$kelas], $urutan, $i * 5);
                }
            }
        }
    }

    private function isiPresensiDanNilai(JadwalPraktikum $jadwal, Collection $siswas, int $urutan, int $geser): void
    {
        foreach ($siswas as $i => $siswa) {
            $i += $geser;
            $status = ['Izin', 'Sakit', 'Alpa'][($i + $urutan * 3) % 13] ?? 'Hadir';
            $umum = ['jadwal_praktikum_id' => $jadwal->id, 'siswa_id' => $siswa->id, 'guru_id' => $jadwal->guru_id];

            PresensiPraktikum::create($umum + ['tanggal' => $jadwal->tanggal, 'status' => $status]);

            if ($status !== 'Hadir') {
                continue;
            }

            $nilai = $umum + ['mata_pelajaran_id' => $jadwal->mata_pelajaran_id, 'topik_praktikum' => $jadwal->judul];

            // Praktikum terakhir laporannya belum dikumpulkan
            if ($urutan === 5) {
                NilaiPraktikum::create($nilai + ['status_laporan' => 'belum_mengumpulkan']);

                continue;
            }

            $dasar = 68 + ($i * 7 + $urutan * 5) % 25;
            $akhir = NilaiPraktikum::hitungNilaiAkhir($dasar - 4, $dasar + 3, $dasar + 1);
            NilaiPraktikum::create($nilai + [
                'status_laporan' => 'selesai',
                'tgl_pengumpulan' => $jadwal->tanggal->copy()->setTime(19, 0),
                'nilai_pretest' => $dasar - 4,
                'nilai_keterampilan' => $dasar + 3,
                'nilai_laporan' => $dasar + 1,
                'nilai_akhir' => $akhir,
                'predikat' => NilaiPraktikum::tentukanPredikat($akhir),
            ]);
        }
    }

    /**
     * @return Collection<int, ReservasiLab>
     */
    private function isiBooking(): Collection
    {
        return collect([
            [2, 'Latihan Olimpiade Kimia', self::KIMIA, '13:00', '15:00', 'dimas.pratama', 'disetujui'],
            [4, 'Remedial Praktikum Fisika', self::FISIKA, '10:00', '11:30', 'lestari.handayani', 'disetujui'],
            [7, 'Pengambilan Data Karya Ilmiah', self::BIOLOGI, '13:00', '15:00', 'salsabila.putri', 'disetujui'],
            [2, 'Persiapan Lomba Sains', self::BIOLOGI, '08:00', '10:00', 'nabila.zahra', 'menunggu'],
            [3, 'Uji Coba Alat Peraga', self::FISIKA, '13:00', '14:30', 'hendra.saputra', 'menunggu'],
            [5, 'Praktik Pembuatan Sabun', self::KIMIA, '10:00', '12:00', 'arif.hidayat', 'menunggu'],
            [1, 'Rapat Kelompok Belajar', self::KIMIA, '10:00', '11:00', 'bagas.setiawan', 'ditolak'],
            [4, 'Latihan Presentasi', self::BIOLOGI, '08:00', '09:00', 'vina.amelia', 'ditolak'],
        ])->map(function ($baris, $i) {
            [$hari, $judul, $lab, $mulai, $selesai, $username, $status] = $baris;
            $guru = $this->guru->get($username);
            $siswa = $guru ? null : $this->cariSiswa($username);
            $tanggal = $this->tanggalKosong($hari, $lab, $mulai, $selesai);

            $jadwal = $status === 'disetujui' ? JadwalPraktikum::create([
                'judul' => $judul, 'lokasi' => $lab, 'tanggal' => $tanggal, 'waktu_mulai' => $mulai, 'waktu_selesai' => $selesai,
                'guru_id' => $guru?->id,
                'deskripsi' => 'Reservasi oleh ' . ($guru->nama ?? "{$siswa->nama} ({$siswa->kelas})") . ' (' . ($guru ? 'Guru' : 'Siswa') . ')',
            ]) : null;

            $booking = ReservasiLab::create([
                'kode_reservasi' => sprintf('RSV-DEMO-%02d', $i + 1),
                'pemohon_type' => $guru ? 'guru' : 'siswa',
                'guru_id' => $guru?->id,
                'siswa_id' => $siswa?->id,
                'judul' => $judul,
                'lokasi' => $lab,
                'tanggal' => $tanggal,
                'waktu_mulai' => $mulai,
                'waktu_selesai' => $selesai,
                'status' => $status,
                'user_id' => $status === 'menunggu' ? null : $this->adminId,
                'jadwal_praktikum_id' => $jadwal?->id,
                'catatan_admin' => ['disetujui' => 'Reservasi disetujui.', 'ditolak' => 'Lab hanya untuk kegiatan praktikum.'][$status] ?? null,
            ]);

            if ($status !== 'menunggu') {
                $booking->beritahuPemohon($status, "Booking lab {$status}", $booking->ringkasan);
            }

            return $booking;
        });
    }

    private function isiPeminjaman(Collection $booking): void
    {
        // [alat, jumlah, peminjam, hari pinjam, hari rencana kembali, status]
        foreach ([
            ['Mikroskop Monokuler', 2, 'aulia.rahmawati', -12, -10, 'dikembalikan'],
            ['Multimeter Digital', 3, 'hendra.saputra', -9, -7, 'dikembalikan'],
            ['Gelas Ukur 100 ml', 4, 'ilham.maulana', -8, -6, 'dikembalikan'],
            ['Lensa Cembung', 2, 'surya.gunawan', -5, -3, 'dikembalikan'],
            ['Neraca Ohaus', 1, 'ratna.wulandari', -1, 4, 'dipinjam'],
            ['Statif dan Klem', 2, 'reza.kurniawan', -7, -2, 'terlambat'],
            ['Tabung Reaksi', 10, 'citra.lestari', 1, 3, 'menunggu'],
            ['Termometer 100 °C', 2, 'fajar.nugroho', 2, 4, 'menunggu'],
            ['Catu Daya DC', 2, 'gilang.mahendra', -4, -2, 'ditolak'],
        ] as $i => [$alat, $jumlah, $username, $pinjam, $kembali, $status]) {
            $guru = $this->guru->get($username);
            $rencana = today()->addWeekdays($kembali);
            $selesai = $status === 'dikembalikan';

            PeminjamanAlat::create([
                'kode_peminjaman' => sprintf('PJ-DEMO-%02d', $i + 1),
                'alat_id' => $this->alat[$alat]->id,
                'peminjam_type' => $guru ? 'guru' : 'siswa',
                'guru_id' => $guru?->id,
                'siswa_id' => $guru ? null : $this->cariSiswa($username)->id,
                'user_id' => $status === 'menunggu' ? null : $this->adminId,
                'jumlah_pinjam' => $jumlah,
                'tgl_pinjam' => today()->addWeekdays($pinjam),
                'tgl_kembali_rencana' => $rencana,
                'tgl_kembali_aktual' => $selesai ? $rencana->copy()->setTime(14, 0) : null,
                'status' => $status,
                'kondisi_pinjam' => 'Bagus',
                'kondisi_kembali' => $selesai ? 'Bagus' : null,
                'keperluan' => 'Tugas praktikum',
                'catatan_admin' => $status === 'ditolak' ? 'Alat sedang dipakai untuk praktikum kelas.' : null,
            ]);
        }

        // Alat yang ikut booking lab dan sudah dijanjikan
        $booking->first()->peminjamanAlats()->create([
            'kode_peminjaman' => 'PJ-DEMO-10',
            'alat_id' => $this->alat['Labu Ukur 250 ml']->id,
            'peminjam_type' => 'siswa',
            'siswa_id' => $booking->first()->siswa_id,
            'user_id' => $this->adminId,
            'jumlah_pinjam' => 4,
            'tgl_pinjam' => $booking->first()->tanggal,
            'tgl_kembali_rencana' => $booking->first()->tanggal,
            'status' => 'disetujui',
            'kondisi_pinjam' => 'Bagus',
            'keperluan' => 'Dipakai untuk booking lab ' . $booking->first()->kode_reservasi,
        ]);
    }

    private function cariSiswa(string $username): Siswa
    {
        return $this->siswa->flatten(1)->firstOrFail('username', $username);
    }

    /**
     * Hari kerja terdekat yang labnya masih kosong pada jam itu, menjauh dari hari ini.
     */
    private function tanggalKosong(int $hari, string $lab, string $mulai, string $selesai): string
    {
        while (ReservasiLab::findScheduleConflict($lab, $tanggal = Carbon::today()->addWeekdays($hari)->toDateString(), $mulai, $selesai)) {
            $hari += $hari < 0 ? -1 : 1;
        }

        return $tanggal;
    }
}
