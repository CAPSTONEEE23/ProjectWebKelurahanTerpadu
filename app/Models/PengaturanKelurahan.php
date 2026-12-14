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
     * Alamat dan telepon kantor sesuai kop surat dinas resmi Kelurahan Poris Jaya.
     * Email bawaan memakai pos-el resmi Kecamatan Batuceper (tangerangkota.go.id) selaku
     * pembina wilayah selama kelurahan belum menerbitkan alamat pos-el khusus; admin tetap
     * dapat memperbarui email maupun nomor WhatsApp kapan saja lewat menu Pengaturan.
     */
    public const ALAMAT_KANTOR = 'Jl. KH. Maulana Hasanudin, Simprug Di Poris, Kelurahan Poris Jaya, Kecamatan Batuceper, Kota Tangerang, Banten 15122';

    public const TELEPON_KANTOR = '(021) 5574-6447';

    public const EMAIL_RESMI = 'kec.batuceper@tangerangkota.go.id';

    public const JAM_PELAYANAN = 'Senin - Jumat: 08:00 - 15:30 WIB';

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
            'alamat_kantor' => self::ALAMAT_KANTOR,
            'no_telepon' => self::TELEPON_KANTOR,
            'no_whatsapp' => null,
            'email_resmi' => self::EMAIL_RESMI,
            'jam_pelayanan' => self::JAM_PELAYANAN,
            'nama_lurah' => 'Indra Janusubekti, S.STP, M.Si',
            'nip_lurah' => '',
            'jabatan_penandatangan' => 'LURAH PORIS JAYA',
        ]);
    }
}
