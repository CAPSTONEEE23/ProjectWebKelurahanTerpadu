<?php

namespace Tests\Feature\BlackBox;

use App\Models\DokumenPermohonan;
use App\Models\JenisDokumen;
use App\Models\KategoriBerita;
use App\Models\KategoriInventaris;
use App\Models\KategoriKegiatan;
use App\Models\KategoriPengaduan;
use App\Models\Penduduk;
use App\Models\PengaturanKelurahan;
use App\Models\Role;
use App\Models\User;
use App\Models\WilayahRw;

/** Sheet MENGELOLA PENGGUNA, HAK AKSES, MASTER WILAYAH, DATA PENDUDUK, MASTER REFERENSI, PENGATURAN. */
class M1AdminMasterTest extends BlackBoxTestCase
{
    private function peran(string $nama): int
    {
        return Role::where('nama_role', $nama)->value('id');
    }

    private function isianPengguna(array $ubah = []): array
    {
        return array_merge([
            'name' => 'Petugas Uji Baru', 'email' => 'petugas.baru@porisjaya.go.id', 'no_hp' => '081200001111',
            'role_id' => $this->peran('petugas'), 'is_aktif' => '1',
            'password' => 'Sandi1234', 'password_confirmation' => 'Sandi1234',
        ], $ubah);
    }

    // ---- MENGELOLA PENGGUNA ------------------------------------------------

    public function test_tc_usr_01(): void
    {
        $this->actingAs($this->admin())->get(route('admin.users.create'))->assertOk();
        $this->actingAs($this->admin())->post(route('admin.users.store'), $this->isianPengguna())
            ->assertRedirect(route('admin.users.index'))->assertSessionHas('success', 'Akun pengguna berhasil didaftarkan ke sistem.');
        $this->actingAs($this->admin())->get(route('admin.users.index', ['search' => 'Petugas Uji Baru']))->assertSee('Petugas Uji Baru');
    }

    public function test_tc_usr_02(): void
    {
        $this->actingAs($this->admin())->post(route('admin.users.store'), $this->isianPengguna(['email' => 'petugas@porisjaya.go.id']))
            ->assertSessionHasErrors(['email' => 'Email ini sudah digunakan oleh akun lain.']);
    }

    public function test_tc_usr_03(): void
    {
        $this->actingAs($this->admin())->post(route('admin.users.store'), $this->isianPengguna(['role_id' => $this->peran('rt_rw'), 'rw' => '']))
            ->assertSessionHasErrors(['rw' => 'Akun pengurus RT/RW wajib diisi nomor RW-nya agar cakupan wilayahnya jelas.']);
        $this->assertDatabaseMissing('m_users', ['email' => 'petugas.baru@porisjaya.go.id']);
    }

    public function test_tc_usr_04(): void
    {
        $uji = $this->petugas();
        $this->actingAs($this->admin())->get(route('admin.users.edit', $uji))->assertOk();
        $this->actingAs($this->admin())->put(route('admin.users.update', $uji), [
            'name' => 'Ahmad Fauzi Diperbarui', 'email' => $uji->email, 'role_id' => $uji->role_id, 'rt' => $uji->rt, 'rw' => $uji->rw, 'is_aktif' => '1',
        ])->assertSessionHas('success', 'Data pengguna Ahmad Fauzi Diperbarui berhasil diperbarui.');
    }

    public function test_tc_usr_05(): void
    {
        $uji = $this->warga2();
        $this->actingAs($this->admin())->put(route('admin.users.reset-password', $uji), ['new_password' => 'Sandi1234'])
            ->assertSessionHas('success', "Kata sandi untuk {$uji->name} berhasil direset.");
        $this->post('/logout');
        $this->masuk($uji->email, 'Sandi1234')->assertRedirect(route('warga.dashboard'));
    }

