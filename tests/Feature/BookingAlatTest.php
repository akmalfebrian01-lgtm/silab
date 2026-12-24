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
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BookingAlatTest extends TestCase
{
    use RefreshDatabase;

    private Siswa $siswa;

    private User $admin;

    private Alat $buret;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse('2026-12-28 07:00', 'Asia/Jakarta'));
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->siswa = Siswa::create([
            'nis' => '1', 'nama' => 'Budi', 'username' => 'budi', 'password' => 'password',
            'gender' => 'Laki-laki', 'kelas' => 'X', 'telepon' => '08',
        ]);
        $this->buret = Alat::create(['kode_alat' => 'A1', 'nama_alat' => 'Buret', 'jumlah' => 5, 'kondisi' => 'Bagus']);

        // SQLite tidak punya FIELD() milik MySQL yang dipakai halaman admin
        DB::connection()->getPdo()->sqliteCreateFunction(
            'FIELD',
            fn ($value, ...$list) => ($i = array_search($value, $list, true)) === false ? 0 : $i + 1
        );
    }

    private function booking(array $alat, string $mulai = '10:00', string $selesai = '11:00', string $lab = 'Laboratorium Kimia')
    {
        return $this->actingAs($this->siswa, 'siswa')->post(route('siswa.reservasi.store'), [
            'judul' => 'Titrasi', 'lokasi' => $lab, 'tanggal' => '2026-12-29',
            'waktu_mulai' => $mulai, 'waktu_selesai' => $selesai, 'alat' => $alat,
        ]);
    }

    private function minta(int $jumlah): array
    {
        return [['alat_id' => $this->buret->id, 'jumlah' => $jumlah]];
    }

    private function setujui(ReservasiLab $reservasi)
    {
        return $this->actingAs($this->admin, 'web')->post(route('reservasi.approve', $reservasi->id));
    }

    public function test_alur_lengkap_booking_dengan_alat(): void
    {
        $this->booking($this->minta(4))->assertSessionHasNoErrors();
        $reservasi = ReservasiLab::firstOrFail();
        $pinjam = PeminjamanAlat::firstOrFail();
        $this->assertSame([$reservasi->id, $this->siswa->id, 'menunggu', 4],
            [$pinjam->reservasi_lab_id, $pinjam->siswa_id, $pinjam->status, $pinjam->jumlah_pinjam]);
        $this->get(route('siswa.reservasi.index'))->assertOk()->assertSee('Buret (4)');

        // Lonceng: satu notifikasi booking, bukan dua
        $this->actingAs($this->admin, 'web')->getJson(route('admin.notifikasi.reservasi'))
            ->assertJson(['count' => 1, 'pinjam_count' => 0])
            ->assertJsonPath('items.0.alat', 'Buret (4)')
            ->assertJsonPath('items.0.stok_alat_cukup', true);
        $this->get(route('reservasi.index'))->assertOk()->assertSee('Buret (4)')->assertSee('stok cukup');

        // Tidak bisa disetujui terpisah dari booking-nya
        $this->post(route('peminjaman.approve', $pinjam->id))->assertSessionHas('error');
        $this->assertSame('menunggu', $pinjam->fresh()->status);

        $this->setujui($reservasi)->assertSessionHas('success');
        $this->assertSame('disetujui', $pinjam->fresh()->status);
        $this->assertSame(5, $this->buret->fresh()->stok_tersedia);

        $this->get(route('peminjaman.index', ['status' => 'disetujui']))->assertOk()->assertSee('Serahkan Alat');
        $this->post(route('peminjaman.serahkan', $pinjam->id))->assertSessionHas('success');
        $this->assertSame('dipinjam', $pinjam->fresh()->status);
        $this->assertSame(1, $this->buret->fresh()->stok_tersedia);

        // Klik dua kali tidak diproses lagi
        $this->post(route('peminjaman.serahkan', $pinjam->id))->assertSessionHas('error');

        $this->post(route('peminjaman.kembalikan', $pinjam->id), ['kondisi_kembali' => 'Bagus']);
        $this->assertSame(5, $this->buret->fresh()->stok_tersedia);
    }

    public function test_booking_tanpa_alat_tetap_bisa(): void
    {
        $this->booking([])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('reservasi_labs', 1);
        $this->assertDatabaseCount('peminjaman_alats', 0);
    }

    public function test_permintaan_alat_yang_tidak_valid_ditolak_tanpa_membuat_booking(): void
    {
        $this->booking($this->minta(6))->assertSessionHasErrors('alat');
        $this->booking($this->minta(0))->assertSessionHasErrors('alat.0.jumlah');
        $this->booking([...$this->minta(1), ...$this->minta(1)])->assertSessionHasErrors('alat.0.alat_id');

        $this->buret->update(['kondisi' => 'Rusak']);
        $this->booking($this->minta(1))->assertSessionHasErrors('alat.0.alat_id');

        $this->assertDatabaseCount('reservasi_labs', 0);
        $this->assertDatabaseCount('peminjaman_alats', 0);
    }

    public function test_stok_dihitung_per_jam_booking(): void
    {
        $this->booking($this->minta(4));
        $this->setujui(ReservasiLab::firstOrFail());

        // Jam sama di lab lain: tinggal 1. Jam berikutnya: 5 lagi.
        $this->booking($this->minta(2), '10:30', '11:30', 'Laboratorium Fisika')->assertSessionHasErrors('alat');
        $this->booking($this->minta(5), '11:00', '12:00', 'Laboratorium Fisika')->assertSessionHasNoErrors();
    }

    public function test_booking_tidak_disetujui_kalau_alat_kurang_sampai_alatnya_ditolak(): void
    {
        $this->booking($this->minta(4));
        $this->booking($this->minta(4), lab: 'Laboratorium Fisika')->assertSessionHasNoErrors();
        [$pertama, $kedua] = ReservasiLab::orderBy('id')->get();

        $this->setujui($pertama)->assertSessionHas('success');
        $this->setujui($kedua)->assertSessionHas('error');
        $this->assertSame('menunggu', $kedua->fresh()->status);
        $this->assertDatabaseCount('jadwal_praktikums', 1);
        $this->get(route('reservasi.index'))->assertSee('stok kurang, sisa 1');
        $this->getJson(route('admin.notifikasi.reservasi'))->assertJsonPath('items.0.stok_alat_cukup', false);

        $this->post(route('peminjaman.reject', $kedua->peminjamanAlats()->value('id')), ['catatan_admin' => 'Stok kurang']);
        $this->setujui($kedua)->assertSessionHas('success');
        $this->assertSame('ditolak', $kedua->peminjamanAlats()->value('status'));
    }

    public function test_tolak_booking_ikut_menolak_alat(): void
    {
        $this->booking($this->minta(2));
        $this->actingAs($this->admin, 'web')->post(route('reservasi.reject', ReservasiLab::value('id')), ['catatan_admin' => 'Lab dipakai']);

        $this->assertDatabaseHas('peminjaman_alats', ['status' => 'ditolak', 'catatan_admin' => 'Booking lab ditolak: Lab dipakai']);
    }

    public function test_jadwal_diubah_atau_dihapus_ikut_mengubah_alat(): void
    {
        $this->booking($this->minta(2));
        $this->setujui(ReservasiLab::firstOrFail());
        $jadwal = JadwalPraktikum::firstOrFail();

        $jadwal->update(['tanggal' => '2026-12-30']);
        $pinjam = PeminjamanAlat::firstOrFail();
        $this->assertSame('2026-12-30', $pinjam->tgl_pinjam->toDateString());
        $this->assertSame('2026-12-30', $pinjam->tgl_kembali_rencana->toDateString());

        $jadwal->delete();
        $this->assertSame('ditolak', $pinjam->fresh()->status);
    }

    public function test_alat_yang_sudah_diserahkan_tetap_dipinjam_saat_jadwal_dihapus(): void
    {
        $this->booking($this->minta(2));
        $this->setujui(ReservasiLab::firstOrFail());
        $this->post(route('peminjaman.serahkan', PeminjamanAlat::value('id')));

        JadwalPraktikum::firstOrFail()->delete();

        $this->assertSame('dipinjam', PeminjamanAlat::value('status'));
    }

    public function test_jadwal_admin_dengan_guru_pengampu_muncul_di_dashboard_guru(): void
    {
        $guru = Guru::create([
            'nama' => 'Bu Rina', 'username' => 'rina', 'password' => 'password',
            'no_induk' => '1', 'status' => 'PNS', 'gender' => 'Perempuan', 'telepon' => '08',
        ]);
        $data = [
            'judul' => 'Praktikum Rutin', 'lokasi' => 'Laboratorium Kimia', 'tanggal' => '2026-12-30',
            'waktu_mulai' => '08:00', 'waktu_selesai' => '09:00',
        ];

        $this->actingAs($this->admin, 'web');
        $this->get(route('jadwal.create'))->assertOk()->assertSee('Bu Rina');
        $this->post(route('jadwal.store'), $data + ['guru_id' => 999])->assertSessionHasErrors('guru_id');
        $this->post(route('jadwal.store'), $data + ['guru_id' => $guru->id])->assertSessionHasNoErrors();
        $jadwal = JadwalPraktikum::firstOrFail();
        $this->get(route('jadwal.index'))->assertSee('Bu Rina');
        $this->get(route('jadwal.edit', $jadwal))->assertOk()
            ->assertSee('<option value="' . $guru->id . '" selected>Bu Rina</option>', false);
        $this->post('/logout');

        $this->actingAs($guru, 'guru')->get('/guru/dashboard')->assertOk()->assertSee('Praktikum Rutin');
        $this->post('/logout');

        $this->actingAs($this->admin, 'web')->put(route('jadwal.update', $jadwal), $data + ['guru_id' => ''])->assertSessionHasNoErrors();
        $this->assertNull($jadwal->fresh()->guru_id);
    }
}
