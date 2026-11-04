<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\KegiatanMasyarakat;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    /**
     * Tampilan daftar agenda kegiatan masyarakat terpublikasi untuk warga.
     */
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'semua'); // 'mendatang', 'lampau', 'semua'
        $search = trim($request->query('q', ''));

        $query = KegiatanMasyarakat::where('is_publikasi', true);

        if ($filter === 'mendatang') {
            $query->where('tanggal_kegiatan', '>=', now()->toDateString())->orderBy('tanggal_kegiatan', 'asc');
        } elseif ($filter === 'lampau') {
            $query->where('tanggal_kegiatan', '<', now()->toDateString())->orderBy('tanggal_kegiatan', 'desc');
        } else {
            $query->orderBy('tanggal_kegiatan', 'desc');
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_kegiatan', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%")
                  ->orWhere('penyelenggara', 'like', "%{$search}%");
            });
        }

        $kegiatanList = $query->paginate(9)->withQueryString();

        $countMendatang = KegiatanMasyarakat::where('is_publikasi', true)
            ->where('tanggal_kegiatan', '>=', now()->toDateString())
            ->count();

        return view('warga.kegiatan.index', compact('kegiatanList', 'filter', 'search', 'countMendatang'));
    }

    /**
     * Detail agenda kegiatan warga.
     */
    public function show(string $slug)
    {
        $kegiatan = KegiatanMasyarakat::where('slug', $slug)
            ->where('is_publikasi', true)
            ->firstOrFail();

        $kegiatanTerkait = KegiatanMasyarakat::where('is_publikasi', true)
            ->where('id', '!=', $kegiatan->id)
            ->orderBy('tanggal_kegiatan', 'desc')
            ->take(3)
            ->get();

        return view('warga.kegiatan.show', compact('kegiatan', 'kegiatanTerkait'));
    }
}
