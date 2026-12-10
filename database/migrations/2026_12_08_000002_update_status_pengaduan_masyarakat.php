<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Mengubah status pengaduan 'Diverifikasi' menjadi 'Diterima'
     * agar selaras dengan alur operasional pelayanan pengaduan:
     * Diajukan -> Diterima -> Ditindaklanjuti / Diteruskan ke Instansi Terkait -> Selesai.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE t_pengaduan_masyarakat MODIFY status ENUM('Diajukan','Diverifikasi','Diterima','Ditindaklanjuti','Diteruskan ke Instansi Terkait','Selesai','Ditolak') NOT NULL DEFAULT 'Diajukan'");
        } else {
            Schema::table('t_pengaduan_masyarakat', function (Blueprint $table) {
                $table->string('status', 50)->default('Diajukan')->change();
            });
        }

        DB::table('t_pengaduan_masyarakat')
            ->where('status', 'Diverifikasi')
            ->update(['status' => 'Diterima']);

        DB::table('t_tindak_lanjut_pengaduan')
            ->where('status_pengaduan', 'Diverifikasi')
            ->update(['status_pengaduan' => 'Diterima']);

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE t_pengaduan_masyarakat MODIFY status ENUM('Diajukan','Diterima','Ditindaklanjuti','Diteruskan ke Instansi Terkait','Selesai','Ditolak') NOT NULL DEFAULT 'Diajukan'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE t_pengaduan_masyarakat MODIFY status ENUM('Diajukan','Diverifikasi','Diterima','Ditindaklanjuti','Diteruskan ke Instansi Terkait','Selesai','Ditolak') NOT NULL DEFAULT 'Diajukan'");
        }

        DB::table('t_pengaduan_masyarakat')
            ->where('status', 'Diterima')
            ->update(['status' => 'Diverifikasi']);

        DB::table('t_tindak_lanjut_pengaduan')
            ->where('status_pengaduan', 'Diterima')
            ->update(['status_pengaduan' => 'Diverifikasi']);

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE t_pengaduan_masyarakat MODIFY status ENUM('Diajukan','Diverifikasi','Ditindaklanjuti','Diteruskan ke Instansi Terkait','Selesai','Ditolak') NOT NULL DEFAULT 'Diajukan'");
        }
    }
};