    public function test_tc_usr_06(): void
    {
        $this->actingAs($this->admin())->post(route('admin.users.store'), $this->isianPengguna());
        $baru = User::where('email', 'petugas.baru@porisjaya.go.id')->firstOrFail();

        $this->actingAs($this->admin())->delete(route('admin.users.destroy', $baru))
            ->assertSessionHas('success', 'Pengguna Petugas Uji Baru berhasil dihapus dari sistem.');
        $this->assertDatabaseMissing('m_users', ['id' => $baru->id]);
        // Dialog konfirmasi 'Hapus Akun Pengguna?' disediakan di halaman daftar.
        $this->actingAs($this->admin())->get(route('admin.users.index'))->assertSee('Hapus Akun Pengguna?');
    }

    public function test_tc_usr_07(): void
    {
        $w = $this->warga();
        $this->permohonanBaru($w);

        $this->actingAs($this->admin())->delete(route('admin.users.destroy', $w))
            ->assertSessionHas('error', "Akun {$w->name} memiliki riwayat layanan, sehingga tidak dapat dihapus permanen. Nonaktifkan akun ini sebagai gantinya.");
        $this->assertDatabaseHas('m_users', ['id' => $w->id]);
    }

    public function test_tc_usr_08(): void
    {
        $a = $this->admin();
        $this->actingAs($a)->put(route('admin.users.update', $a), ['name' => $a->name, 'email' => $a->email, 'role_id' => $a->role_id, 'rt' => $a->rt, 'rw' => $a->rw])
            ->assertSessionHas('error', 'Anda tidak dapat mengubah peran atau menonaktifkan akun Anda sendiri.');
        $this->assertTrue((bool) $a->fresh()->is_aktif);
    }

    public function test_tc_usr_09(): void
    {
        $this->actingAs($this->admin())->get(route('admin.users.index', ['search' => 'Budi Santoso']))->assertOk()
            ->assertSee('Budi Santoso')->assertDontSee('Siti Rahmawati');
        $this->actingAs($this->admin())->get(route('admin.users.index', ['role_id' => $this->peran('petugas')]))->assertOk()
            ->assertSee('petugas@porisjaya.go.id')->assertDontSee('warga@porisjaya.go.id');
    }

    // ---- HAK AKSES ------------------------------------------------------------

    public function test_tc_aks_01(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->get('/warga/permohonan')->assertRedirect(route('login'));
    }

    public function test_tc_aks_02(): void
    {
        $w = $this->warga();
        $this->actingAs($w)->get('/admin/users')->assertForbidden();
        $this->actingAs($w)->get('/petugas/permohonan')->assertForbidden();
        $this->actingAs($w)->get('/admin/laporan')->assertForbidden();
    }

    public function test_tc_aks_03(): void
    {
        $this->actingAs($this->petugas())->get('/admin/users')->assertForbidden();
        $this->actingAs($this->petugas())->get('/admin/laporan')->assertOk();
    }

    public function test_tc_aks_04(): void
    {
        $milikWarga1 = $this->permohonanBaru($this->warga());

        $this->actingAs($this->warga2())->get("/warga/permohonan/{$milikWarga1->nomor_tiket}")->assertNotFound();
        $this->actingAs($this->warga2())->get("/surat-resmi/{$milikWarga1->nomor_tiket}/tanda-terima")->assertForbidden();
    }

    public function test_tc_aks_05(): void
    {
        $dok = DokumenPermohonan::where('permohonan_layanan_id', $this->permohonanBaru($this->warga())->id)->firstOrFail();
        $url = route('berkas.permohonan', $dok->id);

        $this->actingAs($this->warga2())->get($url)->assertForbidden();
        $this->post('/logout');
        $this->get($url)->assertRedirect(route('login'));
    }

    public function test_tc_aks_06(): void
    {
        $milikRt002 = $this->permohonanBaru($this->warga2()); // warga2: RT 002/RW 005

        $this->actingAs($this->ketuaRt())->get("/rt-rw/permohonan/{$milikRt002->nomor_tiket}")->assertNotFound();
    }

