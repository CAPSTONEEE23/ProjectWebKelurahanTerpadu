<?php

namespace Tests\Feature\BlackBox;

use App\Models\BarangInventaris;
use App\Models\Notifikasi;
use App\Models\PeminjamanInventaris;
use App\Models\User;

/** Sheet INVENTARIS, PEMINJAMAN WARGA, PEMINJAMAN PETUGAS. */
class M4FasilitasTest extends BlackBoxTestCase
{
    private function barang(string $kode): BarangInventaris
    {
        return BarangInventaris::where('kode_barang', $kode)->firstOrFail();
    }

    private function isianPinjam(array $ubah = []): array
    {
        return array_merge([
            'barang_inventaris_id' => $this->barang('INV-TND-001')->id, 'jumlah_pinjam' => 1,
            'tanggal_mulai' => now()->addDay()->toDateString(), 'tanggal_selesai_rencana' => now()->addDays(2)->toDateString(),
            'tujuan_peminjaman' => 'Acara pengajian warga RT 004.',
        ], $ubah);
    }

    private function ajukanPinjam(array $ubah = [], ?User $warga = null)
    {
        return $this->actingAs($warga ?? $this->warga())->post(route('warga.peminjaman.store'), $this->isianPinjam($ubah));
    }

    /** Peminjaman berstatus tertentu, dibuat langsung sebagai prasyarat. */
    private function pinjaman(string $kodeBarang, string $status, int $jumlah = 1, int $mulai = 5, int $selesai = 6, ?User $warga = null): PeminjamanInventaris
    {
        static $urut = 0;
        $urut++;

        return PeminjamanInventaris::create([
            'nomor_peminjaman' => 'PINJAM-UJI-' . str_pad((string) $urut, 4, '0', STR_PAD_LEFT), 'user_id' => ($warga ?? $this->warga())->id,
            'barang_inventaris_id' => $this->barang($kodeBarang)->id, 'jumlah_pinjam' => $jumlah, 'tujuan_peminjaman' => 'Kegiatan warga RT 004.',
            'tanggal_mulai' => now()->addDays($mulai)->toDateString(), 'tanggal_selesai_rencana' => now()->addDays($selesai)->toDateString(),
            'status' => $status, 'kondisi_sebelum' => 'Baik',
        ]);
    }

    private function ubahStatusPinjam(PeminjamanInventaris $p, array $isian)
    {
        return $this->actingAs($this->petugas())->put(route('petugas.peminjaman.status.update', $p->nomor_peminjaman), $isian);
    }

    // ---- INVENTARIS -----------------------------------------------------------

    private function isianBarang(array $ubah = []): array
    {
        return array_merge(['kode_barang' => 'INV-MEJ-005', 'nama_barang' => 'Meja Lipat', 'kategori' => 'Perlengkapan Acara', 'jumlah_total' => 5, 'kondisi' => 'Baik', 'lokasi_penyimpanan' => 'Gudang Kelurahan', 'dapat_dipinjam' => '1'], $ubah);
    }

    public function test_tc_inv_01(): void
    {
        $this->actingAs($this->petugas())->get(route('petugas.peminjaman.inventaris'))->assertOk()->assertSee('Tambah');
        $this->actingAs($this->petugas())->post(route('petugas.peminjaman.inventaris.store'), $this->isianBarang())
            ->assertSessionHas('success', 'Barang inventaris "Meja Lipat" berhasil ditambahkan.');
        $this->assertSame(5, $this->barang('INV-MEJ-005')->jumlah_tersedia);
    }

    public function test_tc_inv_02(): void
    {
        $this->actingAs($this->petugas())->post(route('petugas.peminjaman.inventaris.store'), $this->isianBarang(['kode_barang' => 'INV-TND-001']))->assertSessionHasErrors('kode_barang');
    }

