<?php

namespace App\Notifications;

use App\Models\Pengajuan;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PengajuanBaruNotification extends Notification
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
        return [
            'id' => $this->pengajuan->id,
            'nomor_pengajuan' => $this->pengajuan->nomor_pengajuan,
            'warga_nama' => $this->pengajuan->warga->nama ?? 'Warga',
            'layanan_nama' => $this->pengajuan->layanan->nama_layanan ?? 'Layanan',
            'tanggal' => $this->pengajuan->created_at->format('d M Y, H:i'),
            'message' => 'Ada pengajuan surat baru dari ' . ($this->pengajuan->warga->nama ?? 'Warga'),
            'url' => route('admin.pengajuan.show', $this->pengajuan->id),
        ];
    }
}