    public function test_tc_aks_07(): void
    {
        $this->permohonanBaru($this->warga());
        $this->permohonanBaru($this->warga2());
        $rw = $this->ketuaRw();

        $this->actingAs($rw)->get(route('rtrw.warga.index'))->assertOk()->assertSee('Budi Santoso')->assertSee('Siti Rahmawati');
        $this->actingAs($rw)->get(route('rtrw.permohonan.index'))->assertOk()->assertSee('Budi Santoso')->assertSee('Siti Rahmawati');

        // Ketua RW 004 tidak melihat warga RW 005.
        $this->actingAs($this->akun('rw004@porisjaya.go.id'))->get(route('rtrw.warga.index'))->assertOk()->assertDontSee('Budi Santoso');
    }

    // ---- MASTER WILAYAH ---------------------------------------------------------

    public function test_tc_wil_01(): void
    {
        $this->actingAs($this->admin())->get(route('admin.wilayah.index'))->assertOk();
        $this->actingAs($this->admin())->post(route('admin.wilayah.rw.store'), ['nomor_rw' => '099', 'is_aktif' => '1'])
            ->assertSessionHas('success', 'Data Wilayah RW 099 berhasil ditambahkan.');
    }

    public function test_tc_wil_02(): void
    {
        $this->actingAs($this->admin())->post(route('admin.wilayah.rw.store'), ['nomor_rw' => '005'])
            ->assertSessionHasErrors(['nomor_rw' => 'Nomor RW tersebut sudah terdaftar.']);
    }

    public function test_tc_wil_03(): void
    {
        $this->actingAs($this->admin())->post(route('admin.wilayah.rw.store'), ['nomor_rw' => '099', 'is_aktif' => '1']);
        $rw = WilayahRw::where('nomor_rw', '099')->firstOrFail();

        $this->actingAs($this->admin())->post(route('admin.wilayah.rt.store'), ['wilayah_rw_id' => $rw->id, 'nomor_rt' => '001', 'is_aktif' => '1'])
            ->assertSessionHas('success');
        $this->actingAs($this->admin())->post(route('admin.wilayah.rt.store'), ['wilayah_rw_id' => $rw->id, 'nomor_rt' => '001'])
            ->assertSessionHas('error', 'RT 001 sudah terdaftar pada RW tersebut.');
    }

    public function test_tc_wil_04(): void
    {
        $rw = WilayahRw::where('nomor_rw', '005')->firstOrFail();
        $this->actingAs($this->admin())->delete(route('admin.wilayah.rw.destroy', $rw))
            ->assertSessionHas('error', 'RW 005 tidak dapat dihapus karena masih memiliki data warga terdaftar.');
        $this->assertDatabaseHas('m_wilayah_rw', ['id' => $rw->id]);
    }

    public function test_tc_wil_05(): void
    {
        $this->actingAs($this->admin())->post(route('admin.wilayah.rw.store'), ['nomor_rw' => '099', 'is_aktif' => '1']);
        $rw = WilayahRw::where('nomor_rw', '099')->firstOrFail();

        $this->actingAs($this->admin())->delete(route('admin.wilayah.rw.destroy', $rw))->assertSessionHas('success', 'Wilayah RW 099 berhasil dihapus.');
        $this->assertDatabaseMissing('m_wilayah_rw', ['id' => $rw->id]);
    }

    // ---- DATA PENDUDUK ----------------------------------------------------------

    private function isianPenduduk(array $ubah = []): array
    {
        return array_merge([
            'nik' => '3671034503010007', 'no_kk' => '3671031204150099', 'nama_lengkap' => 'Wulan Sari', 'jenis_kelamin' => 'P',
            'alamat' => 'Komplek Poris Indah Blok A1 No. 3', 'rw' => '005', 'rt' => '004', 'status_domisili' => 'Tetap', 'is_aktif' => '1',
        ], $ubah);
    }

