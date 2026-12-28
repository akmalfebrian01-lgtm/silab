<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Alat;
use App\Models\Bahan;
use App\Models\Guru;
use App\Models\JadwalPraktikum;
use App\Models\LaporanKerusakan;
use App\Models\MataPelajaran;
use App\Models\NilaiPraktikum;
use App\Models\PeminjamanAlat;
use App\Models\PresensiPraktikum;
use App\Models\ReservasiLab;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Perbaikan dari temuan pengujian black box.
 */
class PerbaikanBlackBoxTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Guru $guru;

    private Siswa $siswa;

    private Alat $alat;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse('2026-12-28 07:00', 'Asia/Jakarta'));
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->guru = Guru::create([
            'no_induk' => 'G1', 'nama' => 'Guru Satu', 'username' => 'guru1', 'password' => 'password',
            'gender' => 'Perempuan', 'telepon' => '08', 'status' => 'PNS',
        ]);
        $this->guru->forceFill(['status_akun' => 'disetujui'])->save();
        $this->siswa = Siswa::create([
            'nis' => '1', 'nama' => 'Budi', 'username' => 'budi', 'password' => 'password',
            'gender' => 'Laki-laki', 'kelas' => '10.1', 'telepon' => '08',
        ]);
        $this->alat = Alat::create(['kode_alat' => 'A1', 'nama_alat' => 'Buret', 'jumlah' => 20, 'kondisi' => 'Bagus']);

        // SQLite tidak punya FIELD() milik MySQL yang dipakai halaman admin
        DB::connection()->getPdo()->sqliteCreateFunction(
            'FIELD',
            fn ($value, ...$list) => ($i = array_search($value, $list, true)) === false ? 0 : $i + 1
        );
    }

    private function pinjam(string $status, string $kode = 'P1'): PeminjamanAlat
    {
        return PeminjamanAlat::create([
            'kode_peminjaman' => $kode, 'alat_id' => $this->alat->id, 'peminjam_type' => 'siswa', 'siswa_id' => $this->siswa->id,
            'jumlah_pinjam' => 2, 'tgl_pinjam' => '2026-12-28', 'tgl_kembali_rencana' => '2026-12-29',
            'status' => $status, 'keperluan' => 'Praktikum',
        ]);
    }

    private function laporan(): LaporanKerusakan
    {
        return LaporanKerusakan::create([
            'kode_laporan' => 'TR-1', 'alat_id' => $this->alat->id, 'pelapor_type' => 'guru', 'guru_id' => $this->guru->id,
            'deskripsi_kerusakan' => 'Retak', 'tingkat_urgensi' => 'Sedang', 'status' => 'menunggu',
        ]);
    }

    private function booking(string $kode, string $tanggal, string $mulai = '10:00', string $selesai = '11:00', string $status = 'menunggu'): ReservasiLab
    {
        return ReservasiLab::create([
            'kode_reservasi' => $kode, 'pemohon_type' => 'siswa', 'siswa_id' => $this->siswa->id, 'judul' => 'Titrasi',
            'lokasi' => 'Laboratorium Kimia', 'tanggal' => $tanggal, 'waktu_mulai' => $mulai, 'waktu_selesai' => $selesai, 'status' => $status,
        ]);
    }

    public function test_hanya_admin_yang_bisa_menghapus_laporan_kerusakan(): void
    {
        $laporan = $this->laporan();

        $this->actingAs($this->siswa, 'siswa')->delete('/siswa/kerusakan/' . $laporan->id)->assertNotFound();
        $this->post('/logout');
        $this->actingAs($this->guru, 'guru')->delete('/guru/kerusakan/' . $laporan->id)->assertNotFound();
        $this->post('/logout');
        $this->assertModelExists($laporan);

        $this->actingAs($this->admin, 'web')->delete('/kerusakan/' . $laporan->id)->assertSessionHas('success');
        $this->assertModelMissing($laporan);
    }

    public function test_alat_yang_punya_riwayat_tidak_bisa_dihapus(): void
    {
        $this->actingAs($this->admin, 'web');

        $pinjam = $this->pinjam('dikembalikan');
        $this->delete(route('alat.destroy', $this->alat))->assertSessionHas('error');
        $this->assertModelExists($this->alat);
        $this->assertModelExists($pinjam);

        $pinjam->delete();
        $laporan = $this->laporan();
        $this->delete(route('alat.destroy', $this->alat))->assertSessionHas('error');
        $this->assertModelExists($laporan);

        $laporan->delete();
        $this->delete(route('alat.destroy', $this->alat))->assertSessionHas('success');
        $this->assertModelMissing($this->alat);
    }

    public function test_pengembalian_hanya_diproses_sekali(): void
    {
        $this->actingAs($this->admin, 'web');
        $pinjam = $this->pinjam('dipinjam');

        $this->post(route('peminjaman.kembalikan', $pinjam->id), ['kondisi_kembali' => 'Rusak'])->assertSessionHas('success');
        $this->assertSame(18, (int) $this->alat->fresh()->jumlah);

        $this->post(route('peminjaman.kembalikan', $pinjam->id), ['kondisi_kembali' => 'Hilang'])->assertSessionHas('error');
        $this->assertSame(18, (int) $this->alat->fresh()->jumlah);
        $this->assertSame('Rusak', $pinjam->fresh()->kondisi_kembali);
    }

    #[DataProvider('statusBelumDipinjam')]
    public function test_alat_yang_belum_dipinjam_tidak_bisa_dikembalikan(string $status): void
    {
        $pinjam = $this->pinjam($status);

        $this->actingAs($this->admin, 'web')
            ->post(route('peminjaman.kembalikan', $pinjam->id), ['kondisi_kembali' => 'Rusak'])
            ->assertSessionHas('error');

        $this->assertSame($status, $pinjam->fresh()->status);
        $this->assertSame(20, (int) $this->alat->fresh()->jumlah);
    }

    public static function statusBelumDipinjam(): array
    {
        return [['menunggu'], ['disetujui'], ['ditolak']];
    }

    public function test_peminjaman_terlambat_tetap_bisa_dikembalikan(): void
    {
        $pinjam = $this->pinjam('terlambat');

        $this->actingAs($this->admin, 'web')
            ->post(route('peminjaman.kembalikan', $pinjam->id), ['kondisi_kembali' => 'Bagus'])
            ->assertSessionHas('success');

        $this->assertSame('dikembalikan', $pinjam->fresh()->status);
        $this->assertSame(20, (int) $this->alat->fresh()->jumlah);
    }

    public function test_rusak_total_hanya_mengurangi_stok_sekali(): void
    {
        $laporan = $this->laporan();
        $isian = ['status' => 'dihapus_inventaris', 'tindakan_petugas' => 'Dibuang'];

        $this->actingAs($this->admin, 'web');
        $this->post(route('kerusakan.updateStatus', $laporan->id), $isian)->assertSessionHas('success');
        $this->post(route('kerusakan.updateStatus', $laporan->id), $isian)->assertSessionHas('success');

        $this->assertSame(19, (int) $this->alat->fresh()->jumlah);
    }

    public function test_booking_yang_waktunya_lewat_hanya_bisa_ditolak(): void
    {
        $this->actingAs($this->admin, 'web');
        $kemarin = $this->booking('RSV-1', '2026-12-27');
        $tadiPagi = $this->booking('RSV-2', '2026-12-28', '06:00', '08:00');
        $nanti = $this->booking('RSV-3', '2026-12-28', '09:00', '10:00');

        foreach ([$kemarin, $tadiPagi] as $lewat) {
            $this->post(route('reservasi.approve', $lewat->id))->assertSessionHas('error');
            $this->assertSame('menunggu', $lewat->fresh()->status);
        }
        $this->assertSame(0, JadwalPraktikum::count());

        $halaman = $this->get(route('reservasi.index'))->assertOk();
        $this->assertSame(2, substr_count($halaman->getContent(), 'Waktu Sudah Lewat'));
        $lewat = collect($this->getJson(route('admin.notifikasi.reservasi'))->json('items'))->pluck('sudah_lewat', 'kode');
        $this->assertEquals(['RSV-1' => true, 'RSV-2' => true, 'RSV-3' => false], $lewat->all());

        $this->post(route('reservasi.reject', $kemarin->id))->assertSessionHas('success');
        $this->assertSame('ditolak', $kemarin->fresh()->status);
        $this->post(route('reservasi.approve', $nanti->id))->assertSessionHas('success');
        $this->assertSame('disetujui', $nanti->fresh()->status);
    }

    public function test_booking_menunggu_tampil_paling_atas(): void
    {
        $this->booking('RSV-MENUNGGU', '2026-12-30');
        $this->travel(1)->minutes();
        $this->booking('RSV-DITOLAK', '2026-12-30', status: 'ditolak');

        // data-order="[]" mencegah DataTables mengurutkan ulang menurut kode
        $this->actingAs($this->admin, 'web')->get(route('reservasi.index'))->assertOk()
            ->assertSee('data-order="[]"', false)
            ->assertSeeInOrder(['Daftar Permohonan Booking Lab', 'RSV-MENUNGGU', 'RSV-DITOLAK']);
    }

    public function test_kehadiran_siswa_tanpa_presensi_bukan_seratus_persen(): void
    {
        $this->actingAs($this->siswa, 'siswa');
        $this->get(route('siswa.nilai.index'))->assertOk()->assertSee('Belum ada data')->assertDontSee('100%</h4>', false);

        foreach (['Hadir', 'Alpa'] as $i => $status) {
            $jadwal = JadwalPraktikum::create([
                'judul' => "Sesi {$i}", 'lokasi' => 'Laboratorium Kimia', 'tanggal' => '2026-12-2' . $i,
                'waktu_mulai' => '08:00', 'waktu_selesai' => '09:00',
            ]);
            PresensiPraktikum::create(['jadwal_praktikum_id' => $jadwal->id, 'tanggal' => $jadwal->tanggal, 'siswa_id' => $this->siswa->id, 'status' => $status]);
        }
        $this->get(route('siswa.nilai.index'))->assertSee('50%</h4>', false)->assertDontSee('Belum ada data');
    }

    public function test_format_laporan_salah_menampilkan_pesan(): void
    {
        $mapel = MataPelajaran::create(['kode_mapel' => 'KIM', 'nama_mapel' => 'Kimia']);
        $nilai = NilaiPraktikum::create([
            'siswa_id' => $this->siswa->id, 'guru_id' => $this->guru->id, 'mata_pelajaran_id' => $mapel->id,
            'topik_praktikum' => 'Titrasi',
        ]);

        $this->actingAs($this->siswa, 'siswa')->from(route('siswa.nilai.index'))->followingRedirects()
            ->post(route('siswa.laporan.upload', $nilai->id), ['file_laporan' => UploadedFile::fake()->create('salah.txt', 5, 'text/plain')])
            ->assertOk()->assertSee('Format file laporan harus PDF, DOC, atau DOCX.');
        $this->assertNull($nilai->fresh()->file_laporan);
    }

    public function test_semua_langkah_peminjaman_masuk_log_aktivitas(): void
    {
        $isian = [
            'alat_id' => $this->alat->id, 'jumlah_pinjam' => 1, 'tgl_pinjam' => '2026-12-28',
            'tgl_kembali_rencana' => '2026-12-29', 'keperluan' => 'Praktikum',
        ];
        $this->actingAs($this->siswa, 'siswa')->post(route('siswa.peminjaman.store'), $isian)->assertSessionHas('success');
        $this->post('/logout');
        $this->actingAs($this->guru, 'guru')->post(route('guru.peminjaman.store'), $isian)->assertSessionHas('success');
        $this->post('/logout');
        [$satu, $dua] = PeminjamanAlat::orderBy('id')->get()->all();

        $this->actingAs($this->admin, 'web');
        $this->post(route('peminjaman.approve', $satu->id));
        $this->post(route('peminjaman.reject', $dua->id), ['catatan_admin' => 'Penuh']);
        $this->post(route('peminjaman.kembalikan', $satu->id), ['kondisi_kembali' => 'Bagus']);
        $this->post(route('peminjaman.serahkan', $this->pinjam('disetujui')->id));
        $this->post(route('peminjaman.store'), $isian + ['peminjam_type' => 'umum', 'nama_peminjam_luar' => 'Tamu'])->assertSessionHas('success');

        $aksi = ActivityLog::where('action', 'like', '%Alat')->orderBy('id')->get(['user_type', 'action'])
            ->map(fn ($log) => "{$log->user_type}: {$log->action}")->all();
        $this->assertSame([
            'siswa: Ajukan Peminjaman Alat', 'guru: Ajukan Peminjaman Alat', 'admin: Setujui Peminjaman Alat',
            'admin: Tolak Peminjaman Alat', 'admin: Pengembalian Alat', 'admin: Serahkan Alat', 'admin: Catat Peminjaman Alat',
        ], $aksi);
        $this->assertStringContainsString('Buret (1 unit) oleh Budi', ActivityLog::where('action', 'Setujui Peminjaman Alat')->value('description'));
    }

    public function test_alamat_tanpa_halaman_menampilkan_404(): void
    {
        $this->actingAs($this->admin, 'web');
        foreach (['/guru/1', '/siswa/1', '/kelas/1', '/mapel/1', '/alat/1', '/bahan/1', '/modul/1', '/kerusakan/1', '/peminjaman/1/edit', '/nilai/1/edit'] as $alamat) {
            $this->assertSame(404, $this->get($alamat)->status(), $alamat);
        }
        $this->post('/logout');

        $this->actingAs($this->guru, 'guru')->get('/guru/modul/1')->assertNotFound();
        $this->post('/logout');
        $this->actingAs($this->siswa, 'siswa')->get('/siswa/kerusakan/1/edit')->assertNotFound();
    }

    public function test_hanya_bahan_dalam_30_hari_yang_ditandai_hampir_kadaluarsa(): void
    {
        foreach (['2026-12-27' => 'Expired', '2027-01-27' => 'Segera Expired', '2027-01-28' => null, '2028-02-24' => null] as $tanggal => $label) {
            $badge = (new Bahan(['tgl_kadaluarsa' => $tanggal]))->status_kadaluarsa_badge;
            $label ? $this->assertStringContainsString("</i> {$label} (", $badge) : $this->assertStringNotContainsString('Expired', $badge);
        }
    }

    public function test_pesan_error_booking_tidak_hilang_disela_permintaan_latar_belakang(): void
    {
        $this->actingAs($this->siswa, 'siswa')->from(route('siswa.reservasi.create'))->post(route('siswa.reservasi.store'), [
            'judul' => 'Judul Saya', 'lokasi' => 'Laboratorium Kimia', 'tanggal' => '2026-12-28', 'waktu_mulai' => '06:00', 'waktu_selesai' => '08:00',
        ])->assertRedirect(route('siswa.reservasi.create'));

        $this->getJson(route('reservasi.cekJadwal', ['lokasi' => 'Laboratorium Kimia', 'tanggal' => '2026-12-28']))->assertOk();
        $this->getJson(route('notifikasi.index'))->assertOk();

        $this->get(route('siswa.reservasi.create'))->assertSee('Waktu mulai sudah lewat')->assertSee('Judul Saya');
        $this->get(route('siswa.reservasi.create'))->assertDontSee('Waktu mulai sudah lewat');
    }
}
