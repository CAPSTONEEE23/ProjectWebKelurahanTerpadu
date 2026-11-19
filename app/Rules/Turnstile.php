<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Turnstile implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $secretKey = config('services.turnstile.secret_key');

        // Jika secret key belum diatur, lewati agar tidak memblokir proses
        if (empty($secretKey)) {
            return;
        }

        if (empty($value) || !is_string($value)) {
            $fail('Verifikasi keamanan (CAPTCHA) wajib diselesaikan.');
            return;
        }

        try {
            $response = Http::asForm()->timeout(10)->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret'   => $secretKey,
                'response' => $value,
                'remoteip' => request()->ip(),
            ]);

            if (!$response->successful() || !$response->json('success')) {
                $errorCodes = $response->json('error-codes', []);
                Log::warning('Cloudflare Turnstile verification failed', [
                    'ip'          => request()->ip(),
                    'error_codes' => $errorCodes,
                ]);

                $fail('Verifikasi keamanan (CAPTCHA) tidak valid atau telah kedaluwarsa. Silakan centang kembali.');
            }
        } catch (\Throwable $e) {
            Log::error('Cloudflare Turnstile connection error', [
                'message' => $e->getMessage(),
            ]);
            $fail('Gagal memverifikasi keamanan CAPTCHA. Silakan muat ulang halaman dan coba lagi.');
        }
    }
}
