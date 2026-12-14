<?php

namespace Tests\Feature\Alur;

use App\Models\DokumenPengaduan;
use App\Models\PeminjamanInventaris;
use App\Models\PengaduanMasyarakat;
use App\Models\PermohonanLayanan;
use Database\Seeders\PengaduanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Data contoh (seeder) memakai format nomor yang sama dengan nomor buatan sistem,
 * sehingga petunjuk di halaman Lacak berlaku juga untuk data demo.
 */
class FormatNomorDataContohTest extends TestCase
{
    use RefreshDatabase;

    private const FORMAT_PENGADUAN = '/^PJ-ADU-\d{6}-\d{4}$/';

    public function test_seluruh_nomor_data_contoh_mengikuti_format_sistem(): void
    {
        $this->seed();

        $this->assertGreaterThan(0, PengaduanMasyarakat::count());
        foreach (PengaduanMasyarakat::pluck('nomor_pengaduan') as $nomor) {
            $this->assertMatchesRegularExpression(self::FORMAT_PENGADUAN, $nomor);
        }
        foreach (PermohonanLayanan::pluck('nomor_tiket') as $nomor) {
            $this->assertMatchesRegularExpression('/^PJ-SRV-\d{6}-\d{4}$/', $nomor);
        }
        foreach (PeminjamanInventaris::pluck('nomor_peminjaman') as $nomor) {
            $this->assertMatchesRegularExpression('/^PINJAM-\d{6}-\d{4}$/', $nomor);
        }
        $this->assertSame(0, DokumenPengaduan::where('path_file', 'like', 'pengaduan/ADU-%')->count());
    }

    public function test_seeder_menyesuaikan_nomor_lama_tanpa_membuat_data_ganda(): void
    {
        $this->seed();
        $jumlah = PengaduanMasyarakat::count();

        // Kondisi database yang pernah diisi seeder versi lama.
        PengaduanMasyarakat::where('nomor_pengaduan', 'PJ-ADU-202610-0001')->update(['nomor_pengaduan' => 'ADU-202610-0001']);
        DokumenPengaduan::where('path_file', 'like', 'pengaduan/PJ-ADU-202610-0001/%')
            ->update(['path_file' => 'pengaduan/ADU-202610-0001/bukti_pju_padam.jpg']);

        $this->seed(PengaduanSeeder::class);

        $this->assertSame($jumlah, PengaduanMasyarakat::count());
        $this->assertSame(0, PengaduanMasyarakat::where('nomor_pengaduan', 'like', 'ADU-%')->count());
        $this->assertTrue(PengaduanMasyarakat::where('nomor_pengaduan', 'PJ-ADU-202610-0001')->exists());
        $this->assertSame(0, DokumenPengaduan::where('path_file', 'like', 'pengaduan/ADU-%')->count());
    }

    public function test_halaman_lacak_menemukan_pengaduan_data_contoh(): void
    {
        $this->seed();
        $this->withoutVite();

        $this->get(route('tracking', ['nomor_tiket' => 'PJ-ADU-202610-0001']))->assertOk()
            ->assertViewHas('hasilPengaduan', fn ($hasil) => $hasil?->nomor_pengaduan === 'PJ-ADU-202610-0001');
    }
}
