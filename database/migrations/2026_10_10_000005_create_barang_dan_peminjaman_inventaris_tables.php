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
        Schema::create('barang_inventaris', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang', 50)->unique();
            $table->string('nama_barang', 150);
            $table->string('kategori', 100)->default('Umum'); // Tenda, Kursi, Sound System, Proyektor, Ruangan
            $table->integer('jumlah_total')->default(1);
            $table->integer('jumlah_tersedia')->default(1);
            $table->enum('kondisi', ['Baik', 'Rusak Ringan', 'Rusak Berat'])->default('Baik');
            $table->string('foto_barang')->nullable();
            $table->string('lokasi_penyimpanan', 150)->nullable();
            $table->boolean('dapat_dipinjam')->default(true);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('peminjaman_inventaris', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_peminjaman', 50)->unique(); // e.g. PJ-PINJAM-202610-0001
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('barang_inventaris_id')->constrained('barang_inventaris')->onDelete('cascade');
            $table->integer('jumlah_pinjam')->default(1);
            $table->text('tujuan_peminjaman');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai_rencana');
            $table->date('tanggal_kembali_aktual')->nullable();
            $table->enum('status', [
                'Diajukan',
                'Disetujui',
                'Ditolak',
                'Sedang Dipinjam',
                'Dikembalikan'
            ])->default('Diajukan');
            $table->string('kondisi_sebelum', 50)->default('Baik');
            $table->string('kondisi_sesudah', 50)->nullable();
            $table->text('catatan_petugas')->nullable();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman_inventaris');
        Schema::dropIfExists('barang_inventaris');
    }
};
