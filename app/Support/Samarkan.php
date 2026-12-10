<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Penyamaran data pribadi untuk halaman publik dan dokumen yang mudah tersebar.
 */
class Samarkan
{
    /** NIK 16 digit: 6 digit awal (kode wilayah) dan 4 digit akhir tetap terlihat. */
    public static function nik(?string $nik): string
    {
        $nik = trim((string) $nik);
        if ($nik === '') {
            return '-';
        }
        if (strlen($nik) !== 16) {
            return str_repeat('*', strlen($nik));
        }

        return substr($nik, 0, 6) . '******' . substr($nik, -4);
    }

    /** "Budi Santoso" menjadi "Budi S******"; nama satu kata menjadi "S*****". */
    public static function nama(?string $nama): string
    {
        $kata = preg_split('/\s+/u', trim((string) $nama), -1, PREG_SPLIT_NO_EMPTY);
        if (!$kata) {
            return '-';
        }
        $samar = fn (string $k) => Str::substr($k, 0, 1) . str_repeat('*', max(1, Str::length($k) - 1));
        $awal = count($kata) > 1 ? array_shift($kata) . ' ' : '';

        return $awal . implode(' ', array_map($samar, $kata));
    }
}
