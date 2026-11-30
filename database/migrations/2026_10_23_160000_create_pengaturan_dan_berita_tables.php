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
        Schema::create('pengaturan_kelurahan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelurahan', 100)->default('Kelurahan Poris Jaya');
            $table->string('kecamatan', 100)->default('Kecamatan Batuceper');
            $table->string('kota', 100)->default('Kota Tangerang');
            $table->string('provinsi', 100)->default('Banten');
            $table->string('kode_pos', 10)->default('15122');
            $table->text('alamat_kantor')->nullable();
            $table->string('no_telepon', 30)->nullable();
            $table->string('no_whatsapp', 30)->nullable();
            $table->string('email_resmi', 100)->nullable();
            $table->string('jam_pelayanan', 150)->default('Senin - Jumat: 08:00 - 15:30 WIB');
            $table->string('nama_lurah', 150)->default('H. Saiful Anwar, S.Sos, M.Si');
            $table->string('nip_lurah', 50)->default('19760515 200312 1 005');
            $table->string('jabatan_penandatangan', 100)->default('LURAH PORIS JAYA');
            $table->timestamps();
        });

        Schema::create('berita_kelurahan', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 255);
            $table->string('slug', 255)->unique();
            $table->string('kategori', 100)->default('Pelayanan Publik'); // Pelayanan Publik, Kemasyarakatan, Kesehatan, Pembangunan, Pengumuman
            $table->text('ringkasan')->nullable();
            $table->longText('konten');
            $table->string('gambar')->nullable();
            $table->foreignId('penulis_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_publikasi')->default(true);
            $table->unsignedBigInteger('dilihat')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berita_kelurahan');
        Schema::dropIfExists('pengaturan_kelurahan');
    }
};
