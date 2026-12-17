<?php

namespace App\Notifications;

use App\Models\PengajuanPrestasi;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StatusPrestasiNotification extends Notification
{
    use Queueable;

    public function __construct(
        public PengajuanPrestasi $prestasi,
        public string $judul,
        public string $pesan,
        public string $statusAksi,
        public string $url,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'pengajuan_id' => $this->prestasi->id,
            'kode_tiket' => $this->prestasi->kode_tiket,
            'judul' => $this->judul,
            'pesan' => $this->pesan,
            'status_aksi' => $this->statusAksi,
            'url' => $this->url,
        ];
    }
}
