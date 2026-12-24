<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

/**
 * Kabar ke siswa/guru tentang booking lab atau peminjaman alat miliknya.
 */
class StatusPengajuan extends Notification
{
    /**
     * @param  string  $menu  'reservasi' atau 'peminjaman': halaman yang dibuka saat diklik
     * @param  string  $hasil  'disetujui', 'ditolak', atau 'diubah'
     */
    public function __construct(
        private string $menu,
        private string $hasil,
        private string $judul,
        private string $pesan,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'menu' => $this->menu,
            'hasil' => $this->hasil,
            'judul' => $this->judul,
            'pesan' => $this->pesan,
        ];
    }
}
