<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\KegiatanMasyarakat;
use App\Models\PeminjamanInventaris;
use App\Models\PengaduanMasyarakat;
use App\Models\PermohonanLayanan;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ringkasan KPI Operasional Loket
        $perluDiperiksa = PermohonanLayanan::where('status', 'Diajukan')->count();
        $sedangDiproses = PermohonanLayanan::whereIn('status', PermohonanLayanan::STATUS_DALAM_PROSES)->count();
        $permohonanSelesai = PermohonanLayanan::where('status', 'Selesai')->count();
        $totalPermohonan = PermohonanLayanan::count();

        $pengaduanBaru = PengaduanMasyarakat::whereIn('status', ['Diajukan', 'Diverifikasi'])->count();
        $totalPengaduan = PengaduanMasyarakat::count();

        $peminjamanAktif = PeminjamanInventaris::whereIn('status', PeminjamanInventaris::STATUS_MENGIKAT_JADWAL)->count();
        $totalPeminjaman = PeminjamanInventaris::count();

        // 2. Total & Daftar Antrean Prioritas (maks. 6 item per tab agar ringkas & langsung aksi)
        $queryAntreanPermohonan = PermohonanLayanan::whereIn('status', PermohonanLayanan::STATUS_ANTREAN_PETUGAS);
        $totalAntreanPermohonan = (clone $queryAntreanPermohonan)->count();
        $antreanPermohonan = (clone $queryAntreanPermohonan)
            ->with(['pemohon', 'jenisLayanan'])
            ->latest()
            ->take(6)
            ->get();

        $queryAntreanPengaduan = PengaduanMasyarakat::whereIn('status', ['Diajukan', ...PengaduanMasyarakat::STATUS_DALAM_PROSES]);
        $totalAntreanPengaduan = (clone $queryAntreanPengaduan)->count();
        $antreanPengaduan = (clone $queryAntreanPengaduan)
            ->with('pelapor')
            ->latest()
            ->take(6)
            ->get();

        $queryAntreanPeminjaman = PeminjamanInventaris::whereIn('status', PeminjamanInventaris::STATUS_MENGIKAT_JADWAL);
        $totalAntreanPeminjaman = (clone $queryAntreanPeminjaman)->count();
        $antreanPeminjaman = (clone $queryAntreanPeminjaman)
            ->with(['peminjam', 'barang'])
            ->latest()
            ->take(6)
            ->get();

        // 3. Agenda Kegiatan Masyarakat Terdekat (utamakan yang akan datang)
        $kegiatanMendatang = KegiatanMasyarakat::whereDate('tanggal_kegiatan', '>=', now()->toDateString())
            ->orderBy('tanggal_kegiatan')
            ->take(4)
            ->get();

        if ($kegiatanMendatang->count() < 4) {
            $sisa = 4 - $kegiatanMendatang->count();
            $kegiatanLampau = KegiatanMasyarakat::whereDate('tanggal_kegiatan', '<', now()->toDateString())
                ->orderByDesc('tanggal_kegiatan')
                ->take($sisa)
                ->get();
            $kegiatanTerdekat = $kegiatanMendatang->concat($kegiatanLampau);
        } else {
            $kegiatanTerdekat = $kegiatanMendatang;
        }

        return view('petugas.dashboard', compact(
            'perluDiperiksa',
            'sedangDiproses',
            'permohonanSelesai',
            'totalPermohonan',
            'pengaduanBaru',
            'totalPengaduan',
            'peminjamanAktif',
            'totalPeminjaman',
            'totalAntreanPermohonan',
            'totalAntreanPengaduan',
            'totalAntreanPeminjaman',
            'antreanPermohonan',
            'antreanPengaduan',
            'antreanPeminjaman',
            'kegiatanTerdekat'
        ));
    }
}