    public function test_tc_inv_03(): void
    {
        $this->actingAs($this->petugas())->post(route('petugas.peminjaman.inventaris.store'), $this->isianBarang(['jumlah_total' => 0]))->assertSessionHasErrors('jumlah_total');
        $this->assertDatabaseMissing('m_barang_inventaris', ['kode_barang' => 'INV-MEJ-005']);
    }

    public function test_tc_inv_04(): void
    {
        $b = $this->barang('INV-KRS-002');
        $this->actingAs($this->petugas())->put(route('petugas.peminjaman.inventaris.update', $b->id), [
            'nama_barang' => $b->nama_barang, 'kategori' => $b->kategori, 'jumlah_total' => 5, 'jumlah_tersedia' => 6, 'kondisi' => 'Baik', 'lokasi_penyimpanan' => 'Gudang',
        ])->assertSessionHasErrors('jumlah_tersedia');
        $this->assertSame(100, $b->fresh()->jumlah_total);
    }

    public function test_tc_inv_05(): void
    {
        $b = $this->barang('INV-AUL-004');
        $this->actingAs($this->petugas())->delete(route('petugas.peminjaman.inventaris.destroy', $b->id))
            ->assertSessionHas('success', "Fasilitas \"{$b->nama_barang}\" berhasil diarsipkan. Data riwayat peminjaman tetap aman tersimpan.");
        $this->assertSoftDeleted('m_barang_inventaris', ['id' => $b->id]);

        $this->actingAs($this->petugas())->post(route('petugas.peminjaman.inventaris.restore', $b->id))
            ->assertSessionHas('success', "Fasilitas \"{$b->nama_barang}\" berhasil dipulihkan ke daftar aset aktif.");
        $this->assertNotSoftDeleted('m_barang_inventaris', ['id' => $b->id]);
    }

    public function test_tc_inv_06(): void
    {
        $aktif = PeminjamanInventaris::where('status', 'Disetujui')->firstOrFail()->barang;
        $this->actingAs($this->petugas())->delete(route('petugas.peminjaman.inventaris.destroy', $aktif->id))
            ->assertSessionHas('error', "Gagal mengarsipkan: Fasilitas \"{$aktif->nama_barang}\" masih memiliki pengajuan atau peminjaman yang sedang aktif!");
        $this->assertNotSoftDeleted('m_barang_inventaris', ['id' => $aktif->id]);
    }

    // ---- PEMINJAMAN WARGA -----------------------------------------------------

    public function test_tc_pjw_01(): void
    {
        // Dilihat oleh warga2: jadwal tampil tanpa identitas peminjam lain (Budi Santoso).
        $this->actingAs($this->warga2())->get(route('warga.peminjaman.katalog'))->assertOk()
            ->assertSee('Tenda Kerucut Kelurahan')->assertDontSee('Budi Santoso');
        $hasil = $this->actingAs($this->warga2())->get(route('warga.peminjaman.katalog', ['q' => 'Kursi']))->assertOk()->viewData('barangList');
        $this->assertSame(['Kursi Lipat Futura Stainless'], collect($hasil->items())->pluck('nama_barang')->all());
    }

    public function test_tc_pjw_02(): void
    {
        $this->ajukanPinjam(['surat_permohonan' => $this->pdf('lampiran.pdf', 200)])
            ->assertSessionHas('success', fn ($p) => str_contains($p, 'nomor tiket "PINJAM-'));
        $p = PeminjamanInventaris::latest('id')->firstOrFail();
        $this->assertSame('Diajukan', $p->status);
        $this->assertStringStartsWith('PINJAM-', $p->nomor_peminjaman);
    }

    public function test_tc_pjw_03(): void
    {
        $this->ajukanPinjam(['tanggal_mulai' => now()->subDay()->toDateString()])
            ->assertSessionHasErrors(['tanggal_mulai' => 'Tanggal mulai tidak boleh berupa tanggal lampau.']);
    }

