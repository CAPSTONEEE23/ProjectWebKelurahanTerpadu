<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\BarangInventaris;
use App\Models\BeritaKelurahan;
use App\Models\KategoriBerita;
use App\Models\JenisLayanan;
use App\Models\PeminjamanInventaris;
use App\Models\PengaduanMasyarakat;
use App\Models\PengaturanKelurahan;
use App\Models\PermohonanLayanan;
use App\Models\User;
use App\Models\WilayahRt;
use App\Models\WilayahRw;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Helper untuk data statistik wilayah & pengaturan kelurahan
     */
    protected function getProfilContext(): array
    {
        $pengaturan = PengaturanKelurahan::getAktif();
        $totalRw = WilayahRw::where('is_aktif', true)->count();
        $totalRt = WilayahRt::where('is_aktif', true)->count();

        return compact('pengaturan', 'totalRw', 'totalRt');
    }
    /**
     * Halaman Beranda / Portal Publik Kelurahan Poris Jaya
     */
    public function index()
    {
        $layananList = JenisLayanan::with('syarat')
            ->where('is_aktif', true)
            ->get();

        $statistik = [
            'total_layanan' => $layananList->count(),
            'permohonan_selesai' => PermohonanLayanan::where('status', 'Selesai')->count(),
            'pengaduan_selesai' => PengaduanMasyarakat::where('status', 'Selesai')->count(),
            'warga_terdaftar' => User::whereHas('role', fn($q) => $q->where('nama_role', 'warga'))->count(),
        ];

        $beritaTerbaru = BeritaKelurahan::where('is_publikasi', true)
            ->where('kategori', '!=', 'Pengumuman')
            ->latest('published_at')
            ->take(6)
            ->get();

        $pengumumanTerbaru = BeritaKelurahan::where('is_publikasi', true)
            ->where('kategori', 'Pengumuman')
            ->latest('published_at')
            ->take(3)
            ->get();

        $totalRw = WilayahRw::where('is_aktif', true)->count();
        $totalRt = WilayahRt::where('is_aktif', true)->count();
        $pengaturan = PengaturanKelurahan::getAktif();

        return view('portal.home', compact(
            'layananList',
            'statistik',
            'beritaTerbaru',
            'pengumumanTerbaru',
            'totalRw',
            'totalRt',
            'pengaturan'
        ));
    }

    /**
     * Halaman Profil Kelurahan (Tentang / Overview)
     */
    public function profil()
    {
        return view('portal.profil', $this->getProfilContext());
    }

    /**
     * Halaman Visi & Misi Kelurahan
     */
    public function visiMisi()
    {
        return view('portal.profil.visi-misi', $this->getProfilContext());
    }

    /**
     * Halaman Struktur Organisasi
     */
    public function strukturOrganisasi()
    {
        return view('portal.profil.struktur-organisasi', $this->getProfilContext());
    }

    /**
     * Halaman Tupoksi (Tugas Pokok dan Fungsi)
     */
    public function tupoksi()
    {
        return view('portal.profil.tupoksi', $this->getProfilContext());
    }

    /**
     * Halaman Program & Kegiatan
     */
    public function programKegiatan()
    {
        return view('portal.profil.program-kegiatan', $this->getProfilContext());
    }

    /**
     * Halaman Berita Kelurahan (Daftar Dinamis)
     */
    public function berita(Request $request)
    {
        $query = BeritaKelurahan::where('is_publikasi', true)->latest('published_at');

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $beritaList = $query->paginate(6)->withQueryString();
        // Daftar filter mengikuti kategori berita yang dikelola admin (cadangan bila tabel master kosong).
        $kategoriList = KategoriBerita::where('is_aktif', true)->orderBy('nama_kategori')->pluck('nama_kategori')->all()
            ?: ['Pelayanan Publik', 'Kemasyarakatan', 'Kesehatan', 'Pembangunan'];

        return view('portal.berita', compact('beritaList', 'kategoriList'));
    }

    /**
     * Detail Berita Kelurahan
     */
    public function beritaDetail($slug)
    {
        $berita = BeritaKelurahan::where('slug', $slug)
            ->where('is_publikasi', true)
            ->firstOrFail();

        $berita->increment('dilihat');

        $beritaTerkait = BeritaKelurahan::where('is_publikasi', true)
            ->where('id', '!=', $berita->id)
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('portal.berita-detail', compact('berita', 'beritaTerkait'));
    }

    /**
     * Halaman Pengumuman
     */
    public function pengumuman()
    {
        $pengumumanList = BeritaKelurahan::where('is_publikasi', true)
            ->where('kategori', 'Pengumuman')
            ->latest('published_at')
            ->paginate(6);

        return view('portal.pengumuman', compact('pengumumanList'));
    }

    /**
     * Halaman Galeri Kegiatan (Foto & Video Dokumentasi)
     */
    public function galeri(Request $request)
    {
        $tab = $request->get('tab', 'foto');
        return view('portal.galeri', compact('tab'));
    }

    /**
     * Halaman PPID (Pejabat Pengelola Informasi dan Dokumentasi)
     */
    public function ppid()
    {
        $pengaturan = PengaturanKelurahan::getAktif();
        return view('portal.ppid', compact('pengaturan'));
    }

    /**
     * Halaman Kontak & Lokasi
     */
    public function kontak()
    {
        $pengaturan = PengaturanKelurahan::getAktif();
        return view('portal.kontak', compact('pengaturan'));
    }

    /**
     * Pelacakan Tiket Layanan atau Pengaduan
     */
    public function tracking(Request $request)
    {
        // Nomor tiket selalu huruf besar; ketikan "pj-srv-..." tetap ditemukan.
        $query = mb_strtoupper(trim((string) $request->get('nomor_tiket', $request->get('keyword', ''))));
        $hasilPermohonan = null;
        $hasilPengaduan = null;
        $hasilPeminjaman = null;

        if (!empty($query)) {
            // 1. Cek apakah nomor tiket permohonan surat
            $hasilPermohonan = PermohonanLayanan::with(['jenisLayanan', 'arsipSurat', 'riwayatStatus' => fn($q) => $q->latest()])
                ->where('nomor_tiket', $query)
                ->first();

            if (!$hasilPermohonan) {
                // 2. Cek apakah nomor pengaduan warga
                $hasilPengaduan = PengaduanMasyarakat::with(['tindakLanjut' => fn($q) => $q->latest()])
                    ->where('nomor_pengaduan', $query)
                    ->first();
            }

            if (!$hasilPermohonan && !$hasilPengaduan) {
                // 3. Cek apakah nomor tiket peminjaman inventaris
                $hasilPeminjaman = PeminjamanInventaris::with('barang')
                    ->where('nomor_peminjaman', $query)
                    ->first();
            }
        }

        return view('portal.tracking', compact('query', 'hasilPermohonan', 'hasilPengaduan', 'hasilPeminjaman'));
    }
}
