<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanKelurahan extends Model
{
    protected $table = 'c_pengaturan_kelurahan';

    protected $fillable = [
        'nama_kelurahan',
        'kecamatan',
        'kota',
        'provinsi',
        'kode_pos',
        'alamat_kantor',
        'no_telepon',
        'no_whatsapp',
        'email_resmi',
        'jam_pelayanan',
        'nama_lurah',
        'nip_lurah',
        'jabatan_penandatangan',
    ];

    /**
     * Singleton helper to get active settings
     */
    public static function getAktif()
    {
        return static::firstOrCreate([], [
            'nama_kelurahan' => 'Kelurahan Poris Jaya',
            'kecamatan' => 'Kecamatan Batuceper',
            'kota' => 'Kota Tangerang',
            'provinsi' => 'Banten',
            'kode_pos' => '15122',
            'alamat_kantor' => 'Jl. Poris Jaya Raya No. 1, Batuceper, Kota Tangerang, Banten 15122',
            'no_telepon' => '(021) 5579-2810',
            'no_whatsapp' => '0812-9876-5432',
            'email_resmi' => 'kelurahan.porisjaya@tangerangkota.go.id',
            'jam_pelayanan' => 'Senin - Jumat: 08:00 - 15:30 WIB',
            'nama_lurah' => 'H. Saiful Anwar, S.Sos, M.Si',
            'nip_lurah' => '19760515 200312 1 005',
            'jabatan_penandatangan' => 'LURAH PORIS JAYA',
        ]);
    }
}
