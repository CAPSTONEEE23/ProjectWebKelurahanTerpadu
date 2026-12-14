<?php

namespace Tests\Feature\BlackBox;

use App\Models\AuditLog;
use App\Models\Notifikasi;
use App\Models\PermohonanLayanan;
use App\Models\User;
use Illuminate\Testing\TestResponse;

/** Sheet DASHBOARD NOTIFIKASI, LAPORAN, AUDIT LOG, URUTAN TABEL. */
class M6MonitoringTest extends BlackBoxTestCase
{
    // ---- DASHBOARD & NOTIFIKASI -----------------------------------------------

    public function test_tc_dsb_01(): void
    {
        $this->permohonanBaru();
        $this->actingAs($this->admin())->get(route('admin.dashboard'))->assertOk()->assertViewHas('totalPermohonan')->assertSee('chart-bar-group', false)->assertSee('Diagram lingkaran distribusi jenis layanan surat');
        $this->actingAs($this->petugas())->get(route('petugas.dashboard'))->assertOk()->assertSee('Permohonan')->assertSee('Pengaduan')->assertSee('Peminjaman');
        $this->actingAs($this->lurah())->get(route('lurah.dashboard'))->assertOk()->assertViewHas('antreanPersetujuan');
        $this->actingAs($this->ketuaRt())->get(route('rtrw.dashboard'))->assertOk()->assertSee('RT 004');
        $this->actingAs($this->warga())->get(route('warga.dashboard'))->assertOk()->assertViewHas('totalPermohonan', 1);
    }

    public function test_tc_dsb_02(): void
    {
        $this->permohonanBaru($this->warga());
        $this->permohonanBaru($this->warga2(), 'DOMISILI');
        $diDashboard = $this->actingAs($this->admin())->get(route('admin.dashboard'))->viewData('totalPermohonan');
        $diLaporan = $this->actingAs($this->admin())->get(route('admin.laporan.index'))->viewData('stats')['total_surat'];
        $this->assertSame(2, $diDashboard);
        $this->assertSame($diDashboard, $diLaporan);
    }

    private function notifUntuk(User $u, string $judul, string $url): Notifikasi
    {
        Notifikasi::kirim($u->id, $judul, 'Pesan uji notifikasi.', $url, 'info');

        return Notifikasi::where('user_id', $u->id)->where('judul', $judul)->firstOrFail();
    }

    public function test_tc_dsb_03(): void
    {
        $w = $this->warga();
        $n1 = $this->notifUntuk($w, 'Notifikasi Uji Satu', route('warga.permohonan.index'));
        $this->notifUntuk($w, 'Notifikasi Uji Dua', route('warga.pengaduan.index'));

        $this->actingAs($w)->get(route('notifikasi.baca', $n1->id))->assertRedirect(route('warga.permohonan.index'));
        $this->assertTrue((bool) $n1->fresh()->is_dibaca);

        $this->actingAs($w)->post(route('notifikasi.baca-semua'));
        $this->assertSame(0, Notifikasi::where('user_id', $w->id)->where('is_dibaca', false)->count());
    }

    public function test_tc_dsb_04(): void
    {
        $w = $this->warga();
        $hapus = $this->notifUntuk($w, 'Akan Dihapus', route('warga.dashboard'));
        $dibaca = $this->notifUntuk($w, 'Sudah Dibaca', route('warga.dashboard'));
        $dibaca->update(['is_dibaca' => true]);
        $belum = $this->notifUntuk($w, 'Belum Dibaca', route('warga.dashboard'));

        $this->actingAs($w)->delete(route('notifikasi.hapus', $hapus->id));
        $this->assertDatabaseMissing('t_notifikasi', ['id' => $hapus->id]);

        $this->actingAs($w)->delete(route('notifikasi.bersihkan-dibaca'));
        $this->assertDatabaseMissing('t_notifikasi', ['id' => $dibaca->id]);
        $this->assertDatabaseHas('t_notifikasi', ['id' => $belum->id]);
        $this->assertSame(0, Notifikasi::where('user_id', $w->id)->where('is_dibaca', true)->count());
    }