    public function test_tc_pjw_04(): void
    {
        $this->ajukanPinjam(['tanggal_mulai' => now()->addDays(3)->toDateString(), 'tanggal_selesai_rencana' => now()->addDays(2)->toDateString()])
            ->assertSessionHasErrors(['tanggal_selesai_rencana' => 'Tanggal selesai peminjaman harus sama atau setelah tanggal mulai.']);
    }

    public function test_tc_pjw_05(): void
    {
        $this->ajukanPinjam(['jumlah_pinjam' => 0])->assertSessionHasErrors(['jumlah_pinjam' => 'Jumlah pinjam minimal 1 unit.']);
    }

    public function test_tc_pjw_06(): void
    {
        $sebelum = PeminjamanInventaris::count();
        $this->ajukanPinjam(['jumlah_pinjam' => 7]) // Tenda total 6 unit
            ->assertSessionHas('error', 'Jumlah yang ingin dipinjam (7 unit) melebihi jumlah unit yang dimiliki kelurahan (6 unit).');
        $this->assertSame($sebelum, PeminjamanInventaris::count());
    }

    public function test_tc_pjw_07(): void
    {
        $this->actingAs($this->warga())->get(route('warga.peminjaman.create'))->assertOk()->assertSee('Tidak wajib');
        $this->ajukanPinjam()->assertSessionHasNoErrors()->assertSessionHas('success');
        $p = PeminjamanInventaris::latest('id')->firstOrFail();
        $this->assertNull($p->surat_permohonan);
        $this->actingAs($this->warga())->get(route('warga.peminjaman.surat-permohonan', $p->nomor_peminjaman))->assertOk()->assertSee($p->nomor_peminjaman);
    }

    public function test_tc_pjw_08(): void
    {
        $this->pinjaman('INV-AUL-004', 'Disetujui', 1, 5, 6); // Aula hanya 1 unit
        $sebelum = PeminjamanInventaris::count();
        $this->ajukanPinjam(['barang_inventaris_id' => $this->barang('INV-AUL-004')->id, 'tanggal_mulai' => now()->addDays(5)->toDateString(), 'tanggal_selesai_rencana' => now()->addDays(5)->toDateString()])
            ->assertSessionHas('error', fn ($p) => str_starts_with($p, 'Jadwal bentrok: pada tanggal yang dipilih, "Aula Serbaguna Kelurahan Poris Jaya" hanya tersisa 0 unit.'));
        $this->assertSame($sebelum, PeminjamanInventaris::count());
    }

    public function test_tc_pjw_09(): void
    {
        $p = $this->pinjaman('INV-AUL-004', 'Diajukan', 1, 5, 6);
        $this->actingAs($this->warga())->get(route('warga.peminjaman.show', $p->nomor_peminjaman))->assertSee('Batalkan');
        $this->actingAs($this->warga())->put(route('warga.peminjaman.batal', $p->nomor_peminjaman))
            ->assertSessionHas('success', "Permohonan peminjaman {$p->nomor_peminjaman} telah berhasil dibatalkan.");
        $this->assertSame('Dibatalkan', $p->fresh()->status);
        $this->assertSame(0, PeminjamanInventaris::unitTerpesan($p->barang_inventaris_id, now()->addDays(5)->toDateString(), now()->addDays(6)->toDateString()));
    }

    public function test_tc_pjw_10(): void
    {
        $p = PeminjamanInventaris::where('status', 'Sedang Dipinjam')->firstOrFail();
        $this->actingAs($this->warga())->get(route('warga.peminjaman.show', $p->nomor_peminjaman))->assertOk()
            ->assertDontSee(route('warga.peminjaman.batal', $p->nomor_peminjaman), false);
        $this->actingAs($this->warga())->put(route('warga.peminjaman.batal', $p->nomor_peminjaman))
            ->assertSessionHas('error', 'Peminjaman hanya dapat dibatalkan sebelum barang diserahkan oleh petugas.');
    }

    // ---- PEMINJAMAN PETUGAS ---------------------------------------------------

