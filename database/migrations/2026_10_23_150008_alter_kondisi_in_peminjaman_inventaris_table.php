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
        Schema::table('peminjaman_inventaris', function (Blueprint $table) {
            $table->string('kondisi_sebelum', 150)->default('Baik & Lengkap')->change();
            $table->string('kondisi_sesudah', 150)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman_inventaris', function (Blueprint $table) {
            $table->string('kondisi_sebelum', 50)->default('Baik')->change();
            $table->string('kondisi_sesudah', 50)->nullable()->change();
        });
    }
};
