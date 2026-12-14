<?php

namespace Tests\Feature\Alur;

use App\Models\AuditLog;
use App\Models\BarangInventaris;
use App\Models\PeminjamanInventaris;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Peminjaman fasilitas: jadwal dicek per tanggal terhadap total unit,
 * stok fisik berkurang saat barang diserahkan dan bertambah saat dikembalikan.
 */
class PeminjamanTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    private function barang(int $total = 5, ?int $tersedia = null): BarangInventaris
    {
        return BarangInventaris::create([
            'kode_barang' => 'BRG-' . Str::upper(Str::random(5)), 'nama_barang' => 'Kursi Lipat',
            'kategori' => 'Perlengkapan', 'jumlah_total' => $total, 'jumlah_tersedia' => $tersedia ?? $total,
            'kondisi' => 'Baik', 'dapat_dipinjam' => true,
        ]);
    }

    private function pinjaman(BarangInventaris $b, string $status, int $jumlah, int $mulaiHari, int $selesaiHari, ?User $warga = null): PeminjamanInventaris
    {
        return PeminjamanInventaris::create([
            'nomor_peminjaman' => 'PINJAM-UJI-' . Str::upper(Str::random(6)), 'user_id' => ($warga ?? $this->buatWarga())->id,
            'barang_inventaris_id' => $b->id, 'jumlah_pinjam' => $jumlah, 'tujuan_peminjaman' => 'Acara warga RT 004',
            'tanggal_mulai' => now()->addDays($mulaiHari)->toDateString(), 'tanggal_selesai_rencana' => now()->addDays($selesaiHari)->toDateString(),
            'status' => $status, 'kondisi_sebelum' => 'Baik',
        ]);
    }

    private function ajukan(User $warga, BarangInventaris $b, int $jumlah, int $mulaiHari, int $selesaiHari)
    {
        Storage::fake('local');

        return $this->actingAs($warga)->post(route('warga.peminjaman.store'), [
            'barang_inventaris_id' => $b->id, 'jumlah_pinjam' => $jumlah,
            'tanggal_mulai' => now()->addDays($mulaiHari)->toDateString(),
            'tanggal_selesai_rencana' => now()->addDays($selesaiHari)->toDateString(),
            'tujuan_peminjaman' => 'Kerja bakti dan rapat warga RT 004.',
            'surat_permohonan' => UploadedFile::fake()->create('surat_pengantar_rt.pdf', 120, 'application/pdf'),
        ]);
    }

    private function ubahStatus(BarangInventaris $b, PeminjamanInventaris $p, string $status)
    {
        return $this->actingAs($this->buatUser('petugas'))
            ->put(route('petugas.peminjaman.status.update', $p->nomor_peminjaman), ['status' => $status]);
    }

    // ---- Pengajuan oleh warga ------------------------------------------------

    public function test_pinjaman_tanggal_lain_tidak_memblokir_pengajuan_baru(): void
    {
        // Stok fisik sedang habis karena barang dipakai di tanggal lain; pengajuan untuk tanggal berbeda tetap boleh.
        $b = $this->barang(5, 0);
        $this->pinjaman($b, 'Disetujui', 5, 10, 12);

        $this->ajukan($this->buatWarga(), $b, 3, 1, 2)->assertSessionHasNoErrors()->assertSessionMissing('error');

        $this->assertSame(1, PeminjamanInventaris::where('status', 'Diajukan')->count());
    }

    public function test_pengajuan_bentrok_yang_melebihi_total_unit_ditolak(): void
    {
        $b = $this->barang(5);
        $this->pinjaman($b, 'Disetujui', 4, 1, 3);

        $this->ajukan($this->buatWarga(), $b, 2, 2, 4)->assertSessionHas('error');

        $this->assertSame(0, PeminjamanInventaris::where('status', 'Diajukan')->count());
    }

    public function test_barang_yang_terlambat_dikembalikan_tetap_dianggap_terpakai(): void
    {
        $b = $this->barang(2, 0);
        $this->pinjaman($b, 'Sedang Dipinjam', 2, -5, -1); // seharusnya kembali kemarin, belum kembali

        $this->ajukan($this->buatWarga(), $b, 1, 1, 1)->assertSessionHas('error');
    }

    public function test_jumlah_melebihi_total_unit_ditolak(): void
    {
        $b = $this->barang(3);

        $this->ajukan($this->buatWarga(), $b, 4, 1, 1)->assertSessionHas('error');
    }

    // ---- Persetujuan, penyerahan, pengembalian ------------------------------

    public function test_stok_fisik_berubah_saat_diserahkan_dan_dikembalikan_bukan_saat_disetujui(): void
    {
        $b = $this->barang(5);
        $p = $this->pinjaman($b, 'Diajukan', 3, 0, 1);

        $this->ubahStatus($b, $p, 'Disetujui')->assertSessionHas('success');
        $this->assertSame(5, $b->fresh()->jumlah_tersedia);

        $this->ubahStatus($b, $p, 'Sedang Dipinjam')->assertSessionHas('success');
        $this->assertSame(2, $b->fresh()->jumlah_tersedia);

        $this->ubahStatus($b, $p, 'Dikembalikan')->assertSessionHas('success');
        $this->assertSame(5, $b->fresh()->jumlah_tersedia);
    }

    public function test_persetujuan_menolak_jadwal_yang_sudah_penuh(): void
    {
        $b = $this->barang(5);
        $pertama = $this->pinjaman($b, 'Diajukan', 4, 1, 2);
        $kedua = $this->pinjaman($b, 'Diajukan', 4, 2, 3);

        $this->ubahStatus($b, $pertama, 'Disetujui')->assertSessionHas('success');
        $this->ubahStatus($b, $kedua, 'Disetujui')->assertSessionHas('error');

        $this->assertSame('Diajukan', $kedua->fresh()->status);
    }

    public function test_penyerahan_ditolak_bila_stok_fisik_kurang_tanpa_galat_500(): void
    {
        $b = $this->barang(5, 1); // 4 unit sedang rusak/di luar
        $p = $this->pinjaman($b, 'Disetujui', 3, 0, 1);

        $this->ubahStatus($b, $p, 'Sedang Dipinjam')->assertRedirect()->assertSessionHas('error');

        $this->assertSame('Disetujui', $p->fresh()->status);
        $this->assertSame(1, $b->fresh()->jumlah_tersedia);
    }

    public function test_penolakan_setelah_disetujui_tidak_mengubah_stok_fisik(): void
    {
        $b = $this->barang(5);
        $p = $this->pinjaman($b, 'Disetujui', 3, 1, 2);

        $this->actingAs($this->buatUser('petugas'))->put(route('petugas.peminjaman.status.update', $p->nomor_peminjaman), [
            'status' => 'Ditolak', 'catatan_petugas' => 'Fasilitas dipakai acara kelurahan.',
        ])->assertSessionHas('success');

        $this->assertSame(5, $b->fresh()->jumlah_tersedia);
    }

    // ---- Pembatalan oleh warga ----------------------------------------------

    public function test_warga_boleh_membatalkan_sebelum_barang_diserahkan_dan_tercatat(): void
    {
        $warga = $this->buatWarga();
        $b = $this->barang(5);
        $diajukan = $this->pinjaman($b, 'Diajukan', 1, 1, 1, $warga);
        $disetujui = $this->pinjaman($b, 'Disetujui', 1, 2, 2, $warga);

        $this->actingAs($warga)->put(route('warga.peminjaman.batal', $diajukan->nomor_peminjaman))->assertSessionHas('success');
        $this->actingAs($warga)->put(route('warga.peminjaman.batal', $disetujui->nomor_peminjaman))->assertSessionHas('success');

        $this->assertSame('Dibatalkan', $disetujui->fresh()->status);
        $this->assertSame(5, $b->fresh()->jumlah_tersedia);
        $this->assertSame(2, AuditLog::where('modul', 'Fasilitas')->where('aktivitas', 'like', 'Pembatalan%')->count());
    }

    public function test_warga_tidak_bisa_membatalkan_barang_yang_sedang_dipinjam(): void
    {
        $warga = $this->buatWarga();
        $p = $this->pinjaman($this->barang(5, 4), 'Sedang Dipinjam', 1, 0, 1, $warga);

        $this->actingAs($warga)->put(route('warga.peminjaman.batal', $p->nomor_peminjaman))->assertSessionHas('error');

        $this->assertSame('Sedang Dipinjam', $p->fresh()->status);
    }

    public function test_pengajuan_tanpa_unggah_surat_berhasil_dan_surat_otomatis_dapat_diakses_warga_dan_petugas(): void
    {
        $warga = $this->buatWarga();
        $wargaLain = $this->buatWarga();
        $petugas = $this->buatUser('petugas');
        $b = $this->barang(5);

        $this->actingAs($warga)->post(route('warga.peminjaman.store'), [
            'barang_inventaris_id' => $b->id,
            'jumlah_pinjam' => 2,
            'tanggal_mulai' => now()->addDays(2)->toDateString(),
            'tanggal_selesai_rencana' => now()->addDays(3)->toDateString(),
            'tujuan_peminjaman' => 'Pengajian rutin ibu-ibu RT 004 RW 005.',
        ])->assertSessionHasNoErrors()->assertSessionMissing('error');

        $p = PeminjamanInventaris::firstOrFail();
        $this->assertNull($p->surat_permohonan);

        // Warga pemohon dapat melihat Surat Permohonan hasil generate otomatis
        $this->actingAs($warga)
            ->withoutVite()
            ->get(route('warga.peminjaman.surat-permohonan', $p->nomor_peminjaman))
            ->assertOk()
            ->assertSee('Surat Permohonan Peminjaman Fasilitas')
            ->assertSee($p->nomor_peminjaman)
            ->assertSee('Pengajian rutin ibu-ibu RT 004 RW 005.');

        // Warga lain tidak boleh mengakses surat permohonan milik orang lain
        $this->actingAs($wargaLain)
            ->get(route('warga.peminjaman.surat-permohonan', $p->nomor_peminjaman))
            ->assertNotFound();

        // Petugas/operator dapat melihat Surat Permohonan otomatis untuk audit berkas & arsip
        $this->actingAs($petugas)
            ->withoutVite()
            ->get(route('petugas.peminjaman.surat-permohonan', $p->nomor_peminjaman))
            ->assertOk()
            ->assertSee('Surat Permohonan Peminjaman Fasilitas')
            ->assertSee($warga->name);
    }
}