    public function test_tc_dsb_05(): void
    {
        $ditolak = $this->permohonanBaru($this->warga());
        $this->ubahStatusSurat($ditolak, 'Ditolak', 'Berkas tidak sesuai ketentuan.');
        $batal = $this->permohonanBaru($this->warga(), 'DOMISILI');
        $this->actingAs($this->warga())->put(route('warga.permohonan.batal', $batal->nomor_tiket));

        $r = $this->actingAs($this->lurah())->get(route('lurah.dashboard'))->assertOk()->assertSee('Dibatalkan:')->assertSee('Ditolak:');
        $kinerja = $r->viewData('ringkasanKinerja');
        $ditolakLain = \App\Models\PengaduanMasyarakat::where('status', 'Ditolak')->count() + \App\Models\PeminjamanInventaris::where('status', 'Ditolak')->count();
        $this->assertSame(1 + $ditolakLain, $kinerja['ditolak']);
        $this->assertSame(1, $kinerja['dibatalkan']);
        $this->assertSame($kinerja['total'] - $kinerja['selesai'] - $kinerja['ditolak'] - $kinerja['dibatalkan'], $kinerja['berjalan']);
    }

    public function test_tc_dsb_06(): void
    {
        $p = $this->permohonanBaru();
        $p->update(['status' => 'Menunggu Persetujuan Lurah', 'rekomendasi_rt_rw' => 'Disetujui RT & RW']);
        $html = $this->actingAs($this->warga())->get(route('warga.dashboard'))->assertOk()->getContent();

        // Kartu khusus ponsel (sm:hidden) memuat nomor tiket dan label status utuh; tabel hanya tampil di layar lebar.
        $this->assertMatchesRegularExpression('/id="kartu-permohonan"[\s\S]*' . preg_quote($p->nomor_tiket, '/') . '[\s\S]*Menunggu Persetujuan/', $html);
        $this->assertStringContainsString('sm:hidden border-t border-slate-100 divide-y divide-slate-100 flex-1" id="kartu-permohonan"', $html);
        $this->assertStringContainsString('hidden sm:block overflow-x-auto', $html);
    }

    // ---- LAPORAN ----------------------------------------------------------------

    private function daftar(TestResponse $r, string $kunci): \Illuminate\Support\Collection
    {
        return collect($r->viewData($kunci)->items());
    }

    public function test_tc_lap_01(): void
    {
        $a = $this->permohonanBaru();
        $b = $this->permohonanBaru($this->warga2(), 'DOMISILI');
        $b->update(['status' => 'Selesai']);
        $rentang = ['start_date' => now()->subDay()->toDateString(), 'end_date' => now()->addDay()->toDateString()];

        $hasil = $this->daftar($this->actingAs($this->admin())->get(route('admin.laporan.permohonan', $rentang + ['status' => 'Selesai']))->assertOk(), 'permohonan');
        $this->assertSame([$b->nomor_tiket], $hasil->pluck('nomor_tiket')->all());

        $aduan = $this->daftar($this->actingAs($this->admin())->get(route('admin.laporan.pengaduan', ['status' => 'Selesai']))->assertOk(), 'pengaduan');
        $this->assertTrue($aduan->isNotEmpty() && $aduan->every(fn ($x) => $x->status === 'Selesai'));

        $pinjam = $this->daftar($this->actingAs($this->admin())->get(route('admin.laporan.peminjaman', ['status' => 'Dikembalikan']))->assertOk(), 'peminjaman');
        $this->assertTrue($pinjam->isNotEmpty() && $pinjam->every(fn ($x) => $x->status === 'Dikembalikan'));
    }

    public function test_tc_lap_02(): void
    {
        $this->permohonanBaru();
        $tahunDepan = ['start_date' => now()->addYear()->startOfYear()->toDateString(), 'end_date' => now()->addYear()->endOfYear()->toDateString()];
        $r = $this->actingAs($this->admin())->get(route('admin.laporan.permohonan', $tahunDepan))->assertOk();
        $this->assertSame(0, $r->viewData('permohonan')->total());
    }

