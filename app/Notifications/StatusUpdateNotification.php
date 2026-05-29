<?php

namespace App\Notifications;

use App\Models\Pengajuan;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StatusUpdateNotification extends Notification
{
    use Queueable;

    protected $pengajuan;

    public function __construct(Pengajuan $pengajuan)
    {
        $this->pengajuan = $pengajuan;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        $statusLabels = [
            'diverifikasi' => 'telah diverifikasi',
            'diproses'     => 'sedang diproses',
            'selesai'      => 'telah selesai — surat Anda sudah tersedia untuk diunduh',
            'diserahkan'   => 'sudah diserahkan — silakan konfirmasi penerimaan surat',
            'diterima'     => 'telah diterima — terima kasih, pengajuan selesai',
            'ditolak'      => 'telah ditolak',
        ];

        $label = $statusLabels[$this->pengajuan->status] ?? $this->pengajuan->status;

        return [
            'id' => $this->pengajuan->id,
            'nomor_pengajuan' => $this->pengajuan->nomor_pengajuan,
            'status' => $this->pengajuan->status,
            'message' => 'Pengajuan ' . $this->pengajuan->nomor_pengajuan . ' ' . $label . '.',
            'catatan' => $this->pengajuan->catatan_petugas ?? $this->pengajuan->catatan_admin,
            'url' => route('warga.pengajuan.show', $this->pengajuan->id),
        ];
    }
}
