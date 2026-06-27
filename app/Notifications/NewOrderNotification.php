<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Pesanan;

class NewOrderNotification extends Notification
{
    use Queueable;

    public $pesanan;

    /**
     * Create a new notification instance.
     */
    public function __construct(Pesanan $pesanan)
    {
        $this->pesanan = $pesanan;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        $this->pesanan->load('pelanggan');
        $namaPelanggan = $this->pesanan->pelanggan ? $this->pesanan->pelanggan->name : 'Pelanggan';

        return [
            'pesanan_id' => $this->pesanan->id,
            'order_code' => $this->pesanan->order_code,
            'message'    => "Pesanan baru {$this->pesanan->order_code} masuk dari {$namaPelanggan}.",
            'link'       => route('admin.pesanan.index', ['highlight' => $this->pesanan->id]),
        ];
    }
}
