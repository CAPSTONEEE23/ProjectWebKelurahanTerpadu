<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('t_pengaduan_masyarakat')) {
            return;
        }

        $driver = DB::getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE `t_pengaduan_masyarakat` MODIFY `kategori` VARCHAR(100) NOT NULL DEFAULT 'Lainnya'");
        }
    }

    public function down(): void
    {
        // Tidak mengembalikan ke ENUM statis agar data kategori pengaduan baru tidak terpotong.
    }
};
