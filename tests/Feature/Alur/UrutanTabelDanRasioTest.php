<?php

namespace Tests\Feature\Alur;

use App\Models\BarangInventaris;
use App\Models\PeminjamanInventaris;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Pengurutan judul kolom pada tabel antrean dan perhitungan rasio penyelesaian Lurah.
 */
class UrutanTabelDanRasioTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function buatPeminjaman(User $warga, string $status = 'Diajukan'): PeminjamanInventaris
    {
        static $urut = 0;
        $urut++;

        $barang = BarangInventaris::firstOrCreate(['kode_barang' => 'BRG-URUT'], [
            'nama_barang' => 'Tenda Uji', 'kategori' => 'Perlengkapan',
            'jumlah_total' => 10, 'jumlah_tersedia' => 10, 'kondisi' => 'Baik', 'dapat_dipinjam' => true,
        ]);

        return PeminjamanInventaris::create([
            'nomor_peminjaman' => 'PINJAM-UJI-' . $urut, 'user_id' => $warga->id, 'barang_inventaris_id' => $barang->id,
            'jumlah_pinjam' => 1, 'tujuan_peminjaman' => 'Kegiatan warga RT', 'tanggal_mulai' => now()->addDay()->toDateString(),
            'tanggal_selesai_rencana' => now()->addDays(2)->toDateString(), 'status' => $status, 'kondisi_sebelum' => 'Baik',
        ]);
    }

    public static function arah(): array
    {
        return [
            'menaik'  => ['asc', ['Andi Uji', 'Mira Uji', 'Zaki Uji']],
            'menurun' => ['desc', ['Zaki Uji', 'Mira Uji', 'Andi Uji']],
        ];
    }

    /** Tiga warga yang sengaja dibuat tidak sesuai urutan abjad. */
    private function tigaWarga(): array
    {
        return array_map(
            fn (string $nama) => $this->buatWarga('005', '004', ['name' => $nama]),
            ['Mira Uji', 'Zaki Uji', 'Andi Uji']
        );
    }

    #[DataProvider('arah')]
    public function test_petugas_mengurutkan_permohonan_menurut_nama_pemohon(string $dir, array $harapan): void
    {
        foreach ($this->tigaWarga() as $warga) {
            $this->buatPermohonan($warga);
        }

        $daftar = $this->actingAs($this->buatUser('petugas'))
            ->get(route('petugas.permohonan.index', ['sort' => 'pemohon', 'dir' => $dir]))
            ->assertOk()
            ->viewData('permohonanList');

        $this->assertSame($harapan, collect($daftar->items())->map(fn ($p) => $p->pemohon->name)->all());
    }

    #[DataProvider('arah')]
    public function test_lurah_mengurutkan_permohonan_menurut_nama_pemohon(string $dir, array $harapan): void
    {
        foreach ($this->tigaWarga() as $warga) {
            $this->buatPermohonan($warga, ['status' => 'Menunggu Persetujuan Lurah']);
        }

        $daftar = $this->actingAs($this->buatUser('lurah'))
            ->get(route('lurah.permohonan.index', ['sort' => 'pemohon', 'dir' => $dir]))
            ->assertOk()
            ->viewData('permohonanList');

        $this->assertSame($harapan, collect($daftar->items())->map(fn ($p) => $p->pemohon->name)->all());
    }

    #[DataProvider('arah')]
    public function test_petugas_mengurutkan_peminjaman_menurut_nama_peminjam(string $dir, array $harapan): void
    {
        foreach ($this->tigaWarga() as $warga) {
            $this->buatPeminjaman($warga);
        }

        $daftar = $this->actingAs($this->buatUser('petugas'))
            ->get(route('petugas.peminjaman.index', ['sort' => 'peminjam', 'dir' => $dir]))
            ->assertOk()
            ->viewData('peminjamanList');

        $this->assertSame($harapan, collect($daftar->items())->map(fn ($p) => $p->peminjam->name)->all());
    }

    public function test_semua_pilihan_urut_pada_tabel_antrean_dapat_dibuka(): void
    {
        $warga = $this->buatWarga();
        $this->buatPermohonan($warga, ['status' => 'Menunggu Persetujuan Lurah']);
        $this->buatPeminjaman($warga);

        $halaman = [
            ['petugas', 'petugas.permohonan.index', ['nomor_tiket', 'pemohon', 'jenis_layanan', 'created_at', 'status']],
            ['petugas', 'petugas.peminjaman.index', ['nomor_peminjaman', 'peminjam', 'barang', 'tanggal_mulai', 'status']],
            ['lurah', 'lurah.permohonan.index', ['nomor_tiket', 'pemohon', 'jenis_layanan', 'created_at', 'status']],
        ];

        foreach ($halaman as [$peran, $rute, $kolom]) {
            $this->actingAs($this->buatUser($peran));

            foreach ($kolom as $k) {
                foreach (['asc', 'desc'] as $dir) {
                    // Digabung dengan pencarian agar kolom yang ambigu saat join ikut tertangkap.
                    $this->get(route($rute, ['sort' => $k, 'dir' => $dir, 'status' => 'semua', 'q' => 'Uji']))->assertOk();
                }
            }
        }
    }

    public function test_rasio_lurah_tidak_menghitung_yang_ditolak_sebagai_berjalan(): void
    {
        $warga = $this->buatWarga();
        $this->buatPermohonan($warga, ['status' => 'Selesai']);
        $this->buatPermohonan($warga, ['status' => 'Ditolak']);
        $this->buatPermohonan($warga, ['status' => 'Diajukan']);
        $this->buatPeminjaman($warga, 'Ditolak');

        $respons = $this->actingAs($this->buatUser('lurah'))->get(route('lurah.dashboard'))->assertOk();
        $ringkasan = $respons->viewData('ringkasanKinerja');

        $this->assertSame(4, $ringkasan['total']);
        $this->assertSame(1, $ringkasan['selesai']);
        $this->assertSame(2, $ringkasan['ditolak']);
        $this->assertSame(1, $ringkasan['berjalan']);
        $this->assertSame(25, $ringkasan['persen_selesai']);
        $respons->assertSeeText('Ditolak: 2');
    }
}
