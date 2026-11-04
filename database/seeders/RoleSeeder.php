<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'id' => 1,
                'nama_role' => 'admin',
                'display_name' => 'Administrator',
                'deskripsi' => 'Pengelola sistem dengan akses penuh ke seluruh modul, manajemen pengguna, konfigurasi layanan, dan laporan.',
            ],
            [
                'id' => 2,
                'nama_role' => 'petugas',
                'display_name' => 'Petugas Kelurahan',
                'deskripsi' => 'Petugas operasional pelayanan kelurahan, verifikasi berkas permohonan, penanganan pengaduan, dan transaksi fasilitas.',
            ],
            [
                'id' => 3,
                'nama_role' => 'warga',
                'display_name' => 'Warga Masyarakat',
                'deskripsi' => 'Masyarakat Kelurahan Poris Jaya yang mengajukan layanan administrasi, membuat laporan pengaduan, dan meminjam fasilitas.',
            ],
            [
                'id' => 4,
                'nama_role' => 'lurah',
                'display_name' => 'Lurah Poris Jaya',
                'deskripsi' => 'Kepala Kelurahan Poris Jaya dengan wewenang persetujuan akhir permohonan surat tertentu, dashboard eksekutif, dan pengesahan laporan.',
            ],
            [
                'id' => 5,
                'nama_role' => 'rt_rw',
                'display_name' => 'Pengurus RT / RW',
                'deskripsi' => 'Ketua RT / RW mitra kewilayahan kelurahan yang memberikan rekomendasi pengantar lingkungan, memantau pengaduan wilayah, dan melihat data warga di lingkungannya.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['id' => $role['id']], $role);
        }
    }
}
