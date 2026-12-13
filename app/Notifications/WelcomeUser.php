<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Password;

class WelcomeUser extends Notification
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $token = Password::createToken($notifiable);

        $resetUrl = route('password.reset', [
            'token' => $token,
            'email' => $notifiable->email,
        ]);

        $expire = config('auth.passwords.' . config('auth.defaults.passwords') . '.expire');

        return (new MailMessage)
            ->subject('Selamat Datang, ' . $notifiable->name . '!')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Akun Anda berhasil dibuat di FM Barbershop.')
            ->line('Nama: ' . $notifiable->name)
            ->line('Email: ' . $notifiable->email)
            ->line('Klik tombol di bawah untuk mengatur ulang password Anda.')
            ->action('Reset Password', $resetUrl)
            ->line('Link ini berlaku selama ' . $expire . ' menit.')
            ->salutation('Salam, FM Barbershop');
    }
}
