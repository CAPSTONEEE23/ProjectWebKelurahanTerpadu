<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambah kolom perlu_pengantar_rt_rw pada m_jenis_layanan
        if (Schema::hasTable('m_jenis_layanan') && !Schema::hasColumn('m_jenis_layanan', 'perlu_pengantar_rt_rw')) {
            Schema::table('m_jenis_layanan', function (Blueprint $table) {
                $table->boolean('perlu_pengantar_rt_rw')
                    ->default(false)
                    ->after('perlu_persetujuan_lurah')
                    ->comment('Apakah layanan ini memerlukan rekomendasi/konfirmasi fakta lapangan dari Ketua RT/RW');
            });

            // Set default sesuai regulasi modern: SKU, SKTM, KEMATIAN perlu konfirmasi RT/RW; SKCK, DOMISILI, BELUM_NIKAH langsung
            DB::table('m_jenis_layanan')
                ->whereIn('kode_layanan', ['SKU', 'SKTM', 'KEMATIAN'])
                ->update(['perlu_pengantar_rt_rw' => true]);
        }

        // 2. Tambah kolom rekomendasi_rt_rw, catatan_rt_rw, diverifikasi_rt_rw_oleh, tanggal_rekomendasi_rt_rw pada t_permohonan_layanan
        if (Schema::hasTable('t_permohonan_layanan')) {
            Schema::table('t_permohonan_layanan', function (Blueprint $table) {
                if (!Schema::hasColumn('t_permohonan_layanan', 'rekomendasi_rt_rw')) {
                    $table->string('rekomendasi_rt_rw', 50)
                        ->default('Tidak Diperlukan')
                        ->after('status')
                        ->comment('Tidak Diperlukan, Menunggu, Disetujui, Catatan Khusus');
                }
                if (!Schema::hasColumn('t_permohonan_layanan', 'catatan_rt_rw')) {
                    $table->text('catatan_rt_rw')->nullable()->after('catatan_petugas');
                }
                if (!Schema::hasColumn('t_permohonan_layanan', 'diverifikasi_rt_rw_oleh')) {
                    $table->foreignId('diverifikasi_rt_rw_oleh')
                        ->nullable()
                        ->after('petugas_id')
                        ->constrained('m_users')
                        ->nullOnDelete();
                }
                if (!Schema::hasColumn('t_permohonan_layanan', 'tanggal_rekomendasi_rt_rw')) {
                    $table->timestamp('tanggal_rekomendasi_rt_rw')->nullable()->after('tanggal_selesai');
                }
            });
        }

        // 3. Tambahkan Role Pengurus RT / RW pada m_roles
        if (Schema::hasTable('m_roles')) {
            DB::table('m_roles')->updateOrInsert(
                ['nama_role' => 'rt_rw'],
                [
                    'display_name' => 'Pengurus RT / RW',
                    'deskripsi'    => 'Ketua RT / RW mitra kewilayahan kelurahan yang memberikan rekomendasi pengantar lingkungan, memantau pengaduan wilayah, dan melihat data warga di lingkungannya.',
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]
            );
        }

        // 4. Tambahkan Akun Pengurus RT/RW (RW 005 / RT 004) pada m_users
        if (Schema::hasTable('m_users') && Schema::hasTable('m_roles')) {
            $rtRwRole = DB::table('m_roles')->where('nama_role', 'rt_rw')->first();
            $rw005 = Schema::hasTable('m_wilayah_rw') ? DB::table('m_wilayah_rw')->where('nomor_rw', '005')->first() : null;
            $rt004 = ($rw005 && Schema::hasTable('m_wilayah_rt'))
                ? DB::table('m_wilayah_rt')->where('wilayah_rw_id', $rw005->id)->where('nomor_rt', '004')->first()
                : null;

            // Akun demo berkata sandi bawaan hanya dibuat di lingkungan lokal/uji, tidak pernah di produksi.
            if ($rtRwRole && app()->environment(['local', 'testing'])) {
                DB::table('m_users')->updateOrInsert(
                    ['email' => 'rtrw@porisjaya.go.id'],
                    [
                        'name'          => 'H. Hendra Wijaya (Ketua RW 005 / RT 004)',
                        'password'      => Hash::make('password123'),
                        'role_id'       => $rtRwRole->id,
                        'wilayah_rw_id' => $rw005?->id,
                        'wilayah_rt_id' => $rt004?->id,
                        'nik'           => '3671010505780005',
                        'no_hp'         => '081288776655',
                        'alamat'        => 'Sekretariat RW 005, Komplek Poris Indah Blok C1 No. 1, Poris Jaya',
                        'rt'            => '004',
                        'rw'            => '005',
                        'is_aktif'      => true,
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ]
                );
            }

            // Tambahkan modul RBAC untuk RT/RW pada c_hak_akses & c_role_hak_akses
            if ($rtRwRole && Schema::hasTable('c_hak_akses') && Schema::hasTable('c_role_hak_akses')) {
                DB::table('c_hak_akses')->updateOrInsert(
                    ['kode_akses' => 'MOD-RTRW-WILAYAH'],
                    [
                        'nama_modul' => 'Dashboard & Rekomendasi Lingkungan RT/RW',
                        'grup_menu'  => 'Kewilayahan RT/RW',
                        'url_path'   => '/rt-rw/dashboard',
                        'deskripsi'  => 'Akses verifikasi pengantar lingkungan, pantau pengaduan warga wilayah, dan direktori warga RT/RW.',
                        'urutan'     => 8,
                        'is_aktif'   => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );

                $allHak = DB::table('c_hak_akses')->get();
                foreach ($allHak as $hak) {
                    $isRtRwMod = in_array($hak->kode_akses, ['MOD-RTRW-WILAYAH', 'MOD-SURAT-PERMOHONAN', 'MOD-PENGADUAN-WARGA', 'MOD-PEMINJAMAN-ASET']);
                    DB::table('c_role_hak_akses')->updateOrInsert(
                        [
                            'role_id'      => $rtRwRole->id,
                            'hak_akses_id' => $hak->id,
                        ],
                        [
                            'can_view'    => $isRtRwMod,
                            'can_create'  => $hak->kode_akses === 'MOD-PEMINJAMAN-ASET',
                            'can_update'  => in_array($hak->kode_akses, ['MOD-RTRW-WILAYAH', 'MOD-SURAT-PERMOHONAN']),
                            'can_delete'  => false,
                            'can_approve' => in_array($hak->kode_akses, ['MOD-RTRW-WILAYAH', 'MOD-SURAT-PERMOHONAN']),
                            'created_at'  => now(),
                            'updated_at'  => now(),
                        ]
                    );
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('t_permohonan_layanan') && Schema::hasColumn('t_permohonan_layanan', 'rekomendasi_rt_rw')) {
            Schema::table('t_permohonan_layanan', function (Blueprint $table) {
                $table->dropForeign(['diverifikasi_rt_rw_oleh']);
                $table->dropColumn([
                    'rekomendasi_rt_rw',
                    'catatan_rt_rw',
                    'diverifikasi_rt_rw_oleh',
                    'tanggal_rekomendasi_rt_rw',
                ]);
            });
        }

        if (Schema::hasTable('m_jenis_layanan') && Schema::hasColumn('m_jenis_layanan', 'perlu_pengantar_rt_rw')) {
            Schema::table('m_jenis_layanan', function (Blueprint $table) {
                $table->dropColumn('perlu_pengantar_rt_rw');
            });
        }
    }
};
