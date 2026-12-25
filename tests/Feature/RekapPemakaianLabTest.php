<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\JadwalPraktikum;
use App\Models\Kelas;
use App\Models\PresensiPraktikum;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use ZipArchive;

class RekapPemakaianLabTest extends TestCase
{
    use RefreshDatabase;

    private array $periode = ['bulan' => 12, 'tahun' => 2026];

    protected function setUp(): void
    {
        parent::setUp();

        $guru = Guru::create(['nama' => 'Rina', 'username' => 'rina', 'password' => 'password', 'no_induk' => '1',
            'status' => 'PNS', 'gender' => 'Perempuan', 'telepon' => '08']);
        $kelas = Kelas::create(['nama_kelas' => '10.1', 'tingkat' => '10', 'jurusan' => 'Umum']);
        $siswas = collect(['Budi', 'Sari', 'Dewi'])->map(fn($nama) => Siswa::create(['nis' => $nama, 'nama' => $nama,
            'username' => $nama, 'password' => 'password', 'gender' => 'Laki-laki', 'kelas' => '10.1', 'telepon' => '08']));

        // Status presensi tiap siswa pada masing-masing praktikum
        $praktikum = ['Sebagian' => ['Hadir', 'Hadir', 'Alpa'], 'Kosong' => ['Izin', 'Sakit', 'Alpa'], 'Belum' => []];
        foreach ($praktikum as $judul => $statuses) {
            $jadwal = JadwalPraktikum::create(['judul' => $judul, 'lokasi' => 'Laboratorium Kimia', 'tanggal' => '2026-12-21',
                'waktu_mulai' => '08:00', 'waktu_selesai' => '09:00', 'guru_id' => $guru->id, 'kelas_id' => $kelas->id]);
            foreach ($statuses as $i => $status) {
                PresensiPraktikum::create(['jadwal_praktikum_id' => $jadwal->id, 'siswa_id' => $siswas[$i]->id,
                    'guru_id' => $guru->id, 'tanggal' => '2026-12-21', 'status' => $status]);
            }
        }

        $this->actingAs(User::factory()->create(), 'web');
    }

    public function test_siswa_hadir_hanya_dihitung_dari_presensi(): void
    {
        $halaman = $this->get(route('rekap.index', $this->periode))->assertOk()->assertSee('Belum diisi');

        $this->assertSame(['Sebagian' => 2, 'Kosong' => 0, 'Belum' => null],
            collect($halaman->viewData('jadwals'))->pluck('siswa_hadir', 'judul')->all());
        $this->assertSame(2, $halaman->viewData('stats')['total_kehadiran']);
        // Jadwal tanpa deskripsi tidak diberi keterangan buatan
        $this->assertSame(['-'], collect($halaman->viewData('jadwals'))->pluck('deskripsi')->unique()->all());
    }

    public function test_ekspor_csv_sama_dengan_halaman_rekap(): void
    {
        $csv = $this->get(route('rekap.export', $this->periode + ['format' => 'csv']))->assertOk()->getContent();
        $baris = collect(explode("\n", $csv))->map(fn($b) => str_getcsv($b, ',', '"', ''));

        $this->assertSame(['Sebagian' => '2', 'Kosong' => '0', 'Belum' => 'Belum diisi'],
            $baris->filter(fn($b) => is_numeric($b[0]))->pluck(9, 8)->all());
        $this->assertSame('2', $baris->first(fn($b) => $b[0] === 'TOTAL')[9]);
    }

    public function test_ekspor_xlsx_sama_dengan_halaman_rekap(): void
    {
        $berkas = $this->get(route('rekap.export', $this->periode))->assertOk()->getFile()->getPathname();
        $zip = new ZipArchive();
        $zip->open($berkas);
        $xml = simplexml_load_string($zip->getFromName('xl/worksheets/sheet1.xml'));
        $zip->close();
        unlink($berkas);

        $hadir = [];
        foreach ($xml->sheetData->row as $row) {
            $sel = [];
            foreach ($row->c as $c) {
                $sel[$c['r']->__toString()[0]] = (string) ($c->v[0] ?? $c->is->t);
            }
            if (in_array($sel['I'] ?? '', ['Sebagian', 'Kosong', 'Belum'])) {
                $hadir[$sel['I']] = $sel['J'];
            }
        }

        $this->assertSame(['Sebagian' => '2', 'Kosong' => '0', 'Belum' => 'Belum diisi'], $hadir);
    }
}