    public function test_tc_pjp_01(): void
    {
        $p = $this->pinjaman('INV-SND-003', 'Diajukan');
        $this->actingAs($this->petugas())->get(route('petugas.peminjaman.show', $p->nomor_peminjaman))->assertOk()
            ->assertSee($p->nomor_peminjaman)->assertSee(route('petugas.peminjaman.surat-permohonan', $p->nomor_peminjaman), false);
        $this->ubahStatusPinjam($p, ['status' => 'Disetujui'])->assertSessionHas('success');
        $this->assertSame('Disetujui', $p->fresh()->status);
        $this->assertTrue(Notifikasi::where('user_id', $this->warga()->id)->where('judul', 'like', "%{$p->nomor_peminjaman}%")->exists());
    }

    public function test_tc_pjp_02(): void
    {
        $p = $this->pinjaman('INV-KRS-002', 'Disetujui', 20, 0, 1);
        $sebelum = $this->barang('INV-KRS-002')->jumlah_tersedia;
        $this->ubahStatusPinjam($p, ['status' => 'Sedang Dipinjam', 'kondisi_sebelum' => 'Baik'])->assertSessionHas('success');
        $this->assertSame($sebelum - 20, $this->barang('INV-KRS-002')->jumlah_tersedia);
    }

    public function test_tc_pjp_03(): void
    {
        $p = $this->pinjaman('INV-KRS-002', 'Disetujui', 20, 0, 1);
        $this->ubahStatusPinjam($p, ['status' => 'Sedang Dipinjam']);
        $this->ubahStatusPinjam($p, ['status' => 'Dikembalikan', 'kondisi_sesudah' => 'Baik'])->assertSessionHas('success');

        $p->refresh();
        $this->assertSame('Dikembalikan', $p->status);
        $this->assertNotNull($p->tanggal_kembali_aktual);
        $this->assertSame(100, $this->barang('INV-KRS-002')->jumlah_tersedia);
    }

    public function test_tc_pjp_04(): void
    {
        $p = $this->pinjaman('INV-SND-003', 'Diajukan');
        $this->ubahStatusPinjam($p, ['status' => 'Ditolak', 'catatan_petugas' => 'Sound system sedang diperbaiki.'])->assertSessionHas('success');
        $this->assertSame('Ditolak', $p->fresh()->status);
    }

    public function test_tc_pjp_05(): void
    {
        $a = $this->pinjaman('INV-AUL-004', 'Diajukan', 1, 8, 8);
        $b = $this->pinjaman('INV-AUL-004', 'Diajukan', 1, 8, 8, $this->warga2());

        $this->ubahStatusPinjam($a, ['status' => 'Disetujui'])->assertSessionHas('success');
        $this->ubahStatusPinjam($b, ['status' => 'Disetujui'])
            ->assertSessionHas('error', 'Jadwal penuh: pada tanggal tersebut hanya tersisa 0 unit, sedangkan yang diminta 1 unit.');
        $this->assertSame('Diajukan', $b->fresh()->status);
    }

    public function test_tc_pjp_06(): void
    {
        $p = $this->pinjaman('INV-SND-003', 'Diajukan');
        $this->assertEqualsCanonicalizing(['Disetujui', 'Ditolak'], \App\Http\Controllers\Petugas\PeminjamanController::ALUR_STATUS['Diajukan']);
        $this->ubahStatusPinjam($p, ['status' => 'Dikembalikan'])->assertSessionHasErrors('status');
        $this->assertSame('Diajukan', $p->fresh()->status);
    }

    public function test_tc_pjp_07(): void
    {
        $p = PeminjamanInventaris::where('status', 'Disetujui')->firstOrFail();
        $this->actingAs($this->petugas())->get(route('petugas.peminjaman.tanda-terima', $p->nomor_peminjaman))->assertOk()->assertSee($p->nomor_peminjaman);
        $this->actingAs($this->petugas())->get(route('petugas.peminjaman.surat-permohonan', $p->nomor_peminjaman))->assertOk();
    }
}