    public function test_tc_lap_03(): void
    {
        $this->permohonanBaru();
        $this->actingAs($this->admin())->get(route('admin.laporan.permohonan.cetak'))->assertOk()->assertSee('onclick="window.print()"', false);
    }

    public function test_tc_lap_04(): void
    {
        $this->permohonanBaru();
        foreach (['permohonan', 'pengaduan', 'peminjaman'] as $jenis) {
            $r = $this->actingAs($this->admin())->get(route("admin.laporan.{$jenis}.ekspor"))->assertOk();
            $this->assertStringContainsString('text/csv', $r->headers->get('Content-Type'));
            $this->assertStringContainsString('.csv', $r->headers->get('Content-Disposition'));
            $isi = $r->streamedContent();
            $this->assertStringStartsWith("\xEF\xBB\xBF", $isi); // UTF-8 BOM agar Excel membaca karakter dengan benar
            $baris = array_map('str_getcsv', array_filter(explode("\n", trim(substr($isi, 3)))));
            $this->assertSame('No', $baris[0][0]);
            $this->assertGreaterThan(1, count($baris));
        }
    }

    public function test_tc_lap_05(): void
    {
        $this->actingAs($this->lurah())->get('/admin/laporan')->assertOk();
        $this->actingAs($this->petugas())->get('/admin/laporan')->assertOk();
    }

    public function test_tc_lap_06(): void
    {
        $ditolak = $this->permohonanBaru();
        $this->ubahStatusSurat($ditolak, 'Ditolak', 'Berkas tidak sesuai ketentuan.');
        $batal = $this->permohonanBaru(null, 'DOMISILI');
        $this->actingAs($this->warga())->put(route('warga.permohonan.batal', $batal->nomor_tiket));

        $this->actingAs($this->admin())->get(route('admin.laporan.permohonan.cetak'))->assertOk()
            ->assertSee('Dibatalkan Pemohon')
            ->assertViewHas('rekapStatus', fn ($r) => $r['Ditolak'] === 1 && $r['Dibatalkan'] === 1);

        $hasil = $this->daftar($this->actingAs($this->admin())->get(route('admin.laporan.permohonan', ['status' => 'Dibatalkan']))->assertOk(), 'permohonan');
        $this->assertSame([$batal->nomor_tiket], $hasil->pluck('nomor_tiket')->all());
    }

    // ---- AUDIT LOG ------------------------------------------------------------

    public function test_tc_aud_01(): void
    {
        $this->masuk('warga2@porisjaya.go.id');
        $this->post('/logout');
        $this->actingAs($this->admin())->put(route('admin.users.reset-password', $this->warga2()), ['new_password' => 'Sandi1234']);

        $r = $this->actingAs($this->admin())->get(route('admin.audit-log.index'))->assertOk();
        $this->assertTrue(AuditLog::where('modul', 'Autentikasi')->exists());
        $this->assertTrue(AuditLog::where('aktivitas', 'like', '%Reset%')->orWhere('keterangan', 'like', '%Siti Rahmawati%')->exists());
        $r->assertSee('Siti Rahmawati');
    }

    public function test_tc_aud_02(): void
    {
        $this->masuk('warga2@porisjaya.go.id');
        $this->post('/logout');
        $this->actingAs($this->admin())->put(route('admin.users.reset-password', $this->warga2()), ['new_password' => 'Sandi1234']);

        $modul = collect($this->actingAs($this->admin())->get(route('admin.audit-log.index', ['modul' => 'Autentikasi']))->assertOk()->viewData('logs')->items());
        $this->assertTrue($modul->isNotEmpty() && $modul->every(fn ($l) => $l->modul === 'Autentikasi'));

        $cari = collect($this->actingAs($this->admin())->get(route('admin.audit-log.index', ['q' => 'Siti Rahmawati']))->assertOk()->viewData('logs')->items());
        $this->assertTrue($cari->isNotEmpty());
    }

    // ---- URUTAN TABEL -----------------------------------------------------------

