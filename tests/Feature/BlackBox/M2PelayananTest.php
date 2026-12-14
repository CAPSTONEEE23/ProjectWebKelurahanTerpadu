<?php

namespace Tests\Feature\BlackBox;

use App\Models\JenisLayanan;
use App\Models\Notifikasi;
use App\Models\PeminjamanInventaris;
use App\Models\Penduduk;
use App\Models\PermohonanLayanan;

/**
 * Sheet MASTER LAYANAN, AJUKAN SURAT, VERIFIKASI RT RW, VERIFIKASI PETUGAS, PERSETUJUAN LURAH, SURAT & TRACKING.
 */
class M2PelayananTest extends BlackBoxTestCase
{
    // ---- MASTER LAYANAN -------------------------------------------------------

    private function isianLayanan(array $ubah = []): array
    {
        return array_merge(['kode_layanan' => 'SKUJI', 'nama_layanan' => 'Surat Keterangan Uji', 'deskripsi' => 'Layanan uji.', 'estimasi_hari' => 3, 'biaya' => 0, 'is_aktif' => '1', 'perlu_persetujuan_lurah' => '1'], $ubah);
    }

    public function test_tc_lyn_01(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->get(route('admin.layanan.index'))->assertOk();
        $this->actingAs($admin)->post(route('admin.layanan.store'), $this->isianLayanan())
            ->assertSessionHas('success', "Layanan 'Surat Keterangan Uji' berhasil ditambahkan. Silakan atur dokumen persyaratannya.");
        $layanan = JenisLayanan::where('kode_layanan', 'SKUJI')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.layanan.syarat.store', $layanan), [
            'nama_syarat' => 'KTP Pemohon', 'tipe_file' => 'pdf,jpg,jpeg,png', 'max_size_kb' => 2048, 'is_wajib' => '1',
        ])->assertSessionHas('success', 'Persyaratan dokumen baru berhasil ditambahkan.');
        $this->assertSame(1, $layanan->syarat()->count());
    }

    public function test_tc_lyn_02(): void
    {
        $this->actingAs($this->admin())->post(route('admin.layanan.store'), $this->isianLayanan(['kode_layanan' => 'SKCK']))
            ->assertSessionHasErrors(['kode_layanan' => 'Kode layanan tersebut sudah terdaftar.']);
    }

    public function test_tc_lyn_03(): void
    {
        $this->actingAs($this->admin())->post(route('admin.layanan.store'), $this->isianLayanan(['estimasi_hari' => 31]))->assertSessionHasErrors('estimasi_hari');
        $this->assertDatabaseMissing('m_jenis_layanan', ['kode_layanan' => 'SKUJI']);
    }

    public function test_tc_lyn_04(): void
    {
        $skck = $this->layanan('SKCK');
        $this->actingAs($this->admin())->patch(route('admin.layanan.toggle', $skck))->assertSessionHas('success', "Layanan {$skck->nama_layanan} berhasil dinonaktifkan.");
        $this->actingAs($this->warga())->get(route('warga.permohonan.create'))->assertOk()->assertDontSee(route('warga.permohonan.form', $skck->slug), false);

        $this->actingAs($this->admin())->patch(route('admin.layanan.toggle', $skck))->assertSessionHas('success', "Layanan {$skck->nama_layanan} berhasil diaktifkan.");
        $this->actingAs($this->warga())->get(route('warga.permohonan.create'))->assertSee(route('warga.permohonan.form', $skck->slug), false);
    }

    public function test_tc_lyn_05(): void
    {
        $this->permohonanBaru();
        $skck = $this->layanan('SKCK');
        $this->actingAs($this->admin())->delete(route('admin.layanan.destroy', $skck))
            ->assertSessionHas('error', "Layanan 'Surat Pengantar SKCK' sudah memiliki riwayat permohonan warga sehingga tidak dapat dihapus. Nonaktifkan layanan ini sebagai gantinya.");
        $this->assertDatabaseHas('m_jenis_layanan', ['id' => $skck->id]);
    }

    public function test_tc_lyn_06(): void
    {
        $this->actingAs($this->admin())->post(route('admin.layanan.store'), $this->isianLayanan());
        $uji = JenisLayanan::where('kode_layanan', 'SKUJI')->firstOrFail();
        $this->actingAs($this->admin())->delete(route('admin.layanan.destroy', $uji))->assertSessionHas('success', "Layanan 'Surat Keterangan Uji' berhasil dihapus.");
        $this->assertDatabaseMissing('m_jenis_layanan', ['id' => $uji->id]);
    }

    public function test_tc_lyn_07(): void
    {
        $halaman = $this->actingAs($this->warga())->get(route('warga.permohonan.create'))->assertOk();
        foreach (['Surat Pengantar SKCK', 'Surat Keterangan Domisili Warga', 'Surat Keterangan Usaha (SKU)', 'Surat Keterangan Tidak Mampu (SKTM)', 'Surat Keterangan Belum Menikah', 'Surat Keterangan Belum Memiliki Rumah'] as $nama) {
            $halaman->assertSee($nama);
        }
        $halaman->assertDontSee('Surat Keterangan Kematian');
        $this->assertSame(6, JenisLayanan::where('is_aktif', true)->count());

        // Database lama yang masih memiliki layanan Kematian aktif: seeder menonaktifkannya, riwayat tetap tersimpan.
        JenisLayanan::create(['kode_layanan' => 'KEMATIAN', 'nama_layanan' => 'Surat Keterangan Kematian', 'slug' => 'surat-keterangan-kematian', 'estimasi_hari' => 1, 'biaya' => 0, 'is_aktif' => true]);
        $this->seed(\Database\Seeders\JenisLayananSeeder::class);
        $this->actingAs($this->admin())->get(route('admin.layanan.index'))->assertOk()->assertSee('Surat Keterangan Kematian')
            ->assertViewHas('stats', fn ($s) => $s['aktif'] === 6);
        $this->assertFalse((bool) JenisLayanan::where('kode_layanan', 'KEMATIAN')->value('is_aktif'));
    }

    // ---- AJUKAN SURAT ---------------------------------------------------------

    public function test_tc_srt_01(): void
    {
        $skck = $this->layanan('SKCK');
        $this->actingAs($this->warga())->get(route('warga.permohonan.form', $skck->slug))->assertOk()->assertSee($skck->syarat->first()->nama_syarat);

        $this->ajukanSurat()->assertSessionHasNoErrors()->assertSessionHas('success', fn ($p) => str_contains($p, 'Nomor Tiket: PJ-SRV-'));
        $p = PermohonanLayanan::latest('id')->firstOrFail();
        $this->assertSame('Diajukan', $p->status);
        $this->assertSame('Menunggu Verifikasi RT', $p->rekomendasi_rt_rw);
    }

    public function test_tc_srt_02(): void
    {
        $this->ajukanSurat(null, 'SKCK', ['catatan_pemohon' => 'abcd'])->assertSessionHasErrors(['catatan_pemohon' => 'Keperluan pengajuan surat minimal 5 karakter.']);
        $this->assertSame(0, PermohonanLayanan::count());
    }

    public function test_tc_srt_03(): void
    {
        $syarat = $this->layanan('SKCK')->syarat->firstWhere('is_wajib', true);
        $isian = $this->isianSurat();
        unset($isian["syarat_{$syarat->id}"]);
        $this->actingAs($this->warga())->post(route('warga.permohonan.store'), $isian)
            ->assertSessionHasErrors(["syarat_{$syarat->id}" => "Berkas '{$syarat->nama_syarat}' wajib diunggah."]);
    }

    public function test_tc_srt_04(): void
    {
        $syarat = $this->layanan('SKCK')->syarat->firstWhere('is_wajib', true);
        $docx = \Illuminate\Http\UploadedFile::fake()->create('berkas.docx', 50, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        $this->ajukanSurat(null, 'SKCK', ["syarat_{$syarat->id}" => $docx])
            ->assertSessionHasErrors(["syarat_{$syarat->id}" => "Berkas '{$syarat->nama_syarat}' harus berformat PDF, JPG, JPEG, atau PNG."]);
    }

    public function test_tc_srt_05(): void
    {
        $syarat = $this->layanan('SKCK')->syarat->firstWhere('is_wajib', true);
        $this->ajukanSurat(null, 'SKCK', ["syarat_{$syarat->id}" => $this->pdf('besar.pdf', 5 * 1024)])
            ->assertSessionHasErrors(["syarat_{$syarat->id}" => "Ukuran berkas '{$syarat->nama_syarat}' maksimal 2 MB."]);
    }

    public function test_tc_srt_06(): void
    {
        $isian = $this->isianSurat();
        unset($isian['pernyataan']);
        $this->actingAs($this->warga())->post(route('warga.permohonan.store'), $isian)->assertSessionHasErrors('pernyataan');
        $this->assertSame(0, PermohonanLayanan::count());
    }

    public function test_tc_srt_07(): void
    {
        $p = $this->permohonanBaru();
        $this->actingAs($this->warga())->get(route('warga.permohonan.show', $p->nomor_tiket))->assertOk()->assertSee('Tahapan Proses Pelayanan')->assertSee($p->nomor_tiket);
        $this->actingAs($this->warga())->get(route('warga.permohonan.tanda-terima', $p->nomor_tiket))->assertOk()->assertSee($p->nomor_tiket)->assertSee('window.print', false);
    }

    public function test_tc_srt_08(): void
    {
        $a = $this->permohonanBaru();
        $b = $this->permohonanBaru(null, 'DOMISILI');
        $b->update(['status' => 'Selesai']);

        $tiket = fn ($r) => collect($r->viewData('permohonanList')->items())->pluck('nomor_tiket')->all();
        $this->assertSame([$a->nomor_tiket], $tiket($this->actingAs($this->warga())->get(route('warga.permohonan.index', ['q' => $a->nomor_tiket]))->assertOk()));
        $this->assertSame([$b->nomor_tiket], $tiket($this->actingAs($this->warga())->get(route('warga.permohonan.index', ['status' => 'Selesai']))->assertOk()));
    }

    public function test_tc_srt_09(): void
    {
        $p = $this->permohonanBaru();
        $this->actingAs($this->warga())->get(route('warga.permohonan.show', $p->nomor_tiket))->assertSee('Batalkan Pengajuan');
        $this->actingAs($this->warga())->put(route('warga.permohonan.batal', $p->nomor_tiket))
            ->assertSessionHas('success', "Permohonan surat {$p->nomor_tiket} berhasil dibatalkan.");
        $this->assertSame('Dibatalkan', $p->fresh()->status);

        $q = $this->permohonanBaru(null, 'DOMISILI');
        $q->update(['status' => 'Diverifikasi', 'rekomendasi_rt_rw' => 'Disetujui RT & RW']);
        $this->actingAs($this->warga())->get(route('warga.permohonan.show', $q->nomor_tiket))->assertDontSee('Batalkan Pengajuan');
        $this->actingAs($this->warga())->put(route('warga.permohonan.batal', $q->nomor_tiket))->assertSessionHas('error');
        $this->assertSame('Diverifikasi', $q->fresh()->status);
    }

    public function test_tc_srt_10(): void
    {
        $p = $this->permohonanBaru();
        $this->actingAs($this->warga())->get(route('warga.permohonan.show', $p->nomor_tiket))
            ->assertSee('Posisi Berkas Saat Ini')->assertSee('Ketua RT 004 / RW 005 (verifikasi pengantar)');

        $this->actingAs($this->ketuaRt())->put(route('rtrw.permohonan.rekomendasi', $p->nomor_tiket), ['keputusan' => 'setuju', 'catatan_rt_rw' => 'Benar warga kami.']);
        $this->actingAs($this->warga())->get(route('warga.permohonan.show', $p->nomor_tiket))->assertSee('Ketua RW 005 (verifikasi pengantar)');
    }

    public function test_tc_srt_11(): void
    {
        $w = $this->warga();
        $lama = $this->permohonanBaru($w);
        Penduduk::where('nik', $w->nik)->update(['is_aktif' => false]);

        $w = $w->fresh(); // permintaan baru memuat ulang data penduduk, seperti di peramban
        $this->actingAs($w)->get(route('warga.dashboard'))->assertOk()->assertSee('Pengajuan layanan baru belum dapat dilakukan');
        foreach ([route('warga.permohonan.create'), route('warga.peminjaman.create')] as $url) {
            $this->actingAs($w)->get($url)->assertRedirect(route('warga.dashboard'))->assertSessionHas('error', fn ($p) => str_contains($p, 'tidak aktif'));
        }
        $this->actingAs($w)->get(route('warga.pengaduan.create'))->assertOk();
        $this->actingAs($w)->get(route('warga.permohonan.show', $lama->nomor_tiket))->assertOk();
    }

    public function test_tc_srt_12(): void
    {
        $skbmr = $this->layanan('SKBMR');
        $this->actingAs($this->warga())->get(route('warga.permohonan.form', $skbmr->slug))->assertOk()
            ->assertSee('Surat Pernyataan Belum Memiliki Rumah Bermaterai')->assertSee('KPR rumah bersubsidi')
            ->assertDontSee('name="nama_usaha"', false);
        $this->assertSame(3, $skbmr->syarat->count());

        $this->ajukanSurat(null, 'SKBMR', ['catatan_pemohon' => 'Persyaratan KPR rumah bersubsidi di Bank BTN.'])
            ->assertSessionHasNoErrors()->assertSessionHas('success', fn ($p) => str_contains($p, 'PJ-SRV-'));
        $this->assertSame('Menunggu Verifikasi RT', PermohonanLayanan::latest('id')->value('rekomendasi_rt_rw'));
    }

    // ---- VERIFIKASI RT RW -----------------------------------------------------

    public function test_tc_rtw_01(): void
    {
        $p = $this->permohonanBaru();
        $this->actingAs($this->ketuaRt())->get(route('rtrw.permohonan.show', $p->nomor_tiket))->assertOk()->assertSee('Budi Santoso');
        $this->actingAs($this->ketuaRt())->put(route('rtrw.permohonan.rekomendasi', $p->nomor_tiket), ['keputusan' => 'setuju', 'catatan_rt_rw' => 'Benar warga RT 004.'])->assertSessionHas('success');

        $this->assertSame('Menunggu Verifikasi RW', $p->fresh()->rekomendasi_rt_rw);
        $this->assertTrue(Notifikasi::where('user_id', $this->warga()->id)->where('judul', 'like', "%{$p->nomor_tiket}%")->count() >= 2);
    }

    public function test_tc_rtw_02(): void
    {
        $p = $this->permohonanBaru();
        $this->actingAs($this->ketuaRt())->put(route('rtrw.permohonan.rekomendasi', $p->nomor_tiket), ['keputusan' => 'setuju', 'catatan_rt_rw' => 'Benar warga RT 004.']);
        $this->actingAs($this->ketuaRw())->get(route('rtrw.permohonan.show', $p->nomor_tiket))->assertOk()->assertSee('name="keputusan"', false);
        $this->actingAs($this->ketuaRw())->put(route('rtrw.permohonan.rekomendasi', $p->nomor_tiket), ['keputusan' => 'setuju', 'catatan_rt_rw' => 'Disahkan RW 005.'])->assertSessionHas('success');

        $this->assertSame('Disetujui RT & RW', $p->fresh()->rekomendasi_rt_rw);
        $this->assertTrue(Notifikasi::where('user_id', $this->petugas()->id)->where('judul', 'like', "%{$p->nomor_tiket}%")->exists());
    }

    public function test_tc_rtw_03(): void
    {
        $p = $this->permohonanBaru();
        $this->actingAs($this->ketuaRw())->get(route('rtrw.permohonan.show', $p->nomor_tiket))->assertOk()
            ->assertSee('Pengantar harus diverifikasi Ketua RT terlebih dahulu');
        $this->actingAs($this->ketuaRw())->put(route('rtrw.permohonan.rekomendasi', $p->nomor_tiket), ['keputusan' => 'setuju', 'catatan_rt_rw' => 'Mendahului RT.'])
            ->assertSessionHas('error', 'Pengantar harus diverifikasi Ketua RT terlebih dahulu sebelum dapat disahkan Ketua RW.');
        $this->assertSame('Menunggu Verifikasi RT', $p->fresh()->rekomendasi_rt_rw);
    }

    public function test_tc_rtw_04(): void
    {
        $p = $this->permohonanBaru();
        $this->actingAs($this->ketuaRt())->put(route('rtrw.permohonan.rekomendasi', $p->nomor_tiket), ['keputusan' => 'setuju', 'catatan_rt_rw' => 'ok'])
            ->assertSessionHasErrors(['catatan_rt_rw' => 'Catatan verifikasi minimal 5 karakter.']);
    }

    public function test_tc_rtw_05(): void
    {
        $p = $this->permohonanBaru();
        $this->actingAs($this->ketuaRt())->put(route('rtrw.permohonan.rekomendasi', $p->nomor_tiket), ['keputusan' => 'tolak', 'catatan_rt_rw' => 'Alamat pada KK belum sesuai.'])->assertSessionHas('success');
        $p->refresh();
        $this->assertSame('Perlu Perbaikan', $p->status);
        $this->assertSame('Ditolak RT/RW', $p->rekomendasi_rt_rw);
    }

    public function test_tc_rtw_06(): void
    {
        $p = $this->permohonanBaru();
        $this->actingAs($this->ketuaRt())->put(route('rtrw.permohonan.rekomendasi', $p->nomor_tiket), ['keputusan' => 'tolak', 'catatan_rt_rw' => 'Alamat pada KK belum sesuai.']);

        $this->actingAs($this->warga())->get(route('warga.permohonan.show', $p->nomor_tiket))->assertOk()->assertSee('name="catatan_perbaikan"', false);
        $this->actingAs($this->warga())->put(route('warga.permohonan.perbaikan', $p->nomor_tiket), ['catatan_perbaikan' => 'KK sudah diperbarui sesuai alamat.'])
            ->assertSessionHas('success');
        $p->refresh();
        $this->assertSame('Diajukan', $p->status);
        $this->assertSame('Menunggu Verifikasi RT', $p->rekomendasi_rt_rw);
    }

    public function test_tc_rtw_07(): void
    {
        $p = $this->permohonanBaru($this->warga2()); // RT 002/RW 005
        $this->assertSame('Menunggu Verifikasi RT', $p->rekomendasi_rt_rw);
        $rt002 = $this->akun('rt002@porisjaya.go.id');
        $this->assertTrue(Notifikasi::where('user_id', $rt002->id)->where('judul', 'like', "%{$p->nomor_tiket}%")->exists());

        $this->actingAs($rt002)->put(route('rtrw.permohonan.rekomendasi', $p->nomor_tiket), ['keputusan' => 'setuju', 'catatan_rt_rw' => 'Benar warga RT 002.'])->assertSessionHas('success');
        $this->assertSame('Menunggu Verifikasi RW', $p->fresh()->rekomendasi_rt_rw);
    }

    // ---- VERIFIKASI PETUGAS ---------------------------------------------------

    public function test_tc_vrf_01(): void
    {
        $p = $this->permohonanBaru();
        $this->actingAs($this->petugas())->get(route('petugas.permohonan.show', $p->nomor_tiket))->assertOk()->assertSee('Menunggu Pengantar RT/RW');
        $tujuan = app(\App\Http\Controllers\Petugas\PermohonanController::class)->getStatusTujuan($p->load('jenisLayanan'));
        $this->assertEqualsCanonicalizing(['Perlu Perbaikan', 'Ditolak'], $tujuan);
    }

    public function test_tc_vrf_02(): void
    {
        $p = $this->permohonanBaru();
        $this->setujuiRtRw($p);
        $this->ubahStatusSurat($p, 'Menunggu Persetujuan Lurah')
            ->assertSessionHas('error', fn ($m) => str_starts_with($m, 'Semua dokumen harus ditandai "Valid" sebelum permohonan dapat diverifikasi.'));
        $this->assertSame('Diajukan', $p->fresh()->status);
    }

    public function test_tc_vrf_03(): void
    {
        $p = $this->permohonanBaru();
        $this->setujuiRtRw($p);
        $this->validasiSemuaDokumen($p);
        $this->assertSame(0, $p->dokumen()->where('status_validasi', '!=', 'Valid')->count());

        $this->ubahStatusSurat($p, 'Menunggu Persetujuan Lurah')->assertSessionHas('success');
        $this->assertSame('Menunggu Persetujuan Lurah', $p->fresh()->status);
        $this->assertTrue(Notifikasi::where('user_id', $this->warga()->id)->where('judul', 'like', "%Menunggu Persetujuan Lurah%")->exists());
    }

    public function test_tc_vrf_04(): void
    {
        $p = $this->permohonanBaru();
        $dok = $p->dokumen->first();
        $this->actingAs($this->petugas())->post(route('petugas.permohonan.dokumen.validasi', $dok->id), ['status_validasi' => 'Tidak Valid'])
            ->assertSessionHasErrors(['catatan_validasi' => 'Catatan wajib diisi jika dokumen dinyatakan tidak valid, agar warga tahu apa yang harus diperbaiki.']);
    }

    public function test_tc_vrf_05(): void
    {
        $p = $this->permohonanBaru();
        $this->setujuiRtRw($p);
        $dok = $p->dokumen->first();
        $this->actingAs($this->petugas())->post(route('petugas.permohonan.dokumen.validasi', $dok->id), ['status_validasi' => 'Tidak Valid', 'catatan_validasi' => 'Foto KTP buram, unggah ulang.'])->assertSessionHasNoErrors();
        $this->assertSame('Tidak Valid', $dok->fresh()->status_validasi);

        $this->ubahStatusSurat($p, 'Perlu Perbaikan', 'Mohon unggah ulang KTP yang jelas.')->assertSessionHas('success');
        $this->assertSame('Perlu Perbaikan', $p->fresh()->status);
        $this->actingAs($this->warga())->get(route('warga.permohonan.show', $p->nomor_tiket))->assertSee('name="dokumen_' . $dok->id . '"', false);
    }

    public function test_tc_vrf_06(): void
    {
        $p = $this->permohonanBaru();
        $this->ubahStatusSurat($p, 'Ditolak', '')
            ->assertSessionHasErrors(['catatan_petugas' => 'Catatan/alasan wajib diisi untuk status Perlu Perbaikan atau Ditolak.']);
        $this->assertSame('Diajukan', $p->fresh()->status);
    }

    public function test_tc_vrf_07(): void
    {
        $this->layanan('SKCK')->update(['perlu_persetujuan_lurah' => false]);
        $p = $this->permohonanSiapPetugas('SKCK');
        $this->ubahStatusSurat($p, 'Diverifikasi')->assertSessionHas('success');

        $this->ubahStatusSurat($p, 'Diproses')->assertSessionHas('success');
        $this->assertSame('Diproses', $p->fresh()->status);
        $this->ubahStatusSurat($p, 'Selesai')->assertSessionHas('success');

        $p = $p->fresh('arsipSurat');
        $this->assertSame('Selesai', $p->status);
        $this->assertNotNull($p->arsipSurat->nomor_surat_resmi);
        $this->assertNotNull($p->arsipSurat->kode_verifikasi);
    }

    public function test_tc_vrf_08(): void
    {
        $p = $this->permohonanSiapPetugas('SKU');
        $this->ubahStatusSurat($p, 'Menunggu Persetujuan Lurah')->assertSessionHas('success');
        $this->assertTrue(Notifikasi::where('user_id', $this->lurah()->id)->where('judul', 'Permohonan Butuh Persetujuan Lurah')->exists());

        $tujuan = app(\App\Http\Controllers\Petugas\PermohonanController::class)->getStatusTujuan($p->fresh('jenisLayanan'));
        $this->assertSame([], $tujuan);
        $this->ubahStatusSurat($p, 'Disetujui')->assertSessionHasErrors('status');
    }

    public function test_tc_vrf_09(): void
    {
        $a = $this->permohonanBaru($this->warga());
        $b = $this->permohonanBaru($this->warga2(), 'DOMISILI');

        $this->actingAs($this->petugas())->get(route('petugas.permohonan.index', ['q' => 'Siti Rahmawati']))->assertOk()->assertSee($b->nomor_tiket)->assertDontSee($a->nomor_tiket);
        $this->actingAs($this->petugas())->get(route('petugas.permohonan.index', ['layanan' => $this->layanan('SKCK')->id]))->assertOk()->assertSee($a->nomor_tiket)->assertDontSee($b->nomor_tiket);
    }

    // ---- PERSETUJUAN LURAH ----------------------------------------------------

    private function menungguLurah(): PermohonanLayanan
    {
        $p = $this->permohonanSiapPetugas('SKU');
        $this->ubahStatusSurat($p, 'Menunggu Persetujuan Lurah');

        return $p->fresh();
    }

    public function test_tc_lrh_01(): void
    {
        $p = $this->menungguLurah();
        $this->actingAs($this->lurah())->get(route('lurah.permohonan.show', $p->nomor_tiket))->assertOk()->assertSee('Warung Berkah');
        $this->actingAs($this->lurah())->put(route('lurah.permohonan.keputusan', $p->nomor_tiket), ['keputusan' => 'Disetujui'])->assertSessionHas('success');
        $this->assertSame('Disetujui', $p->fresh()->status);
        $this->assertTrue(Notifikasi::where('user_id', $this->warga()->id)->where('judul', 'Keputusan Lurah: Permohonan Disetujui')->exists());
        $this->assertTrue(Notifikasi::where('user_id', $this->petugas()->id)->where('judul', 'like', "%{$p->nomor_tiket}%Lurah")->exists());

        $this->ubahStatusSurat($p, 'Selesai')->assertSessionHas('success');
        $this->assertNotNull($p->fresh('arsipSurat')->arsipSurat);
    }

    public function test_tc_lrh_02(): void
    {
        $p = $this->menungguLurah();
        $this->actingAs($this->lurah())->put(route('lurah.permohonan.keputusan', $p->nomor_tiket), ['keputusan' => 'Ditolak', 'catatan_lurah' => ''])
            ->assertSessionHasErrors(['catatan_lurah' => 'Alasan penolakan wajib diisi apabila permohonan ditolak oleh Lurah.']);
        $this->assertSame('Menunggu Persetujuan Lurah', $p->fresh()->status);
    }

    public function test_tc_lrh_03(): void
    {
        $p = $this->menungguLurah();
        $this->actingAs($this->lurah())->put(route('lurah.permohonan.keputusan', $p->nomor_tiket), ['keputusan' => 'Ditolak', 'catatan_lurah' => 'Lokasi usaha di luar wilayah Poris Jaya.'])->assertSessionHas('success');
        $this->assertSame('Ditolak', $p->fresh()->status);
        $this->actingAs($this->warga())->get(route('warga.permohonan.show', $p->nomor_tiket))->assertSee('Lokasi usaha di luar wilayah Poris Jaya.');
    }

    public function test_tc_lrh_04(): void
    {
        $p = $this->menungguLurah();
        $this->actingAs($this->lurah())->put(route('lurah.permohonan.keputusan', $p->nomor_tiket), ['keputusan' => 'Disetujui']);

        $html = $this->actingAs($this->lurah())->get(route('lurah.permohonan.show', $p->nomor_tiket))->assertOk()->getContent();
        $this->assertDoesNotMatchRegularExpression('/<input[^>]*name="keputusan"/', $html);
        $this->actingAs($this->lurah())->put(route('lurah.permohonan.keputusan', $p->nomor_tiket), ['keputusan' => 'Ditolak', 'catatan_lurah' => 'Berubah pikiran.'])->assertSessionHas('error');
        $this->assertSame('Disetujui', $p->fresh()->status);
    }

    // ---- SURAT & TRACKING -----------------------------------------------------

    public function test_tc_trk_01(): void
    {
        $p = $this->permohonanSelesai();
        $this->actingAs($this->warga())->get(route('warga.permohonan.show', $p->nomor_tiket))->assertSee(route('surat.cetak-resmi', $p->nomor_tiket), false);
        $this->actingAs($this->warga())->get(route('surat.cetak-resmi', $p->nomor_tiket))->assertOk()
            ->assertSee($p->arsipSurat->nomor_surat_resmi)->assertSee('<svg', false)->assertSee($p->arsipSurat->kode_verifikasi);
    }

    public function test_tc_trk_02(): void
    {
        $p = $this->permohonanBaru();
        $this->actingAs($this->warga())->from(route('warga.permohonan.show', $p->nomor_tiket))->get("/surat-resmi/{$p->nomor_tiket}/cetak")
            ->assertRedirect(route('warga.permohonan.show', $p->nomor_tiket))
            ->assertSessionHas('error', 'Dokumen surat resmi hanya dapat dicetak/diunduh setelah permohonan berstatus Selesai.');
    }

    public function test_tc_trk_03(): void
    {
        $p = $this->permohonanBaru();
        $this->post('/logout');
        $this->get(route('tracking', ['nomor_tiket' => $p->nomor_tiket]))->assertOk()->assertSee($p->nomor_tiket)->assertSee($p->label_status);
        $this->get(route('tracking', ['nomor_tiket' => 'PJ-ADU-202610-0002']))->assertOk()->assertSee('PJ-ADU-202610-0002')->assertSee('Ditindaklanjuti');
        $this->get(route('tracking', ['nomor_tiket' => 'PINJAM-202610-0002']))->assertOk()->assertSee('PINJAM-202610-0002')->assertSee('Sedang Digunakan');
    }

    public function test_tc_trk_04(): void
    {
        $this->get(route('tracking', ['nomor_tiket' => 'PJ-SRV-000000-9999']))->assertOk()->assertSee('Nomor Tiket Tidak Ditemukan');
    }

    public function test_tc_trk_05(): void
    {
        $p = $this->permohonanSelesai();
        $this->post('/logout');
        $this->get(route('verifikasi.surat', $p->arsipSurat->kode_verifikasi))->assertOk()
            ->assertSee($p->arsipSurat->nomor_surat_resmi)->assertDontSee('Data Dokumen Tidak Ditemukan');
    }

    public function test_tc_trk_06(): void
    {
        $this->get(route('verifikasi.surat', 'PALSU123'))->assertOk()->assertSee('Data Dokumen Tidak Ditemukan');
    }

    public function test_tc_trk_07(): void
    {
        $aduan = \App\Models\PengaduanMasyarakat::where('nomor_pengaduan', 'PJ-ADU-202610-0002')->firstOrFail();
        $catatan = $aduan->tindakLanjut()->value('keterangan');
        $this->get(route('tracking', ['nomor_tiket' => $aduan->nomor_pengaduan]))->assertOk()
            ->assertSee('Ditindaklanjuti')
            ->assertDontSee($aduan->isi_laporan)->assertDontSee($catatan);
    }

    public function test_tc_trk_08(): void
    {
        $this->get(route('tracking'))->assertOk()->assertSee('PJ-SRV-…')->assertSee('PJ-ADU-…')->assertSee('PINJAM-…')->assertDontSee('PJ-PNJ');
        $pinjam = PeminjamanInventaris::firstOrFail();
        $this->get(route('tracking', ['nomor_tiket' => strtolower($pinjam->nomor_peminjaman)]))->assertOk()
            ->assertViewHas('hasilPeminjaman', fn ($h) => $h?->id === $pinjam->id);
    }

    public function test_tc_trk_09(): void
    {
        $w = $this->warga();
        $p = $this->permohonanBaru($w, 'SKBMR');
        $p->update(['catatan_pemohon' => 'Persyaratan KPR rumah bersubsidi di Bank BTN.']);
        $this->setujuiRtRw($p);
        $this->validasiSemuaDokumen($p);
        $this->ubahStatusSurat($p, 'Menunggu Persetujuan Lurah');
        $this->actingAs($this->lurah())->put(route('lurah.permohonan.keputusan', $p->nomor_tiket), ['keputusan' => 'Disetujui']);
        $this->ubahStatusSurat($p, 'Selesai');
        $p = $p->fresh('arsipSurat');

        $this->assertMatchesRegularExpression('#^470/\d{4}-SKBMR/KEL\.PJ/\d{4}$#', $p->arsipSurat->nomor_surat_resmi);
        $this->actingAs($w)->get(route('surat.cetak-resmi', $p->nomor_tiket))->assertOk()
            ->assertSee('SURAT KETERANGAN BELUM MEMILIKI RUMAH')->assertSee('belum memiliki rumah tinggal sendiri')
            ->assertSee('Persyaratan KPR rumah bersubsidi di Bank BTN</strong>.', false)->assertDontSee('Bank BTN.</strong>.', false)
            ->assertSee('Jl. KH. Maulana Hasanudin')->assertSee('(021) 5574-6447');
    }
}
