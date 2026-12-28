<?php

namespace App\Models;

use App\Notifications\StatusPengajuan;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReservasiLab extends Model
{
    use HasFactory;

    protected $table = 'reservasi_labs';

    protected $fillable = [
        'kode_reservasi',
        'pemohon_type',
        'guru_id',
        'siswa_id',
        'judul',
        'lokasi',
        'tanggal',
        'waktu_mulai',
        'waktu_selesai',
        'keperluan',
        'status',
        'catatan_admin',
        'user_id',
        'jadwal_praktikum_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function jadwalPraktikum()
    {
        return $this->belongsTo(JadwalPraktikum::class, 'jadwal_praktikum_id');
    }

    public function peminjamanAlats()
    {
        return $this->hasMany(PeminjamanAlat::class, 'reservasi_lab_id');
    }

    /**
     * Alat yang masih menunggu tapi stoknya tidak cukup pada jam booking ini.
     *
     * @return array<int, int> sisa stok, dengan id peminjaman sebagai key
     */
    public function alatKurang(): array
    {
        return $this->peminjamanAlats
            ->where('status', 'menunggu')
            ->mapWithKeys(fn($p) => [$p->id => [
                'sisa' => $p->alat->stokUntukBooking($this->tanggal->format('Y-m-d'), $this->waktu_mulai, $this->waktu_selesai),
                'diminta' => $p->jumlah_pinjam,
            ]])
            ->filter(fn($stok) => $stok['sisa'] < $stok['diminta'])
            ->map(fn($stok) => $stok['sisa'])
            ->all();
    }

    public function getDaftarAlatAttribute(): string
    {
        return $this->peminjamanAlats
            ->where('status', '!=', 'ditolak')
            ->map(fn($p) => ($p->alat->nama_alat ?? '-') . ' (' . $p->jumlah_pinjam . ')')
            ->implode(', ');
    }

    /**
     * Batalkan alat yang belum diserahkan. Alat yang sudah dibawa tetap harus dikembalikan.
     */
    public function batalkanAlat(string $catatan): void
    {
        $this->peminjamanAlats()->whereIn('status', ['menunggu', 'disetujui'])->update([
            'status' => 'ditolak',
            'catatan_admin' => $catatan,
        ]);
    }

    /** Contoh: "Laboratorium Kimia, 28 Des 2026, 10:00 - 11:30" */
    public function getRingkasanAttribute(): string
    {
        return $this->lokasi . ', ' . $this->tanggal->translatedFormat('d M Y') . ', '
            . Carbon::parse($this->waktu_mulai)->format('H:i') . ' - ' . Carbon::parse($this->waktu_selesai)->format('H:i');
    }

    public function beritahuPemohon(string $hasil, string $judul, string $pesan): void
    {
        $pemohon = $this->pemohon_type === 'guru' ? $this->guru : $this->siswa;

        $pemohon?->notify(new StatusPengajuan('reservasi', $hasil, $judul, $pesan));
    }

    public function getNamaPemohonAttribute(): string
    {
        if ($this->pemohon_type === 'guru' && $this->guru) {
            return $this->guru->nama;
        }
        if ($this->pemohon_type === 'siswa' && $this->siswa) {
            return $this->siswa->nama . ($this->siswa->kelas ? ' (' . $this->siswa->kelas . ')' : '');
        }
        return '-';
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => '<span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> Menunggu</span>',
            'disetujui' => '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Disetujui</span>',
            'ditolak' => '<span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i> Ditolak</span>',
            'dibatalkan' => '<span class="badge bg-secondary"><i class="fas fa-ban me-1"></i> Dibatalkan</span>',
            default => '<span class="badge bg-secondary">' . e(ucfirst($this->status)) . '</span>',
        };
    }

    public function getLokasiBadgeAttribute(): string
    {
        return match ($this->lokasi) {
            'Laboratorium Fisika' => '<span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2 py-1"><i class="fas fa-atom me-1"></i> Lab Fisika</span>',
            'Laboratorium Kimia' => '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2 py-1"><i class="fas fa-vial me-1"></i> Lab Kimia</span>',
            'Laboratorium Biologi' => '<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1"><i class="fas fa-dna me-1"></i> Lab Biologi</span>',
            default => '<span class="badge bg-info-subtle text-info rounded-pill px-2 py-1"><i class="fas fa-flask me-1"></i> ' . e($this->lokasi) . '</span>',
        };
    }

    /**
     * Check if a lab slot conflicts with existing JadwalPraktikum or pending ReservasiLab.
     * Overlap condition for same lab & date: existing.waktu_mulai < new_end AND existing.waktu_selesai > new_start
     */
    public static function findScheduleConflict(
        string $lokasi,
        string $tanggal,
        string $waktuMulai,
        string $waktuSelesai,
        ?int $excludeJadwalId = null,
        ?int $excludeReservasiId = null,
        bool $checkPendingReservasi = true
    ): ?array {
        $normStart = Carbon::parse($waktuMulai)->format('H:i:s');
        $normEnd = Carbon::parse($waktuSelesai)->format('H:i:s');

        $jadwalConflict = JadwalPraktikum::where('lokasi', $lokasi)
            ->whereDate('tanggal', $tanggal)
            ->when($excludeJadwalId, fn($q) => $q->where('id', '!=', $excludeJadwalId))
            ->where('waktu_mulai', '<', $normEnd)
            ->where('waktu_selesai', '>', $normStart)
            ->first();

        if ($jadwalConflict) {
            return [
                'source' => 'jadwal',
                'judul' => $jadwalConflict->judul,
                'waktu_mulai' => Carbon::parse($jadwalConflict->waktu_mulai)->format('H:i'),
                'waktu_selesai' => Carbon::parse($jadwalConflict->waktu_selesai)->format('H:i'),
                'lokasi' => $jadwalConflict->lokasi,
            ];
        }

        if ($checkPendingReservasi) {
            $reservasiConflict = self::where('lokasi', $lokasi)
                ->whereDate('tanggal', $tanggal)
                ->where('status', 'menunggu')
                ->when($excludeReservasiId, fn($q) => $q->where('id', '!=', $excludeReservasiId))
                ->where('waktu_mulai', '<', $normEnd)
                ->where('waktu_selesai', '>', $normStart)
                ->first();

            if ($reservasiConflict) {
                return [
                    'source' => 'reservasi',
                    'judul' => $reservasiConflict->judul,
                    'waktu_mulai' => Carbon::parse($reservasiConflict->waktu_mulai)->format('H:i'),
                    'waktu_selesai' => Carbon::parse($reservasiConflict->waktu_selesai)->format('H:i'),
                    'lokasi' => $reservasiConflict->lokasi,
                ];
            }
        }

        return null;
    }

    /** Waktu mulainya sudah lewat, jadi booking tidak bisa lagi disetujui (menolak tetap bisa). */
    public function sudahLewat(): bool
    {
        return $this->tanggal->copy()->setTimeFromTimeString($this->waktu_mulai)->lte(now());
    }

    /**
     * Jadwal resmi yang bentrok dengan booking ini (booking lain yang masih menunggu tidak dihitung).
     */
    public function bentrokJadwal(): ?array
    {
        return self::findScheduleConflict(
            $this->lokasi,
            $this->tanggal->format('Y-m-d'),
            $this->waktu_mulai,
            $this->waktu_selesai,
            null,
            $this->id,
            false
        );
    }

    /**
     * Format a human-readable conflict error message.
     */
    public static function formatConflictMessage(array $conflict, string $tanggal): string
    {
        $tglLabel = Carbon::parse($tanggal)->translatedFormat('d F Y');
        $jenis = $conflict['source'] === 'jadwal' ? 'Jadwal Praktikum' : 'Pengajuan Booking (Menunggu)';
        return "{$conflict['lokasi']} pada tanggal {$tglLabel} jam {$conflict['waktu_mulai']} - {$conflict['waktu_selesai']} sudah terisi oleh {$jenis}: \"{$conflict['judul']}\". Silakan pilih jam lain atau laboratorium lain.";
    }
}
