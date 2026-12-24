<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class NilaiPraktikum extends Model
{
    use HasFactory;

    protected $table = 'nilai_praktikums';

    protected $fillable = [
        'siswa_id',
        'guru_id',
        'mata_pelajaran_id',
        'jadwal_praktikum_id',
        'topik_praktikum',
        'file_laporan',
        'status_laporan',
        'tgl_pengumpulan',
        'feedback_guru',
        'nilai_pretest',
        'nilai_keterampilan',
        'nilai_laporan',
        'nilai_akhir',
        'predikat',
        'catatan',
    ];

    protected $casts = [
        'nilai_pretest' => 'decimal:2',
        'nilai_keterampilan' => 'decimal:2',
        'nilai_laporan' => 'decimal:2',
        'nilai_akhir' => 'decimal:2',
        'tgl_pengumpulan' => 'datetime',
    ];

    public function getStatusLaporanBadgeAttribute()
    {
        return match($this->status_laporan) {
            'belum_mengumpulkan' => '<span class="badge bg-secondary"><i class="fas fa-hourglass-start me-1"></i> Belum Mengumpulkan</span>',
            'menunggu_koreksi' => '<span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> Menunggu Koreksi</span>',
            'perlu_revisi' => '<span class="badge bg-danger"><i class="fas fa-exclamation-triangle me-1"></i> Perlu Revisi</span>',
            'selesai' => '<span class="badge bg-success"><i class="fas fa-check-double me-1"></i> Selesai Dinilai</span>',
            default => '<span class="badge bg-secondary">' . ucfirst($this->status_laporan) . '</span>',
        };
    }

    /**
     * Guru hanya mengelola nilai pada jadwal yang diampunya. Nilai yang jadwalnya tidak punya
     * pengampu dikelola guru yang menginputnya. Admin mengelola semuanya.
     */
    public function scopeYangDikelola($query)
    {
        $guruId = Auth::guard('guru')->id();

        return $query->when($guruId, fn($q) => $q->where(fn($w) => $w
            ->whereHas('jadwal', fn($j) => $j->where('guru_id', $guruId))
            ->orWhere(fn($o) => $o
                ->where('guru_id', $guruId)
                ->whereDoesntHave('jadwal', fn($j) => $j->whereNotNull('guru_id')))));
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function mapel()
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalPraktikum::class, 'jadwal_praktikum_id');
    }

    // Alias for jadwal() - used in eager loading
    public function jadwalPraktikum()
    {
        return $this->belongsTo(JadwalPraktikum::class, 'jadwal_praktikum_id');
    }

    public static function hitungNilaiAkhir($pretest, $keterampilan, $laporan)
    {
        // Bobot: Pretest 25%, Keterampilan/K3 40%, Laporan 35%
        return round(($pretest * 0.25) + ($keterampilan * 0.40) + ($laporan * 0.35), 2);
    }

    public static function tentukanPredikat($nilaiAkhir)
    {
        if ($nilaiAkhir >= 85) return 'A';
        if ($nilaiAkhir >= 75) return 'B';
        if ($nilaiAkhir >= 60) return 'C';
        return 'D';
    }

    public function getPredikatBadgeAttribute()
    {
        return match($this->predikat) {
            'A' => '<span class="badge bg-success px-2 py-1"><i class="fas fa-star me-1"></i> A (Sangat Baik)</span>',
            'B' => '<span class="badge bg-primary px-2 py-1"><i class="fas fa-thumbs-up me-1"></i> B (Baik)</span>',
            'C' => '<span class="badge bg-warning text-dark px-2 py-1"><i class="fas fa-exclamation-circle me-1"></i> C (Cukup)</span>',
            'D' => '<span class="badge bg-danger px-2 py-1"><i class="fas fa-times-circle me-1"></i> D (Kurang)</span>',
            default => '<span class="badge bg-secondary">' . $this->predikat . '</span>',
        };
    }
}
