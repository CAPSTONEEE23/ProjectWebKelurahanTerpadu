<?php

use App\Models\JenisLayanan;
use Database\Seeders\JenisLayananSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Layanan Surat Keterangan Belum Memiliki Rumah (SKBMR) menggantikan Surat Kematian yang dinonaktifkan,
     * sehingga katalog kembali berisi 6 layanan surat aktif.
     * Hanya menambah bila belum ada: data layanan lain dan perubahan oleh admin tidak disentuh.
     * Pada database baru (migrate:fresh --seed) layanan ini dibuat oleh JenisLayananSeeder.
     */
    public function up(): void
    {
        if (!Schema::hasTable('m_jenis_layanan') || JenisLayanan::count() === 0) {
            return; // Database kosong: biarkan seeder yang mengisi seluruh katalog.
        }

        JenisLayananSeeder::tambahJikaBelumAda(JenisLayananSeeder::layananSkbmr());
    }

    /**
     * Dihapus hanya bila belum pernah dipakai pengajuan warga; jika sudah dipakai, cukup dinonaktifkan.
     */
    public function down(): void
    {
        $layanan = JenisLayanan::withCount('permohonan')->where('kode_layanan', 'SKBMR')->first();
        if (!$layanan) {
            return;
        }

        if ($layanan->permohonan_count > 0) {
            $layanan->update(['is_aktif' => false]);

            return;
        }

        $layanan->syarat()->delete();
        $layanan->delete();
    }
};
