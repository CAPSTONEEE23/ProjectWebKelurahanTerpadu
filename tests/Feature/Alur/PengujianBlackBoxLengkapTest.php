<?php

namespace Tests\Feature\Alur;

use App\Models\DokumenPermohonan;
use App\Models\JenisLayanan;
use App\Models\KegiatanMasyarakat;
use App\Models\Notifikasi;
use App\Models\PengaturanKelurahan;
use App\Models\PermohonanLayanan;
use App\Models\SyaratLayanan;
use App\Models\WilayahRt;
use App\Models\WilayahRw;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Pengujian Fungsional Black Box End-to-End lintas 5 peran (Warga, RT/RW, Petugas, Lurah, Admin)
 * serta Portal Publik, Notifikasi, Master Data, Ekspor CSV Laporan, dan Profil Akun.
 */
class PengujianBlackBoxLengkapTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    private const PDF = "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF";

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
        // Tes fungsional lokal tidak bergantung pada kunci Turnstile di .env lokal.
        config(['services.turnstile.secret_key' => null, 'services.turnstile.site_key' => null]);
    }

    public function test_login_mengarahkan_setiap_peran_ke_dashboard_masing_masing_dan_logout(): void
    {
        $skenario = [
            ['warga', 'warga.dashboard', ['rw' => '005', 'rt' => '004']],
            ['rt_rw', 'rtrw.dashboard', ['rw' => '005', 'rt' => '004']],
            ['petugas', 'petugas.dashboard', []],
            ['lurah', 'lurah.dashboard', []],
            ['admin', 'admin.dashboard', []],
        ];

        foreach ($skenario as [$peran, $ruteTujuan, $extra]) {
            $akun = $this->buatUser($peran, array_merge(['password' => 'SandiAman123'], $extra));

            $this->post(route('login'), [
                'email'    => $akun->email,
                'password' => 'SandiAman123',
            ])->assertRedirect(route($ruteTujuan));

            $this->assertAuthenticatedAs($akun);

            $this->post(route('logout'))->assertRedirect(route('home'));
            $this->assertGuest();
        }
    }

    public function test_alur_lengkap_surat_warga_rt_rw_petugas_lurah_hingga_cetak_dan_verifikasi_qr(): void
    {
        $warga   = $this->buatWarga('005', '004', ['nik' => '3671010101900001']);
        $rt      = $this->buatKetuaRt('005', '004');
        $rw      = $this->buatKetuaRw('005');
        $petugas = $this->buatUser('petugas');
        $lurah   = $this->buatUser('lurah');

        $layanan = $this->buatLayanan([
            'kode_layanan'            => 'SKU',
            'nama_layanan'            => 'Surat Keterangan Usaha (SKU)',
            'perlu_pengantar_rt_rw'   => true,
            'perlu_persetujuan_lurah' => true,
        ]);

        $syaratKtp = SyaratLayanan::create([
            'jenis_layanan_id' => $layanan->id,
            'nama_syarat'      => 'KTP Pemilik Usaha',
            'is_wajib'         => true,
            'tipe_file'        => 'pdf,jpg,jpeg,png',
            'max_size_kb'      => 2048,
            'urutan'           => 1,
        ]);

        // 1. Warga mengajukan permohonan surat baru beserta unggahan berkas
        $this->actingAs($warga)->post(route('warga.permohonan.store'), [
            'jenis_layanan_id'       => $layanan->id,
            'nama_usaha'             => 'Warung Sembako Berkah Jaya',
            'jenis_usaha'            => 'Perdagangan Sembako',
            'alamat_usaha'           => 'Jl. Poris Jaya Raya No. 12, RT 004/RW 005',
            'catatan_pemohon'        => 'Keperluan pengajuan modal usaha mikro di bank.',
            'pernyataan'             => '1',
            "syarat_{$syaratKtp->id}" => UploadedFile::fake()->createWithContent('ktp.pdf', self::PDF),
        ])->assertSessionHas('success');

        $permohonan = PermohonanLayanan::firstOrFail();
        $this->assertSame('Diajukan', $permohonan->status);
        $this->assertSame('Menunggu Verifikasi RT', $permohonan->rekomendasi_rt_rw);
        $this->assertSame(1, $permohonan->dokumen()->count());

        // 2. Ketua RT memverifikasi & meneruskan ke Ketua RW
        $this->actingAs($rt)->put(route('rtrw.permohonan.rekomendasi', $permohonan->nomor_tiket), [
            'keputusan'     => 'setuju',
            'catatan_rt_rw' => 'Warga benar berdomisili dan memiliki usaha di RT 004.',
        ])->assertSessionHas('success');
        $this->assertSame('Menunggu Verifikasi RW', $permohonan->fresh()->rekomendasi_rt_rw);

        // 3. Ketua RW mengesahkan pengantar sehingga terbuka untuk Petugas Kelurahan
        $this->actingAs($rw)->put(route('rtrw.permohonan.rekomendasi', $permohonan->nomor_tiket), [
            'keputusan'     => 'setuju',
            'catatan_rt_rw' => 'Pengantar RW 005 disahkan untuk diteruskan ke Kelurahan.',
        ])->assertSessionHas('success');
        $this->assertSame('Disetujui RT & RW', $permohonan->fresh()->rekomendasi_rt_rw);

        // 4. Petugas memvalidasi dokumen menjadi Valid lalu meneruskan langsung ke Lurah (1 langkah)
        $dok = DokumenPermohonan::where('permohonan_layanan_id', $permohonan->id)->firstOrFail();
        $this->actingAs($petugas)->post(route('petugas.permohonan.dokumen.validasi', $dok), [
            'status_validasi' => 'Valid',
        ])->assertRedirect();
        $this->assertSame('Valid', $dok->fresh()->status_validasi);

        $this->actingAs($petugas)->put(route('petugas.permohonan.status.update', $permohonan->nomor_tiket), [
            'status' => 'Menunggu Persetujuan Lurah',
        ])->assertSessionHas('success');

        // 5. Lurah menyetujui & mengesahkan permohonan
        $this->actingAs($lurah)->put(route('lurah.permohonan.keputusan', $permohonan->nomor_tiket), [
            'keputusan'     => 'Disetujui',
            'catatan_lurah' => 'Disetujui untuk segera diterbitkan.',
        ])->assertSessionHas('success');
        $this->assertSame('Disetujui', $permohonan->fresh()->status);

        // 6. Petugas menyelesaikan permohonan & arsip surat ber-QR otomatis terbit
        $this->actingAs($petugas)->put(route('petugas.permohonan.status.update', $permohonan->nomor_tiket), [
            'status' => 'Selesai',
        ])->assertSessionHas('success');

        $arsip = $permohonan->fresh()->arsipSurat;
        $this->assertNotNull($arsip);
        $this->assertSame('Selesai', $permohonan->fresh()->status);

        // 7. Warga mencetak surat resmi ber-QR
        $this->actingAs($warga)->withoutVite()
            ->get(route('surat.cetak-resmi', $permohonan->nomor_tiket))
            ->assertOk()
            ->assertSee($arsip->nomor_surat_resmi)
            ->assertSee($arsip->kode_verifikasi);

        // 8. Masyarakat umum memverifikasi keaslian surat via kode QR publik
        $this->withoutVite()
            ->get(route('verifikasi.surat', $arsip->kode_verifikasi))
            ->assertOk()
            ->assertSee($arsip->nomor_surat_resmi);
    }

    public function test_verifikasi_surat_publik_menangani_kode_tidak_valid(): void
    {
        $this->withoutVite()
            ->get(route('verifikasi.surat', 'KODEPALSU9999999'))
            ->assertOk()
            ->assertSee('KODEPALSU9999999');
    }

    public function test_notifikasi_baca_hapus_bersihkan_dibaca_dan_proteksi_antar_pengguna(): void
    {
        $wargaA = $this->buatWarga('005', '004');
        $wargaB = $this->buatWarga('005', '004');

        $notif1 = Notifikasi::create([
            'user_id'   => $wargaA->id,
            'judul'     => 'Notif Satu',
            'pesan'     => 'Pesan pertama.',
            'link_url'  => '/warga/dashboard',
            'tipe'      => 'pelayanan',
            'is_dibaca' => false,
        ]);
        $notif2 = Notifikasi::create([
            'user_id'   => $wargaA->id,
            'judul'     => 'Notif Dua',
            'pesan'     => 'Pesan kedua.',
            'link_url'  => '/warga/dashboard',
            'tipe'      => 'pelayanan',
            'is_dibaca' => false,
        ]);

        // Pengguna lain tidak boleh membaca atau menghapus notifikasi milik wargaA
        $this->actingAs($wargaB)->get(route('notifikasi.baca', $notif1->id))->assertNotFound();
        $this->actingAs($wargaB)->delete(route('notifikasi.hapus', $notif1->id))->assertNotFound();

        // Pemilik membaca satu notifikasi
        $this->actingAs($wargaA)->get(route('notifikasi.baca', $notif1->id))->assertRedirect('/warga/dashboard');
        $this->assertTrue((bool) $notif1->fresh()->is_dibaca);
        $this->assertFalse((bool) $notif2->fresh()->is_dibaca);

        // Hapus seluruh yang sudah dibaca -> notif1 hilang, notif2 tetap ada
        $this->actingAs($wargaA)->delete(route('notifikasi.bersihkan-dibaca'))->assertRedirect();
        $this->assertDatabaseMissing('t_notifikasi', ['id' => $notif1->id]);
        $this->assertDatabaseHas('t_notifikasi', ['id' => $notif2->id]);

        // Tandai semua dibaca lalu hapus satu per satu
        $this->actingAs($wargaA)->post(route('notifikasi.baca-semua'))->assertRedirect();
        $this->assertTrue((bool) $notif2->fresh()->is_dibaca);

        $this->actingAs($wargaA)->delete(route('notifikasi.hapus', $notif2->id))->assertRedirect();
        $this->assertDatabaseMissing('t_notifikasi', ['id' => $notif2->id]);
    }

    public function test_admin_kelola_master_layanan_syarat_dan_proteksi_hapus(): void
    {
        $admin = $this->buatUser('admin');

        // Tambah layanan baru
        $this->actingAs($admin)->post(route('admin.layanan.store'), [
            'kode_layanan'            => 'SKBN',
            'nama_layanan'            => 'Surat Keterangan Beda Nama',
            'deskripsi'               => 'Keterangan perbedaan penulisan nama pada dokumen.',
            'estimasi_hari'           => 2,
            'biaya'                   => 0,
            'is_aktif'                => '1',
            'perlu_pengantar_rt_rw'   => '1',
            'perlu_persetujuan_lurah' => '1',
        ])->assertSessionHas('success');

        $layanan = JenisLayanan::where('kode_layanan', 'SKBN')->firstOrFail();

        // Tambah & hapus syarat dokumen
        $this->actingAs($admin)->post(route('admin.layanan.syarat.store', $layanan), [
            'nama_syarat' => 'Fotokopi Ijazah',
            'keterangan'  => 'Format PDF/JPG',
            'is_wajib'    => '1',
            'tipe_file'   => 'pdf,jpg,jpeg,png',
            'max_size_kb' => 2048,
        ])->assertSessionHas('success');

        $syarat = SyaratLayanan::where('jenis_layanan_id', $layanan->id)->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.layanan.syarat.destroy', $syarat))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('m_syarat_layanan', ['id' => $syarat->id]);

        // Layanan tanpa riwayat permohonan boleh dihapus
        $this->actingAs($admin)->delete(route('admin.layanan.destroy', $layanan))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('m_jenis_layanan', ['id' => $layanan->id]);

        // Layanan yang sudah memiliki riwayat permohonan ditolak saat dihapus
        $layananTerpakai = $this->buatLayanan(['kode_layanan' => 'TERPAKAI']);
        $this->buatPermohonan($this->buatWarga(), [], $layananTerpakai);

        $this->actingAs($admin)->delete(route('admin.layanan.destroy', $layananTerpakai))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('m_jenis_layanan', ['id' => $layananTerpakai->id]);
    }

    public function test_admin_kelola_master_wilayah_rw_dan_rt_termasuk_tolak_duplikat(): void
    {
        $admin = $this->buatUser('admin');

        // Tambah RW '7' -> otomatis diformat 3 digit '007'
        $this->actingAs($admin)->post(route('admin.wilayah.rw.store'), [
            'nomor_rw'      => '7',
            'nama_ketua_rw' => 'H. Ahmad',
            'is_aktif'      => '1',
        ])->assertSessionHas('success');

        $rw = WilayahRw::where('nomor_rw', '007')->firstOrFail();

        // Tolak duplikat RW '007' (walau diinput '7')
        $this->actingAs($admin)->post(route('admin.wilayah.rw.store'), [
            'nomor_rw' => '7',
        ])->assertSessionHasErrors('nomor_rw');

        // Tambah RT di bawah RW 007
        $this->actingAs($admin)->post(route('admin.wilayah.rt.store'), [
            'wilayah_rw_id' => $rw->id,
            'nomor_rt'      => '2',
            'nama_ketua_rt' => 'Bapak Slamet',
            'is_aktif'      => '1',
        ])->assertSessionHas('success');

        $rt = WilayahRt::where('wilayah_rw_id', $rw->id)->where('nomor_rt', '002')->firstOrFail();

        // Hapus RT lalu hapus RW
        $this->actingAs($admin)->delete(route('admin.wilayah.rt.destroy', $rt))->assertSessionHas('success');
        $this->actingAs($admin)->delete(route('admin.wilayah.rw.destroy', $rw))->assertSessionHas('success');
        $this->assertDatabaseMissing('m_wilayah_rw', ['id' => $rw->id]);
    }

    public function test_ekspor_csv_laporan_rekapitulasi_terotorisasi_untuk_admin_lurah_petugas_dan_tolak_warga(): void
    {
        $this->buatPermohonan($this->buatWarga());

        foreach (['admin', 'lurah', 'petugas'] as $peran) {
            $akun = $this->buatUser($peran);
            foreach (['admin.laporan.permohonan.ekspor', 'admin.laporan.pengaduan.ekspor', 'admin.laporan.peminjaman.ekspor'] as $rute) {
                $resp = $this->actingAs($akun)->get(route($rute));
                $resp->assertOk();
                $this->assertStringContainsString('text/csv', (string) $resp->headers->get('Content-Type'));
            }
        }

        // Warga dan RT/RW ditolak (403)
        foreach ([$this->buatWarga(), $this->buatKetuaRt()] as $ditolak) {
            $this->actingAs($ditolak)->get(route('admin.laporan.permohonan.ekspor'))->assertForbidden();
        }
    }

    public function test_admin_memperbarui_pengaturan_identitas_kelurahan(): void
    {
        $admin = $this->buatUser('admin');
        PengaturanKelurahan::getAktif();

        $this->actingAs($admin)->put(route('admin.pengaturan.update'), [
            'nama_kelurahan'        => 'Kelurahan Poris Jaya',
            'kecamatan'             => 'Batuceper',
            'kota'                  => 'Kota Tangerang',
            'provinsi'              => 'Banten',
            'kode_pos'              => '15122',
            'alamat_kantor'         => 'Jl. Maulana Hasanudin No. 1, Poris Jaya',
            'no_telepon'            => '(021) 5522334',
            'no_whatsapp'           => '081234567890',
            'email_resmi'           => 'kelurahan@porisjaya.tangerangkota.go.id',
            'jam_pelayanan'         => 'Senin - Jumat, 08:00 - 15:30 WIB',
            'nama_lurah'            => 'H. Budi Pratama, S.STP., M.Si.',
            'nip_lurah'             => '198001012005011001',
            'jabatan_penandatangan' => 'LURAH PORIS JAYA',
        ])->assertSessionHas('success');

        $this->assertSame('H. Budi Pratama, S.STP., M.Si.', PengaturanKelurahan::getAktif()->nama_lurah);
    }

    public function test_petugas_membuat_dan_menghapus_agenda_kegiatan_masyarakat(): void
    {
        $petugas = $this->buatUser('petugas');
        $warga   = $this->buatWarga();

        $this->actingAs($petugas)->post(route('petugas.kegiatan.store'), [
            'nama_kegiatan'    => 'Kerja Bakti Massal RW 005',
            'deskripsi'        => 'Kegiatan gotong royong membersihkan saluran drainase lingkungan.',
            'tanggal_kegiatan' => now()->addDays(7)->toDateString(),
            'waktu_mulai'      => '07:00',
            'waktu_selesai'    => '10:00',
            'lokasi'           => 'Sepanjang Jalan Utama RW 005',
            'penyelenggara'    => 'Kelurahan Poris Jaya & Pengurus RW 005',
            'is_publikasi'     => '1',
        ])->assertSessionHas('success');

        $kegiatan = KegiatanMasyarakat::where('nama_kegiatan', 'Kerja Bakti Massal RW 005')->firstOrFail();

        $this->actingAs($warga)->withoutVite()
            ->get(route('warga.kegiatan.index'))
            ->assertOk()
            ->assertSee('Kerja Bakti Massal RW 005');

        $this->actingAs($petugas)->delete(route('petugas.kegiatan.destroy', $kegiatan->id))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('t_kegiatan_masyarakat', ['id' => $kegiatan->id]);
    }

    public function test_pengguna_mengubah_kata_sandi_dan_menolak_sandi_lama_salah(): void
    {
        $warga = $this->buatWarga('005', '004', ['password' => 'SandiLama123']);

        // Kata sandi lama salah ditolak
        $this->actingAs($warga)->put(route('profile.password'), [
            'current_password'      => 'SandiSalah999',
            'password'              => 'SandiBaru456',
            'password_confirmation' => 'SandiBaru456',
        ])->assertSessionHasErrors('current_password');

        // Kata sandi lama benar -> berhasil diperbarui
        $this->actingAs($warga)->put(route('profile.password'), [
            'current_password'      => 'SandiLama123',
            'password'              => 'SandiBaru456',
            'password_confirmation' => 'SandiBaru456',
        ])->assertSessionHas('success');

        $this->assertTrue(Hash::check('SandiBaru456', $warga->fresh()->password));
    }
}
