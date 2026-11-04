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
        // 1. Bersihkan tabel bawaan framework yang tidak diperlukan oleh proses bisnis
        Schema::dropIfExists('cache_locks');
        Schema::dropIfExists('cache');
        Schema::dropIfExists('failed_jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('jobs');

        // 2. Buat Tabel Konfigurasi Modul & Hak Akses (c_hak_akses)
        if (!Schema::hasTable('c_hak_akses')) {
            Schema::create('c_hak_akses', function (Blueprint $table) {
                $table->id();
                $table->string('kode_akses', 40)->unique();
                $table->string('nama_modul', 100);
                $table->string('grup_menu', 60)->default('Utama');
                $table->string('url_path', 120)->nullable();
                $table->text('deskripsi')->nullable();
                $table->integer('urutan')->default(1);
                $table->boolean('is_aktif')->default(true);
                $table->timestamps();
            });
        }

        // 3. Buat Tabel Konfigurasi Matriks Hak Akses per Role (c_role_hak_akses)
        if (!Schema::hasTable('c_role_hak_akses')) {
            Schema::create('c_role_hak_akses', function (Blueprint $table) {
                $table->id();
                $table->foreignId('role_id')->constrained('m_roles')->onDelete('cascade');
                $table->foreignId('hak_akses_id')->constrained('c_hak_akses')->onDelete('cascade');
                $table->boolean('can_view')->default(true);
                $table->boolean('can_create')->default(false);
                $table->boolean('can_update')->default(false);
                $table->boolean('can_delete')->default(false);
                $table->boolean('can_approve')->default(false);
                $table->timestamps();

                $table->unique(['role_id', 'hak_akses_id']);
            });
        }

        // 4. Buat Tabel Master Jenis Dokumen Standar Kependudukan (m_jenis_dokumen)
        if (!Schema::hasTable('m_jenis_dokumen')) {
            Schema::create('m_jenis_dokumen', function (Blueprint $table) {
                $table->id();
                $table->string('kode_dokumen', 30)->unique();
                $table->string('nama_dokumen', 150)->unique();
                $table->text('deskripsi')->nullable();
                $table->string('tipe_file_default', 100)->default('pdf,jpg,jpeg,png');
                $table->integer('max_size_kb_default')->default(2048);
                $table->boolean('is_aktif')->default(true);
                $table->timestamps();
            });
        }

        // 5. Tambahkan Relasi jenis_dokumen_id ke Tabel Master Syarat Layanan (m_syarat_layanan)
        Schema::table('m_syarat_layanan', function (Blueprint $table) {
            if (!Schema::hasColumn('m_syarat_layanan', 'jenis_dokumen_id')) {
                $table->foreignId('jenis_dokumen_id')
                    ->nullable()
                    ->after('jenis_layanan_id')
                    ->constrained('m_jenis_dokumen')
                    ->nullOnDelete();
            }
        });

        // 6. Buat Tabel Transaksi File Lampiran Pengaduan (t_dokumen_pengaduan)
        if (!Schema::hasTable('t_dokumen_pengaduan')) {
            Schema::create('t_dokumen_pengaduan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pengaduan_masyarakat_id')->constrained('t_pengaduan_masyarakat')->onDelete('cascade');
                $table->foreignId('diunggah_oleh')->nullable()->constrained('m_users')->nullOnDelete();
                $table->string('jenis_dokumen_lampiran', 60)->default('Bukti Laporan Awal'); // Bukti Laporan Awal / Bukti Tindak Lanjut Petugas
                $table->string('nama_file_asli', 255);
                $table->string('path_file', 255);
                $table->integer('ukuran_file')->nullable();
                $table->string('tipe_mime', 100)->nullable();
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_dokumen_pengaduan');

        if (Schema::hasTable('m_syarat_layanan') && Schema::hasColumn('m_syarat_layanan', 'jenis_dokumen_id')) {
            Schema::table('m_syarat_layanan', function (Blueprint $table) {
                $table->dropForeign(['jenis_dokumen_id']);
                $table->dropColumn('jenis_dokumen_id');
            });
        }

        Schema::dropIfExists('m_jenis_dokumen');
        Schema::dropIfExists('c_role_hak_akses');
        Schema::dropIfExists('c_hak_akses');
    }
};

