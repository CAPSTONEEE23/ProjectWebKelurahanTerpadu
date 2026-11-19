<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BarangInventaris;
use App\Models\BeritaKelurahan;
use App\Models\JenisLayanan;
use App\Models\PeminjamanInventaris;
use App\Models\PengaduanMasyarakat;
use App\Models\PermohonanLayanan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPengguna = User::count();
        $totalWarga = User::whereHas('role', fn($q) => $q->where('nama_role', 'warga'))->count();
        $totalPetugas = User::whereHas('role', fn($q) => $q->where('nama_role', 'petugas'))->count();
        $totalAdmin = User::whereHas('role', fn($q) => $q->where('nama_role', 'admin'))->count();

        $totalPermohonan = PermohonanLayanan::count();
        $permohonanMenunggu = PermohonanLayanan::whereIn('status', ['Diajukan', 'Perlu Perbaikan'])->count();
        $permohonanDiproses = PermohonanLayanan::whereIn('status', PermohonanLayanan::STATUS_DALAM_PROSES)->count();
        $permohonanSelesai = PermohonanLayanan::where('status', 'Selesai')->count();
        $permohonanDitolak = PermohonanLayanan::where('status', 'Ditolak')->count();

        $totalPengaduan = PengaduanMasyarakat::count();
        $pengaduanMasuk = PengaduanMasyarakat::whereIn('status', ['Diajukan', 'Diverifikasi'])->count();
        $pengaduanSelesai = PengaduanMasyarakat::where('status', 'Selesai')->count();

        $totalInventaris = BarangInventaris::count();
        $totalJenisLayanan = JenisLayanan::where('is_aktif', true)->count();

        $totalPeminjaman = PeminjamanInventaris::count();
        $peminjamanAktif = PeminjamanInventaris::whereIn('status', PeminjamanInventaris::STATUS_MENGIKAT_JADWAL)->count();
        $peminjamanSelesai = PeminjamanInventaris::where('status', 'Dikembalikan')->count();

        $totalBerita = BeritaKelurahan::count();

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

        return view('admin.dashboard', compact(
            'totalPengguna',
            'totalWarga',
            'totalPetugas',
            'totalAdmin',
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
            'permohonanTerbaru',
            'pengaduanTerbaru',
            'peminjamanTerbaru'
        ));
    }
}
