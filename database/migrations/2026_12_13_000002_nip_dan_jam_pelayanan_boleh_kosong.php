<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * NIP Lurah dan jam pelayanan boleh dikosongkan di menu Pengaturan (validasinya nullable),
     * tetapi kolomnya NOT NULL sehingga menyimpan Pengaturan dengan NIP kosong memicu galat 500.
     * Ditemukan saat eksekusi test case black box TC-SET-01.
     */
    public function up(): void
    {
        Schema::table('c_pengaturan_kelurahan', function (Blueprint $table) {
            $table->string('nip_lurah', 50)->nullable()->default(null)->change();
            $table->string('jam_pelayanan', 150)->nullable()->default('Senin - Jumat: 08:00 - 15:30 WIB')->change();
        });
    }

    public function down(): void
    {
        Schema::table('c_pengaturan_kelurahan', function (Blueprint $table) {
            $table->string('nip_lurah', 50)->default('')->nullable(false)->change();
            $table->string('jam_pelayanan', 150)->default('Senin - Jumat: 08:00 - 15:30 WIB')->nullable(false)->change();
        });
    }
};
