<?php

namespace Tests\Feature\BlackBox;

use App\Models\Notifikasi;
use App\Models\PengaduanMasyarakat;
use App\Support\WilayahPorisJaya;

/** Sheet AJUKAN PENGADUAN, TANGANI PENGADUAN, PETA GIS. */
class M3PengaduanTest extends BlackBoxTestCase
{
    private function isianAduan(array $ubah = []): array
    {
        return array_merge([
            'judul_pengaduan' => 'Lampu jalan padam di Gang Melati', 'kategori' => 'Infrastruktur',
            'isi_laporan' => 'Lampu penerangan jalan padam sejak tiga hari, kondisi gelap dan rawan.', 'lokasi_kejadian' => 'Gang Melati RT 004/RW 005',
        ], $ubah);
    }

    private function aduanBaru(array $ubah = []): PengaduanMasyarakat
    {
        $this->actingAs($this->warga())->post(route('warga.pengaduan.store'), $this->isianAduan($ubah))->assertSessionHasNoErrors();

        return PengaduanMasyarakat::latest('id')->firstOrFail();
    }

    private function tangani(PengaduanMasyarakat $a, array $isian)
    {
        return $this->actingAs($this->petugas())->post(route('petugas.pengaduan.tindak-lanjut', $a->nomor_pengaduan), $isian);
    }

    // ---- AJUKAN PENGADUAN -----------------------------------------------------

    public function test_tc_adu_01(): void
    {
        $this->actingAs($this->warga())->get(route('warga.pengaduan.create'))->assertOk();
        $this->actingAs($this->warga())->post(route('warga.pengaduan.store'), $this->isianAduan([
            'latitude' => WilayahPorisJaya::KANTOR_LAT, 'longitude' => WilayahPorisJaya::KANTOR_LNG, 'foto_lampiran' => $this->png('foto.png', 500),
        ]))->assertSessionHas('success', fn ($p) => str_contains($p, 'Nomor Aduan: PJ-ADU-'));

        $a = PengaduanMasyarakat::latest('id')->firstOrFail();
        $this->assertSame('Diajukan', $a->status);
        $this->assertNotNull($a->latitude);
        $this->assertNotNull($a->foto_lampiran);
    }

    public function test_tc_adu_02(): void
    {
        $a = $this->aduanBaru();
        $this->assertNull($a->latitude);
        $this->assertSame('Diajukan', $a->status);
    }

    public function test_tc_adu_03(): void
    {
        $this->actingAs($this->warga())->post(route('warga.pengaduan.store'), $this->isianAduan(['judul_pengaduan' => 'Lampu mat']))
            ->assertSessionHasErrors(['judul_pengaduan' => 'Judul pengaduan minimal 10 karakter agar cukup deskriptif.']);
    }

    public function test_tc_adu_04(): void
    {
        $this->actingAs($this->warga())->post(route('warga.pengaduan.store'), $this->isianAduan(['isi_laporan' => str_repeat('a', 19)]))
            ->assertSessionHasErrors(['isi_laporan' => 'Uraian permasalahan minimal 20 karakter.']);
    }

    public function test_tc_adu_05(): void
    {
        $this->actingAs($this->warga())->post(route('warga.pengaduan.store'), $this->isianAduan(['foto_lampiran' => $this->png('besar.png', 4 * 1024)]))
            ->assertSessionHasErrors(['foto_lampiran' => 'Ukuran bukti foto maksimal 3 MB.']);
    }

    public function test_tc_adu_06(): void
    {
        // Peringatan di peta dibuat skrip halaman; teksnya tersedia pada formulir.
        $this->actingAs($this->warga())->get(route('warga.pengaduan.create'))
            ->assertSee('Titik yang dipilih berada di luar batas wilayah administratif Kelurahan Poris Jaya.');

        // Bila koordinat luar wilayah tetap terkirim, server menolaknya.
        $jumlah = PengaduanMasyarakat::count();
        $this->actingAs($this->warga())->post(route('warga.pengaduan.store'), $this->isianAduan(['latitude' => -6.2200, 'longitude' => 106.7300]))
            ->assertSessionHasErrors(['latitude' => 'Titik koordinat peta berada di luar wilayah administratif Kelurahan Poris Jaya. Silakan pilih titik di dalam area batas wilayah atau hapus titik koordinat.']);
        $this->assertSame($jumlah, PengaduanMasyarakat::count());
    }

