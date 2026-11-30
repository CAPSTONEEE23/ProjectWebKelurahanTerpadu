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
        Schema::create('permohonan_layanan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_tiket', 50)->unique(); // e.g. PJ-SRV-202610-0001
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('jenis_layanan_id')->constrained('jenis_layanan')->onDelete('cascade');
            $table->text('catatan_pemohon')->nullable();
            $table->enum('status', [
                'Diajukan',
                'Perlu Perbaikan',
                'Diverifikasi',
                'Diproses',
                'Selesai',
                'Ditolak'
            ])->default('Diajukan');
            $table->text('catatan_petugas')->nullable();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('tanggal_selesai')->nullable();
            $table->timestamps();
        });

        Schema::create('dokumen_permohonan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permohonan_layanan_id')->constrained('permohonan_layanan')->onDelete('cascade');
            $table->foreignId('syarat_layanan_id')->constrained('syarat_layanan')->onDelete('cascade');
            $table->string('nama_file_asli', 255);
            $table->string('path_file', 255);
            $table->integer('ukuran_file')->nullable(); // dalam bytes / KB
            $table->string('tipe_mime', 100)->nullable();
            $table->enum('status_validasi', ['Menunggu', 'Valid', 'Tidak Valid'])->default('Menunggu');
            $table->text('catatan_validasi')->nullable();
            $table->timestamps();
        });

        Schema::create('riwayat_status_permohonan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permohonan_layanan_id')->constrained('permohonan_layanan')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // User / Petugas yang mengubah
            $table->string('status_sebelumnya', 50)->nullable();
            $table->string('status_baru', 50);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_status_permohonan');
        Schema::dropIfExists('dokumen_permohonan');
        Schema::dropIfExists('permohonan_layanan');
    }
};
