<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * - Keputusan Lurah disimpan di kolom sendiri (sebelumnya menimpa catatan petugas).
 * - Nomor surat resmi memakai nomor urut per tahun (sebelumnya memakai ID permohonan).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('t_permohonan_layanan', function (Blueprint $table) {
            $table->text('catatan_lurah')->nullable()->after('catatan_rt_rw');
            $table->foreignId('diputuskan_lurah_oleh')->nullable()->after('catatan_lurah')
                ->constrained('m_users')->nullOnDelete();
            $table->dateTime('tanggal_keputusan_lurah')->nullable()->after('diputuskan_lurah_oleh');
        });

        Schema::table('t_arsip_surat_keluar', function (Blueprint $table) {
            $table->unsignedSmallInteger('tahun_surat')->nullable()->after('nomor_surat_resmi');
            $table->unsignedInteger('nomor_urut')->nullable()->after('tahun_surat');
            $table->unique(['tahun_surat', 'nomor_urut']);
        });

        // Isi nomor urut arsip lama dari nomornya ("470/0002-SKCK/KEL.PJ/2026" -> 2, 2026),
        // agar penomoran baru melanjutkan, bukan bertabrakan.
        $terpakai = [];
        foreach (DB::table('t_arsip_surat_keluar')->orderBy('id')->get(['id', 'nomor_surat_resmi']) as $arsip) {
            if (!preg_match('#^\d+/(\d+)-.*/(\d{4})$#', (string) $arsip->nomor_surat_resmi, $m)) {
                continue;
            }
            [$urut, $tahun] = [(int) $m[1], (int) $m[2]];
            if (isset($terpakai["{$tahun}-{$urut}"])) {
                continue; // duplikat lama: biarkan kosong, tetap unik lewat nomor_surat_resmi
            }
            $terpakai["{$tahun}-{$urut}"] = true;
            DB::table('t_arsip_surat_keluar')->where('id', $arsip->id)->update(['tahun_surat' => $tahun, 'nomor_urut' => $urut]);
        }
    }

    public function down(): void
    {
        Schema::table('t_arsip_surat_keluar', function (Blueprint $table) {
            $table->dropUnique(['tahun_surat', 'nomor_urut']);
            $table->dropColumn(['tahun_surat', 'nomor_urut']);
        });

        Schema::table('t_permohonan_layanan', function (Blueprint $table) {
            $table->dropConstrainedForeignId('diputuskan_lurah_oleh');
            $table->dropColumn(['catatan_lurah', 'tanggal_keputusan_lurah']);
        });
    }
};
