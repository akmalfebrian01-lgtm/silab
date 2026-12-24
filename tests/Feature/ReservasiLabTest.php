<?php

namespace Tests\Feature;

use App\Models\JadwalPraktikum;
use App\Models\ReservasiLab;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ReservasiLabTest extends TestCase
{
    use RefreshDatabase;

    private Siswa $siswa;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // 03:30 UTC = 10:30 WIB
        $this->travelTo(Carbon::parse('2026-12-28 03:30:00', 'UTC'));

        $this->admin = User::factory()->create();
        $this->siswa = Siswa::create([
            'nis' => '1', 'nama' => 'Siswa', 'username' => 'siswa', 'password' => 'password',
            'gender' => 'Laki-laki', 'kelas' => 'X', 'telepon' => '08',
        ]);
    }

    private function booking(string $tanggal, string $mulai, string $selesai)
    {
        return $this->actingAs($this->siswa, 'siswa')->post(route('siswa.reservasi.store'), [
            'judul' => 'Titrasi',
            'lokasi' => 'Laboratorium Kimia',
            'tanggal' => $tanggal,
            'waktu_mulai' => $mulai,
            'waktu_selesai' => $selesai,
        ]);
    }

    /** Booking yang sudah disetujui lewat alur asli, lengkap dengan jadwalnya. */
    private function bookingDisetujui(): ReservasiLab
    {
        $this->booking('2026-12-29', '08:00', '09:00')->assertSessionHasNoErrors();
        $reservasi = ReservasiLab::firstOrFail();
        $this->actingAs($this->admin, 'web')->post(route('reservasi.approve', $reservasi->id));

        $reservasi->refresh();
        $this->assertSame('disetujui', $reservasi->status);
        $this->assertNotNull($reservasi->jadwal_praktikum_id);

        return $reservasi;
    }

    public function test_timezone_aplikasi_wib(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));
        $this->assertSame('10:30', now()->format('H:i'));
    }

    public static function jamLewat(): array
    {
        return [
            'sudah lewat' => ['08:00', '09:00'],
            'sedang berjalan' => ['10:00', '11:00'],
            'tepat sekarang' => ['10:30', '11:30'],
        ];
    }

    #[DataProvider('jamLewat')]
    public function test_jam_lewat_hari_ini_ditolak(string $mulai, string $selesai): void
    {
        $this->booking('2026-12-28', $mulai, $selesai)->assertSessionHasErrors('waktu_mulai');
        $this->assertDatabaseCount('reservasi_labs', 0);
    }

    public function test_jam_berikutnya_hari_ini_diterima(): void
    {
        $this->booking('2026-12-28', '10:31', '11:30')->assertSessionHasNoErrors();
        $this->assertDatabaseCount('reservasi_labs', 1);
    }

    public function test_jam_pagi_di_hari_lain_diterima(): void
    {
        $this->booking('2026-12-29', '07:00', '08:00')->assertSessionHasNoErrors();
        $this->assertDatabaseCount('reservasi_labs', 1);
    }

    public function test_ubah_jadwal_ikut_mengubah_booking(): void
    {
        $reservasi = $this->bookingDisetujui();

        $this->put(route('jadwal.update', $reservasi->jadwal_praktikum_id), [
            'judul' => 'Optik',
            'lokasi' => 'Laboratorium Fisika',
            'tanggal' => '2026-12-30',
            'waktu_mulai' => '13:00',
            'waktu_selesai' => '14:30',
        ])->assertSessionHasNoErrors();

        $reservasi->refresh();
        $this->assertSame('Optik', $reservasi->judul);
        $this->assertSame('Laboratorium Fisika', $reservasi->lokasi);
        $this->assertSame('2026-12-30', $reservasi->tanggal->format('Y-m-d'));
        $this->assertStringStartsWith('13:00', $reservasi->waktu_mulai);
        $this->assertStringStartsWith('14:30', $reservasi->waktu_selesai);
        $this->assertSame('disetujui', $reservasi->status);
    }

    public function test_hapus_jadwal_membatalkan_booking_tanpa_menghapusnya(): void
    {
        $reservasi = $this->bookingDisetujui();

        $this->delete(route('jadwal.destroy', $reservasi->jadwal_praktikum_id))->assertRedirect(route('jadwal.index'));

        $this->assertDatabaseCount('jadwal_praktikums', 0);
        $reservasi->refresh();
        $this->assertSame('dibatalkan', $reservasi->status);
        $this->assertNull($reservasi->jadwal_praktikum_id);
        $this->assertStringContainsString('jadwal praktikumnya telah dihapus', $reservasi->catatan_admin);

        // SQLite tidak punya FIELD() milik MySQL yang dipakai halaman admin
        DB::connection()->getPdo()->sqliteCreateFunction(
            'FIELD',
            fn ($value, ...$list) => ($i = array_search($value, $list, true)) === false ? 0 : $i + 1
        );
        $this->get(route('reservasi.index', ['status' => 'dibatalkan']))
            ->assertOk()->assertSee($reservasi->kode_reservasi)->assertSee('DIBATALKAN');
    }

    public function test_lonceng_admin_menandai_jadwal_kosong_dan_bentrok(): void
    {
        $this->booking('2026-12-29', '08:00', '09:00')->assertSessionHasNoErrors();
        $this->actingAs($this->admin, 'web');

        // Script polling memuat kedua teks, jadi yang diperiksa hanya daftar dari server
        $daftar = fn () => str($this->get(route('jadwal.create'))->assertOk()->getContent())
            ->between('id="adminNotifList"', 'Kelola Semua Reservasi Lab')->toString();

        $this->getJson(route('admin.notifikasi.reservasi'))->assertJsonPath('items.0.has_conflict', false);
        $this->assertStringContainsString('Jadwal kosong', $daftar());
        $this->assertStringNotContainsString('Bentrok', $daftar());

        JadwalPraktikum::create([
            'judul' => 'Resmi', 'lokasi' => 'Laboratorium Kimia', 'tanggal' => '2026-12-29',
            'waktu_mulai' => '08:30', 'waktu_selesai' => '10:00',
        ]);

        $this->getJson(route('admin.notifikasi.reservasi'))->assertJsonPath('items.0.has_conflict', true);
        $this->assertStringContainsString('Bentrok dengan jadwal lain', $daftar());
        $this->assertStringNotContainsString('Jadwal kosong', $daftar());
    }

    public function test_jadwal_lain_tidak_memengaruhi_booking(): void
    {
        $reservasi = $this->bookingDisetujui();
        $lain = JadwalPraktikum::create([
            'judul' => 'Lain', 'lokasi' => 'Laboratorium Biologi', 'tanggal' => '2026-12-29',
            'waktu_mulai' => '08:00', 'waktu_selesai' => '09:00',
        ]);

        $lain->update(['judul' => 'Diubah']);
        $lain->delete();

        $reservasi->refresh();
        $this->assertSame('Titrasi', $reservasi->judul);
        $this->assertSame('disetujui', $reservasi->status);
    }
}
