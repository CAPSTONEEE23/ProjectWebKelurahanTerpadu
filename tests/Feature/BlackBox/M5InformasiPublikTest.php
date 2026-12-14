<?php

namespace Tests\Feature\BlackBox;

use App\Models\BeritaKelurahan;
use App\Models\KategoriKegiatan;
use App\Models\KegiatanMasyarakat;
use App\Support\WilayahPorisJaya;

/** Sheet BERITA PENGUMUMAN, KEGIATAN, PORTAL PUBLIK. */
class M5InformasiPublikTest extends BlackBoxTestCase
{
    private function isianBerita(array $ubah = []): array
    {
        return array_merge([
            'judul' => 'Kerja Bakti Akbar Menyambut HUT Kota', 'kategori' => 'Kegiatan', 'ringkasan' => 'Warga bergotong royong membersihkan saluran.',
            'konten' => 'Warga Kelurahan Poris Jaya bergotong royong membersihkan saluran air di seluruh RW.', 'is_publikasi' => '1',
        ], $ubah);
    }

    private function terbitkan(array $ubah = []): BeritaKelurahan
    {
        $this->actingAs($this->admin())->post(route('admin.berita.store'), $this->isianBerita($ubah))->assertSessionHasNoErrors();

        return BeritaKelurahan::latest('id')->firstOrFail();
    }

    // ---- BERITA & PENGUMUMAN --------------------------------------------------

    public function test_tc_brt_01(): void
    {
        $this->actingAs($this->admin())->post(route('admin.berita.store'), $this->isianBerita(['gambar' => $this->png('sampul.png', 500)]))
            ->assertSessionHas('success', 'Berita/Pengumuman baru berhasil diterbitkan.');
        $b = BeritaKelurahan::latest('id')->firstOrFail();
        $this->post('/logout');
        $this->get(route('berita'))->assertOk()->assertSee($b->judul);
        $this->get(route('berita.detail', $b->slug))->assertOk()->assertSee('membersihkan saluran air di seluruh RW');
    }

    public function test_tc_brt_02(): void
    {
        // Kotak centang publikasi yang tidak dicentang tidak ikut terkirim oleh peramban.
        $isian = $this->isianBerita(['judul' => 'Draf Rencana Musrenbang']);
        unset($isian['is_publikasi']);
        $this->actingAs($this->admin())->post(route('admin.berita.store'), $isian)
            ->assertSessionHas('success', 'Berita/Pengumuman baru berhasil disimpan sebagai draf.');
        $b = BeritaKelurahan::latest('id')->firstOrFail();
        $this->post('/logout');
        $this->get(route('berita'))->assertOk()->assertDontSee('Draf Rencana Musrenbang');
        $this->get(route('berita.detail', $b->slug))->assertNotFound();
    }

    public function test_tc_brt_03(): void
    {
        $this->actingAs($this->admin())->post(route('admin.berita.store'), $this->isianBerita(['judul' => '']))->assertSessionHasErrors('judul');
    }

    public function test_tc_brt_04(): void
    {
        $this->actingAs($this->admin())->post(route('admin.berita.store'), $this->isianBerita(['gambar' => $this->png('besar.png', 3 * 1024)]))->assertSessionHasErrors('gambar');
        $this->assertDatabaseMissing('t_berita_kelurahan', ['judul' => 'Kerja Bakti Akbar Menyambut HUT Kota']);
    }

    public function test_tc_brt_05(): void
    {
        $b = $this->terbitkan();
        $this->actingAs($this->admin())->put(route('admin.berita.update', $b), $this->isianBerita(['judul' => 'Kerja Bakti Akbar HUT Kota (Diperbarui)']))
            ->assertSessionHas('success', 'Berita/Pengumuman berhasil diperbarui.');
        $this->actingAs($this->admin())->delete(route('admin.berita.destroy', $b))->assertSessionHas('success', 'Berita/Pengumuman berhasil dihapus.');
        $this->post('/logout');
        $this->get(route('berita'))->assertOk()->assertDontSee('Kerja Bakti Akbar HUT Kota (Diperbarui)');
    }

    public function test_tc_brt_06(): void
    {
        foreach (['Jadwal Posyandu Desember', 'Penutupan Loket Hari Libur', 'Pendaftaran Bantuan Sosial'] as $judul) {
            $this->terbitkan(['judul' => $judul, 'kategori' => 'Pengumuman']);
        }
        $this->post('/logout');
        $this->get('/')->assertOk()->assertSee('Pendaftaran Bantuan Sosial');
        $this->get(route('pengumuman'))->assertOk()->assertSee('Jadwal Posyandu Desember')->assertSee('Penutupan Loket Hari Libur')->assertSee('Pendaftaran Bantuan Sosial');
    }

    // ---- KEGIATAN -------------------------------------------------------------

    private function isianKegiatan(array $ubah = []): array
    {
        return array_merge([
            'nama_kegiatan' => 'Senam Sehat Lansia RW 005', 'kategori_kegiatan_id' => KategoriKegiatan::value('id'),
            'deskripsi' => 'Senam bersama lansia dilanjutkan pemeriksaan tensi gratis.', 'tanggal_kegiatan' => now()->addDays(7)->toDateString(),
            'waktu_mulai' => '08:00', 'waktu_selesai' => '11:00', 'lokasi' => 'Lapangan RW 005', 'penyelenggara' => 'Kader Posyandu', 'is_publikasi' => '1',
        ], $ubah);
    }

    public function test_tc_kgt_01(): void
    {
        $this->actingAs($this->petugas())->post(route('petugas.kegiatan.store'), $this->isianKegiatan())
            ->assertSessionHas('success', 'Agenda kegiatan "Senam Sehat Lansia RW 005" berhasil ditambahkan.');
        $this->actingAs($this->warga())->get(route('warga.kegiatan.index'))->assertOk()->assertSee('Senam Sehat Lansia RW 005');
    }

