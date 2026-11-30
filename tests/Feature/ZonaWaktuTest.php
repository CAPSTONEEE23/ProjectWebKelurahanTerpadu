<?php

namespace Tests\Feature;

use App\Models\PermohonanLayanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Aplikasi memakai WIB; data lama berzona UTC digeser +7 jam tepat sekali oleh migrasi.
 */
class ZonaWaktuTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    public function test_aplikasi_memakai_wib(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));
        $this->assertSame('Asia/Jakarta', now()->timezoneName);
        $this->assertSame('+07:00', now()->format('P'));
    }

    public function test_waktu_tersimpan_dan_terbaca_sebagai_wib(): void
    {
        $this->travelTo(now()->setDate(2026, 11, 20)->setTime(2, 30)); // 02.30 WIB = 19.30 UTC hari sebelumnya

        $p = $this->buatPermohonan($this->buatWarga());

        $this->assertSame('2026-11-20 02:30:00', $p->fresh()->created_at->format('Y-m-d H:i:s'));
        $this->assertSame('2026-11-20 02:30:00', DB::table('t_permohonan_layanan')->where('id', $p->id)->value('created_at'));
    }

    public function test_migrasi_menggeser_waktu_lama_tujuh_jam_dan_dapat_dibatalkan(): void
    {
        $warga = $this->buatWarga();
        $p = $this->buatPermohonan($warga);
        DB::table('t_permohonan_layanan')->where('id', $p->id)->update([
            'created_at' => '2026-11-04 06:55:58', 'tanggal_selesai' => '2026-11-04 10:00:00', 'tanggal_keputusan_lurah' => null,
        ]);

        $migrasi = require database_path('migrations/2026_11_20_110000_geser_waktu_tersimpan_utc_ke_wib.php');

        $migrasi->up();
        $baris = DB::table('t_permohonan_layanan')->where('id', $p->id)->first();
        $this->assertSame('2026-11-04 13:55:58', $baris->created_at);
        $this->assertSame('2026-11-04 17:00:00', $baris->tanggal_selesai);
        $this->assertNull($baris->tanggal_keputusan_lurah);

        $migrasi->down();
        $this->assertSame('2026-11-04 06:55:58', DB::table('t_permohonan_layanan')->where('id', $p->id)->value('created_at'));
    }

    public function test_migrasi_hanya_menyentuh_tabel_aplikasi(): void
    {
        DB::statement('CREATE TABLE tabel_lain (id INTEGER PRIMARY KEY, dibuat DATETIME)');
        DB::table('tabel_lain')->insert(['id' => 1, 'dibuat' => '2026-01-01 00:00:00']);

        (require database_path('migrations/2026_11_20_110000_geser_waktu_tersimpan_utc_ke_wib.php'))->up();

        $this->assertSame('2026-01-01 00:00:00', DB::table('tabel_lain')->where('id', 1)->value('dibuat'));
    }
}
