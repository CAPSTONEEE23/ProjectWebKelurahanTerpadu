<?php

namespace Tests\Feature\Alur;

use App\Models\BarangInventaris;
use App\Models\BeritaKelurahan;
use App\Models\KegiatanMasyarakat;
use App\Models\PeminjamanInventaris;
use App\Models\PengaduanMasyarakat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MenyiapkanDataKelurahan;
use Tests\TestCase;

/**
 * Semua halaman utama tiap peran dibuka dengan data nyata. Tujuannya menangkap galat tampilan
 * (variabel hilang, relasi kosong, rute salah) sebelum sampai ke pengguna.
 */
class HalamanPerPeranTest extends TestCase
{
    use RefreshDatabase;
    use MenyiapkanDataKelurahan;

    private $warga;
    private $permohonan;
    private $pengaduan;
    private $peminjaman;
    private $kegiatan;
    private $berita;
    private $layanan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->warga = $this->buatWarga('005', '004');
        $this->layanan = $this->buatLayanan();
        $this->permohonan = $this->buatPermohonan($this->warga, [], $this->layanan);

        $this->pengaduan = PengaduanMasyarakat::create([
            'nomor_pengaduan' => 'PJ-ADU-UJI-0001', 'user_id' => $this->warga->id, 'judul_pengaduan' => 'Lampu jalan mati di gang',
            'kategori' => 'Infrastruktur', 'isi_laporan' => 'Lampu jalan mati sudah seminggu dan gang menjadi gelap.',
            'lokasi_kejadian' => 'Gang Mawar RT 004 RW 005', 'latitude' => -6.1612, 'longitude' => 106.6307, 'status' => 'Diajukan',
        ]);

        $barang = BarangInventaris::create([
            'kode_barang' => 'BRG-UJI', 'nama_barang' => 'Tenda Kerucut', 'kategori' => 'Perlengkapan',
            'jumlah_total' => 4, 'jumlah_tersedia' => 4, 'kondisi' => 'Baik', 'dapat_dipinjam' => true,
        ]);
        $this->peminjaman = PeminjamanInventaris::create([
            'nomor_peminjaman' => 'PINJAM-UJI-0001', 'user_id' => $this->warga->id, 'barang_inventaris_id' => $barang->id,
            'jumlah_pinjam' => 1, 'tujuan_peminjaman' => 'Acara RT 004', 'tanggal_mulai' => now()->addDay()->toDateString(),
            'tanggal_selesai_rencana' => now()->addDays(2)->toDateString(), 'status' => 'Diajukan', 'kondisi_sebelum' => 'Baik',
        ]);

        $this->kegiatan = KegiatanMasyarakat::create([
            'kategori' => 'Kemasyarakatan', 'nama_kegiatan' => 'Posyandu Bulanan', 'slug' => 'posyandu-bulanan',
            'deskripsi' => 'Pemeriksaan kesehatan balita dan ibu hamil.', 'tanggal_kegiatan' => now()->addDays(5)->toDateString(),
            'waktu_mulai' => '08:00:00', 'waktu_selesai' => '11:00:00', 'lokasi' => 'Balai RW 005', 'penyelenggara' => 'Kader PKK',
            'is_publikasi' => true,
        ]);

