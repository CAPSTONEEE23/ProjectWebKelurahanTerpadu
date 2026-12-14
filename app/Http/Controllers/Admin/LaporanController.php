<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BarangInventaris;
use App\Models\JenisLayanan;
use App\Models\KategoriPengaduan;
use App\Models\PeminjamanInventaris;
use App\Models\PengaduanMasyarakat;
use App\Models\PengaturanKelurahan;
use App\Models\PermohonanLayanan;
use App\Support\Samarkan;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    /**
     * Dashboard Pusat Rekapitulasi & Laporan Eksekutif
     */
    public function index()
    {
        $pengaturan = PengaturanKelurahan::getAktif();

        $stats = [
            'total_surat'   => PermohonanLayanan::count(),
            'surat_selesai' => PermohonanLayanan::where('status', 'Selesai')->count(),
            'surat_proses'  => PermohonanLayanan::whereIn('status', PermohonanLayanan::STATUS_DALAM_PROSES)->count(),
            'surat_ditolak' => PermohonanLayanan::where('status', 'Ditolak')->count(),

            'total_pengaduan'   => PengaduanMasyarakat::count(),
            'pengaduan_selesai' => PengaduanMasyarakat::where('status', 'Selesai')->count(),
            'pengaduan_proses'  => PengaduanMasyarakat::whereIn('status', PengaduanMasyarakat::STATUS_DALAM_PROSES)->count(),

            'total_peminjaman'   => PeminjamanInventaris::count(),
            'peminjaman_selesai' => PeminjamanInventaris::where('status', 'Dikembalikan')->count(),
            'peminjaman_aktif'   => PeminjamanInventaris::whereIn('status', PeminjamanInventaris::STATUS_MENGIKAT_JADWAL)->count(),
        ];

        return view('admin.laporan.index', compact('stats', 'pengaturan'));
    }

    /**
     * Laporan Rekapitulasi Pelayanan Surat Warga
     */
    public function permohonan(Request $request)
    {
        $jenisLayanan = JenisLayanan::orderBy('nama_layanan')->get();

        $allowedSorts = ['nomor_tiket', 'created_at', 'status'];
        $sort         = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'created_at';
        $dir          = $request->query('dir') === 'asc' ? 'asc' : 'desc';

        $query = PermohonanLayanan::with(['pemohon', 'jenisLayanan']);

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

        $query->orderBy($sort, $dir);

        $permohonan = $query->paginate(15)->withQueryString();

        return view('admin.laporan.permohonan', compact('permohonan', 'jenisLayanan', 'sort', 'dir'));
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
            'Total'    => $items->count(),
            'Selesai'  => $items->where('status', 'Selesai')->count(),
            'Diproses' => $items->whereIn('status', PermohonanLayanan::STATUS_DALAM_PROSES)->count(),
            'Menunggu' => $items->whereIn('status', ['Diajukan', 'Perlu Perbaikan'])->count(),
            'Ditolak'  => $items->where('status', 'Ditolak')->count(),
            'Dibatalkan' => $items->where('status', 'Dibatalkan')->count(),
        ];

        return view('admin.laporan.cetak-permohonan', compact('items', 'pengaturan', 'rekapStatus', 'request'));
    }

    /**
     * Laporan Rekapitulasi Pengaduan Masyarakat
     */
    public function pengaduan(Request $request)
    {
        $kategoriList = KategoriPengaduan::orderBy('nama_kategori')->pluck('nama_kategori');
        if ($kategoriList->isEmpty()) {
            $kategoriList = PengaduanMasyarakat::select('kategori')
                ->whereNotNull('kategori')
                ->distinct()
                ->orderBy('kategori')
                ->pluck('kategori');
        }

        $allowedSorts = ['nomor_pengaduan', 'judul_pengaduan', 'kategori', 'created_at', 'status'];
        $sort         = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'created_at';
        $dir          = $request->query('dir') === 'asc' ? 'asc' : 'desc';

        $query = PengaduanMasyarakat::with(['pelapor', 'tindakLanjut']);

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

        $query->orderBy($sort, $dir);

        $pengaduan = $query->paginate(15)->withQueryString();

        return view('admin.laporan.pengaduan', compact('pengaduan', 'kategoriList', 'sort', 'dir'));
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
            'Total'    => $items->count(),
            'Selesai'  => $items->where('status', 'Selesai')->count(),
            'Diproses' => $items->whereIn('status', PengaduanMasyarakat::STATUS_DALAM_PROSES)->count(),
            'Diajukan' => $items->where('status', 'Diajukan')->count(),
            'Ditolak'  => $items->where('status', 'Ditolak')->count(),
        ];

        return view('admin.laporan.cetak-pengaduan', compact('items', 'pengaturan', 'rekapStatus', 'request'));
    }

    /**
     * Laporan Rekapitulasi Peminjaman Fasilitas & Inventaris
     */
    public function peminjaman(Request $request)
    {
        $barangList = BarangInventaris::orderBy('nama_barang')->get();

        $allowedSorts = ['nomor_peminjaman', 'jumlah_pinjam', 'tanggal_mulai', 'status', 'created_at'];
        $sort         = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'created_at';
        $dir          = $request->query('dir') === 'asc' ? 'asc' : 'desc';

        $query = PeminjamanInventaris::with(['peminjam', 'barang']);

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

        $query->orderBy($sort, $dir);

        $peminjaman = $query->paginate(15)->withQueryString();

        return view('admin.laporan.peminjaman', compact('peminjaman', 'barangList', 'sort', 'dir'));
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
            'Total'     => $items->count(),
            'Selesai'   => $items->where('status', 'Dikembalikan')->count(),
            'Dipinjam'  => $items->where('status', 'Sedang Dipinjam')->count(),
            'Disetujui' => $items->where('status', 'Disetujui')->count(),
            'Menunggu'  => $items->where('status', 'Diajukan')->count(),
            'Ditolak'   => $items->where('status', 'Ditolak')->count(),
            'Dibatalkan' => $items->where('status', 'Dibatalkan')->count(),
        ];

        return view('admin.laporan.cetak-peminjaman', compact('items', 'pengaturan', 'rekapStatus', 'request'));
    }

    /**
     * Ekspor CSV Rekapitulasi Pelayanan Surat (Siap Buka di Excel)
     */
    public function eksporPermohonan(Request $request): StreamedResponse
    {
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
        $rows = $items->values()->map(fn ($p, $i) => [
            $i + 1,
            $p->nomor_tiket,
            $p->pemohon->name ?? '-',
            Samarkan::nik($p->pemohon->nik ?? null),
            'RT ' . ($p->pemohon->rt ?? '-') . ' / RW ' . ($p->pemohon->rw ?? '-'),
            $p->jenisLayanan->nama_layanan ?? '-',
            $p->created_at->format('Y-m-d H:i'),
            $p->status,
        ]);

        return $this->streamCsv(
            'rekap-pelayanan-surat-' . now()->format('Ymd-His') . '.csv',
            ['No', 'Nomor Tiket', 'Nama Pemohon', 'NIK', 'Wilayah', 'Jenis Layanan', 'Tanggal Ajukan', 'Status'],
            $rows
        );
    }

    /**
     * Ekspor CSV Rekapitulasi Pengaduan Masyarakat (Siap Buka di Excel)
     */
    public function eksporPengaduan(Request $request): StreamedResponse
    {
        $query = PengaduanMasyarakat::with('pelapor')->latest();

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
        $rows = $items->values()->map(fn ($ad, $i) => [
            $i + 1,
            $ad->nomor_pengaduan,
            $ad->is_anonim ? 'Pelapor Anonim' : ($ad->pelapor->name ?? '-'),
            $ad->is_anonim ? '-' : ($ad->pelapor->no_hp ?? '-'),
            $ad->judul_pengaduan ?? '-',
            $ad->kategori ?? '-',
            $ad->lokasi_kejadian ?? '-',
            $ad->created_at->format('Y-m-d H:i'),
            $ad->status,
        ]);

        return $this->streamCsv(
            'rekap-pengaduan-warga-' . now()->format('Ymd-His') . '.csv',
            ['No', 'Nomor Aduan', 'Pelapor', 'No. HP', 'Judul Pengaduan', 'Kategori', 'Lokasi', 'Tanggal Laporan', 'Status'],
            $rows
        );
    }

    /**
     * Ekspor CSV Rekapitulasi Peminjaman Aset (Siap Buka di Excel)
     */
    public function eksporPeminjaman(Request $request): StreamedResponse
    {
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
        $rows = $items->values()->map(fn ($pm, $i) => [
            $i + 1,
            $pm->nomor_peminjaman,
            $pm->peminjam->name ?? '-',
            $pm->peminjam->no_hp ?? '-',
            $pm->barang->nama_barang ?? '-',
            $pm->jumlah_pinjam . ' ' . ($pm->barang->satuan ?? 'unit'),
            $pm->tanggal_mulai ? \Carbon\Carbon::parse($pm->tanggal_mulai)->format('Y-m-d') : '-',
            $pm->tanggal_selesai_rencana
                ? \Carbon\Carbon::parse($pm->tanggal_selesai_rencana)->format('Y-m-d')
                : ($pm->tanggal_mulai ? \Carbon\Carbon::parse($pm->tanggal_mulai)->format('Y-m-d') : '-'),
            $pm->status,
        ]);

        return $this->streamCsv(
            'rekap-peminjaman-aset-' . now()->format('Ymd-His') . '.csv',
            ['No', 'Nomor Peminjaman', 'Peminjam', 'No. HP', 'Fasilitas / Barang', 'Jumlah', 'Tanggal Mulai', 'Tanggal Selesai', 'Status'],
            $rows
        );
    }

    /**
     * Helper streaming CSV UTF-8 BOM dengan proteksi CSV Formula Injection.
     */
    private function streamCsv(string $filename, array $headers, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar Microsoft Excel langsung mengenali karakter UTF-8 dengan benar
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $headers);

            foreach ($rows as $row) {
                $safeRow = array_map(function ($val) {
                    $str = (string) ($val ?? '');
                    if ($str !== '' && $str !== '-' && preg_match('/^[=+\-@\t\r]/', $str)) {
                        return "'" . $str;
                    }
                    return $str;
                }, $row);
                fputcsv($out, $safeRow);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
