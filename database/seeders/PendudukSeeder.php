<?php

namespace Database\Seeders;

use App\Models\Penduduk;
use Illuminate\Database\Seeder;

class PendudukSeeder extends Seeder
{
    /**
     * Data induk penduduk contoh Kelurahan Poris Jaya (Kec. Batuceper, Kota Tangerang, Kode Wilayah 367103).
     * Elemen data mengikuti Pasal 64 & Pasal 61 UU No. 24 Tahun 2013 tentang Administrasi Kependudukan.
     */
    public function run(): void
    {
        $data = [
            // === Warga demo yang sudah memiliki akun di m_users ===
            [
                'nik' => '3671010303950003',
                'no_kk' => '3671031204150003',
                'nama_lengkap' => 'Budi Santoso',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Tangerang',
                'tanggal_lahir' => '1995-03-03',
                'agama' => 'Islam',
                'status_perkawinan' => 'Kawin',
                'pekerjaan' => 'Karyawan Swasta',
                'kewarganegaraan' => 'WNI',
                'alamat' => 'Komplek Poris Indah Blok C2 No. 12, Poris Jaya',
                'rt' => '004',
                'rw' => '005',
                'status_domisili' => 'Tetap',
                'is_aktif' => true,
            ],
            [
                'nik' => '3671010202960008',
                'no_kk' => '3671031807160008',
                'nama_lengkap' => 'Siti Rahmawati',
                'jenis_kelamin' => 'P',
                'tempat_lahir' => 'Tangerang',
                'tanggal_lahir' => '1996-02-02',
                'agama' => 'Islam',
                'status_perkawinan' => 'Kawin',
                'pekerjaan' => 'Mengurus Rumah Tangga',
                'kewarganegaraan' => 'WNI',
                'alamat' => 'Komplek Poris Indah Blok A2 No. 8, Poris Jaya',
                'rt' => '002',
                'rw' => '005',
                'status_domisili' => 'Tetap',
                'is_aktif' => true,
            ],

            // === Warga asli Poris Jaya (Kode Wilayah 367103 - Batuceper) SIAP UJI REGISTRASI ===
            [
                'nik' => '3671031508980001',
                'no_kk' => '3671030502180011',
                'nama_lengkap' => 'Rizky Pratama',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Tangerang',
                'tanggal_lahir' => '1998-08-15',
                'agama' => 'Islam',
                'status_perkawinan' => 'Belum Kawin',
                'pekerjaan' => 'Pelajar/Mahasiswa',
                'kewarganegaraan' => 'WNI',
                'alamat' => 'Jl. Poris Jaya Raya No. 24, Poris Jaya, Batuceper',
                'rt' => '004',
                'rw' => '005',
                'status_domisili' => 'Tetap',
                'is_aktif' => true,
            ],
            [
                'nik' => '3671035205990002', // Perempuan: tanggal 12 + 40 = 52
                'no_kk' => '3671031903190022',
                'nama_lengkap' => 'Dewi Lestari',
                'jenis_kelamin' => 'P',
                'tempat_lahir' => 'Tangerang',
                'tanggal_lahir' => '1999-05-12',
                'agama' => 'Islam',
                'status_perkawinan' => 'Belum Kawin',
                'pekerjaan' => 'Karyawan Swasta',
                'kewarganegaraan' => 'WNI',
                'alamat' => 'Komplek Poris Indah Blok B3 No. 7, Poris Jaya, Batuceper',
                'rt' => '002',
                'rw' => '005',
                'status_domisili' => 'Tetap',
                'is_aktif' => true,
            ],
            [
                'nik' => '3671032111940003',
                'no_kk' => '3671031109170033',
                'nama_lengkap' => 'Andi Kurniawan',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Tangerang',
                'tanggal_lahir' => '1994-11-21',
                'agama' => 'Kristen',
                'status_perkawinan' => 'Kawin',
                'pekerjaan' => 'Wiraswasta',
                'kewarganegaraan' => 'WNI',
                'alamat' => 'Jl. Maulana Hasanudin Gg. Melati No. 10, Poris Jaya, Batuceper',
                'rt' => '001',
                'rw' => '004',
                'status_domisili' => 'Tetap',
                'is_aktif' => true,
            ],
            [
                'nik' => '3671036409970004', // Perempuan: tanggal 24 + 40 = 64
                'no_kk' => '3671032206200044',
                'nama_lengkap' => 'Nadia Putri Kusuma',
                'jenis_kelamin' => 'P',
                'tempat_lahir' => 'Tangerang',
                'tanggal_lahir' => '1997-09-24',
                'agama' => 'Katolik',
                'status_perkawinan' => 'Belum Kawin',
                'pekerjaan' => 'Karyawan Swasta',
                'kewarganegaraan' => 'WNI',
                'alamat' => 'Komplek Poris Gaga Permai Blok D1 No. 5, Poris Jaya, Batuceper',
                'rt' => '004',
                'rw' => '005',
                'status_domisili' => 'Tetap',
                'is_aktif' => true,
            ],
            [
                'nik' => '3671030903890005',
                'no_kk' => '3671030801140055',
                'nama_lengkap' => 'Hendra Gunawan',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Tangerang',
                'tanggal_lahir' => '1989-03-09',
                'agama' => 'Buddha',
                'status_perkawinan' => 'Kawin',
                'pekerjaan' => 'Wiraswasta',
                'kewarganegaraan' => 'WNI',
                'alamat' => 'Jl. Panglima Polim Gg. Damai No. 18, Poris Jaya, Batuceper',
                'rt' => '001',
                'rw' => '001',
                'status_domisili' => 'Tetap',
                'is_aktif' => true,
            ],

            // === Contoh Warga Pendatang Resmi (NIK luar 367103, tapi sudah didata resmi di Poris Jaya) ===
            [
                'nik' => '3173011706960006',
                'no_kk' => '3671031408230066',
                'nama_lengkap' => 'Fajar Nugroho',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '1996-06-17',
                'agama' => 'Islam',
                'status_perkawinan' => 'Kawin',
                'pekerjaan' => 'Karyawan Swasta',
                'kewarganegaraan' => 'WNI',
                'alamat' => 'Komplek Poris Indah Blok E4 No. 9, Poris Jaya, Batuceper',
                'rt' => '004',
                'rw' => '005',
                'status_domisili' => 'Pendatang',
                'is_aktif' => true,
            ],

            // === Contoh Penduduk Nonaktif (pindah keluar) untuk pengujian penolakan ===
            [
                'nik' => '3671031001900009',
                'no_kk' => '3671030305120099',
                'nama_lengkap' => 'Slamet Riyadi',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Tangerang',
                'tanggal_lahir' => '1990-01-10',
                'agama' => 'Islam',
                'status_perkawinan' => 'Kawin',
                'pekerjaan' => 'Buruh Harian Lepas',
                'kewarganegaraan' => 'WNI',
                'alamat' => 'Jl. Poris Jaya Lama No. 3, Poris Jaya',
                'rt' => '001',
                'rw' => '001',
                'status_domisili' => 'Tetap',
                'is_aktif' => false,
            ],
        ];

        foreach ($data as $row) {
            Penduduk::updateOrCreate(
                ['nik' => $row['nik']],
                $row
            );
        }
    }
}
