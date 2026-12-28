<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\Guru;
use App\Models\JadwalPraktikum;
use App\Models\NilaiPraktikum;
use App\Models\PeminjamanAlat;
use App\Models\ReservasiLab;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * Pengujian white box: setiap cabang pada fungsi inti dilewati, jalur benar maupun jalur salah.
 */
class WhiteBoxTest extends TestCase
{
    use RefreshDatabase;

    private const KIMIA = 'Laboratorium Kimia';

    private User $admin;

    private Guru $guru;

    private Siswa $siswa;

    private Alat $buret;

    private int $urut = 0;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse('2026-12-28 07:00', 'Asia/Jakarta'));
        $this->admin = User::factory()->create(['name' => 'laboran', 'email' => 'laboran@silab.test', 'password' => 'rahasia123']);
        $this->guru = Guru::create([
            'no_induk' => 'G1', 'nama' => 'Guru Satu', 'username' => 'guru1', 'password' => 'rahasia123',
            'gender' => 'Perempuan', 'telepon' => '08', 'status' => 'PNS',
        ]);
        $this->guru->forceFill(['status_akun' => 'disetujui'])->save();
        $this->siswa = Siswa::create([
            'nis' => '1001', 'nama' => 'Budi', 'username' => 'budi', 'password' => 'rahasia123',
            'gender' => 'Laki-laki', 'kelas' => '10.1', 'telepon' => '08',
        ]);
        $this->buret = Alat::create(['kode_alat' => 'A1', 'nama_alat' => 'Buret', 'jumlah' => 5, 'kondisi' => 'Bagus']);
    }

    private function jadwal(string $mulai, string $selesai, string $lab = self::KIMIA): JadwalPraktikum
    {
        return JadwalPraktikum::create([
            'judul' => 'Titrasi', 'lokasi' => $lab, 'tanggal' => '2026-12-29', 'waktu_mulai' => $mulai, 'waktu_selesai' => $selesai,
        ]);
    }

    private function reservasi(string $mulai = '10:00', string $selesai = '11:00', string $status = 'menunggu', string $tanggal = '2026-12-29'): ReservasiLab
    {
        return ReservasiLab::create([
            'kode_reservasi' => 'RSV-' . ++$this->urut, 'pemohon_type' => 'siswa', 'siswa_id' => $this->siswa->id, 'judul' => 'Titrasi',
            'lokasi' => self::KIMIA, 'tanggal' => $tanggal, 'waktu_mulai' => $mulai, 'waktu_selesai' => $selesai, 'status' => $status,
        ]);
    }

    private function pinjam(string $status, int $jumlah, ?ReservasiLab $booking = null, string $mulai = '2026-12-28', string $kembali = '2026-12-29'): PeminjamanAlat
    {
        return PeminjamanAlat::create([
            'kode_peminjaman' => 'PJ-' . ++$this->urut, 'alat_id' => $this->buret->id, 'reservasi_lab_id' => $booking?->id,
            'peminjam_type' => 'siswa', 'siswa_id' => $this->siswa->id, 'jumlah_pinjam' => $jumlah,
            'tgl_pinjam' => $booking ? $booking->tanggal : $mulai, 'tgl_kembali_rencana' => $booking ? $booking->tanggal : $kembali,
            'status' => $status, 'keperluan' => 'Praktikum',
        ]);
    }

    private function masuk(string $akun, string $password = 'rahasia123')
    {
        return $this->post('/login', ['login_id' => $akun, 'password' => $password]);
    }

    public function test_01_login(): void
    {
        foreach (['laboran@silab.test' => 'dashboard', 'laboran' => 'dashboard', 'guru1' => 'guru.dashboard', 'G1' => 'guru.dashboard', 'budi' => 'siswa.dashboard', '1001' => 'siswa.dashboard'] as $akun => $tujuan) {
            $this->masuk((string) $akun)->assertRedirect(route($tujuan));
            $this->post('/logout');
        }

        $salah = 'Username/NIP/NIS atau Password yang Anda masukkan salah.';
        foreach (['laboran', 'guru1', 'budi', 'tidak.ada'] as $akun) {
            $this->masuk($akun, 'keliru')->assertSessionHasErrors(['login_id' => $salah]);
        }

        $this->guru->forceFill(['status_akun' => 'menunggu'])->save();
        $this->masuk('guru1')->assertSessionHasErrors(['login_id' => 'Akun guru Anda masih menunggu persetujuan Admin.']);
        $this->masuk('guru1', 'keliru')->assertSessionHasErrors(['login_id' => $salah]);
        $this->assertGuest('web');
        $this->assertGuest('guru');
        $this->assertGuest('siswa');
    }

    public function test_02_login_ditahan_setelah_lima_kali_gagal(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->masuk('budi', 'keliru');
        }

        $this->masuk('budi')->assertSessionHasErrors('login_id');
        $this->assertGuest('siswa');

        $this->travel(61)->seconds();
        $this->masuk('budi')->assertRedirect(route('siswa.dashboard'));
    }

    public function test_03_setujui_akun_guru(): void
    {
        $this->guru->forceFill(['status_akun' => 'menunggu'])->save();
        $this->actingAs($this->admin, 'web');

        $this->post(route('guru.approve', $this->guru))->assertSessionHas('success');
        $this->assertSame('disetujui', $this->guru->fresh()->status_akun);
        $this->post(route('guru.approve', $this->guru))->assertSessionHas('error');
    }

    public function test_04_hitung_nilai_akhir(): void
    {
        $this->assertEquals(85.75, NilaiPraktikum::hitungNilaiAkhir(80, 90, 85));
        $this->assertEquals(100, NilaiPraktikum::hitungNilaiAkhir(100, 100, 100));
        $this->assertEquals(0, NilaiPraktikum::hitungNilaiAkhir(0, 0, 0));

        // Nilai di luar 0-100 ditahan validasi sebelum sampai ke rumus
        foreach ([120, -1] as $nilai) {
            $this->actingAs($this->admin, 'web')->post(route('nilai.store'), [
                'siswa_id' => $this->siswa->id, 'topik_praktikum' => 'Titrasi',
                'nilai_pretest' => $nilai, 'nilai_keterampilan' => 90, 'nilai_laporan' => 85,
            ])->assertSessionHasErrors('nilai_pretest');
        }
        $this->assertSame(0, NilaiPraktikum::count());
    }

    public function test_05_tentukan_predikat(): void
    {
        foreach ([[100, 'A'], [85, 'A'], [84.99, 'B'], [75, 'B'], [74.99, 'C'], [60, 'C'], [59.99, 'D'], [0, 'D']] as [$nilai, $predikat]) {
            $this->assertSame($predikat, NilaiPraktikum::tentukanPredikat($nilai), "nilai {$nilai}");
        }
    }

    public function test_06_find_schedule_conflict(): void
    {
        $jadwal = $this->jadwal('08:00', '09:30');
        $booking = $this->reservasi('13:00', '14:00');
        $cek = fn (string $mulai, string $selesai, string $lab = self::KIMIA, string $tanggal = '2026-12-29', ...$lain) => ReservasiLab::findScheduleConflict($lab, $tanggal, $mulai, $selesai, ...$lain);

        $this->assertNull($cek('10:00', '11:00'));
        $this->assertNull($cek('09:30', '10:30'), 'jam bersambung');
        $this->assertNull($cek('08:00', '09:30', 'Laboratorium Fisika'));
        $this->assertNull($cek('08:00', '09:30', self::KIMIA, '2026-12-30'));

        $this->assertSame('jadwal', $cek('09:00', '10:00')['source']);
        $this->assertSame('jadwal', $cek('08:30', '09:00')['source']);
        $this->assertSame('reservasi', $cek('13:30', '14:30')['source']);

        $this->assertNull($cek('08:00', '09:30', excludeJadwalId: $jadwal->id));
        $this->assertNull($cek('13:00', '14:00', excludeReservasiId: $booking->id));
        $this->assertNull($cek('13:00', '14:00', checkPendingReservasi: false));
    }

    public function test_07_ajukan_booking(): void
    {
        $this->jadwal('08:00', '09:30');
        $ajukan = fn (array $isi = []) => $this->actingAs($this->siswa, 'siswa')->post(route('siswa.reservasi.store'), $isi + [
            'judul' => 'Titrasi', 'lokasi' => self::KIMIA, 'tanggal' => '2026-12-29', 'waktu_mulai' => '10:00', 'waktu_selesai' => '11:00',
        ]);

        $ajukan(['waktu_mulai' => '11:00', 'waktu_selesai' => '10:00'])->assertSessionHasErrors('waktu_selesai');
        $ajukan(['tanggal' => '2026-12-28', 'waktu_mulai' => '06:00', 'waktu_selesai' => '08:00'])->assertSessionHasErrors('waktu_mulai');
        $ajukan(['waktu_mulai' => '09:00', 'waktu_selesai' => '10:00'])->assertSessionHasErrors('waktu_mulai');
        $ajukan(['alat' => [['alat_id' => $this->buret->id, 'jumlah' => 6]]])->assertSessionHasErrors('alat');
        $this->assertSame([0, 0], [ReservasiLab::count(), PeminjamanAlat::count()]);

        $ajukan()->assertSessionHasNoErrors();
        $ajukan(['waktu_mulai' => '13:00', 'waktu_selesai' => '14:00', 'alat' => [['alat_id' => $this->buret->id, 'jumlah' => 5]]])->assertSessionHasNoErrors();
        $this->assertSame([2, 1], [ReservasiLab::where('status', 'menunggu')->count(), PeminjamanAlat::where('status', 'menunggu')->count()]);
    }

    public function test_08_setujui_booking(): void
    {
        $this->actingAs($this->admin, 'web');
        $setujui = fn (ReservasiLab $r) => $this->post(route('reservasi.approve', $r->id));

        $booking = $this->reservasi();
        $alat = $this->pinjam('menunggu', 2, $booking);
        $setujui($booking)->assertSessionHas('success');
        $this->assertSame(['disetujui', 'disetujui', 1], [$booking->fresh()->status, $alat->fresh()->status, JadwalPraktikum::count()]);

        $setujui($booking)->assertSessionHas('error', fn ($pesan) => str_contains($pesan, 'sudah diproses'));
        $setujui($this->reservasi(tanggal: '2026-12-27'))->assertSessionHas('error', fn ($pesan) => str_contains($pesan, 'sudah lewat'));
        $setujui($this->reservasi('10:30', '11:30'))->assertSessionHas('error', fn ($pesan) => str_contains($pesan, 'sudah terisi'));
        $kurang = $this->reservasi('13:00', '14:00');
        $this->pinjam('menunggu', 6, $kurang);
        $setujui($kurang)->assertSessionHas('error', fn ($pesan) => str_contains($pesan, 'stok alat kurang'));
        $this->assertSame(1, JadwalPraktikum::count());
    }

    public function test_09_stok_untuk_booking(): void
    {
        $sisa = fn (string $mulai, string $selesai, string $tanggal = '2026-12-29') => $this->buret->stokUntukBooking($tanggal, $mulai, $selesai);

        $this->assertSame(5, $sisa('10:00', '11:00'));
        $this->pinjam('disetujui', 3, $this->reservasi(status: 'disetujui'));
        $this->assertSame(5, $sisa('11:00', '12:00'), 'jam berbeda');
        $this->assertSame(2, $sisa('10:30', '11:30'), 'jam bertumpuk');

        $biasa = $this->pinjam('dipinjam', 1);
        $this->assertSame(1, $sisa('10:30', '11:30'), 'ditambah peminjaman biasa');
        $this->assertSame(5, $sisa('10:00', '11:00', '2026-12-30'), 'setelah tanggal kembali');

        $biasa->update(['status' => 'terlambat', 'tgl_pinjam' => '2026-12-20', 'tgl_kembali_rencana' => '2026-12-27']);
        $this->assertSame(4, $sisa('10:00', '11:00', '2026-12-30'), 'terlambat dianggap belum tersedia');
        $biasa->update(['jumlah_pinjam' => 9]);
        $this->assertSame(0, $sisa('10:00', '11:00', '2026-12-30'), 'tidak pernah minus');
    }

    public function test_10_stok_untuk_periode(): void
    {
        $this->assertSame(5, $this->buret->stokUntukPeriode('2026-12-28', '2026-12-29'));

        $this->pinjam('disetujui', 3, $this->reservasi(status: 'disetujui'));
        $this->assertSame(2, $this->buret->stokUntukPeriode('2026-12-28', '2026-12-29'), 'dikurangi jatah booking');
        $this->assertSame(5, $this->buret->stokUntukPeriode('2026-12-30', '2026-12-31'), 'di luar tanggal booking');

        $this->pinjam('disetujui', 2, $this->reservasi('13:00', '14:00', 'disetujui'));
        $this->assertSame(2, $this->buret->stokUntukPeriode('2026-12-28', '2026-12-29'), 'jam bergantian memakai alat yang sama');
        $this->pinjam('disetujui', 1, $this->reservasi('10:30', '11:30', 'disetujui'));
        $this->assertSame(1, $this->buret->stokUntukPeriode('2026-12-28', '2026-12-29'), 'jam bertumpuk dijumlahkan');

        $this->travelTo(Carbon::parse('2026-12-29 15:00', 'Asia/Jakarta'));
        $this->assertSame(5, $this->buret->stokUntukPeriode('2026-12-29', '2026-12-29'), 'booking sudah selesai');
    }

    public function test_11_pengembalian_alat(): void
    {
        $this->actingAs($this->admin, 'web');
        $kembalikan = fn (PeminjamanAlat $p, string $kondisi) => $this->post(route('peminjaman.kembalikan', $p->id), ['kondisi_kembali' => $kondisi]);
        $stok = fn () => (int) $this->buret->fresh()->jumlah;

        $kembalikan($this->pinjam('dipinjam', 1), 'Bagus')->assertSessionHas('success');
        $this->assertSame(5, $stok());
        $rusak = $this->pinjam('dipinjam', 2);
        $kembalikan($rusak, 'Rusak')->assertSessionHas('success');
        $this->assertSame(3, $stok());
        $kembalikan($this->pinjam('terlambat', 1), 'Hilang')->assertSessionHas('success');
        $this->assertSame(2, $stok());

        $kembalikan($rusak, 'Rusak')->assertSessionHas('error');
        $kembalikan($this->pinjam('menunggu', 1), 'Rusak')->assertSessionHas('error');
        $kembalikan($this->pinjam('dipinjam', 1), 'Meledak')->assertSessionHasErrors('kondisi_kembali');
        $this->assertSame(2, $stok());
    }

    public function test_12_hapus_alat(): void
    {
        $this->actingAs($this->admin, 'web');
        $pinjam = $this->pinjam('dipinjam', 1);

        $this->delete(route('alat.destroy', $this->buret))->assertSessionHas('error');
        $this->assertModelExists($pinjam);

        $baru = Alat::create(['kode_alat' => 'A2', 'nama_alat' => 'Pipet', 'jumlah' => 1, 'kondisi' => 'Bagus']);
        $this->delete(route('alat.destroy', $baru))->assertSessionHas('success');
        $this->assertModelMissing($baru);
    }
}
