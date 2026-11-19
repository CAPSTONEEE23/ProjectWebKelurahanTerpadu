<?php

namespace Tests\Feature\Alur;

use App\Models\BarangInventaris;
use App\Models\PeminjamanInventaris;
use App\Models\PengaduanMasyarakat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Angka di laporan dan dashboard harus memakai status yang benar-benar ada di alur.
 */
class StatistikStatusTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    protected function setUp(): void
    {
        parent::setUp();
        $warga = $this->buatWarga();
        $layanan = $this->buatLayanan();

        foreach (['Diajukan', 'Perlu Perbaikan', 'Diverifikasi', 'Menunggu Persetujuan Lurah', 'Disetujui', 'Diproses', 'Selesai', 'Ditolak'] as $status) {
            $this->buatPermohonan($warga, ['status' => $status], $layanan);
        }

        foreach (['Diajukan', 'Diverifikasi', 'Ditindaklanjuti', 'Diteruskan ke Instansi Terkait', 'Selesai', 'Ditolak'] as $i => $status) {
            PengaduanMasyarakat::create([
                'nomor_pengaduan' => "PJ-ADU-UJI-{$i}", 'user_id' => $warga->id, 'judul_pengaduan' => 'Pengaduan uji ' . $i,
                'kategori' => 'Lainnya', 'isi_laporan' => 'Isi laporan pengujian statistik.', 'lokasi_kejadian' => 'RT 004 RW 005',
                'status' => $status,
            ]);
        }

        $barang = BarangInventaris::create([
            'kode_barang' => 'BRG-UJI', 'nama_barang' => 'Tenda', 'kategori' => 'Perlengkapan',
            'jumlah_total' => 10, 'jumlah_tersedia' => 10, 'kondisi' => 'Baik', 'dapat_dipinjam' => true,
        ]);
        foreach (['Diajukan', 'Disetujui', 'Sedang Dipinjam', 'Dikembalikan', 'Ditolak'] as $status) {
            PeminjamanInventaris::create([
                'nomor_peminjaman' => 'PINJAM-UJI-' . Str::random(5), 'user_id' => $warga->id, 'barang_inventaris_id' => $barang->id,
                'jumlah_pinjam' => 1, 'tujuan_peminjaman' => 'Uji statistik', 'tanggal_mulai' => now()->toDateString(),
                'tanggal_selesai_rencana' => now()->toDateString(), 'status' => $status, 'kondisi_sebelum' => 'Baik',
            ]);
        }
    }

    public function test_laporan_menghitung_semua_status_dalam_proses(): void
    {
        $stats = $this->actingAs($this->buatUser('admin'))->get(route('admin.laporan.index'))->assertOk()->viewData('stats');

        $this->assertSame(4, $stats['surat_proses']);     // Diverifikasi, Menunggu Lurah, Disetujui, Diproses
        $this->assertSame(3, $stats['pengaduan_proses']); // Diverifikasi, Ditindaklanjuti, Diteruskan
        $this->assertSame(3, $stats['peminjaman_aktif']); // Diajukan, Disetujui, Sedang Dipinjam
    }

    public function test_dashboard_admin_memakai_status_yang_ada(): void
    {
        $respons = $this->actingAs($this->buatUser('admin'))->get(route('admin.dashboard'))->assertOk();

        $this->assertSame(4, $respons->viewData('permohonanDiproses'));
        $this->assertSame(3, $respons->viewData('peminjamanAktif'));
        $this->assertSame(1, $respons->viewData('peminjamanSelesai')); // Dikembalikan
    }

    public function test_antrean_petugas_memuat_permohonan_yang_sudah_disetujui_lurah(): void
    {
        $respons = $this->actingAs($this->buatUser('petugas'))->get(route('petugas.dashboard'))->assertOk();

        $this->assertSame(4, $respons->viewData('sedangDiproses'));
        $this->assertContains('Disetujui', $respons->viewData('antreanPermohonan')->pluck('status')->all());
        $this->assertNotContains('Menunggu Persetujuan Lurah', $respons->viewData('antreanPermohonan')->pluck('status')->all());
    }
}