    public function test_tc_adu_07(): void
    {
        $a = $this->aduanBaru(['is_anonim' => '1', 'latitude' => WilayahPorisJaya::KANTOR_LAT, 'longitude' => WilayahPorisJaya::KANTOR_LNG]);
        $this->assertTrue((bool) $a->is_anonim);

        $this->actingAs($this->petugas())->get(route('petugas.pengaduan.gis'))->assertOk()
            ->assertViewHas('points', fn ($titik) => collect($titik)->firstWhere('nomor', $a->nomor_pengaduan)['pelapor'] === 'Warga (Anonim)');
    }

    public function test_tc_adu_08(): void
    {
        $a = PengaduanMasyarakat::where('nomor_pengaduan', 'PJ-ADU-202610-0002')->firstOrFail();
        $this->actingAs($this->warga())->get(route('warga.pengaduan.show', $a->nomor_pengaduan))->assertOk()
            ->assertSee('Ditindaklanjuti')->assertSee('Pembersihan Gorong-gorong dengan Tim Lingkungan');
    }

    // ---- TANGANI PENGADUAN ----------------------------------------------------

    public function test_tc_tgn_01(): void
    {
        $a = $this->aduanBaru();
        $this->actingAs($this->petugas())->get(route('petugas.pengaduan.show', $a->nomor_pengaduan))->assertOk()->assertSee($a->judul_pengaduan);
        $this->tangani($a, ['status' => 'Diterima', 'tindakan' => 'Laporan diterima', 'keterangan' => 'Laporan diterima dan dijadwalkan pengecekan.'])->assertSessionHas('success');

        $this->assertSame('Diterima', $a->fresh()->status);
        $this->assertTrue(Notifikasi::where('user_id', $this->warga()->id)->where('judul', 'like', "%{$a->nomor_pengaduan}%")->exists());
    }

    public function test_tc_tgn_02(): void
    {
        $a = $this->aduanBaru();
        $this->tangani($a, ['status' => 'Diterima']);
        $this->tangani($a, ['status' => 'Ditindaklanjuti', 'tindakan' => 'Pengecekan lapangan', 'keterangan' => 'Petugas mengecek tiang lampu bersama RT.'])->assertSessionHas('success');
        $this->assertSame('Ditindaklanjuti', $a->fresh()->status);

        $this->tangani($a, ['status' => 'Selesai', 'tindakan' => 'Penggantian lampu', 'keterangan' => 'Lampu sudah diganti dan menyala normal.', 'foto_bukti_tindak_lanjut' => $this->png('bukti.png', 500)])
            ->assertSessionHas('success');
        $a->refresh();
        $this->assertSame('Selesai', $a->status);
        $this->assertNotNull($a->tindakLanjut()->where('status_pengaduan', 'Selesai')->value('foto_bukti_tindak_lanjut'));
    }

    public function test_tc_tgn_03(): void
    {
        $a = $this->aduanBaru();
        $this->tangani($a, ['status' => 'Diterima']);
        $this->tangani($a, ['status' => 'Diteruskan ke Instansi Terkait', 'tindakan' => 'Diteruskan ke PLN', 'keterangan' => 'Jaringan listrik kewenangan PLN, laporan diteruskan.'])->assertSessionHas('success');
        $this->assertSame('Diteruskan ke Instansi Terkait', $a->fresh()->status);
    }

