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
        Schema::create('pengaduan_masyarakat', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pengaduan', 50)->unique(); // e.g. PJ-ADU-202610-0001
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('judul_pengaduan', 200);
            $table->enum('kategori', [
                'Infrastruktur',
                'Kebersihan & Lingkungan',
                'Ketertiban & Keamanan',
                'Pelayanan Administrasi',
                'Sosial & Kemasyarakatan',
                'Lainnya'
            ])->default('Infrastruktur');
            $table->text('isi_laporan');
            $table->text('lokasi_kejadian');
            $table->string('foto_lampiran')->nullable();
            $table->enum('status', [
                'Diajukan',
                'Diverifikasi',
                'Ditindaklanjuti',
                'Diteruskan ke Instansi Terkait',
                'Selesai',
                'Ditolak'
            ])->default('Diajukan');
            $table->boolean('is_anonim')->default(false);
            $table->timestamps();
        });

        Schema::create('tindak_lanjut_pengaduan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengaduan_masyarakat_id')->constrained('pengaduan_masyarakat')->onDelete('cascade');
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status_pengaduan', 50);
            $table->string('tindakan', 200);
            $table->text('keterangan');
            $table->string('foto_bukti_tindak_lanjut')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tindak_lanjut_pengaduan');
        Schema::dropIfExists('pengaduan_masyarakat');
    }
};
