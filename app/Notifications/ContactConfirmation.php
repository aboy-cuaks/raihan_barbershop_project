<?php

namespace App\Notifications;

use App\Models\Pertanyaan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactConfirmation extends Notification
{
    use Queueable;

    public function __construct(public Pertanyaan $pertanyaan)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $p = $this->pertanyaan;

        return (new MailMessage)
            ->subject('Pesan Anda Sudah Kami Terima - FM Barbershop')
            ->greeting('Halo, ' . $p->nama . '!')
            ->line('Terima kasih sudah menghubungi FM Barbershop. Pesan Anda sudah kami terima dan akan segera kami balas.')
            ->line('Berikut salinan pesan yang Anda kirim:')
            ->line('Subjek: ' . ($p->subjek ?: '-'))
            ->line('Pesan: ' . $p->pertanyaan)
            ->line('Jika Anda tidak merasa mengirim pesan ini, abaikan saja email ini.')
            ->salutation('Salam, FM Barbershop');
    }
}
