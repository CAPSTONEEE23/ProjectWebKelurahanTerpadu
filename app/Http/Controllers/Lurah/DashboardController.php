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
     * Menampilkan antrean persetujuan Lurah, analitik tren kinerja pelayanan 6 bulan terakhir,
     * rasio penyelesaian kelurahan, dan distribusi jenis layanan.
     */
    public function index()
    {
        $totalPermohonan = PermohonanLayanan::count();
        $suratSelesai = PermohonanLayanan::where('status', 'Selesai')->count();
        $totalPengaduan = PengaduanMasyarakat::count();
        $pengaduanSelesai = PengaduanMasyarakat::where('status', 'Selesai')->count();
        $totalPeminjaman = PeminjamanInventaris::count();
        $peminjamanSelesai = PeminjamanInventaris::where('status', 'Dikembalikan')->count();

        $stats = [
            'menunggu_lurah'    => PermohonanLayanan::where('status', 'Menunggu Persetujuan Lurah')->count(),
            'total_permohonan'  => $totalPermohonan,
            'surat_selesai'     => $suratSelesai,
            'surat_disetujui'   => PermohonanLayanan::whereIn('status', ['Disetujui', 'Diproses', 'Selesai'])->count(),

            'total_pengaduan'   => $totalPengaduan,
            'pengaduan_aktif'   => PengaduanMasyarakat::whereIn('status', ['Diajukan', ...PengaduanMasyarakat::STATUS_DALAM_PROSES])->count(),
            'pengaduan_selesai' => $pengaduanSelesai,

            'total_peminjaman'  => $totalPeminjaman,
            'peminjaman_aktif'  => PeminjamanInventaris::whereIn('status', PeminjamanInventaris::STATUS_MENGIKAT_JADWAL)->count(),

            'kegiatan_publik'   => KegiatanMasyarakat::where('is_publikasi', true)->count(),
        ];

        // Antrean berkas yang butuh persetujuan Lurah segera
        $antreanPersetujuan = PermohonanLayanan::with(['pemohon', 'jenisLayanan', 'petugas'])
            ->where('status', 'Menunggu Persetujuan Lurah')
            ->oldest()
            ->take(6)
            ->get();

        // Pengaduan terbaru untuk pantauan eksekutif
        $pengaduanTerbaru = PengaduanMasyarakat::with('pelapor')
            ->latest()
            ->take(5)
            ->get();

        // Distribusi permohonan per jenis layanan (Top 5)
        $rekapLayanan = PermohonanLayanan::select('jenis_layanan_id', DB::raw('count(*) as total'))
            ->with('jenisLayanan:id,nama_layanan,kode_layanan,perlu_persetujuan_lurah')
            ->groupBy('jenis_layanan_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Analitik Tren Layanan 6 Bulan Terakhir (kompatibel MySQL & SQLite)
        $awalRentang = now()->startOfMonth()->subMonths(5);
        $bulanMap = [];
        for ($i = 5; $i >= 0; $i--) {
            $tgl = now()->startOfMonth()->subMonths($i);
            $kunci = $tgl->format('Y-m');
            $bulanMap[$kunci] = [
                'label'       => $tgl->translatedFormat('M'),
                'bulan_penuh' => $tgl->translatedFormat('F Y'),
                'permohonan'  => 0,
                'pengaduan'   => 0,
                'peminjaman'  => 0,
            ];
        }

        PermohonanLayanan::where('created_at', '>=', $awalRentang)
            ->pluck('created_at')
            ->each(function ($dt) use (&$bulanMap) {
                $k = $dt->format('Y-m');
                if (isset($bulanMap[$k])) {
                    $bulanMap[$k]['permohonan']++;
                }
            });

        PengaduanMasyarakat::where('created_at', '>=', $awalRentang)
            ->pluck('created_at')
            ->each(function ($dt) use (&$bulanMap) {
                $k = $dt->format('Y-m');
                if (isset($bulanMap[$k])) {
                    $bulanMap[$k]['pengaduan']++;
                }
            });

        PeminjamanInventaris::where('created_at', '>=', $awalRentang)
            ->pluck('created_at')
            ->each(function ($dt) use (&$bulanMap) {
                $k = $dt->format('Y-m');
                if (isset($bulanMap[$k])) {
                    $bulanMap[$k]['peminjaman']++;
                }
            });

        $trenBulanan = array_values($bulanMap);

        // Rasio Penyelesaian Kinerja Kelurahan
        $totalSemua = $totalPermohonan + $totalPengaduan + $totalPeminjaman;
        $totalSelesai = $suratSelesai + $pengaduanSelesai + $peminjamanSelesai;
        // Ditolak dan dibatalkan pemohon sama-sama final (bukan "berjalan"), tetapi dihitung terpisah:
        // pembatalan adalah keputusan warga sendiri, bukan penolakan oleh kelurahan.
        $totalDitolak = PermohonanLayanan::where('status', 'Ditolak')->count()
            + PengaduanMasyarakat::where('status', 'Ditolak')->count()
            + PeminjamanInventaris::where('status', 'Ditolak')->count();
        $totalDibatalkan = PermohonanLayanan::where('status', 'Dibatalkan')->count()
            + PeminjamanInventaris::where('status', 'Dibatalkan')->count();
        $ringkasanKinerja = [
            'total'          => $totalSemua,
            'selesai'        => $totalSelesai,
            'ditolak'        => $totalDitolak,
            'dibatalkan'     => $totalDibatalkan,
            'berjalan'       => max(0, $totalSemua - $totalSelesai - $totalDitolak - $totalDibatalkan),
            'persen_selesai' => $totalSemua > 0 ? (int) round(($totalSelesai / $totalSemua) * 100) : 0,
        ];

        return view('lurah.dashboard', compact(
            'stats',
            'antreanPersetujuan',
            'pengaduanTerbaru',
            'rekapLayanan',
            'trenBulanan',
            'ringkasanKinerja'
        ));
    }
}
