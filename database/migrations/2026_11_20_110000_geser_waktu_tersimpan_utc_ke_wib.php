<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Zona waktu aplikasi berubah dari UTC ke Asia/Jakarta (WIB, UTC+7).
 *
 * Laravel menyimpan waktu apa adanya menurut zona waktu aplikasi, jadi data lama yang tersimpan
 * sebagai UTC akan tampil lebih awal 7 jam jika dibiarkan. Migrasi ini menggeser kolom waktu
 * (datetime/timestamp) milik aplikasi ini sebanyak +7 jam, tepat sekali (dicatat tabel migrations).
 *
 * Hanya tabel aplikasi (awalan c_, m_, t_) pada database yang sedang dipakai yang disentuh.
 * Kolom tanggal saja (date) dan data basis data lain di server tidak terpengaruh.
 */
return new class extends Migration
{
    private const SELISIH_JAM = 7;

    public function up(): void
    {
        $this->geser(+self::SELISIH_JAM);
    }

    public function down(): void
    {
        $this->geser(-self::SELISIH_JAM);
    }

    private function geser(int $jam): void
    {
        // Hanya database yang sedang dipakai aplikasi ini: server MySQL bisa memuat proyek lain
        // dengan awalan tabel yang sama, dan datanya tidak boleh tersentuh.
        $database = DB::connection()->getDatabaseName();
        $periksaSkema = DB::connection()->getDriverName() !== 'sqlite'; // SQLite menamai skema "main", bukan nama berkas

        foreach ($periksaSkema ? Schema::getTables($database) : Schema::getTables() as $tabel) {
            $nama = $tabel['name'];

            if ($periksaSkema && ($tabel['schema'] ?? $database) !== $database) {
                continue;
            }

            if (!preg_match('/^(c|m|t)_/', $nama)) {
                continue;
            }

            foreach (Schema::getColumns($nama) as $kolom) {
                if (!in_array($kolom['type_name'], ['datetime', 'timestamp'], true)) {
                    continue;
                }

                $this->geserKolom($nama, $kolom['name'], $jam);
            }
        }
    }

    private function geserKolom(string $tabel, string $kolom, int $jam): void
    {
        $tabelSql = DB::getQueryGrammar()->wrapTable($tabel);
        $kolomSql = DB::getQueryGrammar()->wrap($kolom);
        $abs = abs($jam);

        $ekspresi = match (DB::connection()->getDriverName()) {
            'sqlite' => "datetime({$kolomSql}, '" . ($jam >= 0 ? '+' : '-') . "{$abs} hours')",
            default  => ($jam >= 0 ? "DATE_ADD({$kolomSql}, INTERVAL {$abs} HOUR)" : "DATE_SUB({$kolomSql}, INTERVAL {$abs} HOUR)"),
        };

        DB::statement("UPDATE {$tabelSql} SET {$kolomSql} = {$ekspresi} WHERE {$kolomSql} IS NOT NULL");
    }
};
