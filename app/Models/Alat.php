<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function peminjamans()
    {
        return $this->hasMany(PeminjamanAlat::class, 'alat_id');
    }

    public function laporanKerusakans()
    {
        return $this->hasMany(LaporanKerusakan::class, 'alat_id');
    }

    public function getJumlahDipinjamAttribute()
    {
        return $this->peminjamans()
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->sum('jumlah_pinjam');
    }

    /**
     * Sisa alat pada jam sebuah booking, setelah dikurangi alat yang sudah dijanjikan
     * atau masih dipinjam pada waktu itu. Dua booking di jam berbeda boleh memakai alat yang sama.
     */
    public function stokUntukBooking(string $tanggal, string $mulai, string $selesai): int
    {
        $tanggal = Carbon::parse($tanggal)->toDateString();
        $mulai = Carbon::parse($mulai)->format('H:i');
        $selesai = Carbon::parse($selesai)->format('H:i');

        $terpakai = $this->peminjamans()
            ->with('reservasiLab')
            ->whereIn('status', ['disetujui', 'dipinjam', 'terlambat'])
            ->get()
            ->filter(function (PeminjamanAlat $pinjam) use ($tanggal, $mulai, $selesai) {
                $kembali = $pinjam->tgl_kembali_rencana->toDateString();

                // Belum kembali padahal sudah lewat batas: jangan dianggap tersedia
                if ($pinjam->status !== 'disetujui' && $kembali < now()->toDateString()) {
                    return true;
                }

                if ($booking = $pinjam->reservasiLab) {
                    return $booking->tanggal->toDateString() === $tanggal
                        && Carbon::parse($booking->waktu_mulai)->format('H:i') < $selesai
                        && Carbon::parse($booking->waktu_selesai)->format('H:i') > $mulai;
                }

                return $pinjam->tgl_pinjam->toDateString() <= $tanggal && $kembali >= $tanggal;
            })
            ->sum('jumlah_pinjam');

        return max(0, $this->jumlah - $terpakai);
    }

    /**
     * Sisa alat untuk peminjaman biasa pada rentang tanggal tertentu: stok sekarang dikurangi
     * alat yang dijanjikan ke booking lab. Booking di jam berbeda bisa bergantian memakai alat
     * yang sama, jadi yang dihitung adalah pemakaian terbanyak pada satu waktu.
     */
    public function stokUntukPeriode($mulai, $selesai): int
    {
        $mulai = max(Carbon::parse($mulai)->toDateString(), now()->toDateString());
        $selesai = max(Carbon::parse($selesai)->toDateString(), $mulai);

        $janji = $this->peminjamans()
            ->with('reservasiLab')
            ->where('status', 'disetujui')
            ->whereNotNull('reservasi_lab_id')
            ->get()
            ->map(function (PeminjamanAlat $pinjam) {
                $tanggal = $pinjam->reservasiLab->tanggal->toDateString();

                return [
                    'jumlah' => $pinjam->jumlah_pinjam,
                    'tanggal' => $tanggal,
                    'mulai' => Carbon::parse($tanggal . ' ' . $pinjam->reservasiLab->waktu_mulai),
                    'selesai' => Carbon::parse($tanggal . ' ' . $pinjam->reservasiLab->waktu_selesai),
                ];
            })
            ->filter(fn($j) => $j['tanggal'] >= $mulai && $j['tanggal'] <= $selesai && $j['selesai']->isFuture());

        $puncak = $janji->map(
            fn($j) => $janji->filter(fn($k) => $k['mulai'] <= $j['mulai'] && $k['selesai'] > $j['mulai'])->sum('jumlah')
        )->max() ?? 0;

        return max(0, $this->stok_tersedia - $puncak);
    }

    public function getStokTersediaAttribute()
    {
        $tersedia = $this->jumlah - $this->jumlah_dipinjam;
        return max(0, $tersedia);
    }
}
