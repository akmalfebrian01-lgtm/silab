<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\Guru;
use App\Models\JadwalPraktikum;
use App\Models\ReservasiLab;
use App\Models\Siswa;
use App\Models\User;
use Database\Seeders\DataDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DataDemoSeederTest extends TestCase
{
    use RefreshDatabase;

    private const JUMLAH = ['guru' => 5, 'siswas' => 30, 'kelas' => 6, 'mata_pelajarans' => 5, 'alats' => 15, 'bahans' => 10,
        'reservasi_labs' => 8, 'peminjaman_alats' => 10, 'presensi_praktikums' => 60, 'notifications' => 5];

    private function cekJumlah(int $jadwal): void
    {
        foreach (self::JUMLAH + ['jadwal_praktikums' => $jadwal] as $tabel => $jumlah) {
            $this->assertDatabaseCount($tabel, $jumlah);
        }
    }

    public function test_dijalankan_dua_kali_tidak_dobel_dan_data_lama_utuh(): void
    {
        // Jadwal lama di jam yang sama dengan salah satu jadwal demo
        $lama = JadwalPraktikum::create(['judul' => 'Lama', 'lokasi' => 'Laboratorium Kimia', 'waktu_mulai' => '08:00',
            'waktu_selesai' => '10:00', 'tanggal' => today()->addWeekdays(1)->toDateString()]);
        $isiLama = $lama->fresh()->getAttributes();

        $this->seed(DataDemoSeeder::class);
        $this->cekJumlah(22);
        $this->assertSame(['Perempuan', 'Laki-laki', 'Laki-laki'], array_map(fn ($u) => Siswa::where('username', $u)->value('gender'), ['intan.permata', 'i.made.wirawan', 'michael.simanjuntak']));
        $this->travel(3)->days();
        $this->seed(DataDemoSeeder::class);
        $this->cekJumlah(22);

        $this->assertSame($isiLama, $lama->fresh()->getAttributes());
    }

    public function test_jadwal_dan_booking_aktif_tidak_bentrok_dan_stok_cukup(): void
    {
        $this->seed(DataDemoSeeder::class);

        foreach (JadwalPraktikum::all() as $j) {
            $this->assertNull(ReservasiLab::findScheduleConflict($j->lokasi, $j->tanggal->toDateString(), $j->waktu_mulai, $j->waktu_selesai, $j->id));
            $this->assertFalse($j->tanggal->isWeekend());
        }
        foreach (Alat::all() as $alat) {
            $this->assertGreaterThanOrEqual(0, $alat->jumlah - $alat->jumlah_dipinjam);
        }
        $this->assertSame(0, DB::table('nilai_praktikums')->where('nilai_akhir', '>', 100)->count());
    }

    public function test_akun_demo_bisa_login_dan_halaman_terbuka(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->seed(DataDemoSeeder::class);

        $this->post('/login', ['login_id' => 'ratna.wulandari', 'password' => DataDemoSeeder::PASSWORD])->assertRedirect('/guru/dashboard');
        $this->post('/logout');
        $this->post('/login', ['login_id' => 'dimas.pratama', 'password' => DataDemoSeeder::PASSWORD])->assertRedirect('/siswa/dashboard');

        $halaman = [
            'siswa' => [Siswa::where('username', 'dimas.pratama')->first(), ['/siswa/dashboard', '/siswa/nilai', '/siswa/reservasi', '/siswa/peminjaman', '/kalender-lab']],
            'guru' => [Guru::where('username', 'ratna.wulandari')->first(), ['/guru/dashboard', '/guru/jadwal', '/guru/nilai', '/guru/presensi', '/guru/peminjaman', '/kalender-lab']],
            'web' => [$admin, ['/dashboard', '/guru', '/siswa', '/kelas', '/mapel', '/alat', '/bahan', '/jadwal', '/nilai', '/presensi', '/peminjaman', '/rekap-pemakaian-lab', '/kalender-lab']],
        ];
        foreach ($halaman as $guard => [$akun, $daftar]) {
            $this->flushSession();
            $this->app['auth']->forgetGuards();
            $this->actingAs($akun, $guard);
            foreach ($daftar as $url) {
                $this->assertSame(200, $this->get($url)->status(), "$guard $url");
            }
        }
    }
}
