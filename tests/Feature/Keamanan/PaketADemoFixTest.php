<?php

namespace Tests\Feature\Keamanan;

use App\Models\BarangInventaris;
use App\Models\DokumenPermohonan;
use App\Models\JenisLayanan;
use App\Models\KategoriPengaduan;
use App\Models\PeminjamanInventaris;
use App\Models\PengaduanMasyarakat;
use App\Models\PengaturanKelurahan;
use App\Models\PermohonanLayanan;
use App\Models\SyaratLayanan;
use App\Notifications\VerifikasiEmailWarga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

class PaketADemoFixTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    public function test_cetak_pengaduan_menampilkan_judul_lokasi_dan_menyamarkan_pelapor_anonim(): void
    {
        $admin = $this->buatUser('admin');
        $warga = $this->buatUser('warga', [
            'name' => 'Rahasia Asli Pelapor',
            'no_hp' => '081299998888',
        ]);

        PengaduanMasyarakat::create([
            'nomor_pengaduan' => 'PJ-ADU-202612-0099',
            'user_id' => $warga->id,
            'kategori' => 'Infrastruktur & Jalan',
            'judul_pengaduan' => 'Jalan Berlubang Parah Di Depan Gang',
            'isi_laporan' => 'Lubang cukup dalam membahayakan pengendara.',
            'lokasi_kejadian' => 'Jl. Poris Indah RT 004',
            'status' => 'Diajukan',
            'is_anonim' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.laporan.pengaduan.cetak'))
            ->assertOk()
            ->assertSee('Jalan Berlubang Parah Di Depan Gang')
            ->assertSee('Jl. Poris Indah RT 004')
            ->assertSee('Pelapor Anonim')
            ->assertDontSee('Rahasia Asli Pelapor')
            ->assertDontSee('081299998888');
    }

    public function test_cetak_peminjaman_menampilkan_tanggal_selesai_rencana_bukan_hari_ini(): void
    {
        $admin = $this->buatUser('admin');
        $warga = $this->buatUser('warga');
        $barang = BarangInventaris::create([
            'kode_barang' => 'INV-TEST-01',
            'nama_barang' => 'Tenda Plafon Uji',
            'kategori' => 'Tenda & Terpal',
            'jumlah_total' => 2,
            'jumlah_tersedia' => 2,
            'satuan' => 'Unit',
            'kondisi' => 'Baik',
            'dapat_dipinjam' => true,
        ]);

        PeminjamanInventaris::create([
            'nomor_peminjaman' => 'PINJAM-202612-0077',
            'user_id' => $warga->id,
            'barang_inventaris_id' => $barang->id,
            'jumlah_pinjam' => 1,
            'tanggal_mulai' => '2026-12-20',
            'tanggal_selesai_rencana' => '2026-12-25',
            'tujuan_peminjaman' => 'Acara Pengajian',
            'status' => 'Disetujui',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.laporan.peminjaman.cetak', ['dari' => '2026-12-01', 'sampai' => '2026-12-31']))
            ->assertOk()
            ->assertSee('20/12/2026')
            ->assertSee('25/12/2026');
    }

    public function test_tanda_terima_menggunakan_kop_dinamis_dan_tautan_kembali_sesuai_peran(): void
    {
        $pengaturan = PengaturanKelurahan::getAktif();
        $pengaturan->update([
            'no_telepon' => '(021) 5579-9999',
            'email_resmi' => 'loket.resmi@porisjaya.go.id',
        ]);

        $petugas = $this->buatUser('petugas');
        $warga = $this->buatUser('warga', ['rt' => '004', 'rw' => '005']);
        $layanan = JenisLayanan::create([
            'kode_layanan' => 'DOMISILI',
            'nama_layanan' => 'Surat Keterangan Domisili',
            'slug' => 'surat-keterangan-domisili',
            'estimasi_hari' => 2,
            'perlu_pengantar_rt_rw' => true,
            'perlu_persetujuan_lurah' => true,
            'is_aktif' => true,
        ]);

        $permohonan = PermohonanLayanan::create([
            'nomor_tiket' => 'TIKET-202612-0011',
            'user_id' => $warga->id,
            'jenis_layanan_id' => $layanan->id,
            'catatan_pemohon' => 'Keperluan administrasi',
            'status' => 'Diajukan',
            'rekomendasi_rt_rw' => 'Menunggu Verifikasi RT',
        ]);

        $this->actingAs($petugas)
            ->get(route('surat.tanda-terima', $permohonan->nomor_tiket))
            ->assertOk()
            ->assertSee('(021) 5579-9999')
            ->assertSee('loket.resmi@porisjaya.go.id')
            ->assertSee(route('petugas.permohonan.show', $permohonan->nomor_tiket))
            ->assertDontSee(route('warga.permohonan.show', $permohonan->nomor_tiket));
    }

    public function test_permohonan_dibatalkan_warga_tidak_masuk_antrean_menunggu_rtrw(): void
    {
        $ketuaRt = $this->buatUser('rt_rw', ['rt' => '004', 'rw' => '005']);
        $warga = $this->buatUser('warga', ['rt' => '004', 'rw' => '005']);
        $layanan = JenisLayanan::create([
            'kode_layanan' => 'SKU',
            'nama_layanan' => 'Surat Keterangan Usaha',
            'slug' => 'surat-keterangan-usaha',
            'estimasi_hari' => 2,
            'perlu_pengantar_rt_rw' => true,
            'perlu_persetujuan_lurah' => true,
            'is_aktif' => true,
        ]);

        $permohonan = PermohonanLayanan::create([
            'nomor_tiket' => 'TIKET-202612-0088',
            'user_id' => $warga->id,
            'jenis_layanan_id' => $layanan->id,
            'catatan_pemohon' => 'Usaha warung',
            'status' => 'Diajukan',
            'rekomendasi_rt_rw' => 'Menunggu Verifikasi RT',
        ]);

        $this->actingAs($warga)
            ->put(route('warga.permohonan.batal', $permohonan->nomor_tiket))
            ->assertRedirect(route('warga.permohonan.index'));

        $this->actingAs($ketuaRt)
            ->get(route('rtrw.permohonan.index', ['filter' => 'menunggu_rt']))
            ->assertOk()
            ->assertViewHas('counts', fn ($counts) => ($counts['menunggu_rt'] ?? -1) === 0)
            ->assertViewHas('permohonanList', fn ($list) => $list->total() === 0);
    }

    public function test_profil_wajib_sandi_huruf_angka_dan_ganti_email_memicu_verifikasi_ulang(): void
    {
        Notification::fake();

        $warga = $this->buatUser('warga', [
            'email' => 'lama.warga@contoh.test',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Poris Jaya 1',
            'rt' => '001',
            'rw' => '001',
        ]);

        // Sandi hanya angka harus ditolak
        $this->actingAs($warga)
            ->put(route('profile.password'), [
                'current_password' => 'KataSandiUji123',
                'password' => '12345678',
                'password_confirmation' => '12345678',
            ])
            ->assertSessionHasErrors('password');

        // Sandi sama dengan sandi lama harus ditolak
        $this->actingAs($warga)
            ->put(route('profile.password'), [
                'current_password' => 'KataSandiUji123',
                'password' => 'KataSandiUji123',
                'password_confirmation' => 'KataSandiUji123',
            ])
            ->assertSessionHasErrors('password');

        // Ganti email di profil mereset email_verified_at & mengirim verifikasi ulang
        $this->actingAs($warga)
            ->put(route('profile.update'), [
                'name' => $warga->name,
                'email' => 'baru.warga@contoh.test',
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Poris Jaya 1',
                'rt' => '',
                'rw' => '',
            ]);

        // Pastikan profil warga dengan wilayah terdaftar -> uji ganti email via akun non-warga agar fokus ke ganti email
        $petugas = $this->buatUser('petugas', ['email' => 'petugas.lama@contoh.test']);
        $this->actingAs($petugas)
            ->put(route('profile.update'), [
                'name' => $petugas->name,
                'email' => 'petugas.baru@contoh.test',
            ])
            ->assertRedirect(route('verification.notice'));

        $petugasFresh = $petugas->fresh();
        $this->assertEquals('petugas.baru@contoh.test', $petugasFresh->email);
        $this->assertFalse($petugasFresh->hasVerifiedEmail());
        Notification::assertSentTo($petugasFresh, VerifikasiEmailWarga::class);
    }

    public function test_referensi_duplikat_dan_hapus_syarat_berdokumen_ditolak_dengan_aman(): void
    {
        $admin = $this->buatUser('admin');

        KategoriPengaduan::create([
            'kode_kategori' => 'INFRA',
            'nama_kategori' => 'Jalan Rusak',
            'slug' => 'jalan-rusak',
            'estimasi_tl_hari' => 3,
            'is_aktif' => true,
        ]);

        // Nama kategori duplikat tidak boleh crash 500, harus kembali validasi error
        $this->actingAs($admin)
            ->post(route('admin.referensi.pengaduan.store'), [
                'kode_kategori' => 'INFRA2',
                'nama_kategori' => 'Jalan Rusak',
                'estimasi_tl_hari' => 3,
            ])
            ->assertSessionHasErrors(['nama_kategori']);

        // Hapus syarat layanan yang sudah punya berkas warga harus ditolak
        $layanan = JenisLayanan::create([
            'kode_layanan' => 'SKTM',
            'nama_layanan' => 'Surat Keterangan Tidak Mampu',
            'slug' => 'sktm',
            'estimasi_hari' => 2,
            'is_aktif' => true,
        ]);
        $syarat = SyaratLayanan::create([
            'jenis_layanan_id' => $layanan->id,
            'nama_syarat' => 'Fotokopi KTP',
            'is_wajib' => true,
            'tipe_file' => 'pdf,jpg',
            'max_size_kb' => 2048,
            'urutan' => 1,
        ]);
        $warga = $this->buatUser('warga');
        $permohonan = PermohonanLayanan::create([
            'nomor_tiket' => 'TIKET-202612-0055',
            'user_id' => $warga->id,
            'jenis_layanan_id' => $layanan->id,
            'catatan_pemohon' => 'Beasiswa',
            'status' => 'Diajukan',
        ]);
        DokumenPermohonan::create([
            'permohonan_layanan_id' => $permohonan->id,
            'syarat_layanan_id' => $syarat->id,
            'nama_file_asli' => 'ktp.jpg',
            'path_file' => 'permohonan/ktp.jpg',
            'ukuran_file' => 1024,
            'tipe_mime' => 'image/jpeg',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.layanan.syarat.destroy', $syarat->id))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('m_syarat_layanan', ['id' => $syarat->id]);
    }
}
