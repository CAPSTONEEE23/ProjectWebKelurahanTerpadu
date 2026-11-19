<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\PeminjamanInventaris;
use App\Models\PengaduanMasyarakat;
use App\Models\PermohonanLayanan;

class DashboardController extends Controller
{
    public function index()
    {
        $perluDiperiksa = PermohonanLayanan::where('status', 'Diajukan')->count();
        $sedangDiproses = PermohonanLayanan::whereIn('status', PermohonanLayanan::STATUS_DALAM_PROSES)->count();
        $permohonanSelesai = PermohonanLayanan::where('status', 'Selesai')->count();
        $totalPermohonan = PermohonanLayanan::count();
        $pengaduanBaru = PengaduanMasyarakat::whereIn('status', ['Diajukan', 'Diverifikasi'])->count();
        $totalPengaduan = PengaduanMasyarakat::count();
        $peminjamanAktif = PeminjamanInventaris::whereIn('status', PeminjamanInventaris::STATUS_MENGIKAT_JADWAL)->count();
        $totalPeminjaman = PeminjamanInventaris::count();

        $antreanPermohonan = PermohonanLayanan::with(['pemohon', 'jenisLayanan'])
            ->whereIn('status', PermohonanLayanan::STATUS_ANTREAN_PETUGAS)
            ->latest()
            ->take(8)
            ->get();

        $antreanPengaduan = PengaduanMasyarakat::with('pelapor')
            ->whereIn('status', ['Diajukan', ...PengaduanMasyarakat::STATUS_DALAM_PROSES])
            ->latest()
            ->take(6)
            ->get();

        $antreanPeminjaman = PeminjamanInventaris::with(['peminjam', 'barang'])
            ->whereIn('status', ['Diajukan', 'Disetujui', 'Sedang Dipinjam'])
            ->latest()
            ->take(6)
            ->get();

        return view('petugas.dashboard', compact(
            'perluDiperiksa',
            'sedangDiproses',
            'permohonanSelesai',
            'totalPermohonan',
            'pengaduanBaru',
            'totalPengaduan',
            'peminjamanAktif',
            'totalPeminjaman',
            'antreanPermohonan',
            'antreanPengaduan',
            'antreanPeminjaman'
        ));
    }
}
