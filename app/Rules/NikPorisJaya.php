<?php

namespace App\Rules;

use App\Models\Penduduk;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NikPorisJaya implements ValidationRule
{
    /**
     * Kode wilayah Kemendagri untuk Kecamatan Batuceper, Kota Tangerang, Provinsi Banten:
     * 36 = Provinsi Banten, 71 = Kota Tangerang, 03 = Kecamatan Batuceper.
     */
    public const KODE_WILAYAH_BATUCEPER = '367103';

    public function __construct(
        private readonly bool $wajibTerdaftarPenduduk = true
    ) {}

    /**
     * Validasi struktur resmi 16 digit NIK sesuai ketentuan Kemendagri:
     * - Digit 1-2: Kode Provinsi (01-99)
     * - Digit 3-4: Kode Kabupaten/Kota (01-99)
     * - Digit 5-6: Kode Kecamatan (01-99)
     * - Digit 7-12: Tanggal Lahir (DDMMYY; perempuan DD + 40)
     * - Digit 13-16: Nomor Urut Registrasi (0001-9999)
     *
     * Mengembalikan pesan error (string) jika tidak valid, atau null jika struktur sah.
     */
    public static function cekStruktur(string $nik): ?string
    {
        $nik = trim($nik);

        if (!preg_match('/^[0-9]{16}$/', $nik)) {
            return 'NIK harus terdiri dari tepat 16 digit angka sesuai KTP-el.';
        }

        $prov = (int) substr($nik, 0, 2);
        $kab  = (int) substr($nik, 2, 2);
        $kec  = (int) substr($nik, 4, 2);

        if ($prov < 1 || $kab < 1 || $kec < 1) {
            return 'Kode wilayah pada 6 digit awal NIK tidak valid.';
        }

        $ddRaw = (int) substr($nik, 6, 2);
        $mm    = (int) substr($nik, 8, 2);
        $yy    = (int) substr($nik, 10, 2);

        $isValidDayRange = ($ddRaw >= 1 && $ddRaw <= 31) || ($ddRaw >= 41 && $ddRaw <= 71);
        if (!$isValidDayRange || $mm < 1 || $mm > 12) {
            return 'Format tanggal lahir pada NIK (digit ke-7 s.d. ke-12) tidak valid.';
        }

        $tanggalAsli = $ddRaw > 40 ? $ddRaw - 40 : $ddRaw;
        $validAbad20 = checkdate($mm, $tanggalAsli, 1900 + $yy);
        $validAbad21 = checkdate($mm, $tanggalAsli, 2000 + $yy);

        if (!$validAbad20 && !$validAbad21) {
            return 'Kombinasi tanggal dan bulan lahir pada NIK tidak valid secara kalender.';
        }

        $urut = substr($nik, 12, 4);
        if ($urut === '0000') {
            return 'Nomor urut pada 4 digit terakhir NIK tidak valid.';
        }

        return null;
    }

    /**
     * Ekstrak jenis kelamin ('L' atau 'P') dari digit ke-7 dan ke-8 NIK.
     */
    public static function deteksiJenisKelamin(string $nik): ?string
    {
        if (!preg_match('/^[0-9]{16}$/', $nik)) {
            return null;
        }

        $ddRaw = (int) substr($nik, 6, 2);

        return $ddRaw > 40 ? 'P' : 'L';
    }

    /**
     * Evaluasi lengkap 2 lapis untuk registrasi warga Kelurahan Poris Jaya:
     * 1. Validasi struktur 16 digit NIK Kemendagri.
     * 2. Validasi kecocokan dengan data induk penduduk Kelurahan Poris Jaya (m_penduduk)
     *    serta pengecekan kode wilayah Kecamatan Batuceper (367103).
     *
     * @return array{valid: bool, message: string, penduduk: ?Penduduk, kode_wilayah: string}
     */
    public static function evaluasiRegistrasi(string $nik): array
    {
        $nik = trim($nik);
        $kodeWilayah = strlen($nik) >= 6 ? substr($nik, 0, 6) : '';

        $errorStruktur = self::cekStruktur($nik);
        if ($errorStruktur !== null) {
            return [
                'valid' => false,
                'message' => $errorStruktur,
                'penduduk' => null,
                'kode_wilayah' => $kodeWilayah,
            ];
        }

        $penduduk = Penduduk::where('nik', $nik)->first();

        if ($penduduk) {
            if (!$penduduk->is_aktif) {
                return [
                    'valid' => false,
                    'message' => 'Status kependudukan untuk NIK ini tercatat tidak aktif di Kelurahan Poris Jaya. Silakan hubungi loket kelurahan untuk klarifikasi.',
                    'penduduk' => $penduduk,
                    'kode_wilayah' => $kodeWilayah,
                ];
            }

            return [
                'valid' => true,
                'message' => 'NIK terverifikasi dalam data kependudukan Kelurahan Poris Jaya.',
                'penduduk' => $penduduk,
                'kode_wilayah' => $kodeWilayah,
            ];
        }

        if ($kodeWilayah !== self::KODE_WILAYAH_BATUCEPER) {
            return [
                'valid' => false,
                'message' => "Kode wilayah pada 6 digit awal NIK ({$kodeWilayah}) bukan wilayah Kecamatan Batuceper, Kota Tangerang (367103), dan NIK tidak terdaftar dalam data kependudukan Kelurahan Poris Jaya.",
                'penduduk' => null,
                'kode_wilayah' => $kodeWilayah,
            ];
        }

        return [
            'valid' => false,
            'message' => 'NIK berada di wilayah Kecamatan Batuceper (367103), namun belum terdaftar dalam data kependudukan Kelurahan Poris Jaya. Silakan melapor ke Ketua RT/RW atau loket kelurahan untuk pemutakhiran data.',
            'penduduk' => null,
            'kode_wilayah' => $kodeWilayah,
        ];
    }

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $nik = trim((string) $value);

        if (!$this->wajibTerdaftarPenduduk) {
            $err = self::cekStruktur($nik);
            if ($err !== null) {
                $fail($err);
            }

            return;
        }

        $hasil = self::evaluasiRegistrasi($nik);
        if (!$hasil['valid']) {
            $fail($hasil['message']);
        }
    }
}