        $this->berita = BeritaKelurahan::create([
            'judul' => 'Jadwal Layanan Libur Akhir Tahun', 'kategori' => 'Pengumuman', 'ringkasan' => 'Informasi jam layanan.',
            'konten' => '<p>Loket tutup pada tanggal merah.</p>', 'is_publikasi' => true, 'published_at' => now(),
        ]);
    }

    private function bukaSemua(array $rute): void
    {
        foreach ($rute as $nama => $param) {
            $this->get(route($nama, $param))->assertOk();
        }
    }

    public function test_halaman_warga(): void
    {
        $this->actingAs($this->warga)->withoutVite();

        $this->bukaSemua([
            'warga.dashboard' => [],
            'warga.permohonan.index' => [],
            'warga.permohonan.create' => [],
            'warga.permohonan.form' => [$this->layanan->slug],
            'warga.permohonan.show' => [$this->permohonan->nomor_tiket],
            'warga.permohonan.tanda-terima' => [$this->permohonan->nomor_tiket],
            'warga.pengaduan.index' => [],
            'warga.pengaduan.create' => [],
            'warga.pengaduan.show' => [$this->pengaduan->nomor_pengaduan],
            'warga.peminjaman.index' => [],
            'warga.peminjaman.katalog' => [],
            'warga.peminjaman.create' => [],
            'warga.peminjaman.show' => [$this->peminjaman->nomor_peminjaman],
            'warga.kegiatan.index' => [],
            'warga.kegiatan.show' => [$this->kegiatan->slug],
        ]);

        // Tanda terima peminjaman hanya terbuka setelah disetujui petugas
        $this->get(route('warga.peminjaman.tanda-terima', $this->peminjaman->nomor_peminjaman))
            ->assertRedirect(route('warga.peminjaman.show', $this->peminjaman->nomor_peminjaman));
        $this->peminjaman->update(['status' => 'Disetujui']);
        $this->get(route('warga.peminjaman.tanda-terima', $this->peminjaman->nomor_peminjaman))->assertOk();
    }

    public function test_halaman_petugas(): void
    {
        $this->actingAs($this->buatUser('petugas'))->withoutVite();

        $this->bukaSemua([
            'petugas.dashboard' => [],
            'petugas.permohonan.index' => [],
            'petugas.permohonan.show' => [$this->permohonan->nomor_tiket],
            'petugas.pengaduan.index' => [],
            'petugas.pengaduan.show' => [$this->pengaduan->nomor_pengaduan],
            'petugas.pengaduan.gis' => [],
            'petugas.peminjaman.index' => [],
            'petugas.peminjaman.show' => [$this->peminjaman->nomor_peminjaman],
            'petugas.peminjaman.inventaris' => [],
            'petugas.kegiatan.index' => [],
            'petugas.kegiatan.create' => [],
            'petugas.kegiatan.edit' => [$this->kegiatan->id],
        ]);
    }

    public function test_halaman_rt_rw_dan_lurah(): void
    {
        $this->withoutVite();

        $this->actingAs($this->buatKetuaRt('005', '004'));
        $this->bukaSemua([
            'rtrw.dashboard' => [],
            'rtrw.permohonan.index' => [],
            'rtrw.permohonan.show' => [$this->permohonan->nomor_tiket],
            'rtrw.pengaduan.index' => [],
            'rtrw.warga.index' => [],
        ]);

        $this->actingAs($this->buatKetuaRw('005'));
        $this->bukaSemua(['rtrw.dashboard' => [], 'rtrw.permohonan.index' => [], 'rtrw.warga.index' => []]);

        $this->actingAs($this->buatUser('lurah'));
        $this->bukaSemua([
            'lurah.dashboard' => [],
            'lurah.permohonan.index' => [],
            'lurah.permohonan.show' => [$this->permohonan->nomor_tiket],
        ]);
    }

    public function test_halaman_admin_dan_laporan(): void
    {
        $admin = $this->buatUser('admin');
        $this->actingAs($admin)->withoutVite();

        $this->bukaSemua([
            'admin.dashboard' => [],
            'admin.users.index' => [],
            'admin.users.create' => [],
            'admin.users.edit' => [$this->warga->id],
            'admin.layanan.index' => [],
            'admin.layanan.edit' => [$this->layanan->id],
            'admin.berita.index' => [],
            'admin.berita.create' => [],
            'admin.berita.edit' => [$this->berita->id],
            'admin.wilayah.index' => [],
            'admin.referensi.index' => [],
            'admin.pengaturan.index' => [],
            'admin.audit-log.index' => [],
            'admin.laporan.index' => [],
            'admin.laporan.permohonan' => [],
            'admin.laporan.permohonan.cetak' => [],
            'admin.laporan.pengaduan' => [],
            'admin.laporan.pengaduan.cetak' => [],
            'admin.laporan.peminjaman' => [],
            'admin.laporan.peminjaman.cetak' => [],
        ]);
    }

    public function test_halaman_portal_publik_dengan_data(): void
    {
        $this->withoutVite();

        foreach ([['home'], ['berita'], ['berita.detail', $this->berita->slug], ['pengumuman'], ['galeri'], ['ppid'], ['kontak'], ['layanan.index'], ['layanan.show', $this->layanan->slug]] as $rute) {
            $this->get(route(array_shift($rute), $rute))->assertOk();
        }

        $this->get(route('tracking', ['nomor_tiket' => $this->permohonan->nomor_tiket]))->assertOk()->assertSee($this->permohonan->nomor_tiket);
        $this->get(route('tracking', ['nomor_tiket' => $this->pengaduan->nomor_pengaduan]))->assertOk();
        $this->get(route('tracking', ['nomor_tiket' => $this->peminjaman->nomor_peminjaman]))->assertOk();
    }
}
