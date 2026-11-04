<?php

namespace App\Http\Controllers\Lurah;

use App\Http\Controllers\Controller;
use App\Models\KegiatanMasyarakat;
use App\Models\PeminjamanInventaris;
use App\Models\PengaduanMasyarakat;
use App\Models\PermohonanLayanan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Dashboard Eksekutif Lurah Poris Jaya.
     * Menampilkan ringkasan pelayanan surat, pengaduan masyarakat, peminjaman fasilitas,
     * serta antrean permohonan yang membutuhkan persetujuan (approval) Lurah.
     */
    public function index()
    {
        $stats = [
            // Statistik Pelayanan Administrasi
            'menunggu_lurah'    => PermohonanLayanan::where('status', 'Menunggu Persetujuan Lurah')->count(),
            'total_permohonan'  => PermohonanLayanan::count(),
            'surat_selesai'     => PermohonanLayanan::where('status', 'Selesai')->count(),
            'surat_disetujui'   => PermohonanLayanan::whereIn('status', ['Disetujui', 'Diproses', 'Selesai'])->count(),

            // Statistik Pengaduan Masyarakat
            'total_pengaduan'   => PengaduanMasyarakat::count(),
            'pengaduan_aktif'   => PengaduanMasyarakat::whereIn('status', ['Diajukan', 'Diverifikasi', 'Ditindaklanjuti', 'Diteruskan ke Instansi Terkait'])->count(),
            'pengaduan_selesai' => PengaduanMasyarakat::where('status', 'Selesai')->count(),

            // Statistik Peminjaman Fasilitas
            'total_peminjaman'  => PeminjamanInventaris::count(),
            'peminjaman_aktif'  => PeminjamanInventaris::whereIn('status', ['Diajukan', 'Disetujui', 'Sedang Dipinjam'])->count(),

            // Kegiatan Masyarakat
            'kegiatan_publik'   => KegiatanMasyarakat::where('is_publikasi', true)->count(),
        ];

        // Antrean berkas yang butuh persetujuan Lurah segera
        $antreanPersetujuan = PermohonanLayanan::with(['pemohon', 'jenisLayanan', 'petugas'])
            ->where('status', 'Menunggu Persetujuan Lurah')
            ->oldest()
            ->take(8)
            ->get();

        // Pengaduan terbaru untuk pantauan eksekutif
        $pengaduanTerbaru = PengaduanMasyarakat::with('pelapor')
            ->latest()
            ->take(5)
            ->get();

        // Distribusi permohonan per jenis layanan
        $rekapLayanan = PermohonanLayanan::select('jenis_layanan_id', DB::raw('count(*) as total'))
            ->with('jenisLayanan:id,nama_layanan,kode_layanan,perlu_persetujuan_lurah')
            ->groupBy('jenis_layanan_id')
            ->orderByDesc('total')
            ->get();

        return view('lurah.dashboard', compact(
            'stats', 'antreanPersetujuan', 'pengaduanTerbaru', 'rekapLayanan'
        ));
    }
}
