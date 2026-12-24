<?php

namespace App\Http\Controllers;

use App\Models\JadwalPraktikum;
use App\Models\ReservasiLab;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class KalenderLabController extends Controller
{
    private const JAM_BUKA = 7;
    private const JAM_TUTUP = 17;

    /**
     * Kalender mingguan pemakaian lab, untuk admin, guru, dan siswa.
     */
    public function index(Request $request)
    {
        $role = $this->role();
        $labOptions = JadwalPraktikumController::LAB_OPTIONS;
        $isian = self::isianAwal($request);
        $lab = $isian['lokasi'] ?? null;
        $tanggal = Carbon::parse($isian['tanggal'] ?? today());
        $senin = $tanggal->copy()->startOfWeek(Carbon::MONDAY);
        $minggu = $senin->copy()->addDays(6);

        $acara = $this->acara($senin, $minggu, $lab, $role)->groupBy('tanggal');

        $semua = $acara->flatten(1);
        $jamAwal = min(self::JAM_BUKA, intdiv($semua->min('mulai') ?? self::JAM_BUKA * 60, 60));
        $jamAkhir = max(self::JAM_TUTUP, (int) ceil(($semua->max('selesai') ?? 0) / 60));

        $rute = $role === 'admin' ? 'jadwal.create' : $role . '.reservasi.create';

        $hari = collect(range(0, 6))->map(function ($i) use ($senin, $acara, $lab, $jamAwal, $jamAkhir, $rute) {
            $tgl = $senin->copy()->addDays($i);
            $isi = $this->susunJalur($acara->get($tgl->format('Y-m-d'), collect()));

            return [
                'tanggal' => $tgl,
                'acara' => $isi,
                'kosong' => $this->jamKosong($tgl, $isi, $lab, $jamAwal, $jamAkhir, $rute),
            ];
        });

        // Minggu hanya tampil kalau ada isinya atau memang hari yang sedang dibuka
        $hariGrid = $hari->filter(fn($h) => !$h['tanggal']->isSunday() || $h['acara']->isNotEmpty() || $h['tanggal']->isSameDay($tanggal));
        $hariPilihan = $hari->first(fn($h) => $h['tanggal']->isSameDay($tanggal));

        return view('kalender.index', compact(
            'role', 'labOptions', 'lab', 'tanggal', 'hariGrid', 'hariPilihan', 'jamAwal', 'jamAkhir', 'rute'
        ));
    }

    /**
     * Isian form dari link kalender. Nilai yang tidak valid diabaikan.
     */
    public static function isianAwal(Request $request): array
    {
        $isian = $request->only(['lokasi', 'tanggal', 'waktu_mulai', 'waktu_selesai']);

        return array_filter(Validator::make($isian, [
            'lokasi' => 'string|in:' . implode(',', array_keys(JadwalPraktikumController::LAB_OPTIONS)),
            'tanggal' => 'date_format:Y-m-d',
            'waktu_mulai' => 'date_format:H:i',
            'waktu_selesai' => 'date_format:H:i',
        ])->valid());
    }

    private function role(): string
    {
        return match (true) {
            Auth::guard('guru')->check() => 'guru',
            Auth::guard('siswa')->check() => 'siswa',
            default => 'admin',
        };
    }

    /**
     * Jadwal resmi + booking yang masih menunggu. Booking yang disetujui sudah menjadi jadwal.
     */
    private function acara(Carbon $dari, Carbon $sampai, ?string $lab, string $role): Collection
    {
        $saring = fn($query) => $query
            ->whereDate('tanggal', '>=', $dari->format('Y-m-d'))
            ->whereDate('tanggal', '<=', $sampai->format('Y-m-d'))
            ->when($lab, fn($q) => $q->where('lokasi', $lab))
            ->get();

        $jadwal = $saring(JadwalPraktikum::with(['guru', 'kelas', 'mataPelajaran']))->map(fn($j) => $this->kotak($j, 'Terisi', $j->judul, [
            'Mata pelajaran' => $j->mataPelajaran?->nama_mapel,
            'Kelas' => $j->kelas?->nama_kelas,
            'Guru' => $j->guru?->nama,
        ], $role === 'admin' ? ['Edit Jadwal', route('jadwal.edit', $j->id)] : null));

        $menunggu = $saring(ReservasiLab::with(['guru', 'siswa'])->where('status', 'menunggu'))->map(function ($r) use ($role) {
            $milikSendiri = $role !== 'admin' && $r->pemohon_type === $role
                && (int) $r->{$role . '_id'} === (int) Auth::guard($role)->id();

            // Booking orang lain yang belum disetujui: judulnya terlihat, pemohon dan keperluannya tidak
            if ($role !== 'admin' && !$milikSendiri) {
                return $this->kotak($r, 'Menunggu', $r->judul, []);
            }

            return $this->kotak($r, 'Menunggu', $r->judul, [
                'Pemohon' => $r->nama_pemohon,
                'Keperluan' => $r->keperluan,
            ], $role === 'admin'
                ? ['Buka Pengajuan', route('reservasi.index', ['status' => 'menunggu'])]
                : ['Booking Saya', route($role . '.reservasi.index')]);
        });

        return $jadwal->toBase()->concat($menunggu)->sortBy([['mulai', 'asc'], ['selesai', 'desc']])->values();
    }

    private function kotak($sumber, string $status, string $judul, array $detail, ?array $link = null): array
    {
        $mulai = Carbon::parse($sumber->waktu_mulai);
        $selesai = Carbon::parse($sumber->waktu_selesai);
        $jam = $mulai->format('H:i') . ' - ' . $selesai->format('H:i');

        return [
            'tanggal' => $sumber->tanggal->format('Y-m-d'),
            'mulai' => $mulai->hour * 60 + $mulai->minute,
            'selesai' => $selesai->hour * 60 + $selesai->minute,
            'judul' => $judul,
            'jam' => $jam,
            'lab' => JadwalPraktikumController::LAB_OPTIONS[$sumber->lokasi] ?? ($sumber->lokasi ?: 'Lab belum diisi'),
            'status' => $status,
            'detail' => array_filter([
                'Waktu' => $sumber->tanggal->translatedFormat('l, d F Y') . ', ' . $jam,
            ] + $detail + ['Status' => $status === 'Menunggu' ? 'Menunggu persetujuan' : $status]),
            'link' => $link,
        ];
    }

    /**
     * Acara yang jamnya bertumpuk (lab berbeda) ditaruh bersebelahan.
     */
    private function susunJalur(Collection $acara): Collection
    {
        $hasil = collect();
        $kelompok = [];
        $akhirJalur = [];

        $simpan = function () use (&$hasil, &$kelompok, &$akhirJalur) {
            foreach ($kelompok as $a) {
                $hasil->push($a + ['jumlah_jalur' => count($akhirJalur)]);
            }
            $kelompok = $akhirJalur = [];
        };

        foreach ($acara as $a) {
            if ($akhirJalur && $a['mulai'] >= max($akhirJalur)) {
                $simpan();
            }

            $jalur = 0;
            while (isset($akhirJalur[$jalur]) && $akhirJalur[$jalur] > $a['mulai']) {
                $jalur++;
            }
            $akhirJalur[$jalur] = $a['selesai'];
            $kelompok[] = $a + ['jalur' => $jalur];
        }
        $simpan();

        return $hasil;
    }

    /**
     * Potongan jam yang bisa diklik untuk booking. Kalau lab belum dipilih, jam yang terisi
     * tetap bisa diklik karena lab lain mungkin masih kosong.
     */
    private function jamKosong(Carbon $tanggal, Collection $acara, ?string $lab, int $jamAwal, int $jamAkhir, string $rute): array
    {
        $kosong = [];

        for ($jam = $jamAwal; $jam < $jamAkhir; $jam++) {
            $mulai = $jam * 60;
            $batas = $mulai + 60;
            $terisi = $lab ? $acara->filter(fn($a) => $a['mulai'] < $batas && $a['selesai'] > $mulai) : collect();

            foreach ([...$terisi, ['mulai' => $batas, 'selesai' => $batas]] as $a) {
                if ($a['mulai'] > $mulai && $tanggal->copy()->startOfDay()->addMinutes($mulai)->gt(now())) {
                    $kosong[] = [
                        'mulai' => $mulai,
                        'selesai' => $a['mulai'],
                        'jam' => $this->jam($mulai) . ' - ' . $this->jam($a['mulai']),
                        'url' => route($rute, array_filter([
                            'lokasi' => $lab,
                            'tanggal' => $tanggal->format('Y-m-d'),
                            'waktu_mulai' => $this->jam($mulai),
                            'waktu_selesai' => $this->jam($a['mulai']),
                        ])),
                    ];
                }
                $mulai = max($mulai, $a['selesai']);
            }
        }

        return $kosong;
    }

    private function jam(int $menit): string
    {
        $menit = min($menit, 23 * 60 + 59);

        return sprintf('%02d:%02d', intdiv($menit, 60), $menit % 60);
    }
}
