<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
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
            ->whereIn('status', [
                'Diajukan',
                'Perlu Perbaikan',
                'Diverifikasi',
                'Menunggu Persetujuan Lurah',
                'Disetujui',
                'Diproses',
            ])
            ->count();
        $permohonanRevisi = PermohonanLayanan::where('user_id', $userId)
            ->where('status', 'Perlu Perbaikan')
            ->count();
        $permohonanSelesai = PermohonanLayanan::where('user_id', $userId)
            ->where('status', 'Selesai')
            ->count();

        $totalPengaduan = PengaduanMasyarakat::where('user_id', $userId)->count();
        $pengaduanAktif = PengaduanMasyarakat::where('user_id', $userId)
            ->whereNotIn('status', ['Selesai', 'Ditolak'])
            ->count();

        $totalPeminjaman = PeminjamanInventaris::where('user_id', $userId)->count();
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

        $notifikasiTerbaru = Notifikasi::where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        $unreadNotifikasiCount = Notifikasi::where('user_id', $userId)
            ->where('is_dibaca', false)
            ->count();

        return view('warga.dashboard', compact(
            'totalPermohonan',
            'permohonanAktif',
            'permohonanRevisi',
            'permohonanSelesai',
            'totalPengaduan',
            'pengaduanAktif',
            'totalPeminjaman',
            'peminjamanAktif',
            'permohonanTerbaru',
            'pengaduanTerbaru',
            'peminjamanTerbaru',
            'notifikasiTerbaru',
            'unreadNotifikasiCount'
        ));
    }
}