    public function test_tc_tgn_04(): void
    {
        $a = $this->aduanBaru();
        $this->actingAs($this->petugas())->get(route('petugas.pengaduan.show', $a->nomor_pengaduan))->assertOk()
            ->assertViewHas('statusTujuan', fn ($t) => array_values($t) === ['Diterima', 'Ditolak']);
        $this->tangani($a, ['status' => 'Selesai', 'tindakan' => 'Lompat tahap', 'keterangan' => 'Mencoba melompati tahap penanganan.'])->assertSessionHasErrors('status');
        $this->assertSame('Diajukan', $a->fresh()->status);
    }

    public function test_tc_tgn_05(): void
    {
        $a = $this->aduanBaru();
        $this->tangani($a, ['status' => 'Diterima']);
        $this->tangani($a, ['status' => 'Ditindaklanjuti', 'tindakan' => 'Pengecekan', 'keterangan' => 'sudah'])
            ->assertSessionHasErrors(['keterangan' => 'Keterangan penanganan minimal 10 karakter.']);
    }

    public function test_tc_tgn_06(): void
    {
        $selesai = PengaduanMasyarakat::where('status', 'Selesai')->firstOrFail();
        $this->actingAs($this->petugas())->get(route('petugas.pengaduan.show', $selesai->nomor_pengaduan))->assertOk()
            ->assertViewHas('statusTujuan', fn ($t) => $t === []);
    }

    public function test_tc_tgn_07(): void
    {
        $milikRt002 = null;
        $this->actingAs($this->warga2())->post(route('warga.pengaduan.store'), $this->isianAduan(['judul_pengaduan' => 'Sampah menumpuk di RT 002']));
        $milikRt002 = PengaduanMasyarakat::latest('id')->firstOrFail();

        $respons = $this->actingAs($this->ketuaRt())->get(route('rtrw.pengaduan.index'))->assertOk();
        $nomor = collect($respons->viewData('pengaduanList')->items())->pluck('nomor_pengaduan');
        $this->assertContains('PJ-ADU-202610-0001', $nomor);
        $this->assertNotContains($milikRt002->nomor_pengaduan, $nomor);
        $html = $respons->getContent();
        $this->assertStringContainsString('Detail', $html);
        // Tidak ada formulir ubah status (tautan foto bukti /berkas/tindak-lanjut/... boleh tampil).
        $this->assertDoesNotMatchRegularExpression('#<form[^>]*petugas/pengaduan/[^"]*/tindak-lanjut#', $html);
        $this->actingAs($this->ketuaRt())->post(route('petugas.pengaduan.tindak-lanjut', 'PJ-ADU-202610-0001'), ['status' => 'Diterima'])->assertForbidden();
    }

    // ---- PETA GIS --------------------------------------------------------------

    public function test_tc_gis_01(): void
    {
        $this->actingAs($this->petugas())->get(route('petugas.pengaduan.gis'))->assertOk()
            ->assertViewHas('gisConfig')
            ->assertViewHas('points', function ($titik) {
                $p = collect($titik)->first();

                return count($titik) > 0 && isset($p['nomor'], $p['judul'], $p['status'], $p['url']);
            })
            ->assertSee('bindPopup', false);
    }

    public function test_tc_gis_02(): void
    {
        $semua = collect($this->actingAs($this->petugas())->get(route('petugas.pengaduan.gis'))->viewData('points'));
        $selesai = collect($this->actingAs($this->petugas())->get(route('petugas.pengaduan.gis', ['status' => 'Selesai']))->viewData('points'));
        $this->assertTrue($selesai->isNotEmpty() && $selesai->every(fn ($p) => $p['status'] === 'Selesai'));
        $this->assertLessThan($semua->count(), $selesai->count());

        $kategori = collect($this->actingAs($this->petugas())->get(route('petugas.pengaduan.gis', ['kategori' => 'Infrastruktur']))->viewData('points'));
        $this->assertTrue($kategori->isNotEmpty() && $kategori->every(fn ($p) => $p['kategori'] === 'Infrastruktur'));
    }

    public function test_tc_gis_03(): void
    {
        $this->actingAs($this->petugas())->get(route('petugas.pengaduan.gis'))->assertOk()
            ->assertSee('Fokus Batas Wilayah')->assertSee('fitBounds', false);
    }
}
