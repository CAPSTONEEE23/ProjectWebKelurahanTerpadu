<?php

namespace App\Support;

use App\Models\User;
use App\Models\WilayahRt;
use App\Models\WilayahRw;

/**
 * Pencarian dan penulisan baku nomor RW/RT terhadap data master wilayah.
 * Nomor dibandingkan sebagai angka ("5" = "005" = "RW 05"), disimpan 3 digit ("005").
 */
class Wilayah
{
    public static function format(?string $nilai): ?string
    {
        $angka = User::nomorWilayah($nilai);

        return $angka === null ? null : str_pad((string) $angka, 3, '0', STR_PAD_LEFT);
    }

    public static function cariRw(?string $nilai): ?WilayahRw
    {
        $angka = User::nomorWilayah($nilai);
        if ($angka === null) {
            return null;
        }

        return WilayahRw::all()->first(fn (WilayahRw $rw) => User::nomorWilayah($rw->nomor_rw) === $angka);
    }

    public static function cariRt(WilayahRw $rw, ?string $nilai): ?WilayahRt
    {
        $angka = User::nomorWilayah($nilai);
        if ($angka === null) {
            return null;
        }

        return WilayahRt::where('wilayah_rw_id', $rw->id)->get()
            ->first(fn (WilayahRt $rt) => User::nomorWilayah($rt->nomor_rt) === $angka);
    }
}
