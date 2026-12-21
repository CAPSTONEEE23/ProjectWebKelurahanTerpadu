<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\BarangInventaris;
use App\Models\Notifikasi;
use App\Models\PeminjamanInventaris;
use App\Models\RiwayatStatusPeminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    /**
     * Riwayat peminjaman fasilitas milik warga yang sedang login.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();
        $status = $request->query('status', 'semua');
        $search = trim($request->query('q', ''));
        $sort = $request->query('sort', 'created_at');
        $dir = strtolower((string) $request->query('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $allowedSorts = ['nomor_peminjaman', 'barang', 'tanggal_mulai', 'created_at', 'status'];
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'created_at';
        }

        $query = PeminjamanInventaris::with(['barang', 'petugas'])
            ->where('user_id', $userId);

        if ($status === 'aktif') {
            $query->whereIn('status', PeminjamanInventaris::STATUS_MENGIKAT_JADWAL);
        } elseif ($status !== 'semua' && !empty($status)) {
            $query->where('status', $status);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_peminjaman', 'like', "%{$search}%")
                  ->orWhere('tujuan_peminjaman', 'like', "%{$search}%")
                  ->orWhereHas('barang', function ($sub) use ($search) {
                      $sub->where('nama_barang', 'like', "%{$search}%")
                          ->orWhere('kode_barang', 'like', "%{$search}%");
                  });
            });
        }

        if ($sort === 'barang') {
            $query->orderBy(
                BarangInventaris::select('nama_barang')
                    ->whereColumn('m_barang_inventaris.id', 't_peminjaman_inventaris.barang_inventaris_id')
                    ->limit(1),
                $dir
            );
        } else {
            $query->orderBy($sort, $dir);
        }

        $peminjamanList = $query->paginate(10)->withQueryString();

        $perStatus = PeminjamanInventaris::where('user_id', $userId)->groupBy('status')->selectRaw('status, count(*) as total')->pluck('total', 'status');
        $counts = [
            'semua'           => (int) $perStatus->sum(),
            'aktif'           => (int) collect(PeminjamanInventaris::STATUS_MENGIKAT_JADWAL)->sum(fn ($s) => $perStatus[$s] ?? 0),
            'Diajukan'        => (int) ($perStatus['Diajukan'] ?? 0),
            'Disetujui'       => (int) ($perStatus['Disetujui'] ?? 0),
            'Sedang Dipinjam' => (int) ($perStatus['Sedang Dipinjam'] ?? 0),
            'Dikembalikan'    => (int) ($perStatus['Dikembalikan'] ?? 0),
            'Ditolak'         => (int) ($perStatus['Ditolak'] ?? 0),
            'Dibatalkan'      => (int) ($perStatus['Dibatalkan'] ?? 0),
        ];

        return view('warga.peminjaman.index', compact('peminjamanList', 'status', 'search', 'counts', 'sort', 'dir'));
    }

    /**
     * Katalog barang fasilitas kelurahan yang dapat dipinjam beserta kalender jadwal terdaftar.
     */
    public function katalog(Request $request)
    {
        $kategori = $request->query('kategori');
        $search = trim($request->query('q', ''));
        $bulanParam = $request->query('bulan');
        $today = now()->toDateString();

        if ($bulanParam && preg_match('/^\d{4}-\d{2}$/', $bulanParam)) {
            try {
                $kalenderBulan = Carbon::createFromFormat('Y-m-d', $bulanParam . '-01')->startOfMonth();
            } catch (\Throwable $e) {
                $kalenderBulan = now()->startOfMonth();
            }
        } else {
            $kalenderBulan = now()->startOfMonth();
        }

        $awalBulan = $kalenderBulan->copy()->startOfMonth()->toDateString();
        $akhirBulan = $kalenderBulan->copy()->endOfMonth()->toDateString();

        $query = BarangInventaris::where('dapat_dipinjam', true)
            ->withCount([
                'peminjaman as jadwal_aktif_count' => function ($q) use ($today) {
                    $q->whereIn('status', PeminjamanInventaris::STATUS_MENGIKAT_JADWAL)
                      ->whereDate('tanggal_selesai_rencana', '>=', $today);
                },
            ]);

        if (!empty($kategori)) {
            $query->where('kategori', $kategori);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%");
            });
        }

        $barangList = $query->orderBy('nama_barang')->paginate(10)->withQueryString();

        $kategoriList = BarangInventaris::where('dapat_dipinjam', true)
            ->distinct()
            ->pluck('kategori');

        // Jadwal peminjaman pada bulan kalender terpilih (tanpa mengekspos identitas peminjam lain)
        $jadwalBulanIni = PeminjamanInventaris::with('barang:id,nama_barang,kode_barang,kategori,jumlah_total')
            ->whereIn('status', PeminjamanInventaris::STATUS_MENGIKAT_JADWAL)
            ->whereDate('tanggal_mulai', '<=', $akhirBulan)
            ->whereDate('tanggal_selesai_rencana', '>=', $awalBulan)
            ->orderBy('tanggal_mulai')
            ->get([
                'id',
                'barang_inventaris_id',
                'jumlah_pinjam',
                'tanggal_mulai',
                'tanggal_selesai_rencana',
                'status',
            ]);

        // Peta tanggal terisi dalam bulan kalender (YYYY-MM-DD => jumlah reservasi)
        $tanggalTerisi = [];
        foreach ($jadwalBulanIni as $j) {
            $cursor = $j->tanggal_mulai->copy()->max($kalenderBulan->copy()->startOfMonth());
            $batas = $j->tanggal_selesai_rencana->copy()->min($kalenderBulan->copy()->endOfMonth());
            while ($cursor->lte($batas)) {
                $key = $cursor->toDateString();
                $tanggalTerisi[$key] = ($tanggalTerisi[$key] ?? 0) + 1;
                $cursor->addDay();
            }
        }

        return view('warga.peminjaman.katalog', compact(
            'barangList',
            'kategoriList',
            'kategori',
            'search',
            'kalenderBulan',
            'jadwalBulanIni',
            'tanggalTerisi'
        ));
    }

    /**
     * Tampilkan formulir pengajuan peminjaman fasilitas.
     */
    public function create(Request $request)
    {
        $barangTerpilihId = $request->query('barang_id');
        $user = Auth::user();
        $today = now()->toDateString();

        $barangList = BarangInventaris::where('dapat_dipinjam', true)
            ->where('jumlah_total', '>', 0)
            ->orderBy('nama_barang')
            ->get();

        $barangTerpilih = null;
        if ($barangTerpilihId) {
            $barangTerpilih = BarangInventaris::where('dapat_dipinjam', true)->find($barangTerpilihId);
        }

        $jadwalAktif = PeminjamanInventaris::whereIn('status', PeminjamanInventaris::STATUS_MENGIKAT_JADWAL)
            ->whereDate('tanggal_selesai_rencana', '>=', $today)
            ->orderBy('tanggal_mulai')
            ->get(['barang_inventaris_id', 'jumlah_pinjam', 'tanggal_mulai', 'tanggal_selesai_rencana', 'status']);

        $jadwalAktifMap = [];
        foreach ($jadwalAktif as $j) {
            $jadwalAktifMap[$j->barang_inventaris_id][] = [
                'mulai'         => $j->tanggal_mulai->toDateString(),
                'selesai'       => $j->tanggal_selesai_rencana->toDateString(),
                'mulai_label'   => $j->tanggal_mulai->translatedFormat('d M Y'),
                'selesai_label' => $j->tanggal_selesai_rencana->translatedFormat('d M Y'),
                'jumlah'        => (int) $j->jumlah_pinjam,
                'status'        => $j->label_status,
            ];
        }

        return view('warga.peminjaman.create', compact('barangList', 'barangTerpilih', 'user', 'jadwalAktifMap'));
    }

    /**
     * Simpan pengajuan peminjaman fasilitas baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_inventaris_id'   => 'required|exists:m_barang_inventaris,id',
            'jumlah_pinjam'          => 'required|integer|min:1',
            'tanggal_mulai'          => 'required|date|after_or_equal:today',
            'tanggal_selesai_rencana'=> 'required|date|after_or_equal:tanggal_mulai',
            'tujuan_peminjaman'      => 'required|string|min:10|max:1000',
            'surat_permohonan'       => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:3072',
        ], [
            'barang_inventaris_id.required'   => 'Silakan pilih fasilitas atau inventaris yang ingin dipinjam.',
            'jumlah_pinjam.required'          => 'Jumlah barang yang dipinjam wajib diisi.',
            'jumlah_pinjam.min'               => 'Jumlah pinjam minimal 1 unit.',
            'tanggal_mulai.required'          => 'Tanggal mulai peminjaman wajib diisi.',
            'tanggal_mulai.after_or_equal'    => 'Tanggal mulai tidak boleh berupa tanggal lampau.',
            'tanggal_selesai_rencana.required'=> 'Tanggal selesai peminjaman wajib diisi.',
            'tanggal_selesai_rencana.after_or_equal' => 'Tanggal selesai peminjaman harus sama atau setelah tanggal mulai.',
            'tujuan_peminjaman.required'      => 'Tujuan / keperluan peminjaman wajib diisi.',
            'tujuan_peminjaman.min'           => 'Tujuan peminjaman minimal 10 karakter.',
            'surat_permohonan.mimes'          => 'Dokumen pendukung harus berupa file PDF, JPG, JPEG, atau PNG.',
            'surat_permohonan.max'            => 'Ukuran file dokumen pendukung maksimal 3 MB.',
        ]);

        $mulai = Carbon::parse($validated['tanggal_mulai'])->toDateString();
        $selesai = Carbon::parse($validated['tanggal_selesai_rencana'])->toDateString();
        $uploadedFile = $request->file('surat_permohonan');

        // Cek jadwal dan simpan dalam satu transaksi yang mengunci baris barang,
        // agar dua pengajuan bersamaan tidak sama-sama lolos dan melebihi jumlah unit.
        $hasil = DB::transaction(function () use ($validated, $mulai, $selesai, $uploadedFile) {
            $barang = BarangInventaris::whereKey($validated['barang_inventaris_id'])->lockForUpdate()->firstOrFail();

            if (!$barang->dapat_dipinjam) {
                return "Fasilitas \"{$barang->nama_barang}\" saat ini sedang tidak dapat dipinjam.";
            }

            if ($validated['jumlah_pinjam'] > $barang->jumlah_total) {
                return "Jumlah yang ingin dipinjam ({$validated['jumlah_pinjam']} unit) melebihi jumlah unit yang dimiliki kelurahan ({$barang->jumlah_total} unit).";
            }

            // Bentrok jadwal dihitung per tanggal terhadap total unit (bukan stok fisik hari ini).
            $terpesan = PeminjamanInventaris::unitTerpesan($barang->id, $mulai, $selesai);
            $sisa = max(0, $barang->jumlah_total - $terpesan);

            if ($validated['jumlah_pinjam'] > $sisa) {
                return "Jadwal bentrok: pada tanggal yang dipilih, \"{$barang->nama_barang}\" hanya tersisa {$sisa} unit. Silakan pilih tanggal lain atau kurangi jumlahnya.";
            }

            // Nomor Peminjaman: PINJAM-YYYYMM-XXXX
            $prefix = 'PINJAM-' . date('Ym') . '-';
            $lastPeminjaman = PeminjamanInventaris::where('nomor_peminjaman', 'like', "{$prefix}%")
                ->lockForUpdate()
                ->latest('id')
                ->first();
            $nextNumber = $lastPeminjaman ? ((int) substr($lastPeminjaman->nomor_peminjaman, -4)) + 1 : 1;
            $nomorPeminjaman = $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            $suratPath = null;
            $namaSuratAsli = null;
            if ($uploadedFile) {
                $namaSuratAsli = $uploadedFile->getClientOriginalName();
                $storedName = 'surat_' . Str::slug(pathinfo($namaSuratAsli, PATHINFO_FILENAME)) . '_' . time() . '.' . ($uploadedFile->guessExtension() ?: 'pdf');
                $suratPath = $uploadedFile->storeAs("peminjaman/{$nomorPeminjaman}", $storedName, 'local');
            }

            $created = PeminjamanInventaris::create([
                'nomor_peminjaman'        => $nomorPeminjaman,
                'user_id'                 => Auth::id(),
                'barang_inventaris_id'    => $barang->id,
                'jumlah_pinjam'           => $validated['jumlah_pinjam'],
                'tujuan_peminjaman'       => $validated['tujuan_peminjaman'],
                'surat_permohonan'        => $suratPath,
                'nama_surat_asli'         => $namaSuratAsli,
                'tanggal_mulai'           => $mulai,
                'tanggal_selesai_rencana' => $selesai,
                'status'                  => 'Diajukan',
                'kondisi_sebelum'         => $barang->kondisi,
            ]);

            RiwayatStatusPeminjaman::create([
                'peminjaman_inventaris_id' => $created->id,
                'user_id'                  => Auth::id(),
                'status_sebelumnya'        => null,
                'status_baru'              => 'Diajukan',
                'kondisi_barang'           => $barang->kondisi,
                'keterangan'               => 'Permohonan peminjaman fasilitas diajukan oleh warga.',
            ]);

            return [$created, $barang];
        });

        if (is_string($hasil)) {
            return back()->withInput()->with('error', $hasil);
        }

        [$peminjaman, $barang] = $hasil;

        // Audit Log
        AuditLog::catat(
            "Pengajuan Peminjaman #{$peminjaman->nomor_peminjaman}",
            'Fasilitas',
            "Pengajuan pinjam {$barang->nama_barang} ({$peminjaman->jumlah_pinjam} unit) untuk tanggal " . Carbon::parse($peminjaman->tanggal_mulai)->format('d/m/Y') . " s.d " . Carbon::parse($peminjaman->tanggal_selesai_rencana)->format('d/m/Y')
        );

        // Notifikasi untuk Warga
        Notifikasi::kirim(
            Auth::id(),
            "Pengajuan Peminjaman Diajukan",
            "Permohonan peminjaman fasilitas {$barang->nama_barang} ({$peminjaman->nomor_peminjaman}) berhasil tercatat. Menunggu verifikasi petugas.",
            route('warga.peminjaman.show', $peminjaman->nomor_peminjaman),
            'info'
        );

        // Notifikasi untuk Seluruh Petugas
        Notifikasi::kirimKePeran(
            'petugas',
            "Pengajuan Peminjaman Masuk",
            "Permohonan baru {$peminjaman->nomor_peminjaman} ({$barang->nama_barang}) dari " . Auth::user()->name . ".",
            route('petugas.peminjaman.show', $peminjaman->nomor_peminjaman),
            'peminjaman'
        );

        return redirect()->route('warga.peminjaman.show', $peminjaman->nomor_peminjaman)
            ->with('success', "Pengajuan peminjaman fasilitas berhasil diajukan dengan nomor tiket \"{$peminjaman->nomor_peminjaman}\". Silakan menunggu verifikasi petugas kelurahan.");
    }

    /**
     * Tampilkan detail permohonan peminjaman fasilitas.
     */
    public function show(string $nomorPeminjaman)
    {
        $peminjaman = PeminjamanInventaris::with(['barang', 'peminjam', 'petugas', 'riwayatStatus.user'])
            ->where('nomor_peminjaman', $nomorPeminjaman)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('warga.peminjaman.show', compact('peminjaman'));
    }

    /**
     * Cetak / lihat Surat Permohonan Peminjaman Fasilitas yang digenerate otomatis dari isian form.
     */
    public function suratPermohonan(string $nomorPeminjaman)
    {
        $peminjaman = PeminjamanInventaris::with(['barang', 'petugas', 'peminjam'])
            ->where('nomor_peminjaman', $nomorPeminjaman)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('warga.peminjaman.surat-permohonan', compact('peminjaman'));
    }

    /**
     * Batalkan peminjaman (hanya jika status masih 'Diajukan').
     */
    public function batal(string $nomorPeminjaman)
    {
        $peminjaman = PeminjamanInventaris::with('barang')
            ->where('nomor_peminjaman', $nomorPeminjaman)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Boleh dibatalkan selama barang belum diserahkan (stok fisik belum berkurang).
        if (!in_array($peminjaman->status, ['Diajukan', 'Disetujui'], true)) {
            return back()->with('error', 'Peminjaman hanya dapat dibatalkan sebelum barang diserahkan oleh petugas.');
        }

        $statusLama = $peminjaman->status;

        DB::transaction(function () use ($peminjaman, $statusLama) {
            $peminjaman->update([
                'status'          => 'Dibatalkan',
                'catatan_petugas' => 'Dibatalkan oleh pemohon secara mandiri.',
            ]);

            RiwayatStatusPeminjaman::create([
                'peminjaman_inventaris_id' => $peminjaman->id,
                'user_id'                  => Auth::id(),
                'status_sebelumnya'        => $statusLama,
                'status_baru'              => 'Dibatalkan',
                'kondisi_barang'           => $peminjaman->kondisi_sebelum,
                'keterangan'               => 'Permohonan peminjaman dibatalkan secara mandiri oleh pemohon.',
            ]);
        });

        AuditLog::catat(
            "Pembatalan Peminjaman #{$peminjaman->nomor_peminjaman}",
            'Fasilitas',
            'Peminjaman ' . ($peminjaman->barang->nama_barang ?? 'fasilitas') . " dibatalkan oleh pemohon (sebelumnya: {$statusLama})."
        );

        Notifikasi::kirimKePeran(
            'petugas',
            "Peminjaman {$peminjaman->nomor_peminjaman} Dibatalkan",
            'Pemohon membatalkan peminjaman ' . ($peminjaman->barang->nama_barang ?? 'fasilitas') . '. Jadwal pada tanggal tersebut kembali kosong.',
            route('petugas.peminjaman.show', $peminjaman->nomor_peminjaman),
            'info'
        );

        return redirect()->route('warga.peminjaman.index')
            ->with('success', "Permohonan peminjaman {$nomorPeminjaman} telah berhasil dibatalkan.");
    }

    /**
     * Lembar bukti tanda terima / bukti permohonan peminjaman untuk dicetak warga.
     */
    public function tandaTerima(string $nomorPeminjaman)
    {
        $peminjaman = PeminjamanInventaris::with(['barang', 'petugas', 'peminjam'])
            ->where('nomor_peminjaman', $nomorPeminjaman)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (!in_array($peminjaman->status, ['Disetujui', 'Sedang Dipinjam', 'Dikembalikan'], true)) {
            return redirect()->route('warga.peminjaman.show', $peminjaman->nomor_peminjaman)
                ->with('error', 'Tanda terima peminjaman hanya tersedia untuk pengajuan yang telah disetujui petugas.');
        }

        return view('warga.peminjaman.tanda-terima', compact('peminjaman'));
    }
}
