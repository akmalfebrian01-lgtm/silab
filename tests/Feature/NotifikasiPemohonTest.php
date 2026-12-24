<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\Guru;
use App\Models\JadwalPraktikum;
use App\Models\PeminjamanAlat;
use App\Models\ReservasiLab;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class NotifikasiPemohonTest extends TestCase
{
    use RefreshDatabase;

    private Siswa $siswa;

    private Guru $guru;

    private User $admin;

    private Alat $alat;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse('2026-12-28 07:00', 'Asia/Jakarta'));
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->siswa = Siswa::create([
            'nis' => '1', 'nama' => 'Budi', 'username' => 'budi', 'password' => 'password',
            'gender' => 'Laki-laki', 'kelas' => 'X', 'telepon' => '08',
        ]);
        $this->guru = Guru::create([
            'nama' => 'Bu Rina', 'username' => 'rina', 'password' => 'password',
            'no_induk' => '1', 'status' => 'PNS', 'gender' => 'Perempuan', 'telepon' => '08',
        ]);
        $this->alat = Alat::create(['kode_alat' => 'A1', 'nama_alat' => 'Buret', 'jumlah' => 5, 'kondisi' => 'Bagus']);
    }

    private function booking(int $jumlahAlat = 0, string $mulai = '10:00', string $selesai = '11:00', string $lab = 'Laboratorium Kimia'): ReservasiLab
    {
        $this->actingAs($this->siswa, 'siswa')->post(route('siswa.reservasi.store'), [
            'judul' => 'Titrasi', 'lokasi' => $lab, 'tanggal' => '2026-12-29',
            'waktu_mulai' => $mulai, 'waktu_selesai' => $selesai,
            'alat' => $jumlahAlat ? [['alat_id' => $this->alat->id, 'jumlah' => $jumlahAlat]] : [],
        ])->assertSessionHasNoErrors();

        return ReservasiLab::latest('id')->firstOrFail();
    }

    private function bookingDisetujui(...$args): ReservasiLab
    {
        $reservasi = $this->booking(...$args);
        $this->sebagaiAdmin()->post(route('reservasi.approve', $reservasi->id))->assertSessionHas('success');

        return $reservasi->refresh();
    }

    private function sebagaiAdmin(): static
    {
        return $this->actingAs($this->admin, 'web');
    }

    private function pinjam(int $jumlah, string $mulai, string $kembali, string $role = 'siswa')
    {
        return $this->actingAs($this->$role, $role)->post(route("{$role}.peminjaman.store"), [
            'alat_id' => $this->alat->id, 'jumlah_pinjam' => $jumlah,
            'tgl_pinjam' => $mulai, 'tgl_kembali_rencana' => $kembali, 'keperluan' => 'Kelas',
        ]);
    }

    private function judulNotifikasi($user): array
    {
        return $user->notifications()->get()->map(fn ($n) => $n->data['judul'])->all();
    }

    public function test_booking_disetujui_dan_ditolak_memberi_tahu_pemohon(): void
    {
        $this->bookingDisetujui();
        $this->assertSame(['Booking lab disetujui'], $this->judulNotifikasi($this->siswa));
        $this->assertStringContainsString('Laboratorium Kimia', $this->siswa->notifications()->first()->data['pesan']);

        $kedua = $this->booking(0, '13:00', '14:00');
        $this->sebagaiAdmin()->post(route('reservasi.reject', $kedua->id), ['catatan_admin' => 'Lab dipakai ujian']);

        $this->assertEqualsCanonicalizing(['Booking lab disetujui', 'Booking lab ditolak'], $this->judulNotifikasi($this->siswa));
        $this->assertTrue($this->siswa->notifications()->get()->contains(fn ($n) => str_contains($n->data['pesan'], 'Lab dipakai ujian')));
        $this->assertSame(0, $this->guru->notifications()->count());
    }

    public function test_perubahan_dan_penghapusan_jadwal_memberi_tahu_pemohon(): void
    {
        $this->bookingDisetujui();
        $jadwal = JadwalPraktikum::firstOrFail();
        $this->siswa->notifications()->delete();

        // Jam sama dengan format berbeda, dan ganti judul: tidak perlu notifikasi
        $jadwal->update(['judul' => 'Judul baru', 'waktu_mulai' => '10:00:00']);
        $this->assertSame([], $this->judulNotifikasi($this->siswa));

        $jadwal->update(['waktu_mulai' => '13:00', 'waktu_selesai' => '14:00']);
        $this->assertSame(['Jadwal booking lab diubah'], $this->judulNotifikasi($this->siswa));

        $jadwal->delete();
        $this->assertContains('Booking lab dibatalkan', $this->judulNotifikasi($this->siswa));
    }

    public function test_peminjaman_alat_memberi_tahu_guru_dan_siswa(): void
    {
        $this->pinjam(1, '2026-12-28', '2026-12-28', 'guru');
        $this->sebagaiAdmin()->post(route('peminjaman.approve', PeminjamanAlat::latest('id')->value('id')))->assertSessionHas('success');
        $this->assertSame(['Peminjaman alat disetujui'], $this->judulNotifikasi($this->guru));

        $this->pinjam(1, '2026-12-28', '2026-12-28');
        $this->sebagaiAdmin()->post(route('peminjaman.reject', PeminjamanAlat::latest('id')->value('id')), ['catatan_admin' => 'Rusak']);
        $this->assertSame(['Peminjaman alat ditolak'], $this->judulNotifikasi($this->siswa));
    }

    public function test_lonceng_hanya_menampilkan_milik_sendiri_dan_bisa_ditandai_dibaca(): void
    {
        $this->getJson(route('notifikasi.index'))->assertUnauthorized();

        $reservasi = $this->booking();
        $this->sebagaiAdmin()->post(route('reservasi.reject', $reservasi->id), ['catatan_admin' => '<img src=x>']);
        $this->post('/logout');

        $this->actingAs($this->guru, 'guru')->getJson(route('notifikasi.index'))->assertJson(['count' => 0]);
        $this->postJson(route('notifikasi.dibaca'));
        $this->get('/guru/dashboard')->assertOk()->assertSee('Belum ada notifikasi');
        $this->post('/logout');

        $respons = $this->actingAs($this->siswa, 'siswa')->getJson(route('notifikasi.index'))->assertJson(['count' => 1]);
        $this->assertStringContainsString('&lt;img src=x&gt;', $respons->json('html'));
        $this->assertStringNotContainsString('<img', $respons->json('html'));
        $this->get(route('siswa.reservasi.index'))->assertOk()->assertSee('id="userNotifBell"', false)->assertSee('Booking lab ditolak');

        $this->postJson(route('notifikasi.dibaca'))->assertOk();
        $this->getJson(route('notifikasi.index'))->assertJson(['count' => 0]);
        $this->assertSame(1, $this->siswa->notifications()->count());
    }

    public function test_pinjam_biasa_tidak_mengambil_jatah_booking(): void
    {
        $this->bookingDisetujui(4);

        // Booking tanggal 29 memakai 4 dari 5
        $this->pinjam(2, '2026-12-28', '2026-12-30')->assertSessionHas('error');
        $this->pinjam(1, '2026-12-28', '2026-12-30')->assertSessionHas('success');
        $this->pinjam(5, '2026-12-28', '2026-12-28')->assertSessionHas('success');
        $this->pinjam(5, '2026-12-30', '2026-12-30', 'guru')->assertSessionHas('success');
    }

    public function test_admin_juga_tidak_bisa_memberikan_jatah_booking(): void
    {
        $this->pinjam(3, '2026-12-28', '2026-12-30');
        $pinjam = PeminjamanAlat::firstOrFail();
        $this->bookingDisetujui(4);

        $this->sebagaiAdmin()->getJson(route('admin.notifikasi.reservasi'))
            ->assertJsonPath('pinjam_items.0.stok', 1)
            ->assertJsonPath('pinjam_items.0.stok_cukup', false);
        $this->post(route('peminjaman.approve', $pinjam->id))->assertSessionHas('error');
        $this->assertSame('menunggu', $pinjam->fresh()->status);

        $catat = ['alat_id' => $this->alat->id, 'peminjam_type' => 'umum', 'nama_peminjam_luar' => 'Tamu',
            'tgl_pinjam' => '2026-12-28', 'tgl_kembali_rencana' => '2026-12-29', 'keperluan' => '-'];
        $this->post(route('peminjaman.store'), $catat + ['jumlah_pinjam' => 2])->assertSessionHas('error');
        $this->post(route('peminjaman.store'), $catat + ['jumlah_pinjam' => 1])->assertSessionHas('success');

        // Jatah booking masih utuh saat diserahkan
        $this->post(route('peminjaman.serahkan', PeminjamanAlat::whereNotNull('reservasi_lab_id')->value('id')))->assertSessionHas('success');
        $this->assertSame(0, $this->alat->fresh()->stok_tersedia);
    }

    public function test_booking_bergantian_jam_tidak_dihitung_dobel(): void
    {
        $this->bookingDisetujui(3, '08:00', '09:00');
        $this->bookingDisetujui(3, '10:00', '11:00');
        $this->assertSame(2, $this->alat->stokUntukPeriode('2026-12-28', '2026-12-30'));

        $this->bookingDisetujui(2, '10:30', '11:30', 'Laboratorium Fisika');
        $this->assertSame(0, $this->alat->stokUntukPeriode('2026-12-28', '2026-12-30'));

        // Setelah semua jamnya lewat, jatahnya lepas lagi
        $this->travelTo(Carbon::parse('2026-12-29 12:00', 'Asia/Jakarta'));
        $this->assertSame(5, $this->alat->stokUntukPeriode('2026-12-29', '2026-12-30'));
    }
}
