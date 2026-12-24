<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\JadwalPraktikum;
use App\Models\ReservasiLab;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class KalenderLabTest extends TestCase
{
    use RefreshDatabase;

    private Siswa $budi;

    private Guru $rina;

    protected function setUp(): void
    {
        parent::setUp();

        // Senin, 28 Desember 2026, 10:30 WIB
        $this->travelTo(Carbon::parse('2026-12-28 03:30:00', 'UTC'));
        $this->budi = $this->siswa('Budi');
        $this->rina = Guru::create(['nama' => 'Rina', 'username' => 'rina', 'password' => 'password', 'no_induk' => '1',
            'status' => 'PNS', 'gender' => 'Perempuan', 'telepon' => '08']);
    }

    private function siswa(string $nama): Siswa
    {
        return Siswa::create(['nis' => $nama, 'nama' => $nama, 'username' => $nama, 'password' => 'password',
            'gender' => 'Laki-laki', 'kelas' => 'X', 'telepon' => '08']);
    }

    private function jadwal(array $isi = []): JadwalPraktikum
    {
        return JadwalPraktikum::create($isi + ['judul' => 'Titrasi', 'lokasi' => 'Laboratorium Kimia', 'tanggal' => '2026-12-29',
            'waktu_mulai' => '08:00', 'waktu_selesai' => '09:30', 'guru_id' => $this->rina->id]);
    }

    private function booking(array $isi = []): ReservasiLab
    {
        return ReservasiLab::create($isi + ['kode_reservasi' => uniqid(), 'pemohon_type' => 'siswa', 'siswa_id' => $this->budi->id,
            'judul' => 'Latihan Olimpiade', 'lokasi' => 'Laboratorium Biologi', 'tanggal' => '2026-12-30',
            'waktu_mulai' => '10:00', 'waktu_selesai' => '11:00', 'status' => 'menunggu']);
    }

    private function hari($respons, string $tanggal): array
    {
        return $respons->viewData('hariGrid')->first(fn ($h) => $h['tanggal']->format('Y-m-d') === $tanggal);
    }

    public function test_harus_login(): void
    {
        $this->get('/kalender-lab')->assertRedirect('/login');
    }

    public function test_semua_role_melihat_jadwal(): void
    {
        $this->jadwal();

        foreach (['web' => User::factory()->create(), 'guru' => $this->rina, 'siswa' => $this->budi] as $guard => $akun) {
            $this->flushSession();
            $this->app['auth']->forgetGuards();
            $this->actingAs($akun, $guard)->get('/kalender-lab')->assertOk()->assertSee('Kalender Lab')
                ->assertSee('Titrasi')->assertSee('Lab Kimia')->assertSee('28 Desember 2026 - 02 Januari 2027');
        }
    }

    public function test_booking_menunggu_orang_lain_hanya_membuka_judul(): void
    {
        $this->booking(['keperluan' => 'Rahasia']);

        $this->actingAs($this->siswa('Sari'), 'siswa')->get('/kalender-lab')->assertOk()
            ->assertSee('Latihan Olimpiade')->assertDontSee('Budi')->assertDontSee('Rahasia');

        $this->app['auth']->forgetGuards();
        // Id guru sama dengan id siswa pemohon, tapi bukan pemiliknya
        $this->assertSame($this->rina->id, $this->budi->id);
        $this->actingAs($this->rina, 'guru')->get('/kalender-lab')
            ->assertSee('Latihan Olimpiade')->assertDontSee('Budi')->assertDontSee('Rahasia');
    }

    public function test_pemilik_dan_admin_melihat_detail_booking(): void
    {
        $this->booking();

        $this->actingAs($this->budi, 'siswa')->get('/kalender-lab')
            ->assertSee('Latihan Olimpiade')->assertSee('Pemohon')->assertSee('Budi (X)');
        $this->app['auth']->forgetGuards();
        $this->actingAs(User::factory()->create(), 'web')->get('/kalender-lab')
            ->assertSee('Latihan Olimpiade')->assertSee('Buka Pengajuan');
    }

    public function test_hanya_jadwal_dan_booking_menunggu_yang_tampil(): void
    {
        $jadwal = $this->jadwal();
        $this->booking(['status' => 'disetujui', 'jadwal_praktikum_id' => $jadwal->id, 'tanggal' => '2026-12-29']);
        $this->booking(['status' => 'ditolak', 'tanggal' => '2026-12-29']);
        $this->booking(['status' => 'dibatalkan', 'tanggal' => '2026-12-29']);

        $hari = $this->hari($this->actingAs($this->budi, 'siswa')->get('/kalender-lab'), '2026-12-29');
        $this->assertSame(['Titrasi'], $hari['acara']->pluck('judul')->all());
    }

    public function test_pindah_minggu_dan_saring_lab(): void
    {
        $this->jadwal();
        $this->jadwal(['judul' => 'Fotosintesis', 'lokasi' => 'Laboratorium Biologi']);
        $this->actingAs($this->budi, 'siswa');

        $this->get('/kalender-lab?lokasi=Laboratorium+Biologi')->assertSee('Fotosintesis')->assertDontSee('Titrasi');
        $this->get('/kalender-lab?tanggal=2027-01-05')->assertDontSee('Titrasi')->assertDontSee('Fotosintesis');
        $this->get('/kalender-lab?tanggal=2027-01-02')->assertSee('Titrasi');
    }

    public function test_acara_bertumpuk_ditaruh_bersebelahan(): void
    {
        $this->jadwal();
        $this->jadwal(['lokasi' => 'Laboratorium Biologi', 'waktu_mulai' => '09:00', 'waktu_selesai' => '10:00']);
        $this->jadwal(['lokasi' => 'Laboratorium Fisika', 'waktu_mulai' => '10:00', 'waktu_selesai' => '11:00']);

        $acara = $this->hari($this->actingAs($this->budi, 'siswa')->get('/kalender-lab'), '2026-12-29')['acara'];
        $this->assertSame([[0, 2], [1, 2], [0, 1]], $acara->map(fn ($a) => [$a['jalur'], $a['jumlah_jalur']])->all());
    }

    public function test_jam_kosong_melewati_jam_terisi_dan_jam_lewat(): void
    {
        $this->jadwal();
        $respons = $this->actingAs($this->budi, 'siswa')->get('/kalender-lab?lokasi=Laboratorium+Kimia');

        $besok = array_column($this->hari($respons, '2026-12-29')['kosong'], 'jam');
        $this->assertSame(['07:00 - 08:00', '09:30 - 10:00', '10:00 - 11:00'], array_slice($besok, 0, 3));
        $this->assertSame('11:00 - 12:00', $this->hari($respons, '2026-12-28')['kosong'][0]['jam']);
    }

    public function test_hari_minggu_dan_jam_di_luar_kebiasaan_tetap_tampil(): void
    {
        $this->actingAs($this->budi, 'siswa');
        $this->assertCount(6, $this->get('/kalender-lab')->viewData('hariGrid'));

        $this->jadwal(['tanggal' => '2027-01-03', 'waktu_mulai' => '05:30', 'waktu_selesai' => '19:15']);
        $respons = $this->get('/kalender-lab')->assertSee('Titrasi');
        $this->assertCount(7, $respons->viewData('hariGrid'));
        $this->assertSame([5, 20], [$respons->viewData('jamAwal'), $respons->viewData('jamAkhir')]);
    }

    public function test_klik_jam_kosong_mengisi_form(): void
    {
        $query = '?lokasi=Laboratorium+Kimia&tanggal=2026-12-29&waktu_mulai=10:00&waktu_selesai=11:00';
        $cek = fn ($respons) => $respons->assertOk()->assertSee('value="Laboratorium Kimia" selected', false)
            ->assertSee('value="2026-12-29"', false)->assertSee('value="10:00"', false)->assertSee('value="11:00"', false);

        $cek($this->actingAs($this->budi, 'siswa')->get('/siswa/reservasi/create' . $query));
        $this->app['auth']->forgetGuards();
        $cek($this->actingAs($this->rina, 'guru')->get('/guru/reservasi/create' . $query));
        $this->app['auth']->forgetGuards();
        $cek($this->actingAs(User::factory()->create(), 'web')->get('/jadwal/create' . $query));
    }

    public function test_isian_ngawur_di_url_diabaikan(): void
    {
        $this->actingAs($this->budi, 'siswa');

        foreach (['/kalender-lab', '/siswa/reservasi/create'] as $url) {
            $this->get($url . '?tanggal=kemarin&lokasi=Gudang&waktu_mulai=99')->assertOk()->assertDontSee('Gudang');
            $this->get($url . '?tanggal[]=a&lokasi[]=b&waktu_mulai[]=c')->assertOk();
        }
    }

    public function test_judul_berisi_html_tidak_dijalankan(): void
    {
        $this->jadwal(['judul' => '<img src=x onerror=alert(1)>"\'']);

        $this->actingAs($this->budi, 'siswa')->get('/kalender-lab')->assertOk()->assertDontSee('<img src=x', false);
    }
}