    private function isianDariPenduduk(Penduduk $p, array $ubah = []): array
    {
        return array_merge([
            'nik' => $p->nik, 'no_kk' => $p->no_kk, 'nama_lengkap' => $p->nama_lengkap, 'jenis_kelamin' => $p->jenis_kelamin,
            'alamat' => $p->alamat, 'rw' => $p->rw, 'rt' => $p->rt, 'status_domisili' => $p->status_domisili, 'is_aktif' => '1',
        ], $ubah);
    }

    public function test_tc_pdd_01(): void
    {
        $this->actingAs($this->admin())->get(route('admin.penduduk.index'))->assertOk()->assertSee('Tambah Penduduk');
        $this->actingAs($this->admin())->post(route('admin.penduduk.store'), $this->isianPenduduk())
            ->assertSessionHas('success', 'Data penduduk Wulan Sari berhasil ditambahkan.');
        $this->actingAs($this->admin())->get(route('admin.penduduk.index'))->assertSee('Wulan Sari');
    }

    public function test_tc_pdd_02(): void
    {
        $this->actingAs($this->admin())->post(route('admin.penduduk.store'), $this->isianPenduduk(['nik' => '3671031508980001']))
            ->assertSessionHasErrors(['nik' => 'NIK ini sudah tercatat dalam data penduduk.']);
    }

    public function test_tc_pdd_03(): void
    {
        $this->actingAs($this->admin())->post(route('admin.penduduk.store'), $this->isianPenduduk(['nik' => '367103450301000']))
            ->assertSessionHasErrors(['nik' => 'NIK harus terdiri dari 16 digit angka.']);
    }

    public function test_tc_pdd_04(): void
    {
        $budi = Penduduk::where('nik', $this->warga()->nik)->firstOrFail();
        $this->actingAs($this->admin())->put(route('admin.penduduk.update', $budi), $this->isianDariPenduduk($budi, ['nama_lengkap' => 'Budi Santoso Putra', 'rt' => '002']))
            ->assertSessionHas('success', 'Data penduduk Budi Santoso Putra berhasil diperbarui.');

        $w = $this->warga()->fresh();
        $this->assertSame('Budi Santoso Putra', $w->name);
        $this->assertSame('002', $w->rt);
        $this->actingAs($w)->get(route('profile'))->assertSee('Budi Santoso Putra');
    }

    public function test_tc_pdd_05(): void
    {
        $budi = Penduduk::where('nik', $this->warga()->nik)->firstOrFail();
        // Formulir edit mengunci kolom NIK bila data penduduk sudah punya akun.
        $this->actingAs($this->admin())->get(route('admin.penduduk.index'))->assertSee('aturKunciNik', false);

        $this->actingAs($this->admin())->put(route('admin.penduduk.update', $budi), $this->isianDariPenduduk($budi, ['nik' => '3671030303950099']))
            ->assertSessionHasErrors(['nik' => 'NIK ini sudah tertaut dengan akun portal warga sehingga tidak dapat diubah. Jika NIK di KTP-el memang berubah, hubungi admin sistem.']);
        $this->assertSame($this->warga()->nik, $budi->fresh()->nik);
    }

    public function test_tc_pdd_06(): void
    {
        $budi = Penduduk::where('nik', $this->warga()->nik)->firstOrFail();
        $this->actingAs($this->admin())->delete(route('admin.penduduk.destroy', $budi))
            ->assertSessionHas('error', 'Data penduduk Budi Santoso sudah terhubung dengan akun portal warga. Ubah status menjadi Nonaktif jika warga sudah pindah.');
        $this->assertDatabaseHas('m_penduduk', ['id' => $budi->id]);
    }

