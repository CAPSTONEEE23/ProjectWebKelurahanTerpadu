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
        Schema::create('jenis_layanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_layanan', 20)->unique();
            $table->string('nama_layanan', 150);
            $table->string('slug', 150)->unique();
            $table->text('deskripsi')->nullable();
            $table->integer('estimasi_hari')->default(1); // dalam hari kerja
            $table->decimal('biaya', 12, 2)->default(0); // 0 = Gratis
            $table->string('icon', 100)->default('document-text');
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('syarat_layanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_layanan_id')->constrained('jenis_layanan')->onDelete('cascade');
            $table->string('nama_syarat', 200);
            $table->text('keterangan')->nullable();
            $table->boolean('is_wajib')->default(true);
            $table->string('tipe_file', 100)->default('pdf,jpg,jpeg,png');
            $table->integer('max_size_kb')->default(2048); // max 2MB
            $table->integer('urutan')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('syarat_layanan');
        Schema::dropIfExists('jenis_layanan');
    }
};
