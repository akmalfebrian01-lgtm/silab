<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanKerusakan extends Model
{
    use HasFactory;

    protected $table = 'laporan_kerusakans';

    protected $fillable = [
        'kode_laporan',
        'alat_id',
        'pelapor_type',
        'guru_id',
        'siswa_id',
        'deskripsi_kerusakan',
        'lokasi_lab',
        'foto_bukti',
        'tingkat_urgensi',
        'status',
        'tindakan_petugas',
        'biaya_perbaikan',
        'user_id',
    ];

    protected $casts = [
        'biaya_perbaikan' => 'decimal:2',
    ];

    public function alat()
    {
        return $this->belongsTo(Alat::class, 'alat_id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getNamaPelaporAttribute()
    {
        if ($this->pelapor_type === 'guru' && $this->guru) {
            return $this->guru->nama . ' (Guru)';
        } elseif ($this->pelapor_type === 'siswa' && $this->siswa) {
            return $this->siswa->nama . ' (Siswa - ' . ($this->siswa->kelas ?? '-') . ')';
        }
        return 'Petugas Lab / Admin';
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'menunggu' => '<span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> Menunggu Respon</span>',
            'dalam_perbaikan' => '<span class="badge bg-primary"><i class="fas fa-tools me-1"></i> Sedang Diperbaiki</span>',
            'selesai' => '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Selesai Diperbaiki</span>',
            'dihapus_inventaris' => '<span class="badge bg-danger"><i class="fas fa-ban me-1"></i> Dihapus dari Inventaris (Rusak Total)</span>',
            default => '<span class="badge bg-secondary">' . ucfirst($this->status) . '</span>',
        };
    }

    public function getUrgensiBadgeAttribute()
    {
        return match($this->tingkat_urgensi) {
            'Tinggi' => '<span class="badge bg-danger"><i class="fas fa-fire me-1"></i> Tinggi</span>',
            'Sedang' => '<span class="badge bg-warning text-dark"><i class="fas fa-exclamation me-1"></i> Sedang</span>',
            'Rendah' => '<span class="badge bg-secondary"><i class="fas fa-info-circle me-1"></i> Rendah</span>',
            default => '<span class="badge bg-secondary">' . $this->tingkat_urgensi . '</span>',
        };
    }
}
