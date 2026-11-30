<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BarangInventaris;
use App\Models\BeritaKelurahan;
use App\Models\JenisLayanan;
use App\Models\PeminjamanInventaris;
use App\Models\PengaduanMasyarakat;
use App\Models\PermohonanLayanan;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPengguna = User::count();
        $totalWarga    = User::whereHas('role', fn ($q) => $q->where('nama_role', 'warga'))->count();
        $totalPetugas  = User::whereHas('role', fn ($q) => $q->where('nama_role', 'petugas'))->count();
        $totalRtRw     = User::whereHas('role', fn ($q) => $q->whereIn('nama_role', ['rt', 'rw', 'rt_rw']))->count();
        $totalLurah    = User::whereHas('role', fn ($q) => $q->where('nama_role', 'lurah'))->count();
        $totalAdmin    = User::whereHas('role', fn ($q) => $q->where('nama_role', 'admin'))->count();
        $penggunaAktif = User::where('is_aktif', true)->count();

        $totalPermohonan    = PermohonanLayanan::count();
        $permohonanMenunggu = PermohonanLayanan::whereIn('status', ['Diajukan', 'Perlu Perbaikan'])->count();
        $permohonanDiproses = PermohonanLayanan::whereIn('status', PermohonanLayanan::STATUS_DALAM_PROSES)->count();
        $permohonanSelesai  = PermohonanLayanan::where('status', 'Selesai')->count();
        $permohonanDitolak  = PermohonanLayanan::where('status', 'Ditolak')->count();

        $totalPengaduan   = PengaduanMasyarakat::count();
        $pengaduanMasuk   = PengaduanMasyarakat::whereIn('status', ['Diajukan', 'Diverifikasi'])->count();
        $pengaduanSelesai = PengaduanMasyarakat::where('status', 'Selesai')->count();

        $totalInventaris   = BarangInventaris::count();
        $totalJenisLayanan = JenisLayanan::where('is_aktif', true)->count();

        $totalPeminjaman   = PeminjamanInventaris::count();
        $peminjamanAktif   = PeminjamanInventaris::whereIn('status', PeminjamanInventaris::STATUS_MENGIKAT_JADWAL)->count();
        $peminjamanSelesai = PeminjamanInventaris::where('status', 'Dikembalikan')->count();

        $totalBerita = BeritaKelurahan::count();

        // Tren 6 bulan terakhir lintas modul (dikelompokkan di PHP agar aman di MySQL & SQLite)
        $awalPeriode = Carbon::now()->startOfMonth()->subMonths(5);

        $grupPermohonan = PermohonanLayanan::where('created_at', '>=', $awalPeriode)
            ->pluck('created_at')
            ->groupBy(fn ($dt) => Carbon::parse($dt)->format('Y-m'))
            ->map->count();

        $grupPengaduan = PengaduanMasyarakat::where('created_at', '>=', $awalPeriode)
            ->pluck('created_at')
            ->groupBy(fn ($dt) => Carbon::parse($dt)->format('Y-m'))
            ->map->count();

        $grupPeminjaman = PeminjamanInventaris::where('created_at', '>=', $awalPeriode)
            ->pluck('created_at')
            ->groupBy(fn ($dt) => Carbon::parse($dt)->format('Y-m'))
            ->map->count();

        $trenBulanan = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = Carbon::now()->startOfMonth()->subMonths($i);
            $kunci = $bulan->format('Y-m');
            $trenBulanan[] = [
                'kunci'       => $kunci,
                'label'       => $bulan->translatedFormat('M'),
                'bulan_penuh' => $bulan->translatedFormat('F Y'),
                'permohonan'  => (int) ($grupPermohonan[$kunci] ?? 0),
                'pengaduan'   => (int) ($grupPengaduan[$kunci] ?? 0),
                'peminjaman'  => (int) ($grupPeminjaman[$kunci] ?? 0),
            ];
        }

        $komposisiPeran = [
            ['label' => 'Warga',          'jumlah' => $totalWarga,   'warna' => 'bg-[#0a2647]'],
            ['label' => 'Pengurus RT/RW', 'jumlah' => $totalRtRw,    'warna' => 'bg-[#b58942]'],
            ['label' => 'Petugas',        'jumlah' => $totalPetugas, 'warna' => 'bg-blue-600'],
            ['label' => 'Lurah',          'jumlah' => $totalLurah,   'warna' => 'bg-emerald-600'],
            ['label' => 'Administrator',  'jumlah' => $totalAdmin,   'warna' => 'bg-slate-600'],
        ];

        // Distribusi jenis layanan surat untuk Donut Chart (maks 5 segmen agar rapi)
        $rekapSurat = PermohonanLayanan::selectRaw('jenis_layanan_id, COUNT(*) as total')
            ->groupBy('jenis_layanan_id')
            ->orderByDesc('total')
            ->with('jenisLayanan')
            ->get();

        $totalDistribusiLayanan = (int) $rekapSurat->sum('total');
        $paletDonut = ['#0a2647', '#b58942', '#2563eb', '#059669', '#64748b'];
        $distribusiLayanan = [];

        if ($rekapSurat->count() <= 5) {
            foreach ($rekapSurat->values() as $idx => $row) {
                $jumlah = (int) $row->total;
                $distribusiLayanan[] = [
                    'label'  => $row->jenisLayanan->nama_layanan ?? 'Lainnya',
                    'jumlah' => $jumlah,
                    'persen' => $totalDistribusiLayanan > 0 ? round(($jumlah / $totalDistribusiLayanan) * 100, 1) : 0,
                    'warna'  => $paletDonut[$idx % count($paletDonut)],
                ];
            }
        } else {
            foreach ($rekapSurat->take(4)->values() as $idx => $row) {
                $jumlah = (int) $row->total;
                $distribusiLayanan[] = [
                    'label'  => $row->jenisLayanan->nama_layanan ?? 'Lainnya',
                    'jumlah' => $jumlah,
                    'persen' => $totalDistribusiLayanan > 0 ? round(($jumlah / $totalDistribusiLayanan) * 100, 1) : 0,
                    'warna'  => $paletDonut[$idx],
                ];
            }
            $sisaLainnya = (int) $rekapSurat->slice(4)->sum('total');
            if ($sisaLainnya > 0) {
                $distribusiLayanan[] = [
                    'label'  => 'Layanan Lainnya',
                    'jumlah' => $sisaLainnya,
                    'persen' => $totalDistribusiLayanan > 0 ? round(($sisaLainnya / $totalDistribusiLayanan) * 100, 1) : 0,
                    'warna'  => $paletDonut[4],
                ];
            }
        }

        $permohonanTerbaru = PermohonanLayanan::with(['pemohon', 'jenisLayanan'])
            ->latest()
            ->take(5)
            ->get();

        $pengaduanTerbaru = PengaduanMasyarakat::with('pelapor')
            ->latest()
            ->take(5)
            ->get();

        $peminjamanTerbaru = PeminjamanInventaris::with(['peminjam', 'barang'])
            ->latest()
            ->take(5)
            ->get();

        $auditTerbaru = AuditLog::with('user')
            ->latest()
            ->take(4)
            ->get();

        return view('admin.dashboard', compact(
            'totalPengguna',
            'totalWarga',
            'totalPetugas',
            'totalRtRw',
            'totalLurah',
            'totalAdmin',
            'penggunaAktif',
            'totalPermohonan',
            'permohonanMenunggu',
            'permohonanDiproses',
            'permohonanSelesai',
            'permohonanDitolak',
            'totalPengaduan',
            'pengaduanMasuk',
            'pengaduanSelesai',
            'totalInventaris',
            'totalJenisLayanan',
            'totalPeminjaman',
            'peminjamanAktif',
            'peminjamanSelesai',
            'totalBerita',
            'trenBulanan',
            'komposisiPeran',
            'distribusiLayanan',
            'totalDistribusiLayanan',
            'permohonanTerbaru',
            'pengaduanTerbaru',
            'peminjamanTerbaru',
            'auditTerbaru'
        ));
    }
}
