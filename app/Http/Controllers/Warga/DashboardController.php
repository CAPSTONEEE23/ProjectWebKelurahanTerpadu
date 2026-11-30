<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\KegiatanMasyarakat;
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

        // Satu kueri pengelompokan per entitas, lalu dijumlahkan di PHP (bukan 9 kueri hitung terpisah).
        $perStatusPermohonan = PermohonanLayanan::where('user_id', $userId)->groupBy('status')->selectRaw('status, count(*) as total')->pluck('total', 'status');
        $perStatusPengaduan = PengaduanMasyarakat::where('user_id', $userId)->groupBy('status')->selectRaw('status, count(*) as total')->pluck('total', 'status');
        $perStatusPeminjaman = PeminjamanInventaris::where('user_id', $userId)->groupBy('status')->selectRaw('status, count(*) as total')->pluck('total', 'status');

        $jumlah = fn ($koleksi, array $status) => (int) collect($status)->sum(fn ($s) => $koleksi[$s] ?? 0);

        $totalPermohonan = (int) $perStatusPermohonan->sum();
        $permohonanAktif = $jumlah($perStatusPermohonan, array_merge(PermohonanLayanan::STATUS_ANTREAN_PETUGAS, ['Menunggu Persetujuan Lurah']));
        $permohonanRevisi = $jumlah($perStatusPermohonan, ['Perlu Perbaikan']);
        $permohonanSelesai = $jumlah($perStatusPermohonan, ['Selesai']);

        $totalPengaduan = (int) $perStatusPengaduan->sum();
        $pengaduanAktif = $totalPengaduan - $jumlah($perStatusPengaduan, ['Selesai', 'Ditolak']);

        $totalPeminjaman = (int) $perStatusPeminjaman->sum();
        $peminjamanAktif = $jumlah($perStatusPeminjaman, PeminjamanInventaris::STATUS_MENGIKAT_JADWAL);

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

        $kegiatanTerbaru = KegiatanMasyarakat::where('is_publikasi', true)
            ->orderByRaw('CASE WHEN tanggal_kegiatan >= ? THEN 0 ELSE 1 END', [now()->toDateString()])
            ->orderBy('tanggal_kegiatan', 'desc')
            ->take(4)
            ->get();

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
            'unreadNotifikasiCount',
            'kegiatanTerbaru'
        ));
    }
}
