<?php

namespace App\Notifications;

use App\Models\PengaturanKelurahan;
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

        $introLines = [
            'Kami menerima permintaan untuk mengatur ulang kata sandi akun Anda pada layanan daring Kelurahan Poris Jaya.',
            'Silakan klik tombol di bawah ini untuk membuat kata sandi baru yang mudah Anda ingat namun tetap aman.',
        ];

        $outroLines = [
            "Demi keamanan, tautan ini hanya berlaku selama {$menit} menit dan hanya bisa dipakai satu kali.",
            'Jika Anda tidak merasa meminta ganti kata sandi, abaikan saja email ini. Akun dan kata sandi Anda tetap aman seperti semula.',
        ];

        return (new MailMessage)
            ->subject('Pemulihan Kata Sandi — Kelurahan Poris Jaya')
            ->greeting('Yth. ' . $notifiable->name . ',')
            ->line($introLines[0])
            ->action('Atur Ulang Kata Sandi', $url)
            ->line($outroLines[0])
            ->line($outroLines[1])
            ->salutation("Hormat kami,\nKelurahan Poris Jaya")
            ->view('emails.kelurahan', [
                'badgeText'  => 'Pemulihan Kata Sandi',
                'subject'    => 'Pemulihan Kata Sandi — Kelurahan Poris Jaya',
                'greeting'   => 'Yth. Bapak/Ibu ' . $notifiable->name . ',',
                'introLines' => $introLines,
                'infoItems'  => [
                    'Akun Email'   => $notifiable->getEmailForPasswordReset(),
                    'Masa Berlaku' => "{$menit} menit (sekali pakai)",
                ],
                'actionText' => 'Atur Ulang Kata Sandi',
                'actionUrl'  => $url,
                'outroLines' => $outroLines,
                'pengaturan' => PengaturanKelurahan::getAktif(),
            ]);
    }
}
