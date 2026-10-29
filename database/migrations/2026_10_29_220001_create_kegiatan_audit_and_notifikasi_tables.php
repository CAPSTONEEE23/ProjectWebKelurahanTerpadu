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
        // 1. Tabel Kegiatan Masyarakat (Modul 5)
        Schema::create('kegiatan_masyarakat', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kegiatan', 200);
            $table->string('slug', 200)->unique();
            $table->text('deskripsi');
            $table->date('tanggal_kegiatan');
            $table->time('waktu_mulai')->nullable();
            $table->time('waktu_selesai')->nullable();
            $table->string('lokasi', 255);
            $table->string('penyelenggara', 150)->default('Kelurahan Poris Jaya');
            $table->string('foto_kegiatan')->nullable();
            $table->boolean('is_publikasi')->default(true);
            $table->foreignId('penulis_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 2. Tabel Audit Log Aktivitas Sistem (Modul 1)
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('aktivitas', 150); // contoh: "Login", "Approval Surat", "Tindak Lanjut Aduan"
            $table->string('modul', 50);     // contoh: "Autentikasi", "Pelayanan", "Pengaduan", "Fasilitas"
            $table->text('deskripsi')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });

        // 3. Tabel Notifikasi In-App Warga & Aparatur (Modul 7)
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('judul', 150);
            $table->text('pesan');
            $table->string('link_url', 255)->nullable();
            $table->string('tipe', 50)->default('info'); // info, success, warning, danger
            $table->boolean('is_dibaca')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('kegiatan_masyarakat');
    }
};

