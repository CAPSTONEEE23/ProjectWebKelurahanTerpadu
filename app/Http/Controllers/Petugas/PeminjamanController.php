<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BarangInventaris;
use App\Models\Notifikasi;
use App\Models\PeminjamanInventaris;
use App\Models\RiwayatStatusPeminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PeminjamanController extends Controller
{
    /**
     * Alur transisi status peminjaman yang diizinkan.
     */
    public const ALUR_STATUS = [
        'Diajukan'        => ['Disetujui', 'Ditolak'],
        'Disetujui'       => ['Sedang Dipinjam', 'Ditolak'],
        'Sedang Dipinjam' => ['Dikembalikan'],
        'Dikembalikan'    => [],
        'Ditolak'         => [],
        'Dibatalkan'      => [],
    ];

    /**
     * Daftar antrean peminjaman fasilitas masuk dengan filter, pencarian, dan pengurutan aman.
     */
    public function index(Request $request)
    {
        $status   = $request->query('status', 'aktif');
        $barangId = $request->query('barang_id');
        $search   = trim((string) $request->query('q', ''));

        $allowedSorts = ['nomor_peminjaman', 'peminjam', 'barang', 'tanggal_mulai', 'status'];
        $sortParam    = $request->query('sort');
        $sort         = in_array($sortParam, $allowedSorts, true) ? $sortParam : ($status === 'aktif' ? 'tanggal_mulai' : 'created_at');
        $defaultDir   = ($status === 'aktif' && empty($sortParam)) ? 'asc' : 'desc';
        $dir          = strtolower((string) $request->query('dir', $defaultDir)) === 'asc' ? 'asc' : 'desc';

        $query = PeminjamanInventaris::with(['peminjam', 'barang', 'petugas'])
            ->select('t_peminjaman_inventaris.*');

        if ($status === 'aktif') {
            $query->whereIn('t_peminjaman_inventaris.status', PeminjamanInventaris::STATUS_MENGIKAT_JADWAL);
        } elseif ($status !== 'semua') {
            $query->where('t_peminjaman_inventaris.status', $status);
        }

        if (!empty($barangId)) {
            $query->where('t_peminjaman_inventaris.barang_inventaris_id', $barangId);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('t_peminjaman_inventaris.nomor_peminjaman', 'like', "%{$search}%")
                  ->orWhere('t_peminjaman_inventaris.tujuan_peminjaman', 'like', "%{$search}%")
                  ->orWhereHas('peminjam', function ($sub) use ($search) {
                      $sub->where('name', 'like', "%{$search}%")
                          ->orWhere('nik', 'like', "%{$search}%")
                          ->orWhere('no_hp', 'like', "%{$search}%");
                  })
                  ->orWhereHas('barang', function ($sub) use ($search) {
                      $sub->where('nama_barang', 'like', "%{$search}%")
                          ->orWhere('kode_barang', 'like', "%{$search}%");
                  });
            });
        }

        if ($sort === 'peminjam') {
            $query->leftJoin('m_users', 't_peminjaman_inventaris.user_id', '=', 'm_users.id')
                ->orderBy('m_users.name', $dir);
        } elseif ($sort === 'barang') {
            $query->leftJoin('m_barang_inventaris', 't_peminjaman_inventaris.barang_inventaris_id', '=', 'm_barang_inventaris.id')
                ->orderBy('m_barang_inventaris.nama_barang', $dir);
        } else {
            $query->orderBy("t_peminjaman_inventaris.{$sort}", $dir);
        }

        $peminjamanList = $query->paginate(10)->withQueryString();

        $counts = [
            'semua'           => PeminjamanInventaris::count(),
            'aktif'           => PeminjamanInventaris::whereIn('status', PeminjamanInventaris::STATUS_MENGIKAT_JADWAL)->count(),
            'Diajukan'        => PeminjamanInventaris::where('status', 'Diajukan')->count(),
            'Disetujui'       => PeminjamanInventaris::where('status', 'Disetujui')->count(),
            'Sedang Dipinjam' => PeminjamanInventaris::where('status', 'Sedang Dipinjam')->count(),
            'Dikembalikan'    => PeminjamanInventaris::where('status', 'Dikembalikan')->count(),
            'Ditolak'         => PeminjamanInventaris::where('status', 'Ditolak')->count(),
            'Dibatalkan'      => PeminjamanInventaris::where('status', 'Dibatalkan')->count(),
        ];

        $daftarBarang = BarangInventaris::orderBy('nama_barang')->get();

        return view('petugas.peminjaman.index', compact(
            'peminjamanList', 'status', 'barangId', 'search', 'counts', 'daftarBarang', 'sort', 'dir'
        ));
    }

    /**
     * Detail peminjaman dan lembar aksi petugas.
     */
    public function show(string $nomorPeminjaman)
    {
        $peminjaman = PeminjamanInventaris::with(['peminjam', 'barang', 'petugas', 'riwayatStatus.user'])
            ->where('nomor_peminjaman', $nomorPeminjaman)
            ->firstOrFail();

        $statusTujuan = self::ALUR_STATUS[$peminjaman->status] ?? [];

        return view('petugas.peminjaman.show', compact('peminjaman', 'statusTujuan'));
    }

    /**
     * Cetak / lihat Surat Permohonan Peminjaman otomatis dari data form untuk audit & arsip petugas.
     */
    public function suratPermohonan(string $nomorPeminjaman)
    {
        $peminjaman = PeminjamanInventaris::with(['barang', 'petugas', 'peminjam'])
            ->where('nomor_peminjaman', $nomorPeminjaman)
            ->firstOrFail();

        return view('warga.peminjaman.surat-permohonan', compact('peminjaman'));
    }

    /**
     * Cetak lembar tanda terima / berita acara peminjaman untuk petugas.
     */
    public function tandaTerima(string $nomorPeminjaman)
    {
        $peminjaman = PeminjamanInventaris::with(['barang', 'petugas', 'peminjam'])
            ->where('nomor_peminjaman', $nomorPeminjaman)
            ->firstOrFail();

        if (!in_array($peminjaman->status, ['Disetujui', 'Sedang Dipinjam', 'Dikembalikan'], true)) {
            return redirect()->route('petugas.peminjaman.show', $peminjaman->nomor_peminjaman)
                ->with('error', 'Tanda terima peminjaman hanya tersedia untuk pengajuan yang telah disetujui.');
        }

        return view('warga.peminjaman.tanda-terima', compact('peminjaman'));
    }

    /**
     * Pembaruan status peminjaman (Persetujuan, Penyerahan Barang, atau Pengembalian).
     */
    public function updateStatus(Request $request, string $nomorPeminjaman)
    {
        $peminjaman = PeminjamanInventaris::with('barang')
            ->where('nomor_peminjaman', $nomorPeminjaman)
            ->firstOrFail();

        $statusLama   = $peminjaman->status;
        $statusTujuan = self::ALUR_STATUS[$statusLama] ?? [];

        $validated = $request->validate([
            'status'          => 'required|in:' . implode(',', $statusTujuan ?: ['-']),
            'catatan_petugas' => 'nullable|string|max:1000',
            'kondisi_sebelum' => 'nullable|string|max:100',
            'kondisi_sesudah' => 'nullable|string|max:100',
        ], [
            'status.in' => "Status tidak dapat diubah dari \"{$statusLama}\" ke status tersebut.",
        ]);

        $statusBaru = $validated['status'];

        $gagal = DB::transaction(function () use ($peminjaman, $statusLama, $statusBaru, $validated) {
            // Kunci barang dan peminjaman agar perubahan stok/jadwal tidak saling menimpa.
            $barang = BarangInventaris::withTrashed()->whereKey($peminjaman->barang_inventaris_id)->lockForUpdate()->firstOrFail();
            $terkini = PeminjamanInventaris::whereKey($peminjaman->id)->lockForUpdate()->first();
            if (!$terkini || $terkini->status !== $statusLama) {
                return 'Status peminjaman baru saja diubah oleh petugas lain. Silakan muat ulang halaman.';
            }

            $mulai = $peminjaman->tanggal_mulai->toDateString();
            $selesai = $peminjaman->tanggal_selesai_rencana->toDateString();

            // Persetujuan: jadwal tidak boleh melebihi total unit bersama peminjaman lain yang sudah disetujui/berjalan.
            if ($statusBaru === 'Disetujui') {
                $terpakai = PeminjamanInventaris::unitTerpesan($barang->id, $mulai, $selesai, ['Disetujui', 'Sedang Dipinjam'], $peminjaman->id);
                if ($terpakai + $peminjaman->jumlah_pinjam > $barang->jumlah_total) {
                    $sisa = max(0, $barang->jumlah_total - $terpakai);
                    return "Jadwal penuh: pada tanggal tersebut hanya tersisa {$sisa} unit, sedangkan yang diminta {$peminjaman->jumlah_pinjam} unit.";
                }
            }

            // Stok fisik berkurang saat barang benar-benar diserahkan ke peminjam.
            if ($statusBaru === 'Sedang Dipinjam') {
                if ($barang->jumlah_tersedia < $peminjaman->jumlah_pinjam) {
                    return "Stok fisik di gudang tidak mencukupi untuk diserahkan. Tersedia: {$barang->jumlah_tersedia} unit, dibutuhkan: {$peminjaman->jumlah_pinjam} unit.";
                }
                $barang->decrement('jumlah_tersedia', $peminjaman->jumlah_pinjam);
            }

            // Stok fisik kembali saat barang dikembalikan ke kelurahan (dibatasi tidak melebihi jumlah_total).
            if ($statusBaru === 'Dikembalikan' && $statusLama === 'Sedang Dipinjam') {
                $barang->jumlah_tersedia = min($barang->jumlah_total, $barang->jumlah_tersedia + $peminjaman->jumlah_pinjam);
                $barang->save();
                $peminjaman->tanggal_kembali_aktual = now()->toDateString();
            }

            $updateData = [
                'status'          => $statusBaru,
                'petugas_id'      => Auth::id(),
                'catatan_petugas' => $validated['catatan_petugas'] ?? $peminjaman->catatan_petugas,
            ];

            if ($statusBaru === 'Sedang Dipinjam' && !empty($validated['kondisi_sebelum'])) {
                $updateData['kondisi_sebelum'] = $validated['kondisi_sebelum'];
            }

            if ($statusBaru === 'Dikembalikan' && !empty($validated['kondisi_sesudah'])) {
                $updateData['kondisi_sesudah'] = $validated['kondisi_sesudah'];
            }

            if ($peminjaman->tanggal_kembali_aktual) {
                $updateData['tanggal_kembali_aktual'] = $peminjaman->tanggal_kembali_aktual;
            }

            $peminjaman->update($updateData);

            RiwayatStatusPeminjaman::create([
                'peminjaman_inventaris_id' => $peminjaman->id,
                'user_id'                  => Auth::id(),
                'status_sebelumnya'        => $statusLama,
                'status_baru'              => $statusBaru,
                'kondisi_barang'           => $validated['kondisi_sesudah'] ?? $validated['kondisi_sebelum'] ?? $peminjaman->kondisi_sebelum,
                'keterangan'               => $validated['catatan_petugas'] ?? "Status peminjaman diubah menjadi {$statusBaru} oleh petugas.",
            ]);

            return null;
        });

        if ($gagal) {
            return back()->with('error', $gagal);
        }

        // Audit Log
        AuditLog::catat(
            "Update Status Peminjaman #{$peminjaman->nomor_peminjaman}",
            'Fasilitas',
            "Status diubah menjadi {$statusBaru} oleh " . Auth::user()->name
        );

        // Notifikasi In-App untuk Peminjam
        Notifikasi::kirim(
            $peminjaman->user_id,
            "Pengajuan Peminjaman {$peminjaman->nomor_peminjaman} Diperbarui",
            "Status peminjaman sarana/prasarana Anda saat ini: {$statusBaru}.",
            route('warga.peminjaman.show', $peminjaman->nomor_peminjaman),
            'info'
        );

        return redirect()->route('petugas.peminjaman.show', $peminjaman->nomor_peminjaman)
            ->with('success', "Status peminjaman {$peminjaman->nomor_peminjaman} berhasil diperbarui menjadi \"{$statusBaru}\".");
    }

    /**
     * Manajemen Master Barang & Fasilitas Kelurahan (Mendukung Soft Delete / Arsip).
     */
    public function inventarisIndex(Request $request)
    {
        $tab      = $request->query('tab', 'aktif'); // 'aktif' atau 'arsip'
        $kategori = $request->query('kategori');
        $kondisi  = $request->query('kondisi');
        $search   = trim((string) $request->query('q', ''));

        $allowedSorts = ['kode_barang', 'nama_barang', 'jumlah_total', 'jumlah_tersedia', 'kondisi'];
        $sort         = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'nama_barang';
        $dir          = strtolower((string) $request->query('dir', 'asc')) === 'desc' ? 'desc' : 'asc';

        $query = ($tab === 'arsip') ? BarangInventaris::onlyTrashed() : BarangInventaris::query();

        if (!empty($kategori)) {
            $query->where('kategori', $kategori);
        }

        if (!empty($kondisi)) {
            $query->where('kondisi', $kondisi);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%")
                  ->orWhere('lokasi_penyimpanan', 'like', "%{$search}%");
            });
        }

        $barangList = $query->orderBy($sort, $dir)->paginate(15)->withQueryString();

        $countAktif = BarangInventaris::count();
        $countArsip = BarangInventaris::onlyTrashed()->count();

        $masterKat = \App\Models\KategoriInventaris::where('is_aktif', true)->orderBy('nama_kategori')->pluck('nama_kategori');
        $existingKat = BarangInventaris::withTrashed()->distinct()->pluck('kategori');
        $kategoriList = $masterKat->merge($existingKat)->unique()->values();

        return view('petugas.peminjaman.inventaris', compact(
            'barangList', 'kategoriList', 'kategori', 'kondisi', 'search', 'tab', 'countAktif', 'countArsip', 'sort', 'dir'
        ));
    }

    /**
     * Simpan penambahan barang inventaris baru.
     */
    public function inventarisStore(Request $request)
    {
        $validated = $request->validate([
            'kode_barang'        => 'required|string|max:50|unique:m_barang_inventaris,kode_barang',
            'nama_barang'        => 'required|string|max:150',
            'kategori'           => 'required|string|max:100',
            'jumlah_total'       => 'required|integer|min:1',
            'kondisi'            => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'lokasi_penyimpanan' => 'required|string|max:150',
            'dapat_dipinjam'     => 'boolean',
            'deskripsi'          => 'nullable|string|max:1000',
        ]);

        $katObj = \App\Models\KategoriInventaris::where('nama_kategori', $validated['kategori'])->first();
        $validated['kategori_inventaris_id'] = $katObj?->id;
        $validated['jumlah_tersedia'] = $validated['jumlah_total'];
        $validated['dapat_dipinjam']  = $request->has('dapat_dipinjam');

        $barang = BarangInventaris::create($validated);

        AuditLog::catat(
            "Tambah Aset Baru #{$barang->kode_barang}",
            'Inventaris',
            "Menambahkan aset {$barang->nama_barang} ({$barang->jumlah_total} unit, Kondisi: {$barang->kondisi})"
        );

        return redirect()->route('petugas.peminjaman.inventaris')
            ->with('success', "Barang inventaris \"{$validated['nama_barang']}\" berhasil ditambahkan.");
    }

    /**
     * Pembaruan data barang inventaris.
     */
    public function inventarisUpdate(Request $request, $id)
    {
        $barang = BarangInventaris::withTrashed()->findOrFail($id);

        $validated = $request->validate([
            'nama_barang'        => 'required|string|max:150',
            'kategori'           => 'required|string|max:100',
            'jumlah_total'       => 'required|integer|min:1',
            'jumlah_tersedia'    => 'required|integer|min:0|lte:jumlah_total',
            'kondisi'            => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'lokasi_penyimpanan' => 'required|string|max:150',
            'dapat_dipinjam'     => 'boolean',
            'deskripsi'          => 'nullable|string|max:1000',
        ]);

        $validated['dapat_dipinjam'] = $request->has('dapat_dipinjam');

        $barang->update($validated);

        AuditLog::catat(
            "Update Aset #{$barang->kode_barang}",
            'Inventaris',
            "Memperbarui data aset {$barang->nama_barang}"
        );

        return redirect()->route('petugas.peminjaman.inventaris')
            ->with('success', "Data inventaris \"{$barang->nama_barang}\" berhasil diperbarui.");
    }

    /**
     * Soft Delete (Penghapusan Lunak / Pengarsipan) Aset Fasilitas.
     */
    public function inventarisDestroy($id)
    {
        $barang = BarangInventaris::findOrFail($id);

        // Periksa apakah masih ada transaksi peminjaman aktif
        $hasActiveLoans = PeminjamanInventaris::where('barang_inventaris_id', $barang->id)
            ->whereIn('status', PeminjamanInventaris::STATUS_MENGIKAT_JADWAL)
            ->exists();

        if ($hasActiveLoans) {
            return back()->with('error', "Gagal mengarsipkan: Fasilitas \"{$barang->nama_barang}\" masih memiliki pengajuan atau peminjaman yang sedang aktif!");
        }

        $namaBarang = $barang->nama_barang;
        $kodeBarang = $barang->kode_barang;

        $barang->delete(); // Soft Delete

        AuditLog::catat(
            "Arsipkan Aset #{$kodeBarang}",
            'Inventaris',
            "Aset {$namaBarang} dipindahkan ke arsip terhapus (soft delete)"
        );

        return redirect()->route('petugas.peminjaman.inventaris')
            ->with('success', "Fasilitas \"{$namaBarang}\" berhasil diarsipkan. Data riwayat peminjaman tetap aman tersimpan.");
    }

    /**
     * Pulihkan kembali aset fasilitas dari arsip terhapus.
     */
    public function inventarisRestore($id)
    {
        $barang = BarangInventaris::onlyTrashed()->findOrFail($id);
        $barang->restore();

        AuditLog::catat(
            "Pulihkan Aset #{$barang->kode_barang}",
            'Inventaris',
            "Aset {$barang->nama_barang} dipulihkan dari arsip"
        );

        return redirect()->route('petugas.peminjaman.inventaris', ['tab' => 'arsip'])
            ->with('success', "Fasilitas \"{$barang->nama_barang}\" berhasil dipulihkan ke daftar aset aktif.");
    }
}
