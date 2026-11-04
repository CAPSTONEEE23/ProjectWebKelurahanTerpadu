<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\BarangInventaris;
use App\Models\BeritaKelurahan;
use App\Models\JenisLayanan;
use App\Models\PeminjamanInventaris;
use App\Models\PengaduanMasyarakat;
use App\Models\PengaturanKelurahan;
use App\Models\PermohonanLayanan;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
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

        $pengaturan = PengaturanKelurahan::getAktif();

        return view('portal.home', compact('layananList', 'statistik', 'beritaTerbaru', 'pengaturan'));
    }

    /**
     * Halaman Profil Kelurahan (Tentang / Overview)
     */
    public function profil()
    {
        $pengaturan = PengaturanKelurahan::getAktif();
        return view('portal.profil', compact('pengaturan'));
    }

    /**
     * Halaman Visi & Misi Kelurahan
     */
    public function visiMisi()
    {
        return view('portal.profil.visi-misi');
    }

    /**
     * Halaman Struktur Organisasi
     */
    public function strukturOrganisasi()
    {
        $pengaturan = PengaturanKelurahan::getAktif();
        return view('portal.profil.struktur-organisasi', compact('pengaturan'));
    }

    /**
     * Halaman Tupoksi (Tugas Pokok dan Fungsi)
     */
    public function tupoksi()
    {
        return view('portal.profil.tupoksi');
    }

    /**
     * Halaman Program & Kegiatan
     */
    public function programKegiatan()
    {
        return view('portal.profil.program-kegiatan');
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
        $kategoriList = ['Pelayanan Publik', 'Kemasyarakatan', 'Kesehatan', 'Pembangunan'];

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
     * Halaman Galeri Kegiatan
     */
    public function galeri()
    {
        return view('portal.galeri');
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
        $query = trim($request->get('nomor_tiket', $request->get('keyword', '')));
        $hasilPermohonan = null;
        $hasilPengaduan = null;
        $hasilPeminjaman = null;

        if (!empty($query)) {
            // 1. Cek apakah nomor tiket permohonan surat
            $hasilPermohonan = PermohonanLayanan::with(['jenisLayanan', 'arsipSurat', 'riwayatStatus' => fn($q) => $q->latest()])
                ->where('nomor_tiket', $query)
                ->first();

            if ($hasilPermohonan && $hasilPermohonan->status === 'Selesai') {
                $hasilPermohonan->ensureArsipSurat();
            }

            if (!$hasilPermohonan) {
                // 2. Cek apakah nomor pengaduan warga
                $hasilPengaduan = PengaduanMasyarakat::with(['pelapor', 'tindakLanjut' => fn($q) => $q->latest()])
                    ->where('nomor_pengaduan', $query)
                    ->first();
            }

            if (!$hasilPermohonan && !$hasilPengaduan) {
                // 3. Cek apakah nomor tiket peminjaman inventaris
                $hasilPeminjaman = PeminjamanInventaris::with(['barang', 'warga'])
                    ->where('nomor_peminjaman', $query)
                    ->first();
            }
        }

        return view('portal.tracking', compact('query', 'hasilPermohonan', 'hasilPengaduan', 'hasilPeminjaman'));
    }
}
