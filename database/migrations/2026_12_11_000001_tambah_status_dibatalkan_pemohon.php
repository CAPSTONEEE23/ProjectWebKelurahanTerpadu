<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pembatalan mandiri oleh pemohon kini punya status sendiri, "Dibatalkan",
     * agar tidak ikut terhitung sebagai "Ditolak" pada dashboard dan laporan kinerja.
     * Data lama (status Ditolak + catatan "Dibatalkan oleh pemohon...") ikut dipindahkan.
     */
    private const PENANDA = 'Dibatalkan oleh pemohon%';

    private const ENUM_PEMINJAMAN_LAMA = "'Diajukan','Disetujui','Ditolak','Sedang Dipinjam','Dikembalikan'";

    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE t_peminjaman_inventaris MODIFY status ENUM(' . self::ENUM_PEMINJAMAN_LAMA . ",'Dibatalkan') NOT NULL DEFAULT 'Diajukan'");
        } else {
            Schema::table('t_peminjaman_inventaris', function (Blueprint $table) {
                $table->string('status', 50)->default('Diajukan')->change();
            });
        }

        foreach (['t_permohonan_layanan', 't_peminjaman_inventaris'] as $tabel) {
            DB::table($tabel)
                ->where('status', 'Ditolak')
                ->where('catatan_petugas', 'like', self::PENANDA)
                ->update(['status' => 'Dibatalkan']);
        }
    }

    public function down(): void
    {
        foreach (['t_permohonan_layanan', 't_peminjaman_inventaris'] as $tabel) {
            DB::table($tabel)->where('status', 'Dibatalkan')->update(['status' => 'Ditolak']);
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE t_peminjaman_inventaris MODIFY status ENUM(' . self::ENUM_PEMINJAMAN_LAMA . ") NOT NULL DEFAULT 'Diajukan'");
        }
    }
};
