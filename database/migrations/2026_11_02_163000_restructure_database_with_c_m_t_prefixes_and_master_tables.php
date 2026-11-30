<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Daftar pemetaan nama tabel lama ke konvensi C_ (Configuration), M_ (Master), T_ (Transaksi).
     */
    private array $tableRenames = [
        // Configuration (C_)
        'pengaturan_kelurahan'      => 'c_pengaturan_kelurahan',

        // Master Data (M_)
        'roles'                     => 'm_roles',
        'users'                     => 'm_users',
        'jenis_layanan'             => 'm_jenis_layanan',
        'syarat_layanan'            => 'm_syarat_layanan',
        'barang_inventaris'         => 'm_barang_inventaris',

        // Transaction & Log (T_)
        'permohonan_layanan'        => 't_permohonan_layanan',
        'dokumen_permohonan'        => 't_dokumen_permohonan',
        'riwayat_status_permohonan' => 't_riwayat_status_permohonan',
        'peminjaman_inventaris'     => 't_peminjaman_inventaris',
        'pengaduan_masyarakat'      => 't_pengaduan_masyarakat',
        'tindak_lanjut_pengaduan'   => 't_tindak_lanjut_pengaduan',
        'berita_kelurahan'          => 't_berita_kelurahan',
        'kegiatan_masyarakat'       => 't_kegiatan_masyarakat',
        'audit_logs'                => 't_audit_logs',
        'notifikasi'                => 't_notifikasi',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Rename seluruh 16 tabel eksisting ke konvensi c_, m_, t_
        foreach ($this->tableRenames as $oldName => $newName) {
            if (Schema::hasTable($oldName) && !Schema::hasTable($newName)) {
                Schema::rename($oldName, $newName);
            }
        }

        // 2. Buat Tabel Master Wilayah RW (m_wilayah_rw)
        if (!Schema::hasTable('m_wilayah_rw')) {
            Schema::create('m_wilayah_rw', function (Blueprint $table) {
                $table->id();
                $table->string('nomor_rw', 5)->unique(); // 001 s.d 008
                $table->string('nama_ketua_rw', 150)->nullable();
                $table->string('no_hp_ketua_rw', 25)->nullable();
                $table->text('alamat_sekretariat')->nullable();
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->boolean('is_aktif')->default(true);
                $table->timestamps();
            });
        }

        // 3. Buat Tabel Master Wilayah RT (m_wilayah_rt)
        if (!Schema::hasTable('m_wilayah_rt')) {
            Schema::create('m_wilayah_rt', function (Blueprint $table) {
                $table->id();
                $table->foreignId('wilayah_rw_id')->constrained('m_wilayah_rw')->onDelete('cascade');
                $table->string('nomor_rt', 5); // 001, 002, dst.
                $table->string('nama_ketua_rt', 150)->nullable();
                $table->string('no_hp_ketua_rt', 25)->nullable();
                $table->boolean('is_aktif')->default(true);
                $table->timestamps();

                $table->unique(['wilayah_rw_id', 'nomor_rt']);
            });
        }

        // 4. Buat Tabel Master Kategori Pengaduan (m_kategori_pengaduan)
        if (!Schema::hasTable('m_kategori_pengaduan')) {
            Schema::create('m_kategori_pengaduan', function (Blueprint $table) {
                $table->id();
                $table->string('kode_kategori', 30)->unique();
                $table->string('nama_kategori', 100)->unique();
                $table->string('slug', 100)->unique();
                $table->text('deskripsi')->nullable();
                $table->string('icon', 50)->nullable();
                $table->integer('estimasi_tl_hari')->default(3);
                $table->boolean('is_aktif')->default(true);
                $table->timestamps();
            });
        }

        // 5. Buat Tabel Master Kategori Inventaris / Aset (m_kategori_inventaris)
        if (!Schema::hasTable('m_kategori_inventaris')) {
            Schema::create('m_kategori_inventaris', function (Blueprint $table) {
                $table->id();
                $table->string('kode_kategori', 30)->unique();
                $table->string('nama_kategori', 100)->unique();
                $table->string('slug', 100)->unique();
                $table->text('deskripsi')->nullable();
                $table->boolean('is_aktif')->default(true);
                $table->timestamps();
            });
        }

        // 6. Buat Tabel Master Kategori Kegiatan (m_kategori_kegiatan)
        if (!Schema::hasTable('m_kategori_kegiatan')) {
            Schema::create('m_kategori_kegiatan', function (Blueprint $table) {
                $table->id();
                $table->string('kode_kategori', 30)->unique();
                $table->string('nama_kategori', 100)->unique();
                $table->string('slug', 100)->unique();
                $table->string('warna_badge', 50)->default('blue');
                $table->boolean('is_aktif')->default(true);
                $table->timestamps();
            });
        }

        // 7. Buat Tabel Master Kategori Berita (m_kategori_berita)
        if (!Schema::hasTable('m_kategori_berita')) {
            Schema::create('m_kategori_berita', function (Blueprint $table) {
                $table->id();
                $table->string('kode_kategori', 30)->unique();
                $table->string('nama_kategori', 100)->unique();
                $table->string('slug', 100)->unique();
                $table->boolean('is_aktif')->default(true);
                $table->timestamps();
            });
        }

        // 8. Buat Tabel Transaksi Buku Agenda & Arsip Surat Keluar (t_arsip_surat_keluar)
        if (!Schema::hasTable('t_arsip_surat_keluar')) {
            Schema::create('t_arsip_surat_keluar', function (Blueprint $table) {
                $table->id();
                $table->foreignId('permohonan_layanan_id')->unique()->constrained('t_permohonan_layanan')->onDelete('cascade');
                $table->string('nomor_surat_resmi', 100)->unique();
                $table->date('tanggal_terbit');
                $table->string('pejabat_penandatangan', 150);
                $table->string('nip_penandatangan', 50)->nullable();
                $table->string('jabatan_penandatangan', 100)->default('LURAH PORIS JAYA');
                $table->foreignId('diterbitkan_oleh')->nullable()->constrained('m_users')->nullOnDelete();
                $table->string('file_arsip', 255)->nullable();
                $table->string('kode_verifikasi', 64)->unique();
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        }

        // 9. Buat Tabel Transaksi Riwayat Status Peminjaman (t_riwayat_status_peminjaman)
        if (!Schema::hasTable('t_riwayat_status_peminjaman')) {
            Schema::create('t_riwayat_status_peminjaman', function (Blueprint $table) {
                $table->id();
                $table->foreignId('peminjaman_inventaris_id')->constrained('t_peminjaman_inventaris')->onDelete('cascade');
                $table->foreignId('user_id')->nullable()->constrained('m_users')->nullOnDelete();
                $table->string('status_sebelumnya', 50)->nullable();
                $table->string('status_baru', 50);
                $table->string('kondisi_barang', 150)->nullable();
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        }

        // 10. Tambahkan Foreign Key Relasi Master ke Tabel-Tabel Utama
        Schema::table('m_users', function (Blueprint $table) {
            if (!Schema::hasColumn('m_users', 'wilayah_rw_id')) {
                $table->foreignId('wilayah_rw_id')->nullable()->after('role_id')->constrained('m_wilayah_rw')->nullOnDelete();
            }
            if (!Schema::hasColumn('m_users', 'wilayah_rt_id')) {
                $table->foreignId('wilayah_rt_id')->nullable()->after('wilayah_rw_id')->constrained('m_wilayah_rt')->nullOnDelete();
            }
        });

        Schema::table('m_barang_inventaris', function (Blueprint $table) {
            if (!Schema::hasColumn('m_barang_inventaris', 'kategori_inventaris_id')) {
                $table->foreignId('kategori_inventaris_id')->nullable()->after('id')->constrained('m_kategori_inventaris')->nullOnDelete();
            }
        });

        Schema::table('t_pengaduan_masyarakat', function (Blueprint $table) {
            if (!Schema::hasColumn('t_pengaduan_masyarakat', 'kategori_pengaduan_id')) {
                $table->foreignId('kategori_pengaduan_id')->nullable()->after('user_id')->constrained('m_kategori_pengaduan')->nullOnDelete();
            }
        });

        Schema::table('t_kegiatan_masyarakat', function (Blueprint $table) {
            if (!Schema::hasColumn('t_kegiatan_masyarakat', 'kategori_kegiatan_id')) {
                $table->foreignId('kategori_kegiatan_id')->nullable()->after('id')->constrained('m_kategori_kegiatan')->nullOnDelete();
            }
            if (!Schema::hasColumn('t_kegiatan_masyarakat', 'kategori')) {
                $table->string('kategori', 100)->default('Kemasyarakatan')->after('kategori_kegiatan_id');
            }
        });

        Schema::table('t_berita_kelurahan', function (Blueprint $table) {
            if (!Schema::hasColumn('t_berita_kelurahan', 'kategori_berita_id')) {
                $table->foreignId('kategori_berita_id')->nullable()->after('id')->constrained('m_kategori_berita')->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('t_berita_kelurahan') && Schema::hasColumn('t_berita_kelurahan', 'kategori_berita_id')) {
            Schema::table('t_berita_kelurahan', function (Blueprint $table) {
                $table->dropForeign(['kategori_berita_id']);
                $table->dropColumn('kategori_berita_id');
            });
        }

        if (Schema::hasTable('t_kegiatan_masyarakat')) {
            Schema::table('t_kegiatan_masyarakat', function (Blueprint $table) {
                if (Schema::hasColumn('t_kegiatan_masyarakat', 'kategori_kegiatan_id')) {
                    $table->dropForeign(['kategori_kegiatan_id']);
                    $table->dropColumn('kategori_kegiatan_id');
                }
                if (Schema::hasColumn('t_kegiatan_masyarakat', 'kategori')) {
                    $table->dropColumn('kategori');
                }
            });
        }

        if (Schema::hasTable('t_pengaduan_masyarakat') && Schema::hasColumn('t_pengaduan_masyarakat', 'kategori_pengaduan_id')) {
            Schema::table('t_pengaduan_masyarakat', function (Blueprint $table) {
                $table->dropForeign(['kategori_pengaduan_id']);
                $table->dropColumn('kategori_pengaduan_id');
            });
        }

        if (Schema::hasTable('m_barang_inventaris') && Schema::hasColumn('m_barang_inventaris', 'kategori_inventaris_id')) {
            Schema::table('m_barang_inventaris', function (Blueprint $table) {
                $table->dropForeign(['kategori_inventaris_id']);
                $table->dropColumn('kategori_inventaris_id');
            });
        }

        if (Schema::hasTable('m_users')) {
            Schema::table('m_users', function (Blueprint $table) {
                if (Schema::hasColumn('m_users', 'wilayah_rt_id')) {
                    $table->dropForeign(['wilayah_rt_id']);
                    $table->dropColumn('wilayah_rt_id');
                }
                if (Schema::hasColumn('m_users', 'wilayah_rw_id')) {
                    $table->dropForeign(['wilayah_rw_id']);
                    $table->dropColumn('wilayah_rw_id');
                }
            });
        }

        Schema::dropIfExists('t_riwayat_status_peminjaman');
        Schema::dropIfExists('t_arsip_surat_keluar');
        Schema::dropIfExists('m_kategori_berita');
        Schema::dropIfExists('m_kategori_kegiatan');
        Schema::dropIfExists('m_kategori_inventaris');
        Schema::dropIfExists('m_kategori_pengaduan');
        Schema::dropIfExists('m_wilayah_rt');
        Schema::dropIfExists('m_wilayah_rw');

        foreach (array_reverse($this->tableRenames) as $oldName => $newName) {
            if (Schema::hasTable($newName) && !Schema::hasTable($oldName)) {
                Schema::rename($newName, $oldName);
            }
        }
    }
};