    /**
     * Klik judul kolom = tautan ?sort=kolom&dir=asc lalu dir=desc. Data diperiksa terurut sesuai nilai kolom.
     */
    private function periksaUrut(User $aktor, string $rute, array $param, string $kolom, string $kunciDaftar, callable $nilai): void
    {
        $halaman = $this->actingAs($aktor)->get(route($rute, $param))->assertOk();
        $halaman->assertSee("sort={$kolom}", false);

        foreach (['asc', 'desc'] as $arah) {
            $isi = collect($this->actingAs($aktor)->get(route($rute, $param + ['sort' => $kolom, 'dir' => $arah]))->assertOk()->viewData($kunciDaftar)->items())->map($nilai)->values()->all();
            $this->assertGreaterThan(1, count($isi), "Data uji untuk kolom {$kolom} kurang dari dua baris.");
            $harap = $isi;
            usort($harap, fn ($a, $b) => strcmp((string) $a, (string) $b));
            if ($arah === 'desc') {
                $harap = array_reverse($harap);
            }
            $this->assertSame($harap, $isi, "Urutan {$kolom} ({$arah}) tidak sesuai.");
        }
    }

    private function duaPermohonan(): void
    {
        $this->permohonanBaru($this->warga(), 'SKCK');
        $this->permohonanBaru($this->warga2(), 'DOMISILI');
    }

    private function permohonanDiMejaLurah(): void
    {
        foreach ([[$this->warga(), 'SKU'], [$this->warga2(), 'DOMISILI']] as [$w, $kode]) {
            $p = $this->permohonanBaru($w, $kode);
            $p->update(['status' => 'Menunggu Persetujuan Lurah', 'rekomendasi_rt_rw' => 'Disetujui RT & RW']);
        }
    }

    public function test_tc_srtb_01(): void
    {
        $this->duaPermohonan();
        $this->periksaUrut($this->petugas(), 'petugas.permohonan.index', ['status' => 'semua'], 'nomor_tiket', 'permohonanList', fn ($p) => $p->nomor_tiket);
    }

    public function test_tc_srtb_02(): void
    {
        $this->duaPermohonan();
        $this->periksaUrut($this->petugas(), 'petugas.permohonan.index', ['status' => 'semua'], 'pemohon', 'permohonanList', fn ($p) => $p->pemohon->name);
    }

    public function test_tc_srtb_03(): void
    {
        $this->periksaUrut($this->petugas(), 'petugas.peminjaman.index', ['status' => 'semua'], 'peminjam', 'peminjamanList', fn ($p) => $p->peminjam->name);
    }

    public function test_tc_srtb_04(): void
    {
        $this->permohonanDiMejaLurah();
        $this->periksaUrut($this->lurah(), 'lurah.permohonan.index', ['status' => 'semua'], 'pemohon', 'permohonanList', fn ($p) => $p->pemohon->name);
    }

    public function test_tc_srtb_05(): void
    {
        $this->duaPermohonan();
        $this->periksaUrut($this->petugas(), 'petugas.permohonan.index', ['status' => 'semua'], 'jenis_layanan', 'permohonanList', fn ($p) => $p->jenisLayanan->nama_layanan);
    }

    public function test_tc_srtb_06(): void
    {
        $this->periksaUrut($this->petugas(), 'petugas.pengaduan.index', ['status' => 'semua'], 'judul_pengaduan', 'pengaduanList', fn ($a) => $a->judul_pengaduan);
    }

    public function test_tc_srtb_07(): void
    {
        $this->periksaUrut($this->petugas(), 'petugas.peminjaman.inventaris', [], 'nama_barang', 'barangList', fn ($b) => $b->nama_barang);
    }

    public function test_tc_srtb_08(): void
    {
        $this->periksaUrut($this->admin(), 'admin.users.index', [], 'name', 'users', fn ($u) => $u->name);
    }

    public function test_tc_srtb_09(): void
    {
        $this->periksaUrut($this->ketuaRw(), 'rtrw.warga.index', [], 'name', 'wargaList', fn ($u) => $u->name);
    }
}
