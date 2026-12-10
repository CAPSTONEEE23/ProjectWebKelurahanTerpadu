<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('t_permohonan_layanan', function (Blueprint $table) {
            if (!Schema::hasColumn('t_permohonan_layanan', 'data_tambahan')) {
                $table->json('data_tambahan')->nullable()->after('catatan_pemohon');
            }
        });
    }

    public function down(): void
    {
        Schema::table('t_permohonan_layanan', function (Blueprint $table) {
            if (Schema::hasColumn('t_permohonan_layanan', 'data_tambahan')) {
                $table->dropColumn('data_tambahan');
            }
        });
    }
};
