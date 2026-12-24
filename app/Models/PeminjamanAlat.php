<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeminjamanAlat extends Model
{
    use HasFactory;

    protected $table = 'peminjaman_alats';

    protected $fillable = [
        'kode_peminjaman',
        'alat_id',
        'reservasi_lab_id',
        'peminjam_type',
        'siswa_id',
        'guru_id',
        'nama_peminjam_luar',
        'user_id',
        'jumlah_pinjam',
        'tgl_pinjam',
        'tgl_kembali_rencana',
        'tgl_kembali_aktual',
        'status',
        'kondisi_pinjam',
        'kondisi_kembali',
        'keperluan',
        'catatan_admin',
        'denda',
    ];

    protected $casts = [
        'tgl_pinjam' => 'date',
        'tgl_kembali_rencana' => 'date',
        'tgl_kembali_aktual' => 'datetime',
        'denda' => 'decimal:2',
    ];

    public function alat()
    {
        return $this->belongsTo(Alat::class, 'alat_id');
    }

    public function reservasiLab()
    {
        return $this->belongsTo(ReservasiLab::class, 'reservasi_lab_id');
    }

    /**
     * Pengajuan yang harus ditinjau di menu Peminjaman Alat.
     * Alat dari booking lab ditinjau bersama booking-nya.
     */
    public function scopePerluTinjauan($query)
    {
        return $query->where('status', 'menunggu')->whereNull('reservasi_lab_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Aturan yang sama dengan pengecekan stok saat admin menyetujui.
     */
    public function stokCukup(): bool
    {
        return $this->alat && $this->alat->stok_tersedia >= $this->jumlah_pinjam;
    }

    public function getNamaPeminjamAttribute()
    {
        if ($this->peminjam_type === 'siswa' && $this->siswa) {
            return $this->siswa->nama . ' (Siswa - ' . ($this->siswa->kelas ?? 'Kelas N/A') . ')';
        } elseif ($this->peminjam_type === 'guru' && $this->guru) {
            return $this->guru->nama . ' (Guru)';
        }
        return $this->nama_peminjam_luar ?: 'Umum / Tamu';
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'menunggu' => '<span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> Menunggu</span>',
            'disetujui' => '<span class="badge bg-info text-dark"><i class="fas fa-check me-1"></i> Disetujui</span>',
            'dipinjam' => '<span class="badge bg-primary"><i class="fas fa-hand-holding me-1"></i> Sedang Dipinjam</span>',
            'dikembalikan' => '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Dikembalikan</span>',
            'ditolak' => '<span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i> Ditolak</span>',
            'terlambat' => '<span class="badge bg-danger"><i class="fas fa-exclamation-triangle me-1"></i> Terlambat</span>',
            default => '<span class="badge bg-secondary">' . ucfirst($this->status) . '</span>',
        };
    }
}
