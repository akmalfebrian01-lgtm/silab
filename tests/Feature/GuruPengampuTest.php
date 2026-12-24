<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\JadwalPraktikum;
use App\Models\Kelas;
use App\Models\NilaiPraktikum;
use App\Models\PresensiPraktikum;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuruPengampuTest extends TestCase
{
    use RefreshDatabase;

    private Guru $rina;

    private Guru $maya;

    private Siswa $budi;

    private Siswa $sari;

    private JadwalPraktikum $jadwal;

    protected function setUp(): void
    {
        parent::setUp();

        [$this->rina, $this->maya] = [$this->guru('Rina'), $this->guru('Maya')];
        $kelas = Kelas::create(['nama_kelas' => '10.1', 'tingkat' => '10', 'jurusan' => 'Umum']);
        Kelas::create(['nama_kelas' => '10.2', 'tingkat' => '10', 'jurusan' => 'Umum']);
        [$this->budi, $this->sari] = [$this->siswa('Budi', '10.1'), $this->siswa('Sari', '10.2')];
        $this->jadwal = $this->jadwal(['kelas_id' => $kelas->id]);
    }

    private function guru(string $nama): Guru
    {
        return Guru::create(['nama' => $nama, 'username' => $nama, 'password' => 'password', 'no_induk' => $nama,
            'status' => 'PNS', 'gender' => 'Perempuan', 'telepon' => '08']);
    }

    private function siswa(string $nama, string $kelas): Siswa
    {
        return Siswa::create(['nis' => $nama, 'nama' => $nama, 'username' => $nama, 'password' => 'password',
            'gender' => 'Laki-laki', 'kelas' => $kelas, 'telepon' => '08']);
    }

    private function jadwal(array $isi = []): JadwalPraktikum
    {
        return JadwalPraktikum::create($isi + ['judul' => 'Titrasi', 'lokasi' => 'Laboratorium Kimia', 'tanggal' => '2026-12-21',
            'waktu_mulai' => '08:00', 'waktu_selesai' => '09:00', 'guru_id' => $this->rina->id]);
    }

    private function masuk($akun, string $guard): static
    {
        $this->app['auth']->forgetGuards();

        return $this->flushSession()->actingAs($akun, $guard);
    }

    private function nilai(array $isi = []): array
    {
        return $isi + ['siswa_id' => $this->budi->id, 'jadwal_praktikum_id' => $this->jadwal->id, 'topik_praktikum' => 'Titrasi',
            'nilai_pretest' => 80, 'nilai_keterampilan' => 80, 'nilai_laporan' => 80];
    }

    public function test_presensi_hanya_untuk_guru_pengampu(): void
    {
        $isi = ['jadwal_praktikum_id' => $this->jadwal->id, 'presensi' => [$this->budi->id => ['status' => 'Izin']]];

        $this->masuk($this->maya, 'guru');
        $this->get('/guru/presensi')->assertOk()->assertDontSee('Titrasi');
        // Alamat tanpa /guru juga bisa dibuka guru
        foreach (['/guru/presensi', '/presensi'] as $url) {
            $this->get("$url?jadwal_id={$this->jadwal->id}")->assertNotFound();
            $this->get("$url/create?jadwal_id={$this->jadwal->id}")->assertNotFound();
            $this->post($url, $isi)->assertNotFound();
        }
        $this->assertDatabaseCount('presensi_praktikums', 0);

        $this->masuk($this->rina, 'guru')->get('/guru/presensi')->assertOk()->assertSee('Titrasi (10.1)');
        $this->post('/guru/presensi', $isi)->assertRedirect("/guru/presensi?jadwal_id={$this->jadwal->id}");
        $this->assertSame('Izin', PresensiPraktikum::sole()->status);

        $isi['presensi'][$this->budi->id]['status'] = 'Sakit';
        $this->masuk(User::factory()->create(), 'web')->post('/presensi', $isi)->assertRedirect();
        $this->assertSame(['Sakit', $this->rina->id], [PresensiPraktikum::sole()->status, PresensiPraktikum::sole()->guru_id]);
    }

    public function test_presensi_mengikuti_kelas_dan_menampilkan_yang_tersimpan(): void
    {
        $dipilih = fn ($siswa, $status) => 'id="' . strtolower($status) . "_{$siswa->id}\" value=\"$status\"  checked";
        $url = "/guru/presensi/create?jadwal_id={$this->jadwal->id}";
        $isiHtml = fn () => preg_replace('/\s*checked/', '  checked', $this->get($url)->assertOk()->getContent());
        $this->masuk($this->rina, 'guru');

        $this->get($url)->assertSee('Budi')->assertDontSee('Sari');
        $this->assertStringContainsString($dipilih($this->budi, 'Hadir'), $isiHtml());

        $this->post('/guru/presensi', ['jadwal_praktikum_id' => $this->jadwal->id, 'presensi' => [
            $this->budi->id => ['status' => 'Alpa', 'catatan' => 'Tanpa kabar'],
            $this->sari->id => ['status' => 'Hadir'],
        ]]);
        $this->assertSame($this->budi->id, PresensiPraktikum::sole()->siswa_id);
        $this->assertSame('2026-12-21', PresensiPraktikum::sole()->tanggal->toDateString());
        $this->assertStringContainsString($dipilih($this->budi, 'Alpa'), $isiHtml());
        $this->get($url)->assertSee('Tanpa kabar');

        $this->post('/guru/presensi', ['jadwal_praktikum_id' => $this->jadwal->id,
            'presensi' => [$this->budi->id => ['status' => 'Bolos']]])->assertSessionHasErrors();
    }

    public function test_jadwal_tanpa_kelas_hanya_mencatat_siswa_yang_dipilih(): void
    {
        $jadwal = $this->jadwal(['judul' => 'Olimpiade']);
        $this->masuk($this->rina, 'guru');

        $html = $this->get("/guru/presensi/create?jadwal_id={$jadwal->id}")->assertSee('Budi')->assertSee('Sari')->getContent();
        $this->assertDoesNotMatchRegularExpression('/type="radio"[^>]*\schecked/', $html);

        $this->post('/guru/presensi', ['jadwal_praktikum_id' => $jadwal->id, 'presensi' => [
            $this->budi->id => ['catatan' => null], $this->sari->id => ['status' => 'Hadir'],
        ]]);
        $this->assertSame($this->sari->id, PresensiPraktikum::sole()->siswa_id);
    }

    public function test_nilai_hanya_untuk_guru_pengampu(): void
    {
        $this->masuk($this->maya, 'guru')->post('/guru/nilai', $this->nilai())->assertSessionHasErrors('jadwal_praktikum_id');
        $this->post('/guru/nilai', $this->nilai(['jadwal_praktikum_id' => null]))->assertSessionHasErrors('jadwal_praktikum_id');

        $this->masuk($this->rina, 'guru')->get('/guru/nilai/create')->assertOk()->assertSee('Titrasi - 10.1');
        $this->post('/guru/nilai', $this->nilai(['siswa_id' => $this->sari->id]))->assertSessionHasErrors('siswa_id');
        $this->post('/guru/nilai', $this->nilai())->assertRedirect('/guru/nilai');
        $nilai = NilaiPraktikum::sole();
        $ubah = ['nilai_pretest' => 10, 'nilai_keterampilan' => 10, 'nilai_laporan' => 10, 'status_laporan' => 'selesai'];

        $this->masuk($this->maya, 'guru');
        $this->assertSame(0, $this->get('/guru/nilai')->assertOk()->assertDontSee('Titrasi')->viewData('stats')['total_dinilai']);
        foreach (['/guru/nilai', '/nilai'] as $url) {
            $this->get("$url/{$nilai->id}")->assertNotFound();
            $this->put("$url/{$nilai->id}", $ubah)->assertNotFound();
            $this->delete("$url/{$nilai->id}")->assertNotFound();
        }
        $this->assertEquals(80, $nilai->fresh()->nilai_akhir);

        $this->masuk($this->rina, 'guru')->put("/guru/nilai/{$nilai->id}", $ubah);
        $this->assertEquals(10, $nilai->fresh()->nilai_akhir);
        $this->get('/guru/dashboard')->assertOk();
    }

    public function test_nilai_dari_admin_tercatat_atas_guru_pengampu(): void
    {
        $this->masuk(User::factory()->create(), 'web')->post('/nilai', $this->nilai())->assertRedirect('/nilai');
        $this->assertSame($this->rina->id, NilaiPraktikum::sole()->guru_id);
        $this->get('/nilai')->assertSee('Titrasi');
    }

    public function test_admin_memilih_kelas_di_jadwal(): void
    {
        $this->masuk(User::factory()->create(), 'web');
        $this->get('/jadwal/create')->assertOk()->assertSee('10.1');
        $kelas = Kelas::where('nama_kelas', '10.2')->sole();

        $this->put("/jadwal/{$this->jadwal->id}", ['judul' => 'Titrasi', 'lokasi' => 'Laboratorium Kimia', 'tanggal' => '2026-12-21',
            'waktu_mulai' => '08:00', 'waktu_selesai' => '09:00', 'guru_id' => $this->rina->id, 'kelas_id' => $kelas->id])->assertRedirect('/jadwal');
        $this->assertSame($kelas->id, $this->jadwal->fresh()->kelas_id);
        $this->get('/jadwal')->assertSee('Kelas 10.2');
        $this->get("/jadwal/{$this->jadwal->id}/edit")->assertOk()->assertSee('value="' . $kelas->id . '" selected', false);
    }

    public function test_data_kelas_tanpa_jurusan_dan_ganti_nama_ikut_ke_siswa(): void
    {
        $this->masuk(User::factory()->create(), 'web');
        $this->get('/kelas')->assertOk()->assertDontSee('Jurusan');
        $this->get('/kelas/create')->assertOk()->assertDontSee('Jurusan');
        $this->post('/kelas', ['nama_kelas' => '10.10', 'tingkat' => '10'])->assertRedirect('/kelas');
        $this->assertDatabaseHas('kelas', ['nama_kelas' => '10.10', 'jurusan' => 'Umum']);
        $this->assertSame(['10.1', '10.2', '10.10'], Kelas::urut()->pluck('nama_kelas')->all());

        $this->put('/kelas/' . $this->jadwal->kelas_id, ['nama_kelas' => '10.9', 'tingkat' => '10'])->assertRedirect('/kelas');
        $this->assertSame(['10.9', '10.2'], [$this->budi->fresh()->kelas, $this->sari->fresh()->kelas]);
    }

    public function test_kelas_siswa_dipilih_dari_data_kelas(): void
    {
        $daftar = ['role' => 'siswa', 'nama' => 'Tono', 'username' => 'tono', 'password' => 'password', 'password_confirmation' => 'password',
            'gender' => 'Laki-laki', 'telepon' => '08', 'nis' => '77'];
        $this->get('/register')->assertOk()->assertSee('<option value="10.1"', false);
        $this->post('/register', $daftar + ['kelas' => '10-1'])->assertSessionHasErrors('kelas');
        $this->post('/register', $daftar + ['kelas' => '10.1'])->assertRedirect('/siswa/dashboard');

        $lama = $this->siswa('Lama', 'X ipa 2');
        $this->masuk(User::factory()->create(), 'web');
        $this->get("/siswa/{$lama->id}/edit")->assertOk()->assertSee('X ipa 2 (belum ada di Data Kelas)');
        $data = ['nis' => 'Lama', 'nama' => 'Lama', 'username' => 'Lama', 'gender' => 'Laki-laki', 'telepon' => '09'];
        $this->put("/siswa/{$lama->id}", $data + ['kelas' => 'X ipa 2'])->assertSessionHasNoErrors();
        $this->assertSame('09', $lama->fresh()->telepon);
        $this->put("/siswa/{$lama->id}", $data + ['kelas' => 'X ipa 3'])->assertSessionHasErrors('kelas');
        $this->put("/siswa/{$lama->id}", $data + ['kelas' => '10.2'])->assertSessionHasNoErrors();
        $this->assertSame('10.2', $lama->fresh()->kelas);
    }
}
