<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Email tautan pemulihan kata sandi (berbahasa Indonesia).
 */
class ResetKataSandi extends Notification
{
    public function __construct(public string $token)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        $menit = (int) config('auth.passwords.' . config('auth.defaults.passwords') . '.expire', 60);

        return (new MailMessage)
            ->subject('Pemulihan Kata Sandi — Kelurahan Poris Jaya')
            ->greeting('Yth. ' . $notifiable->name . ',')
            ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun Anda pada layanan daring Kelurahan Poris Jaya.')
            ->action('Atur Ulang Kata Sandi', $url)
            ->line("Tautan ini berlaku selama {$menit} menit dan hanya dapat digunakan satu kali.")
            ->line('Jika Anda tidak merasa meminta pemulihan kata sandi, abaikan email ini. Kata sandi Anda tidak akan berubah.')
            ->salutation("Hormat kami,\nKelurahan Poris Jaya");
    }
}
