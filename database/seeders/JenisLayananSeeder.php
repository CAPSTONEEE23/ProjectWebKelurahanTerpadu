<?php

namespace Database\Seeders;

use App\Models\DokumenPermohonan;
use App\Models\JenisLayanan;
use App\Models\SyaratLayanan;
use Illuminate\Database\Seeder;

class JenisLayananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Mengacu pada pola pelayanan terpadu Pemkot Tangerang (Tangerang LIVE – PANGKAS – PATEN):
     * layanan yang membutuhkan pengantar kewilayahan (SKU, SKTM, Kematian) diverifikasi
     * secara digital berjenjang Ketua RT -> Ketua RW di dalam sistem, sehingga warga tidak
     * perlu mengunggah surat pengantar fisik terpisah.
     */
    public function run(): void
    {
        $layananList = [
            [
                'kode_layanan' => 'SKCK',
                'nama_layanan' => 'Surat Pengantar SKCK',
                'slug' => 'surat-pengantar-skck',
                'deskripsi' => 'Surat pengantar dari Kelurahan untuk pengurusan Surat Keterangan Catatan Kepolisian (SKCK) di Polsek / Polres.',
                'estimasi_hari' => 1,
                'biaya' => 0,
                'perlu_persetujuan_lurah' => true,
                'icon' => 'shield-check',
                'syarat' => [
                    ['nama_syarat' => 'KTP Pemohon (Asli / Fotokopi)', 'keterangan' => 'Format JPG/PNG/PDF, maks 2MB', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 1],
                    ['nama_syarat' => 'Kartu Keluarga (KK)', 'keterangan' => 'Format JPG/PNG/PDF, maks 2MB', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 2],
                    ['nama_syarat' => 'Pas Foto 4x6 (Background Merah)', 'keterangan' => 'Format JPG/PNG, maks 2MB', 'is_wajib' => false, 'tipe_file' => 'jpg,jpeg,png', 'urutan' => 3],
                ],
            ],
            [
                'kode_layanan' => 'DOMISILI',
                'nama_layanan' => 'Surat Keterangan Domisili Warga',
                'slug' => 'surat-keterangan-domisili-warga',
                'deskripsi' => 'Surat keterangan resmi yang menyatakan bahwa pemohon bertempat tinggal/berdomisili di wilayah Kelurahan Poris Jaya.',
                'estimasi_hari' => 1,
                'biaya' => 0,
                'perlu_persetujuan_lurah' => true,
                'icon' => 'home',
                'syarat' => [
                    ['nama_syarat' => 'KTP Pemohon', 'keterangan' => 'Format JPG/PNG/PDF, maks 2MB', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 1],
                    ['nama_syarat' => 'Kartu Keluarga (KK)', 'keterangan' => 'Format JPG/PNG/PDF, maks 2MB', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 2],
                    ['nama_syarat' => 'Bukti Domisili / PBB / Perjanjian Sewa (Bagi Pendatang)', 'keterangan' => 'Wajib bagi warga pendatang yang belum ber-KTP Poris Jaya', 'is_wajib' => false, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 3],
                ],
            ],
            [
                'kode_layanan' => 'SKU',
                'nama_layanan' => 'Surat Keterangan Usaha (SKU)',
                'slug' => 'surat-keterangan-usaha',
                'deskripsi' => 'Surat keterangan untuk legalitas usaha mikro/kecil masyarakat di wilayah Kelurahan Poris Jaya (keperluan perbankan/modal usaha).',
                'estimasi_hari' => 2,
                'biaya' => 0,
                'perlu_persetujuan_lurah' => true,
                'icon' => 'briefcase',
                'syarat' => [
                    ['nama_syarat' => 'KTP Pemilik Usaha', 'keterangan' => 'Format JPG/PNG/PDF, maks 2MB', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 1],
                    ['nama_syarat' => 'Kartu Keluarga (KK)', 'keterangan' => 'Format JPG/PNG/PDF, maks 2MB', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 2],
                    ['nama_syarat' => 'Foto Tempat / Kegiatan Usaha', 'keterangan' => 'Foto jelas aktivitas atau plang tempat usaha', 'is_wajib' => true, 'tipe_file' => 'jpg,jpeg,png', 'urutan' => 3],
                    ['nama_syarat' => 'Surat Pernyataan / Keterangan Lingkungan (Opsional)', 'keterangan' => 'Format PDF/JPG jika usaha berada di pemukiman padat', 'is_wajib' => false, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 4],
                ],
            ],
            [
                'kode_layanan' => 'SKTM',
                'nama_layanan' => 'Surat Keterangan Tidak Mampu (SKTM)',
                'slug' => 'surat-keterangan-tidak-mampu',
                'deskripsi' => 'Surat keterangan untuk keperluan beasiswa, bantuan kesehatan (BPJS PBI/Rumah Sakit), atau keringanan biaya pendidikan.',
                'estimasi_hari' => 2,
                'biaya' => 0,
                'perlu_persetujuan_lurah' => true,
                'icon' => 'heart',
                'syarat' => [
                    ['nama_syarat' => 'KTP Pemohon / Kepala Keluarga', 'keterangan' => 'Format JPG/PNG/PDF, maks 2MB', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 1],
                    ['nama_syarat' => 'Kartu Keluarga (KK)', 'keterangan' => 'Format JPG/PNG/PDF, maks 2MB', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 2],
                    ['nama_syarat' => 'Surat Pernyataan Tidak Mampu Bermaterai', 'keterangan' => 'Surat pernyataan kondisi ekonomi keluarga bermaterai Rp 10.000', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 3],
                    ['nama_syarat' => 'Foto Rumah Tampak Depan', 'keterangan' => 'Foto rumah tempat tinggal pemohon', 'is_wajib' => true, 'tipe_file' => 'jpg,jpeg,png', 'urutan' => 4],
                ],
            ],
            [
                'kode_layanan' => 'BELUM_NIKAH',
                'nama_layanan' => 'Surat Keterangan Belum Menikah',
                'slug' => 'surat-keterangan-belum-menikah',
                'deskripsi' => 'Surat keterangan status lajang / belum pernah menikah untuk keperluan melamar pekerjaan, beasiswa, atau pendaftaran KUA.',
                'estimasi_hari' => 1,
                'biaya' => 0,
                'perlu_persetujuan_lurah' => true,
                'icon' => 'user',
                'syarat' => [
                    ['nama_syarat' => 'KTP Pemohon', 'keterangan' => 'Format JPG/PNG/PDF, maks 2MB', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 1],
                    ['nama_syarat' => 'Kartu Keluarga (KK)', 'keterangan' => 'Format JPG/PNG/PDF, maks 2MB', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 2],
                    ['nama_syarat' => 'Surat Pernyataan Belum Menikah Bermaterai', 'keterangan' => 'Surat pernyataan bermaterai Rp 10.000 diketahui saksi keluarga', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 3],
                ],
            ],
            self::layananSkbmr(),
        ];

        // Hapus syarat 'Surat Pengantar RT/RW' dan syarat duplikat lama yang belum dipakai dokumen warga
        // agar warga tidak diminta mengunggah pengantar kertas ganda saat verifikasi RT/RW berjalan di sistem.
        $terpakaiIds = DokumenPermohonan::distinct()->pluck('syarat_layanan_id');
        SyaratLayanan::whereIn('nama_syarat', [
                'Surat Pengantar RT/RW',
                'Bukti Domisili / PBB / Perjanjian Sewa',
                'Surat Pernyataan Tidak Mampu / Pengantar Lingkungan',
                'Surat Kematian dari RS / Puskesmas / RT',
                'Surat Keterangan Kematian RS / Puskesmas / Pengantar RT (Jika Meninggal di Rumah)',
            ])
            ->whereNotIn('id', $terpakaiIds)
            ->delete();

        foreach ($layananList as $item) {
            $syaratList = $item['syarat'];
            unset($item['syarat']);

            // Sesuai ketentuan umum pelayanan kelurahan di Kota Tangerang (pola PANGKAS -> PATEN),
            // seluruh layanan surat keterangan kelurahan melewati verifikasi pengantar digital RT -> RW.
            $item['perlu_pengantar_rt_rw'] = true;
            $item['is_aktif'] = true;

            $layanan = JenisLayanan::updateOrCreate(
                ['kode_layanan' => $item['kode_layanan']],
                $item
            );

            foreach ($syaratList as $syaratData) {
                $syaratData['jenis_layanan_id'] = $layanan->id;
                SyaratLayanan::updateOrCreate(
                    [
                        'jenis_layanan_id' => $layanan->id,
                        'nama_syarat' => $syaratData['nama_syarat'],
                    ],
                    $syaratData
                );
            }
        }

        // Nonaktifkan layanan KEMATIAN agar tidak tampil di katalog warga/publik
        JenisLayanan::where('kode_layanan', 'KEMATIAN')->update(['is_aktif' => false]);
    }

    /**
     * Surat Keterangan Belum Memiliki Rumah (SKBMR) — pengganti layanan Kematian yang dinonaktifkan.
     * Umumnya diminta bank sebagai syarat KPR rumah bersubsidi (FLPP). Pengisiannya sederhana:
     * identitas diambil dari data kependudukan pemohon, warga cukup mengisi keperluan dan mengunggah syarat.
     * Dipakai juga oleh migrasi 2026_12_13_000001 agar database yang sudah berjalan ikut mendapat layanan ini.
     */
    public static function layananSkbmr(): array
    {
        return [
            'kode_layanan' => 'SKBMR',
            'nama_layanan' => 'Surat Keterangan Belum Memiliki Rumah',
            'slug' => 'surat-keterangan-belum-memiliki-rumah',
            'deskripsi' => 'Surat keterangan bahwa pemohon belum memiliki rumah tinggal sendiri, umumnya untuk persyaratan KPR rumah bersubsidi (FLPP) di bank penyalur.',
            'estimasi_hari' => 1,
            'biaya' => 0,
            'perlu_persetujuan_lurah' => true,
            'perlu_pengantar_rt_rw' => true,
            'icon' => 'home-modern',
            'syarat' => [
                ['nama_syarat' => 'KTP Pemohon', 'keterangan' => 'Format JPG/PNG/PDF, maks 2MB', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 1],
                ['nama_syarat' => 'Kartu Keluarga (KK)', 'keterangan' => 'Format JPG/PNG/PDF, maks 2MB', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 2],
                ['nama_syarat' => 'Surat Pernyataan Belum Memiliki Rumah Bermaterai', 'keterangan' => 'Surat pernyataan bermaterai Rp 10.000 ditandatangani pemohon (formulir dari bank penyalur KPR dapat digunakan)', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 3],
            ],
        ];
    }

    /**
     * Tambahkan satu layanan beserta syaratnya hanya bila kodenya belum ada
     * (tidak menimpa perubahan yang sudah dibuat admin).
     */
    public static function tambahJikaBelumAda(array $item): JenisLayanan
    {
        $syaratList = $item['syarat'];
        unset($item['syarat']);

        $layanan = JenisLayanan::firstOrCreate(
            ['kode_layanan' => $item['kode_layanan']],
            $item + ['is_aktif' => true]
        );

        if ($layanan->wasRecentlyCreated) {
            foreach ($syaratList as $syaratData) {
                SyaratLayanan::create($syaratData + ['jenis_layanan_id' => $layanan->id]);
            }
        }

        return $layanan;
    }
}
