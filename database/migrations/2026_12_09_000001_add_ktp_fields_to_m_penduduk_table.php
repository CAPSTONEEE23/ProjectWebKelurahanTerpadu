<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan elemen data kependudukan standar KTP-el (Pasal 64 UU No. 24 Tahun 2013)
     * agar data induk penduduk lengkap untuk penerbitan Surat Pengantar RT & Surat Resmi Kelurahan.
     */
    public function up(): void
    {
        Schema::table('m_penduduk', function (Blueprint $table) {
            $table->string('tempat_lahir', 100)->nullable()->after('jenis_kelamin');
            $table->string('agama', 30)->nullable()->after('tanggal_lahir');
            $table->string('status_perkawinan', 30)->nullable()->after('agama');
            $table->string('pekerjaan', 100)->nullable()->after('status_perkawinan');
            $table->string('kewarganegaraan', 10)->default('WNI')->after('pekerjaan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('m_penduduk', function (Blueprint $table) {
            $table->dropColumn([
                'tempat_lahir',
                'agama',
                'status_perkawinan',
                'pekerjaan',
                'kewarganegaraan',
            ]);
        });
    }
};
