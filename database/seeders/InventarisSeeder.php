<?php

namespace Database\Seeders;

use App\Models\BarangInventaris;
use Illuminate\Database\Seeder;

class InventarisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'kode_barang' => 'INV-TND-001',
                'nama_barang' => 'Tenda Kerucut Kelurahan (3x3 M)',
                'kategori' => 'Tenda & Terpal',
                'jumlah_total' => 6,
                'jumlah_tersedia' => 6,
                'kondisi' => 'Baik',
                'lokasi_penyimpanan' => 'Gudang Sarana Kelurahan',
                'dapat_dipinjam' => true,
                'deskripsi' => 'Tenda kerucut warna biru-putih untuk kegiatan kemasyarakatan, posyandu, atau acara warga.',
            ],
            [
                'kode_barang' => 'INV-KRS-002',
                'nama_barang' => 'Kursi Lipat Futura Stainless',
                'kategori' => 'Mebel & Kursi',
                'jumlah_total' => 100,
                'jumlah_tersedia' => 100,
                'kondisi' => 'Baik',
                'lokasi_penyimpanan' => 'Gudang Bawah Aula',
                'dapat_dipinjam' => true,
                'deskripsi' => 'Kursi lipat busa merah stainless steel untuk pertemuan RT/RW dan kegiatan warga.',
            ],
            [
                'kode_barang' => 'INV-SND-003',
                'nama_barang' => 'Sound System Portable Wireless + 2 Mic',
                'kategori' => 'Elektronik & Audio',
                'jumlah_total' => 2,
                'jumlah_tersedia' => 2,
                'kondisi' => 'Baik',
                'lokasi_penyimpanan' => 'Ruang Pelayanan Umum',
                'dapat_dipinjam' => true,
                'deskripsi' => 'Sound system portable 12 inch dengan baterai recharge dan 2 wireless microphone.',
            ],
            [
                'kode_barang' => 'INV-AUL-004',
                'nama_barang' => 'Aula Serbaguna Kelurahan Poris Jaya',
                'kategori' => 'Ruangan & Fasilitas',
                'jumlah_total' => 1,
                'jumlah_tersedia' => 1,
                'kondisi' => 'Baik',
                'lokasi_penyimpanan' => 'Lantai 2 Kantor Kelurahan',
                'dapat_dipinjam' => true,
                'deskripsi' => 'Aula serbaguna berkapasitas 150 orang dilengkapi AC, panggung, dan toilet untuk kegiatan warga non-komersial.',
            ],
        ];

        foreach ($items as $item) {
            BarangInventaris::updateOrCreate(['kode_barang' => $item['kode_barang']], $item);
        }
    }
}
