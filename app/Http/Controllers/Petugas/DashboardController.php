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
        $sedangDiproses = PermohonanLayanan::whereIn('status', ['Diverifikasi', 'Diproses'])->count();
        $permohonanSelesai = PermohonanLayanan::where('status', 'Selesai')->count();
        $totalPermohonan = PermohonanLayanan::count();
        $pengaduanBaru = PengaduanMasyarakat::whereIn('status', ['Diajukan', 'Diverifikasi'])->count();
        $totalPengaduan = PengaduanMasyarakat::count();
        $peminjamanAktif = PeminjamanInventaris::whereIn('status', ['Diajukan', 'Disetujui', 'Sedang Dipinjam'])->count();
        $totalPeminjaman = PeminjamanInventaris::count();

        $antreanPermohonan = PermohonanLayanan::with(['pemohon', 'jenisLayanan'])
            ->whereIn('status', ['Diajukan', 'Perlu Perbaikan', 'Diverifikasi', 'Diproses'])
            ->latest()
            ->take(8)
            ->get();

        $antreanPengaduan = PengaduanMasyarakat::with('pelapor')
            ->whereIn('status', ['Diajukan', 'Diverifikasi', 'Ditindaklanjuti'])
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
