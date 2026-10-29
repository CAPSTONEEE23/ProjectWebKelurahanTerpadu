<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\JenisLayanan;
use App\Models\PeminjamanInventaris;
use App\Models\PengaduanMasyarakat;
use App\Models\PermohonanLayanan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $totalPermohonan = PermohonanLayanan::where('user_id', $userId)->count();
        $permohonanAktif = PermohonanLayanan::where('user_id', $userId)
            ->whereIn('status', ['Diajukan', 'Perlu Perbaikan', 'Diverifikasi', 'Diproses'])
            ->count();
        $permohonanSelesai = PermohonanLayanan::where('user_id', $userId)
            ->where('status', 'Selesai')
            ->count();

        $totalPengaduan = PengaduanMasyarakat::where('user_id', $userId)->count();
        $peminjamanAktif = PeminjamanInventaris::where('user_id', $userId)
            ->whereIn('status', ['Diajukan', 'Disetujui', 'Sedang Dipinjam'])
            ->count();

        $permohonanTerbaru = PermohonanLayanan::with(['jenisLayanan'])
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        $pengaduanTerbaru = PengaduanMasyarakat::where('user_id', $userId)
            ->latest()
            ->take(3)
            ->get();

        $peminjamanTerbaru = PeminjamanInventaris::with('barang')
            ->where('user_id', $userId)
            ->latest()
            ->take(3)
            ->get();

        $layananPopuler = JenisLayanan::where('is_aktif', true)->take(4)->get();

        return view('warga.dashboard', compact(
            'totalPermohonan',
            'permohonanAktif',
            'permohonanSelesai',
            'totalPengaduan',
            'peminjamanAktif',
            'permohonanTerbaru',
            'pengaduanTerbaru',
            'peminjamanTerbaru',
            'layananPopuler'
        ));
    }
}