    public function test_tc_pdd_07(): void
    {
        $dewi = Penduduk::where('nama_lengkap', 'Dewi Lestari')->firstOrFail();
        $this->actingAs($this->admin())->delete(route('admin.penduduk.destroy', $dewi))
            ->assertSessionHas('success', 'Data penduduk Dewi Lestari berhasil dihapus.');
        $this->assertDatabaseMissing('m_penduduk', ['id' => $dewi->id]);
    }

    // ---- MASTER REFERENSI -------------------------------------------------------

    public function test_tc_ref_01(): void
    {
        $this->actingAs($this->admin())->post(route('admin.referensi.pengaduan.store'), [
            'kode_kategori' => 'BJR', 'nama_kategori' => 'Banjir & Genangan', 'estimasi_tl_hari' => 3, 'is_aktif' => '1',
        ])->assertSessionHas('success', "Kategori pengaduan 'Banjir & Genangan' berhasil ditambahkan.");

        $this->actingAs($this->warga())->get(route('warga.pengaduan.create'))->assertOk()->assertSee('Banjir &amp; Genangan', false);
    }

    public function test_tc_ref_02(): void
    {
        $ada = KategoriPengaduan::firstOrFail();
        $this->actingAs($this->admin())->post(route('admin.referensi.pengaduan.store'), [
            'kode_kategori' => $ada->kode_kategori, 'nama_kategori' => 'Nama Unik Baru', 'estimasi_tl_hari' => 3,
        ])->assertSessionHasErrors(['kode_kategori' => 'Kode kategori pengaduan ini sudah digunakan.']);
    }

    public function test_tc_ref_03(): void
    {
        $this->actingAs($this->admin())->post(route('admin.referensi.pengaduan.store'), [
            'kode_kategori' => 'UJI31', 'nama_kategori' => 'Kategori Batas', 'estimasi_tl_hari' => 31,
        ])->assertSessionHasErrors('estimasi_tl_hari');
        $this->assertDatabaseMissing('m_kategori_pengaduan', ['kode_kategori' => 'UJI31']);
    }

    public function test_tc_ref_04(): void
    {
        $dipakai = KategoriPengaduan::where('nama_kategori', 'Infrastruktur')->firstOrFail();
        \App\Models\PengaduanMasyarakat::query()->update(['kategori_pengaduan_id' => $dipakai->id]);

        $this->actingAs($this->admin())->delete(route('admin.referensi.pengaduan.destroy', $dipakai))
            ->assertSessionHas('error', "Kategori 'Infrastruktur' tidak dapat dihapus karena sedang digunakan pada data pengaduan.");
        $this->assertDatabaseHas('m_kategori_pengaduan', ['id' => $dipakai->id]);
    }

