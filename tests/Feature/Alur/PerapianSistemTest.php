<?php

namespace Tests\Feature\Alur;

use App\Models\BarangInventaris;
use App\Models\KategoriBerita;
use App\Models\KategoriPengaduan;
use App\Models\KegiatanMasyarakat;
use App\Models\Notifikasi;
use App\Models\PengaduanMasyarakat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Perapian sistem: sumber kategori tunggal, cakupan pengaduan RT/RW, validasi kegiatan,
 * notifikasi massal, batas stok, dan menu RBAC yang tidak lagi ditampilkan.
 */
class PerapianSistemTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    private function pengaduan(\App\Models\User $pelapor, string $nomor, string $lokasi = 'RT 004 RW 005', string $kategori = 'Infrastruktur'): PengaduanMasyarakat
    {
        return PengaduanMasyarakat::create([
            'nomor_pengaduan' => $nomor, 'user_id' => $pelapor->id, 'judul_pengaduan' => 'Jalan rusak parah di lingkungan',
            'kategori' => $kategori, 'isi_laporan' => 'Terdapat lubang besar yang membahayakan pengendara.',
            'lokasi_kejadian' => $lokasi, 'status' => 'Diajukan',
        ]);
    }

    // ---- RBAC disembunyikan -------------------------------------------------

    public function test_halaman_referensi_tidak_lagi_menampilkan_matriks_hak_akses(): void
    {
        $admin = $this->buatUser('admin');

        $this->actingAs($admin)->get(route('admin.referensi.index'))->assertOk()->assertDontSee('Matriks Hak Akses');
        // Tab lama diarahkan ke tab pertama, bukan galat.
        $this->actingAs($admin)->get(route('admin.referensi.index', ['tab' => 'rbac']))->assertOk()->assertDontSee('Matriks Hak Akses');
        $this->assertFalse(Route::has('admin.referensi.rbac.update'));
    }

    // ---- Kategori: satu sumber ----------------------------------------------

    public function test_form_pengaduan_warga_mengikuti_kategori_aktif_dari_admin(): void
    {
        KategoriPengaduan::create(['kode_kategori' => 'KAT-A', 'nama_kategori' => 'Banjir & Drainase', 'slug' => 'banjir', 'is_aktif' => true]);
        KategoriPengaduan::create(['kode_kategori' => 'KAT-B', 'nama_kategori' => 'Kategori Nonaktif', 'slug' => 'nonaktif', 'is_aktif' => false]);

        $this->actingAs($this->buatWarga())->get(route('warga.pengaduan.create'))
            ->assertOk()->assertSee('Banjir &amp; Drainase', false)->assertDontSee('Kategori Nonaktif');
    }

    public function test_pengaduan_dengan_kategori_nonaktif_ditolak(): void
    {
        KategoriPengaduan::create(['kode_kategori' => 'KAT-A', 'nama_kategori' => 'Banjir & Drainase', 'slug' => 'banjir', 'is_aktif' => true]);

        $this->actingAs($this->buatWarga())->post(route('warga.pengaduan.store'), [
            'judul_pengaduan' => 'Saluran air tersumbat total', 'kategori' => 'Infrastruktur',
            'isi_laporan' => 'Saluran air di depan gang tersumbat sampah dan meluap saat hujan.', 'lokasi_kejadian' => 'Gang Mawar RT 004',
        ])->assertSessionHasErrors('kategori');
    }

    public function test_filter_kategori_petugas_menyertakan_kategori_lama_yang_sudah_terpakai(): void
    {
        KategoriPengaduan::create(['kode_kategori' => 'KAT-A', 'nama_kategori' => 'Banjir & Drainase', 'slug' => 'banjir', 'is_aktif' => true]);
        $this->pengaduan($this->buatWarga(), 'PJ-ADU-UJI-1', 'RT 004 RW 005', 'Kategori Lama');

        $daftar = KategoriPengaduan::daftarNamaUntukFilter();

        $this->assertContains('Banjir & Drainase', $daftar);
        $this->assertContains('Kategori Lama', $daftar);
    }

    public function test_filter_kategori_berita_portal_mengikuti_master(): void
    {
        KategoriBerita::create(['kode_kategori' => 'BRT-1', 'nama_kategori' => 'Olahraga Warga', 'slug' => 'olahraga', 'is_aktif' => true]);

        $this->get(route('berita'))->assertOk()->assertSee('Olahraga Warga')->assertDontSee('Pembangunan');
    }

    // ---- Pengaduan RT/RW: cakupan dari wilayah pelapor ----------------------

    public function test_pengaduan_rt_rw_ditentukan_wilayah_pelapor_bukan_teks_lokasi(): void
    {
        $rt = $this->buatKetuaRt('005', '004');
        $this->pengaduan($this->buatWarga('005', '004'), 'PJ-ADU-UJI-DALAM', 'Jl. Mawar tanpa menyebut wilayah');
        $this->pengaduan($this->buatWarga('007', '001'), 'PJ-ADU-UJI-LUAR', 'Dekat pos ronda RW 005 RT 004'); // menyebut RW 005 tapi pelapor RW lain

        $list = $this->actingAs($rt)->get(route('rtrw.pengaduan.index'))->assertOk()->viewData('pengaduanList');

        $this->assertSame(['PJ-ADU-UJI-DALAM'], $list->pluck('nomor_pengaduan')->all());
    }

    // ---- Kegiatan: validasi tambah = ubah -----------------------------------

    private function dataKegiatan(array $ubah = []): array
    {
        return array_merge([
            'nama_kegiatan' => 'Kerja Bakti Lingkungan', 'deskripsi' => 'Kerja bakti membersihkan saluran air bersama warga.',
            'tanggal_kegiatan' => now()->addDays(3)->toDateString(), 'waktu_mulai' => '08:00', 'waktu_selesai' => '11:00',
            'lokasi' => 'Balai warga RW 005', 'penyelenggara' => 'Pengurus RW 005', 'is_publikasi' => '1',
        ], $ubah);
    }

    public function test_ubah_kegiatan_menolak_jam_selesai_sebelum_jam_mulai(): void
    {
        $petugas = $this->buatUser('petugas');
        $this->actingAs($petugas)->post(route('petugas.kegiatan.store'), $this->dataKegiatan())->assertSessionHasNoErrors();
        $kegiatan = KegiatanMasyarakat::firstOrFail();

        $this->actingAs($petugas)->put(route('petugas.kegiatan.update', $kegiatan->id), $this->dataKegiatan(['waktu_mulai' => '14:00', 'waktu_selesai' => '09:00']))
            ->assertSessionHasErrors('waktu_selesai');
        $this->actingAs($petugas)->put(route('petugas.kegiatan.update', $kegiatan->id), $this->dataKegiatan(['waktu_mulai' => 'sembarang']))
            ->assertSessionHasErrors('waktu_mulai');

        $this->actingAs($petugas)->put(route('petugas.kegiatan.update', $kegiatan->id), $this->dataKegiatan(['nama_kegiatan' => 'Kerja Bakti Akbar', 'waktu_mulai' => '07:30']))
            ->assertSessionHasNoErrors();
        $this->assertSame('Kerja Bakti Akbar', $kegiatan->fresh()->nama_kegiatan);
    }

    // ---- Notifikasi massal --------------------------------------------------

    public function test_notifikasi_ke_peran_hanya_untuk_akun_aktif_dan_satu_baris_per_penerima(): void
    {
        $aktif1 = $this->buatUser('petugas');
        $aktif2 = $this->buatUser('petugas');
        $nonaktif = $this->buatUser('petugas', ['is_aktif' => false]);
        $warga = $this->buatWarga();

        $jumlah = Notifikasi::kirimKePeran('petugas', 'Judul', 'Pesan', '/tautan', 'info');

        $this->assertSame(2, $jumlah);
        $this->assertSame(1, Notifikasi::where('user_id', $aktif1->id)->count());
        $this->assertSame(1, Notifikasi::where('user_id', $aktif2->id)->count());
        $this->assertSame(0, Notifikasi::where('user_id', $nonaktif->id)->count());
        $this->assertSame(0, Notifikasi::where('user_id', $warga->id)->count());
        $this->assertFalse((bool) Notifikasi::where('user_id', $aktif1->id)->value('is_dibaca'));
    }

    public function test_notifikasi_ke_peran_tanpa_penerima_tidak_galat(): void
    {
        $this->assertSame(0, Notifikasi::kirimKePeran('lurah', 'Judul', 'Pesan'));
    }

    // ---- Batas stok ---------------------------------------------------------

    public function test_stok_tersedia_tidak_pernah_melebihi_total_atau_negatif(): void
    {
        $barang = BarangInventaris::create([
            'kode_barang' => 'BRG-X', 'nama_barang' => 'Mikrofon', 'kategori' => 'Perlengkapan',
            'jumlah_total' => 2, 'jumlah_tersedia' => 5, 'kondisi' => 'Baik', 'dapat_dipinjam' => true,
        ]);
        $this->assertSame(2, $barang->fresh()->jumlah_tersedia);

        $barang->update(['jumlah_tersedia' => -3]);
        $this->assertSame(0, $barang->fresh()->jumlah_tersedia);

        $barang->update(['jumlah_total' => 1, 'jumlah_tersedia' => 2]);
        $this->assertSame(1, $barang->fresh()->jumlah_tersedia);
    }
}
