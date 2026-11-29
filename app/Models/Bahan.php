<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bahan extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_kadaluarsa' => 'date',
    ];

    public function getIsStokMenipisAttribute()
    {
        return $this->jumlah <= ($this->stok_minimum ?? 5);
    }

    public function getIsKadaluarsaAttribute()
    {
        if (!$this->tgl_kadaluarsa)
            return false;
        return $this->tgl_kadaluarsa->isPast();
    }

    public function getIsHampirKadaluarsaAttribute()
    {
        if (!$this->tgl_kadaluarsa)
            return false;
        return !$this->is_kadaluarsa && $this->tgl_kadaluarsa->diffInDays(Carbon::today()) <= 30;
    }

    public function getStatusStokBadgeAttribute()
    {
        if ($this->jumlah <= 0) {
            return '<span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i> Habis (0)</span>';
        } elseif ($this->is_stok_menipis) {
            return '<span class="badge bg-warning text-dark"><i class="fas fa-exclamation-triangle me-1"></i> Menipis (' . $this->jumlah . ' ' . ($this->satuan ?? 'Unit') . ')</span>';
        }
        return '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Tersedia (' . $this->jumlah . ' ' . ($this->satuan ?? 'Unit') . ')</span>';
    }

    public function getStatusKadaluarsaBadgeAttribute()
    {
        if (!$this->tgl_kadaluarsa) {
            return '<span class="text-muted">-</span>';
        }
        if ($this->is_kadaluarsa) {
            return '<span class="badge bg-danger"><i class="fas fa-skull-crossbones me-1"></i> Expired (' . $this->tgl_kadaluarsa->format('d/m/Y') . ')</span>';
        } elseif ($this->is_hampir_kadaluarsa) {
            return '<span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> Segera Expired (' . $this->tgl_kadaluarsa->format('d/m/Y') . ')</span>';
        }
        return '<span class="badge bg-light text-dark border">' . $this->tgl_kadaluarsa->format('d/m/Y') . '</span>';
    }
}

