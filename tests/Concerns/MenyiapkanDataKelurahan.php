<?php

namespace Tests\Concerns;

use App\Models\JenisLayanan;
use App\Models\Penduduk;
use App\Models\PermohonanLayanan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Str;

/**
 * Pembantu pembuatan data uji (peran, pengguna, layanan, permohonan).
 * Dipakai bersama RefreshDatabase pada database uji (SQLite memori) — tidak menyentuh MySQL.
 */
trait MenyiapkanDataKelurahan
{
    protected function peran(string $nama): Role
    {
        return Role::firstOrCreate(['nama_role' => $nama], ['display_name' => ucfirst($nama)]);
    }

    protected function buatUser(string $peran, array $atribut = []): User
    {
        $terverifikasiPada = array_key_exists('email_verified_at', $atribut)
            ? $atribut['email_verified_at']
            : now();
        unset($atribut['email_verified_at']);

        $user = User::create(array_merge([
            'name'     => 'Uji ' . ucfirst($peran) . ' ' . Str::random(4),
            'email'    => Str::random(10) . '@uji.test',
            'password' => 'KataSandiUji123',
            'role_id'  => $this->peran($peran)->id,
            'is_aktif' => true,
        ], $atribut));

        if ($terverifikasiPada !== null) {
            $user->forceFill(['email_verified_at' => $terverifikasiPada])->save();
        }

        // Akun warga sungguhan selalu tertaut ke data penduduk aktif (pendaftaran mewajibkannya).
        if ($peran === 'warga') {
            $this->tautkanPenduduk($user);
        }

        return $user->fresh();
    }

    private static int $urutNikUji = 0;

    /**
     * Buat (atau pakai yang sudah ada) data penduduk aktif yang cocok dengan akun warga uji.
     */
    protected function tautkanPenduduk(User $user): Penduduk
    {
        if (empty($user->nik)) {
            do {
                $nik = '3671030101900' . str_pad((string) (++self::$urutNikUji % 1000), 3, '0', STR_PAD_LEFT);
            } while (User::where('nik', $nik)->exists() || Penduduk::where('nik', $nik)->exists());
            $user->forceFill(['nik' => $nik])->save();
        }

        return Penduduk::firstOrCreate(['nik' => $user->nik], [
            'nama_lengkap'    => $user->name,
            'jenis_kelamin'   => 'L',
            'alamat'          => $user->alamat ?: 'Jl. Poris Indah No. 12',
            'rt'              => $user->rt ?: '004',
            'rw'              => $user->rw ?: '005',
            'status_domisili' => 'Tetap',
            'is_aktif'        => true,
        ]);
    }

    protected function buatWarga(string $rw = '005', string $rt = '004', array $atribut = []): User
    {
        return $this->buatUser('warga', array_merge(['rw' => $rw, 'rt' => $rt], $atribut));
    }

    protected function buatKetuaRt(string $rw = '005', string $rt = '004'): User
    {
        return $this->buatUser('rt_rw', ['rw' => $rw, 'rt' => $rt]);
    }

    protected function buatKetuaRw(string $rw = '005'): User
    {
        return $this->buatUser('rt_rw', ['rw' => $rw, 'rt' => null]);
    }

    protected function buatLayanan(array $atribut = []): JenisLayanan
    {
        $kode = strtoupper(Str::random(4));

        return JenisLayanan::create(array_merge([
            'kode_layanan'          => $kode,
            'nama_layanan'          => 'Surat Uji ' . $kode,
            'slug'                  => 'surat-uji-' . strtolower($kode),
            'deskripsi'             => 'Layanan untuk pengujian.',
            'estimasi_hari'         => 3,
            'biaya'                 => 0,
            'perlu_persetujuan_lurah' => false,
            'perlu_pengantar_rt_rw' => true,
            'is_aktif'              => true,
        ], $atribut));
    }

    protected function buatPermohonan(User $warga, array $atribut = [], ?JenisLayanan $layanan = null): PermohonanLayanan
    {
        $layanan ??= $this->buatLayanan();

        return PermohonanLayanan::create(array_merge([
            'nomor_tiket'       => 'PJ-SRV-UJI-' . strtoupper(Str::random(6)),
            'user_id'           => $warga->id,
            'jenis_layanan_id'  => $layanan->id,
            'catatan_pemohon'   => 'Pengajuan untuk pengujian.',
            'status'            => 'Diajukan',
            'rekomendasi_rt_rw' => 'Menunggu Verifikasi RT',
        ], $atribut));
    }
}
