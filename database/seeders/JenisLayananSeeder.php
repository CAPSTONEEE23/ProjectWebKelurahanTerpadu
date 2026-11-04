<?php

namespace Database\Seeders;

use App\Models\JenisLayanan;
use App\Models\SyaratLayanan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JenisLayananSeeder extends Seeder
{
    /**
     * Run the database seeds.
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
                'perlu_persetujuan_lurah' => false,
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
                'perlu_persetujuan_lurah' => false,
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
                    ['nama_syarat' => 'Surat Pernyataan Tidak Mampu / Pengantar Lingkungan', 'keterangan' => 'Surat pernyataan ekonomi keluarga atau pengantar RT/RW bagi non-DTKS', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 3],
                    ['nama_syarat' => 'Foto Rumah Tampak Depan', 'keterangan' => 'Foto rumah tempat tinggal pemohon', 'is_wajib' => true, 'tipe_file' => 'jpg,jpeg,png', 'urutan' => 4],
                ],
            ],
            [
                'kode_layanan' => 'KEMATIAN',
                'nama_layanan' => 'Surat Keterangan Kematian',
                'slug' => 'surat-keterangan-kematian',
                'deskripsi' => 'Penerbitan surat keterangan kematian warga untuk pengurusan akta kematian di Disdukcapil atau administrasi pemakaman.',
                'estimasi_hari' => 1,
                'biaya' => 0,
                'perlu_persetujuan_lurah' => true,
                'icon' => 'user-minus',
                'syarat' => [
                    ['nama_syarat' => 'KTP Almarhum / Almarhumah', 'keterangan' => 'Format JPG/PNG/PDF', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 1],
                    ['nama_syarat' => 'KTP Pelapor (Ahli Waris/Keluarga)', 'keterangan' => 'Format JPG/PNG/PDF', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 2],
                    ['nama_syarat' => 'Kartu Keluarga (KK)', 'keterangan' => 'Format JPG/PNG/PDF', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 3],
                    ['nama_syarat' => 'Surat Keterangan Kematian RS / Puskesmas / Pengantar RT (Jika Meninggal di Rumah)', 'keterangan' => 'Sesuai ketentuan Dukcapil: lampirkan pengantar RT/RW khusus bila meninggal di rumah tanpa rekam medis RS', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 4],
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
                    ['nama_syarat' => 'KTP Pemohon', 'keterangan' => 'Format JPG/PNG/PDF', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 1],
                    ['nama_syarat' => 'Kartu Keluarga (KK)', 'keterangan' => 'Format JPG/PNG/PDF', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 2],
                    ['nama_syarat' => 'Surat Pernyataan Belum Menikah Bermaterai', 'keterangan' => 'Surat pernyataan bermaterai Rp 10.000 diketahui saksi keluarga', 'is_wajib' => true, 'tipe_file' => 'pdf,jpg,jpeg,png', 'urutan' => 3],
                ],
            ],
        ];

        foreach ($layananList as $item) {
            $syaratList = $item['syarat'];
            unset($item['syarat']);

            $item['perlu_pengantar_rt_rw'] = in_array($item['kode_layanan'], ['SKU', 'SKTM', 'KEMATIAN'], true);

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
    }
}
