<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambah koordinat GIS pada tabel pengaduan_masyarakat (Modul 3)
        Schema::table('pengaduan_masyarakat', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable()->after('lokasi_kejadian');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
        });

        // 2. Tambah flag persetujuan Lurah pada tabel jenis_layanan (Modul 2)
        Schema::table('jenis_layanan', function (Blueprint $table) {
            $table->boolean('perlu_persetujuan_lurah')->default(false)->after('biaya');
        });

        // 3. Tambah Soft Deletes pada tabel barang_inventaris (Modul 4)
        Schema::table('barang_inventaris', function (Blueprint $table) {
            $table->softDeletes()->after('deskripsi');
        });

        // 4. Ubah status permohonan_layanan agar mendukung alur persetujuan Lurah (Modul 2)
        Schema::table('permohonan_layanan', function (Blueprint $table) {
            $table->string('status', 50)->default('Diajukan')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengaduan_masyarakat', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude']);
        });

        Schema::table('jenis_layanan', function (Blueprint $table) {
            $table->dropColumn('perlu_persetujuan_lurah');
        });

        Schema::table('barang_inventaris', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};

