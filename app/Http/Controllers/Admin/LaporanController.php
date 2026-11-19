<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BarangInventaris;
use App\Models\JenisLayanan;
use App\Models\PeminjamanInventaris;
use App\Models\PengaduanMasyarakat;
use App\Models\PengaturanKelurahan;
use App\Models\PermohonanLayanan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Dashboard Pusat Rekapitulasi & Laporan Eksekutif
     */
    public function index()
    {
        $pengaturan = PengaturanKelurahan::getAktif();

        $stats = [
            'total_surat' => PermohonanLayanan::count(),
            'surat_selesai' => PermohonanLayanan::where('status', 'Selesai')->count(),
            'surat_proses' => PermohonanLayanan::whereIn('status', PermohonanLayanan::STATUS_DALAM_PROSES)->count(),
            'surat_ditolak' => PermohonanLayanan::where('status', 'Ditolak')->count(),

            'total_pengaduan' => PengaduanMasyarakat::count(),
            'pengaduan_selesai' => PengaduanMasyarakat::where('status', 'Selesai')->count(),
            'pengaduan_proses' => PengaduanMasyarakat::whereIn('status', PengaduanMasyarakat::STATUS_DALAM_PROSES)->count(),

            'total_peminjaman' => PeminjamanInventaris::count(),
            'peminjaman_selesai' => PeminjamanInventaris::where('status', 'Dikembalikan')->count(),
            'peminjaman_aktif' => PeminjamanInventaris::whereIn('status', PeminjamanInventaris::STATUS_MENGIKAT_JADWAL)->count(),
        ];

        return view('admin.laporan.index', compact('stats', 'pengaturan'));
    }

    /**
     * Laporan Rekapitulasi Pelayanan Surat Warga
     */
    public function permohonan(Request $request)
    {
        $jenisLayanan = JenisLayanan::all();
        $query = PermohonanLayanan::with(['pemohon', 'jenisLayanan'])->latest();

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('jenis_layanan_id')) {
            $query->where('jenis_layanan_id', $request->jenis_layanan_id);
        }

        $permohonan = $query->paginate(15)->withQueryString();

        return view('admin.laporan.permohonan', compact('permohonan', 'jenisLayanan'));
    }

    /**
     * Cetak Lembar Rekapitulasi Pelayanan Surat (Siap Print / PDF)
     */
    public function cetakPermohonan(Request $request)
    {
        $pengaturan = PengaturanKelurahan::getAktif();
        $query = PermohonanLayanan::with(['pemohon', 'jenisLayanan'])->latest();

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('jenis_layanan_id')) {
            $query->where('jenis_layanan_id', $request->jenis_layanan_id);
        }

        $items = $query->get();

        $rekapStatus = [
            'Total' => $items->count(),
            'Selesai' => $items->where('status', 'Selesai')->count(),
            'Diproses' => $items->whereIn('status', PermohonanLayanan::STATUS_DALAM_PROSES)->count(),
            'Menunggu' => $items->where('status', 'Diajukan')->count(),
            'Ditolak' => $items->where('status', 'Ditolak')->count(),
        ];

        return view('admin.laporan.cetak-permohonan', compact('items', 'pengaturan', 'rekapStatus', 'request'));
    }

    /**
     * Laporan Rekapitulasi Pengaduan Masyarakat
     */
    public function pengaduan(Request $request)
    {
        $query = PengaduanMasyarakat::with(['pelapor', 'tindakLanjut'])->latest();

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $pengaduan = $query->paginate(15)->withQueryString();

        return view('admin.laporan.pengaduan', compact('pengaduan'));
    }

    /**
     * Cetak Rekapitulasi Pengaduan Masyarakat
     */
    public function cetakPengaduan(Request $request)
    {
        $pengaturan = PengaturanKelurahan::getAktif();
        $query = PengaduanMasyarakat::with(['pelapor', 'tindakLanjut'])->latest();

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $items = $query->get();

        $rekapStatus = [
            'Total' => $items->count(),
            'Selesai' => $items->where('status', 'Selesai')->count(),
            'Diproses' => $items->whereIn('status', PengaduanMasyarakat::STATUS_DALAM_PROSES)->count(),
            'Diajukan' => $items->where('status', 'Diajukan')->count(),
            'Ditolak' => $items->where('status', 'Ditolak')->count(),
        ];

        return view('admin.laporan.cetak-pengaduan', compact('items', 'pengaturan', 'rekapStatus', 'request'));
    }

    /**
     * Laporan Rekapitulasi Peminjaman Fasilitas & Inventaris
     */
    public function peminjaman(Request $request)
    {
        $barangList = BarangInventaris::all();
        $query = PeminjamanInventaris::with(['peminjam', 'barang'])->latest();

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_mulai', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_selesai_rencana', '<=', $request->end_date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('barang_id')) {
            $query->where('barang_inventaris_id', $request->barang_id);
        }

        $peminjaman = $query->paginate(15)->withQueryString();

        return view('admin.laporan.peminjaman', compact('peminjaman', 'barangList'));
    }

    /**
     * Cetak Rekapitulasi Peminjaman Fasilitas
     */
    public function cetakPeminjaman(Request $request)
    {
        $pengaturan = PengaturanKelurahan::getAktif();
        $query = PeminjamanInventaris::with(['peminjam', 'barang'])->latest();

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_mulai', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_selesai_rencana', '<=', $request->end_date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('barang_id')) {
            $query->where('barang_inventaris_id', $request->barang_id);
        }

        $items = $query->get();

        $rekapStatus = [
            'Total' => $items->count(),
            'Selesai' => $items->where('status', 'Dikembalikan')->count(),
            'Dipinjam' => $items->where('status', 'Sedang Dipinjam')->count(),
            'Disetujui' => $items->where('status', 'Disetujui')->count(),
            'Menunggu' => $items->where('status', 'Diajukan')->count(),
            'Ditolak' => $items->where('status', 'Ditolak')->count(),
        ];

        return view('admin.laporan.cetak-peminjaman', compact('items', 'pengaturan', 'rekapStatus', 'request'));
    }
}
