<?php

use App\Models\PengaturanKelurahan;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Mengisi email resmi default Kecamatan Batuceper (tangerangkota.go.id)
     * pada pengaturan kelurahan yang email_resmi-nya masih kosong, tanpa menimpa
     * email yang sudah diisi admin sebelumnya.
     */
    public function up(): void
    {
        if (! Schema::hasTable('c_pengaturan_kelurahan')) {
            return;
        }

        DB::table('c_pengaturan_kelurahan')
            ->where(function ($query) {
                $query->whereNull('email_resmi')
                    ->orWhereRaw("TRIM(email_resmi) = ''");
            })
            ->update([
                'email_resmi' => PengaturanKelurahan::EMAIL_RESMI,
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('c_pengaturan_kelurahan')) {
            return;
        }

        DB::table('c_pengaturan_kelurahan')
            ->where('email_resmi', PengaturanKelurahan::EMAIL_RESMI)
            ->update([
                'email_resmi' => null,
                'updated_at' => now(),
            ]);
    }
};
