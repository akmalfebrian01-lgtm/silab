<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresensiPraktikum extends Model
{
    use HasFactory;

    protected $table = 'presensi_praktikums';

    protected $fillable = [
        'jadwal_praktikum_id',
        'siswa_id',
        'guru_id',
        'tanggal',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function jadwal()
    {
        return $this->belongsTo(JadwalPraktikum::class, 'jadwal_praktikum_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'Hadir' => '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Hadir</span>',
            'Izin' => '<span class="badge bg-info text-dark"><i class="fas fa-info-circle me-1"></i> Izin</span>',
            'Sakit' => '<span class="badge bg-warning text-dark"><i class="fas fa-procedures me-1"></i> Sakit</span>',
            'Alpa' => '<span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i> Alpa</span>',
            default => '<span class="badge bg-secondary">' . $this->status . '</span>',
        };
    }
}
