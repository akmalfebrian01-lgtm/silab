<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class JadwalPraktikum extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * Jaga booking asal (reservasi_labs) tetap sinkron dengan jadwalnya.
     */
    protected static function booted(): void
    {
        static::updated(function (JadwalPraktikum $jadwal) {
            if ($jadwal->wasChanged(['judul', 'lokasi', 'tanggal', 'waktu_mulai', 'waktu_selesai'])) {
                foreach ($jadwal->reservasiLabs()->get() as $reservasi) {
                    $lama = $reservasi->ringkasan;
                    $reservasi->update([
                        'judul' => $jadwal->judul,
                        'lokasi' => $jadwal->lokasi,
                        'tanggal' => $jadwal->tanggal->format('Y-m-d'),
                        'waktu_mulai' => $jadwal->waktu_mulai,
                        'waktu_selesai' => $jadwal->waktu_selesai,
                    ]);

                    // Ganti judul saja tidak perlu dikabarkan
                    if ($reservasi->ringkasan !== $lama) {
                        $reservasi->beritahuPemohon('diubah', 'Jadwal booking lab diubah', "Dari {$lama} menjadi {$reservasi->ringkasan}");
                    }
                }

                PeminjamanAlat::whereIn('reservasi_lab_id', $jadwal->reservasiLabs()->pluck('id'))
                    ->whereIn('status', ['menunggu', 'disetujui'])
                    ->update([
                        'tgl_pinjam' => $jadwal->tanggal->format('Y-m-d'),
                        'tgl_kembali_rencana' => $jadwal->tanggal->format('Y-m-d'),
                    ]);
            }
        });

        // Harus sebelum delete: setelahnya foreign key di reservasi_labs sudah menjadi null
        static::deleting(function (JadwalPraktikum $jadwal) {
            foreach ($jadwal->reservasiLabs()->get() as $reservasi) {
                $reservasi->batalkanAlat('Dibatalkan karena jadwal praktikumnya telah dihapus.');
                $reservasi->update([
                    'status' => 'dibatalkan',
                    'catatan_admin' => 'Booking dibatalkan karena jadwal praktikumnya telah dihapus.',
                ]);
                $reservasi->beritahuPemohon('ditolak', 'Booking lab dibatalkan', $reservasi->ringkasan . '. Jadwalnya dihapus oleh admin.');
            }
        });
    }

    /**
     * Guru hanya mengelola jadwal yang diampunya; admin semuanya.
     */
    public function scopeYangDikelola($query)
    {
        return $query->when(
            Auth::guard('guru')->check(),
            fn($q) => $q->where($this->qualifyColumn('guru_id'), Auth::guard('guru')->id())
        );
    }

    /**
     * Siswa di kelas jadwal ini, ditambah yang presensinya sudah pernah dicatat.
     * Jadwal tanpa kelas (misalnya dari booking) terbuka untuk semua siswa.
     */
    public function pesertaSiswa()
    {
        return Siswa::query()->when($this->kelas, fn($q) => $q->where(fn($w) => $w
            ->where('kelas', $this->kelas->nama_kelas)
            ->orWhereIn('id', $this->presensiPraktikums()->select('siswa_id'))));
    }

    public function reservasiLabs()
    {
        return $this->hasMany(ReservasiLab::class, 'jadwal_praktikum_id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function nilaiPraktikums()
    {
        return $this->hasMany(NilaiPraktikum::class, 'jadwal_praktikum_id');
    }

    public function presensiPraktikums()
    {
        return $this->hasMany(PresensiPraktikum::class, 'jadwal_praktikum_id');
    }

    public function getLokasiBadgeAttribute()
    {
        return match($this->lokasi) {
            'Laboratorium Fisika' => '<span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2 py-1"><i class="fas fa-atom me-1"></i> Lab Fisika</span>',
            'Laboratorium Kimia' => '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2 py-1"><i class="fas fa-vial me-1"></i> Lab Kimia</span>',
            'Laboratorium Biologi' => '<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1"><i class="fas fa-dna me-1"></i> Lab Biologi</span>',
            default => $this->lokasi
                ? '<span class="badge bg-info-subtle text-info rounded-pill px-2 py-1"><i class="fas fa-flask me-1"></i> ' . e($this->lokasi) . '</span>'
                : '<span class="text-muted small">-</span>',
        };
    }
}