    public function test_tc_ref_05(): void
    {
        $admin = $this->admin();
        $tab = [
            ['admin.referensi.inventaris', KategoriInventaris::class, 'inventaris', ['kode_kategori' => 'UJI-INV', 'nama_kategori' => 'Inventaris Uji']],
            ['admin.referensi.kegiatan', KategoriKegiatan::class, 'kegiatan', ['kode_kategori' => 'UJI-KGT', 'nama_kategori' => 'Kegiatan Uji']],
            ['admin.referensi.berita', KategoriBerita::class, 'berita', ['kode_kategori' => 'UJI-BRT', 'nama_kategori' => 'Berita Uji']],
        ];
        foreach ($tab as [$rute, $model, $label, $isian]) {
            // Formulir tab Kegiatan selalu mengirim pilihan warna_badge (dropdown).
            $isian += $label === 'kegiatan' ? ['warna_badge' => 'emerald'] : [];
            $this->actingAs($admin)->post(route("{$rute}.store"), $isian + ['is_aktif' => '1'])
                ->assertSessionHas('success', "Kategori {$label} '{$isian['nama_kategori']}' berhasil ditambahkan.");
            $item = $model::where('kode_kategori', $isian['kode_kategori'])->firstOrFail();
            $this->actingAs($admin)->put(route("{$rute}.update", $item), ['nama_kategori' => $isian['nama_kategori'] . ' Ubah'] + $isian + ['is_aktif' => '1'])
                ->assertSessionHas('success', "Kategori {$label} '{$isian['nama_kategori']} Ubah' berhasil diperbarui.");
            $this->actingAs($admin)->delete(route("{$rute}.destroy", $item))
                ->assertSessionHas('success', "Kategori {$label} '{$isian['nama_kategori']} Ubah' berhasil dihapus.");
        }

        $isianDok = ['kode_dokumen' => 'UJI-DOK', 'nama_dokumen' => 'Dokumen Uji', 'tipe_file_default' => 'pdf,jpg', 'max_size_kb_default' => 2048];
        $this->actingAs($admin)->post(route('admin.referensi.dokumen.store'), $isianDok)->assertSessionHas('success');
        $dok = JenisDokumen::where('kode_dokumen', 'UJI-DOK')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.referensi.dokumen.update', $dok), ['nama_dokumen' => 'Dokumen Uji Ubah'] + $isianDok)->assertSessionHas('success');
        $this->actingAs($admin)->delete(route('admin.referensi.dokumen.destroy', $dok))->assertSessionHas('success');
        $this->assertDatabaseMissing('m_jenis_dokumen', ['kode_dokumen' => 'UJI-DOK']);
    }

    // ---- PENGATURAN -----------------------------------------------------------

    private function isianPengaturan(array $ubah = []): array
    {
        $p = PengaturanKelurahan::getAktif();

        return array_merge($p->only(['nama_kelurahan', 'kecamatan', 'kota', 'provinsi', 'kode_pos', 'alamat_kantor', 'no_telepon', 'no_whatsapp', 'email_resmi', 'jam_pelayanan', 'nama_lurah', 'nip_lurah', 'jabatan_penandatangan']), $ubah);
    }

    public function test_tc_set_01(): void
    {
        $this->actingAs($this->admin())->put(route('admin.pengaturan.update'), $this->isianPengaturan(['jam_pelayanan' => 'Senin - Kamis: 08:00 - 16:00 WIB', 'no_telepon' => '(021) 5574-0000']))
            ->assertSessionHas('success', 'Profil dan identitas resmi Kelurahan berhasil diperbarui.');
        $this->post('/logout');
        $this->get(route('kontak'))->assertOk()->assertSee('Senin - Kamis: 08:00 - 16:00 WIB')->assertSee('(021) 5574-0000');
    }

    public function test_tc_set_02(): void
    {
        $lama = PengaturanKelurahan::getAktif()->nama_lurah;
        $this->actingAs($this->admin())->put(route('admin.pengaturan.update'), $this->isianPengaturan(['nama_lurah' => '']))->assertSessionHasErrors('nama_lurah');
        $this->assertSame($lama, PengaturanKelurahan::getAktif()->fresh()->nama_lurah);
    }

    public function test_tc_set_03(): void
    {
        $this->actingAs($this->admin())->put(route('admin.pengaturan.update'), $this->isianPengaturan(['email_resmi' => 'kelurahan']))->assertSessionHasErrors('email_resmi');
    }

    public function test_tc_set_04(): void
    {
        $this->actingAs($this->admin())->put(route('admin.pengaturan.update'), $this->isianPengaturan(['no_whatsapp' => null, 'email_resmi' => null]))
            ->assertSessionHas('success', 'Profil dan identitas resmi Kelurahan berhasil diperbarui.');
        $this->post('/logout');

        $this->get(route('kontak'))->assertOk()
            ->assertDontSee('wa.me/', false)->assertDontSee('mailto:', false)
            ->assertSee('Maulana Hasanudin')->assertSee('(021) 5574-6447')->assertSee(PengaturanKelurahan::JAM_PELAYANAN);
    }
}
