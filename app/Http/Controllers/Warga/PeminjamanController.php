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

        $query = PeminjamanInventaris::with(['barang', 'petugas'])
            ->where('user_id', $userId);

        if ($status === 'aktif') {
            $query->whereIn('status', ['Diajukan', 'Disetujui', 'Sedang Dipinjam']);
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

        $peminjamanList = $query->latest()->paginate(10)->withQueryString();

        $counts = [
            'semua' => PeminjamanInventaris::where('user_id', $userId)->count(),
            'aktif' => PeminjamanInventaris::where('user_id', $userId)
                ->whereIn('status', ['Diajukan', 'Disetujui', 'Sedang Dipinjam'])->count(),
            'Diajukan' => PeminjamanInventaris::where('user_id', $userId)
                ->where('status', 'Diajukan')->count(),
            'Disetujui' => PeminjamanInventaris::where('user_id', $userId)
                ->where('status', 'Disetujui')->count(),
            'Sedang Dipinjam' => PeminjamanInventaris::where('user_id', $userId)
                ->where('status', 'Sedang Dipinjam')->count(),
            'Dikembalikan' => PeminjamanInventaris::where('user_id', $userId)
                ->where('status', 'Dikembalikan')->count(),
            'Ditolak' => PeminjamanInventaris::where('user_id', $userId)
                ->where('status', 'Ditolak')->count(),
        ];

        return view('warga.peminjaman.index', compact('peminjamanList', 'status', 'search', 'counts'));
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
                    $q->whereIn('status', ['Diajukan', 'Disetujui', 'Sedang Dipinjam'])
                      ->where('tanggal_selesai_rencana', '>=', $today);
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
            ->whereIn('status', ['Diajukan', 'Disetujui', 'Sedang Dipinjam'])
            ->where('tanggal_mulai', '<=', $akhirBulan)
            ->where('tanggal_selesai_rencana', '>=', $awalBulan)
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
            ->where('jumlah_tersedia', '>', 0)
            ->orderBy('nama_barang')
            ->get();

        $barangTerpilih = null;
        if ($barangTerpilihId) {
            $barangTerpilih = BarangInventaris::find($barangTerpilihId);
        }

        $jadwalAktif = PeminjamanInventaris::whereIn('status', ['Diajukan', 'Disetujui', 'Sedang Dipinjam'])
            ->where('tanggal_selesai_rencana', '>=', $today)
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
                'status'        => $j->status,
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
        ], [
            'barang_inventaris_id.required'   => 'Silakan pilih fasilitas atau inventaris yang ingin dipinjam.',
            'jumlah_pinjam.required'          => 'Jumlah barang yang dipinjam wajib diisi.',
            'jumlah_pinjam.min'               => 'Jumlah pinjam minimal 1 unit.',
            'tanggal_mulai.required'          => 'Tanggal mulai peminjaman wajib diisi.',
            'tanggal_mulai.after_or_equal'    => 'Tanggal mulai tidak boleh berupa tanggal lampau.',
            'tanggal_selesai_rencana.required'=> 'Tanggal rencana pengembalian wajib diisi.',
            'tanggal_selesai_rencana.after_or_equal' => 'Tanggal pengembalian harus sama atau setelah tanggal mulai.',
            'tujuan_peminjaman.required'      => 'Tujuan / keperluan peminjaman wajib diisi.',
            'tujuan_peminjaman.min'           => 'Tujuan peminjaman minimal 10 karakter.',
        ]);

        $barang = BarangInventaris::findOrFail($validated['barang_inventaris_id']);

        if (!$barang->dapat_dipinjam) {
            return back()->withInput()->with('error', "Fasilitas \"{$barang->nama_barang}\" saat ini sedang dinonaktifkan dari peminjaman.");
        }

        if ($validated['jumlah_pinjam'] > $barang->jumlah_tersedia) {
            return back()->withInput()->with('error', "Jumlah yang ingin dipinjam ({$validated['jumlah_pinjam']} unit) melebihi stok yang tersedia saat ini ({$barang->jumlah_tersedia} unit).");
        }

        // Cek potensi bentrok pemakaian jadwal fasilitas (Modul 6)
        $mulai = $validated['tanggal_mulai'];
        $selesai = $validated['tanggal_selesai_rencana'];

        $conflictingLoans = PeminjamanInventaris::where('barang_inventaris_id', $barang->id)
            ->whereIn('status', ['Diajukan', 'Disetujui', 'Sedang Dipinjam'])
            ->where(function ($q) use ($mulai, $selesai) {
                $q->where('tanggal_mulai', '<=', $selesai)
                  ->where('tanggal_selesai_rencana', '>=', $mulai);
            })
            ->get();

        $totalBookedInSlot = $conflictingLoans->sum('jumlah_pinjam');
        $sisaTersedia = $barang->jumlah_total - $totalBookedInSlot;

        if ($validated['jumlah_pinjam'] > $sisaTersedia) {
            $detailBentrok = $conflictingLoans->map(function ($c) {
                return Carbon::parse($c->tanggal_mulai)->format('d/m/Y') . ' s.d ' . Carbon::parse($c->tanggal_selesai_rencana)->format('d/m/Y') . " ({$c->jumlah_pinjam} unit)";
            })->take(3)->join(', ');

            return back()->withInput()->with('error', 
                "Bentrok jadwal pemakaian! Fasilitas \"{$barang->nama_barang}\" sudah dipesan pada rentang jadwal tersebut: [{$detailBentrok}]. Unit tersisa pada tanggal yang dipilih hanya {$sisaTersedia} unit."
            );
        }

        // Generate Nomor Peminjaman: PINJAM-YYYYMM-XXXX
        $prefix = 'PINJAM-' . date('Ym') . '-';
        $peminjaman = DB::transaction(function () use ($validated, $prefix, $barang) {
            $lastPeminjaman = PeminjamanInventaris::where('nomor_peminjaman', 'like', "{$prefix}%")
                ->lockForUpdate()
                ->latest('id')
                ->first();

            $nextNumber = 1;
            if ($lastPeminjaman) {
                $lastNumber = (int) substr($lastPeminjaman->nomor_peminjaman, -4);
                $nextNumber = $lastNumber + 1;
            }

            $nomorPeminjaman = $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            $created = PeminjamanInventaris::create([
                'nomor_peminjaman'        => $nomorPeminjaman,
                'user_id'                 => Auth::id(),
                'barang_inventaris_id'    => $barang->id,
                'jumlah_pinjam'           => $validated['jumlah_pinjam'],
                'tujuan_peminjaman'       => $validated['tujuan_peminjaman'],
                'tanggal_mulai'           => $validated['tanggal_mulai'],
                'tanggal_selesai_rencana' => $validated['tanggal_selesai_rencana'],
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

            return $created;
        });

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
        $petugasList = User::whereHas('role', function ($r) {
            $r->where('nama_role', 'petugas');
        })->get();

        foreach ($petugasList as $petugas) {
            Notifikasi::kirim(
                $petugas->id,
                "Pengajuan Peminjaman Masuk",
                "Permohonan baru {$peminjaman->nomor_peminjaman} ({$barang->nama_barang}) dari " . Auth::user()->name . ".",
                route('petugas.peminjaman.show', $peminjaman->nomor_peminjaman),
                'peminjaman'
            );
        }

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
     * Batalkan peminjaman (hanya jika status masih 'Diajukan').
     */
    public function batal(string $nomorPeminjaman)
    {
        $peminjaman = PeminjamanInventaris::where('nomor_peminjaman', $nomorPeminjaman)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($peminjaman->status !== 'Diajukan') {
            return back()->with('error', 'Hanya permohonan peminjaman dengan status "Diajukan" yang dapat dibatalkan.');
        }

        $peminjaman->update([
            'status'          => 'Ditolak',
            'catatan_petugas' => 'Dibatalkan oleh pemohon secara mandiri.',
        ]);

        RiwayatStatusPeminjaman::create([
            'peminjaman_inventaris_id' => $peminjaman->id,
            'user_id'                  => Auth::id(),
            'status_sebelumnya'        => 'Diajukan',
            'status_baru'              => 'Ditolak',
            'kondisi_barang'           => $peminjaman->kondisi_sebelum,
            'keterangan'               => 'Permohonan peminjaman dibatalkan secara mandiri oleh pemohon.',
        ]);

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

        return view('warga.peminjaman.tanda-terima', compact('peminjaman'));
    }
}
