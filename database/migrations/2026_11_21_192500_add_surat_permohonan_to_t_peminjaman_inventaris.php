<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('t_peminjaman_inventaris', function (Blueprint $table) {
            if (!Schema::hasColumn('t_peminjaman_inventaris', 'surat_permohonan')) {
                $table->string('surat_permohonan')->nullable()->after('tujuan_peminjaman');
            }
            if (!Schema::hasColumn('t_peminjaman_inventaris', 'nama_surat_asli')) {
                $table->string('nama_surat_asli')->nullable()->after('surat_permohonan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('t_peminjaman_inventaris', function (Blueprint $table) {
            $cols = array_filter(
                ['surat_permohonan', 'nama_surat_asli'],
                fn (string $col) => Schema::hasColumn('t_peminjaman_inventaris', $col)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
