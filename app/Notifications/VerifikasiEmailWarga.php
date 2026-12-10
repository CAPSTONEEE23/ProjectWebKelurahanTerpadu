<?php

namespace App\Notifications;

use App\Models\PengaturanKelurahan;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;

/**
 * Email verifikasi alamat email warga setelah pendaftaran akun baru.
 */
class VerifikasiEmailWarga extends Notification
{
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Buat URL verifikasi bertanda tangan sementara (berlaku 60 menit).
     */
    public function verificationUrl(object $notifiable): string
    {
        return URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(60),
            [
                'id'   => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ]
        );
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = $this->verificationUrl($notifiable);

        $introLines = [
            'Terima kasih telah mendaftar di Portal Layanan Warga Kelurahan Poris Jaya.',
            'Tinggal satu langkah lagi agar akun Anda aktif. Silakan klik tombol di bawah ini untuk memastikan bahwa alamat email ini benar milik Anda.',
        ];

        $outroLines = [
            'Setelah email terverifikasi, Anda bisa langsung masuk untuk mengajukan surat keterangan, mengirim pengaduan lingkungan, atau meminjam fasilitas kelurahan.',
            'Jika Anda tidak pernah merasa mendaftar di website Kelurahan Poris Jaya, silakan abaikan email ini.',
        ];

        return (new MailMessage)
            ->subject('Verifikasi Alamat Email — Kelurahan Poris Jaya')
            ->greeting('Yth. Bapak/Ibu ' . $notifiable->name . ',')
            ->line($introLines[0])
            ->line($introLines[1])
            ->action('Verifikasi Email Saya', $url)
            ->line($outroLines[0])
            ->line($outroLines[1])
            ->view('emails.kelurahan', [
                'badgeText'  => 'Verifikasi Akun Warga',
                'subject'    => 'Verifikasi Alamat Email — Kelurahan Poris Jaya',
                'greeting'   => 'Yth. Bapak/Ibu ' . $notifiable->name . ',',
                'introLines' => $introLines,
                'infoItems'  => [
                    'Akun Email'   => $notifiable->email,
                    'Masa Berlaku' => '60 menit sejak email ini diterima',
                ],
                'actionText' => 'Verifikasi Email Saya',
                'actionUrl'  => $url,
                'outroLines' => $outroLines,
                'pengaturan' => PengaturanKelurahan::getAktif(),
            ]);
    }
}