    public function test_tc_kgt_02(): void
    {
        $this->actingAs($this->petugas())->post(route('petugas.kegiatan.store'), $this->isianKegiatan(['waktu_mulai' => '10:00', 'waktu_selesai' => '09:00']))
            ->assertSessionHasErrors(['waktu_selesai' => 'Waktu selesai harus lebih akhir dari waktu mulai.']);
    }

    public function test_tc_kgt_03(): void
    {
        $this->actingAs($this->petugas())->post(route('petugas.kegiatan.store'), $this->isianKegiatan(['deskripsi' => 'rapat']))->assertSessionHasErrors('deskripsi');
        $this->assertDatabaseMissing('t_kegiatan_masyarakat', ['nama_kegiatan' => 'Senam Sehat Lansia RW 005']);
    }

    public function test_tc_kgt_04(): void
    {
        $isian = $this->isianKegiatan(['nama_kegiatan' => 'Rapat Internal Draf']);
        unset($isian['is_publikasi']); // kotak centang publikasi tidak dicentang
        $this->actingAs($this->petugas())->post(route('petugas.kegiatan.store'), $isian)->assertSessionHas('success');
        $this->assertFalse((bool) KegiatanMasyarakat::where('nama_kegiatan', 'Rapat Internal Draf')->value('is_publikasi'));
        $daftar = $this->actingAs($this->warga())->get(route('warga.kegiatan.index'))->assertOk()->viewData('kegiatanList');
        $this->assertNotContains('Rapat Internal Draf', collect($daftar->items())->pluck('nama_kegiatan'));
    }

    public function test_tc_kgt_05(): void
    {
        $this->actingAs($this->petugas())->post(route('petugas.kegiatan.store'), $this->isianKegiatan());
        $k = KegiatanMasyarakat::where('nama_kegiatan', 'Senam Sehat Lansia RW 005')->firstOrFail();

        $this->actingAs($this->petugas())->put(route('petugas.kegiatan.update', $k->id), $this->isianKegiatan(['lokasi' => 'Aula Kelurahan']))
            ->assertSessionHas('success', 'Agenda kegiatan "Senam Sehat Lansia RW 005" berhasil diperbarui.');
        $this->assertSame('Aula Kelurahan', $k->fresh()->lokasi);
        $this->actingAs($this->petugas())->delete(route('petugas.kegiatan.destroy', $k->id))
            ->assertSessionHas('success', 'Agenda kegiatan "Senam Sehat Lansia RW 005" berhasil dihapus.');
        $this->assertDatabaseMissing('t_kegiatan_masyarakat', ['id' => $k->id]);
    }

    // ---- PORTAL PUBLIK --------------------------------------------------------

    public function test_tc_pub_01(): void
    {
        $this->get('/')->assertOk();
        foreach (['profil', 'profil.visi-misi', 'profil.tupoksi', 'profil.struktur', 'profil.program'] as $r) {
            $this->get(route($r))->assertOk();
        }
        foreach (['layanan.index', 'berita', 'pengumuman', 'galeri', 'ppid', 'kontak'] as $r) {
            $this->get(route($r))->assertOk();
        }
    }

    public function test_tc_pub_02(): void
    {
        $skbmr = $this->layanan('SKBMR');
        $this->get(route('layanan.show', $skbmr->slug))->assertOk()->assertSee($skbmr->deskripsi)->assertSee('Surat Pernyataan Belum Memiliki Rumah Bermaterai');
    }

    public function test_tc_pub_03(): void
    {
        $kegiatan = $this->terbitkan(['judul' => 'Gotong Royong Saluran RW 004', 'kategori' => 'Kegiatan']);
        $lain = $this->terbitkan(['judul' => 'Sosialisasi Adminduk Daring', 'kategori' => 'Sosialisasi']);
        $this->post('/logout');

        $judul = collect($this->get(route('berita', ['kategori' => 'Kegiatan']))->assertOk()->viewData('beritaList')->items())->pluck('judul');
        $this->assertContains('Gotong Royong Saluran RW 004', $judul);
        $this->assertNotContains('Sosialisasi Adminduk Daring', $judul);
        $this->get(route('berita.detail', $kegiatan->slug))->assertOk()->assertSee('membersihkan saluran air di seluruh RW');
    }

    public function test_tc_pub_04(): void
    {
        $this->get('/berita/tidak-ada')->assertNotFound();
    }

    public function test_tc_pub_05(): void
    {
        // Tata letak ponsel juga diperiksa lewat tangkapan layar lebar 390 px (lihat catatan bukti).
        $this->get('/')->assertOk()->assertSee('name="viewport" content="width=device-width, initial-scale=1.0"', false)->assertSee('lg:hidden', false);
    }

    public function test_tc_pub_06(): void
    {
        $this->get('/')->assertOk()->assertSee('Kode Wilayah: <span class="font-mono text-white">36.71.03.1007</span>', false)->assertDontSee('36.71.04.1005');
        $this->get(route('profil'))->assertOk()->assertSee(WilayahPorisJaya::KODE_WILAYAH)->assertDontSee('36.71.04.1005');
    }

    public function test_tc_pub_07(): void
    {
        $this->get(route('kontak'))->assertOk()
            ->assertSee('Jl. KH. Maulana Hasanudin, Simprug Di Poris')->assertSee('(021) 5574-6447')
            ->assertDontSee('0812-9876-5432');
        $footer = $this->get('/')->assertOk();
        foreach (['Tangerang Siaga', 'tel:112', 'tel:110', 'tel:113', 'tel:119', '(021) 5582-144'] as $teks) {
            $footer->assertSee($teks, false);
        }
    }
}
