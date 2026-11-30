<?php

namespace Database\Seeders;

use App\Models\KegiatanMasyarakat;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KegiatanSeeder extends Seeder
{
    public function run(): void
    {
        $petugas = User::where('email', 'petugas@porisjaya.go.id')->first();

        $kegiatan = [
            [
                'kategori'         => 'Gotong Royong & Lingkungan',
                'nama_kegiatan'    => 'Kerja Bakti Massal Kebersihan Lingkungan dan Saluran Drainase',
                'deskripsi'        => 'Kegiatan gotong royong membersihkan saluran air dan pembersihan jalan lingkungan menjelang musim penghujan. Seluruh warga RW 01 s.d RW 08 diharapkan berpartisipasi dengan membawa peralatan kerja bakti masing-masing.',
                'tanggal_kegiatan' => now()->addDays(3)->toDateString(),
                'waktu_mulai'      => '07:30:00',
                'waktu_selesai'    => '11:30:00',
                'lokasi'           => 'Area Lingkungan RW 03 & RW 05 Poris Jaya',
                'penyelenggara'    => 'Kelurahan Poris Jaya & Forum RT/RW',
                'is_publikasi'     => true,
            ],
            [
                'kategori'         => 'Kesehatan & Posyandu',
                'nama_kegiatan'    => 'Layanan Posyandu Balita & Lansia Terpadu Dahlia',
                'deskripsi'        => 'Pemeriksaan kesehatan rutin bulanan balita (penimbangan, imunisasi tambahan, pemberian vitamin A) dan skrining kesehatan lansia (tekanan darah, gula darah). Disediakan makanan tambahan (PMT) bergizi.',
                'tanggal_kegiatan' => now()->addDays(7)->toDateString(),
                'waktu_mulai'      => '08:30:00',
                'waktu_selesai'    => '12:00:00',
                'lokasi'           => 'Posyandu Dahlia RW 04 Kelurahan Poris Jaya',
                'penyelenggara'    => 'Puskesmas Batuceper & TP PKK Poris Jaya',
                'is_publikasi'     => true,
            ],
            [
                'kategori'         => 'Sosialisasi & Pelayanan',
                'nama_kegiatan'    => 'Sosialisasi Administrasi Kependudukan Digital & Identitas Kependudukan Digital (IKD)',
                'deskripsi'        => 'Sosialisasi dan pendampingan aktivasi aplikasi IKD (KTP Digital) di smartphone bagi warga Poris Jaya bekerja sama dengan Dinas Kependudukan dan Pencatatan Sipil Kota Tangerang.',
                'tanggal_kegiatan' => now()->addDays(12)->toDateString(),
                'waktu_mulai'      => '09:00:00',
                'waktu_selesai'    => '13:00:00',
                'lokasi'           => 'Aula Kantor Kelurahan Poris Jaya Lt. 2',
                'penyelenggara'    => 'Seksi Pelayanan Umum Kelurahan Poris Jaya',
                'is_publikasi'     => true,
            ],
        ];

        foreach ($kegiatan as $data) {
            KegiatanMasyarakat::updateOrCreate(
                ['slug' => Str::slug($data['nama_kegiatan'])],
                array_merge($data, [
                    'penulis_id' => $petugas->id ?? null,
                ])
            );
        }
    }
}
