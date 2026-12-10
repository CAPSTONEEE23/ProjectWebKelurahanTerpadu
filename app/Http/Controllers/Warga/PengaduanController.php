<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DokumenPengaduan;
use App\Models\KategoriPengaduan;
use App\Models\Notifikasi;
use App\Models\PengaduanMasyarakat;
use App\Support\WilayahPorisJaya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PengaduanController extends Controller
{
    /**
     * Daftar kategori resmi pengaduan sesuai enum database.
     */
    /** @deprecated Gunakan KategoriPengaduan::daftarNama(); dipertahankan agar kode lama tetap berjalan. */
    public const KATEGORI = KategoriPengaduan::BAWAAN;

    /**
     * Menampilkan riwayat seluruh pengaduan milik warga yang login.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();
        $statusFilter = $request->query('status', 'semua');
        $search = trim($request->query('q', ''));
        $sort = $request->query('sort', 'created_at');
        $dir = strtolower((string) $request->query('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $allowedSorts = ['nomor_pengaduan', 'judul_pengaduan', 'created_at', 'status'];
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'created_at';
        }

        $statusDiproses = [
            'Diterima',
            'Ditindaklanjuti',
            'Diteruskan ke Instansi Terkait',
        ];

        $statusAktif = array_merge(['Diajukan'], $statusDiproses);

        $query = PengaduanMasyarakat::with('tindakLanjut')
            ->where('user_id', $userId);

        if ($statusFilter === 'Diproses') {
            $query->whereIn('status', $statusDiproses);
        } elseif ($statusFilter === 'aktif') {
            $query->whereIn('status', $statusAktif);
        } elseif ($statusFilter !== 'semua' && !empty($statusFilter)) {
            $query->where('status', $statusFilter);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_pengaduan', 'like', "%{$search}%")
                  ->orWhere('judul_pengaduan', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%")
                  ->orWhere('lokasi_kejadian', 'like', "%{$search}%");
            });
        }

        $pengaduanList = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();

        $counts = [
            'semua'    => PengaduanMasyarakat::where('user_id', $userId)->count(),
            'Diajukan' => PengaduanMasyarakat::where('user_id', $userId)->where('status', 'Diajukan')->count(),
            'Diproses' => PengaduanMasyarakat::where('user_id', $userId)->whereIn('status', $statusDiproses)->count(),
            'aktif'    => PengaduanMasyarakat::where('user_id', $userId)->whereIn('status', $statusAktif)->count(),
            'Selesai'  => PengaduanMasyarakat::where('user_id', $userId)->where('status', 'Selesai')->count(),
            'Ditolak'  => PengaduanMasyarakat::where('user_id', $userId)->where('status', 'Ditolak')->count(),
        ];

        return view('warga.pengaduan.index', compact('pengaduanList', 'statusFilter', 'search', 'counts', 'sort', 'dir'));
    }

    /**
     * Menampilkan formulir pengaduan warga.
     */
    public function create()
    {
        $kategoriList = KategoriPengaduan::daftarNama();
        $user = Auth::user();
        $gisConfig = WilayahPorisJaya::leafletConfig();

        return view('warga.pengaduan.create', compact('kategoriList', 'user', 'gisConfig'));
    }

    /**
     * Menyimpan pengaduan baru dari warga.
     */
    public function store(Request $request)
    {
        $allowedKategori = KategoriPengaduan::daftarNama();

        $validated = $request->validate([
            'judul_pengaduan' => 'required|string|min:10|max:200',
            'kategori'        => 'required|in:' . implode(',', $allowedKategori),
            'isi_laporan'     => 'required|string|min:20|max:3000',
            'lokasi_kejadian' => 'required|string|min:5|max:500',
            'latitude'        => 'nullable|required_with:longitude|numeric|between:-90,90',
            'longitude'       => 'nullable|required_with:latitude|numeric|between:-180,180',
            'foto_lampiran'   => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
            'is_anonim'       => 'nullable|boolean',
        ], [
            'judul_pengaduan.required' => 'Judul pengaduan wajib diisi.',
            'judul_pengaduan.min'      => 'Judul pengaduan minimal 10 karakter agar cukup deskriptif.',
            'kategori.required'        => 'Pilih kategori permasalahan.',
            'kategori.in'              => 'Kategori yang dipilih tidak valid.',
            'isi_laporan.required'     => 'Uraian permasalahan wajib diisi agar petugas dapat menindaklanjuti.',
            'isi_laporan.min'          => 'Uraian permasalahan minimal 20 karakter.',
            'lokasi_kejadian.required' => 'Lokasi kejadian wajib diisi (sebutkan RT/RW, nama jalan, atau patokan).',
            'lokasi_kejadian.min'      => 'Lokasi kejadian minimal 5 karakter.',
            'latitude.required_with'   => 'Koordinat lintang dan bujur harus diisi bersamaan.',
            'longitude.required_with'  => 'Koordinat lintang dan bujur harus diisi bersamaan.',
            'foto_lampiran.image'      => 'Bukti foto harus berupa gambar (JPG, JPEG, PNG).',
            'foto_lampiran.max'        => 'Ukuran bukti foto maksimal 3 MB.',
        ]);

        // Validasi Geofencing (Opsi A): jika koordinat diisi, wajib berada di dalam batas wilayah Kelurahan Poris Jaya
        if (isset($validated['latitude'], $validated['longitude']) && $validated['latitude'] !== '' && $validated['longitude'] !== '') {
            if (!WilayahPorisJaya::isInside((float) $validated['latitude'], (float) $validated['longitude'])) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'latitude' => 'Titik koordinat peta berada di luar wilayah administratif Kelurahan Poris Jaya. Silakan pilih titik di dalam area batas wilayah atau hapus titik koordinat.',
                    ]);
            }
        }

        DB::beginTransaction();
        try {
            // Generate Nomor Pengaduan: PJ-ADU-YYYYMM-XXXX
            $prefix = 'PJ-ADU-' . date('Ym') . '-';
            $latest = PengaduanMasyarakat::where('nomor_pengaduan', 'like', "{$prefix}%")
                ->lockForUpdate()
                ->latest('id')
                ->first();

            $nextSeq = 1;
            if ($latest) {
                $lastNum = (int) substr($latest->nomor_pengaduan, -4);
                $nextSeq = $lastNum + 1;
            }
            $nomorPengaduan = $prefix . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);

            // Upload foto lampiran jika ada
            $fotoPath = null;
            $fileMeta = null;
            if ($request->hasFile('foto_lampiran')) {
                $file = $request->file('foto_lampiran');
                $originalName = $file->getClientOriginalName();
                $fileSize = $file->getSize();
                $mimeType = $file->getMimeType();
                $storedName = 'bukti_' . Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '_' . time() . '.' . ($file->guessExtension() ?: 'jpg');
                $fotoPath = $file->storeAs("pengaduan/{$nomorPengaduan}", $storedName, 'local');
                $fileMeta = [
                    'nama_file_asli' => $originalName,
                    'path_file'      => $fotoPath,
                    'ukuran_file'    => $fileSize,
                    'tipe_mime'      => $mimeType,
                ];
            }

            $katObj = \App\Models\KategoriPengaduan::where('nama_kategori', $validated['kategori'])->first();

            $pengaduan = PengaduanMasyarakat::create([
                'nomor_pengaduan'       => $nomorPengaduan,
                'user_id'               => Auth::id(),
                'kategori_pengaduan_id' => $katObj?->id,
                'judul_pengaduan'       => $validated['judul_pengaduan'],
                'kategori'              => $validated['kategori'],
                'isi_laporan'     => $validated['isi_laporan'],
                'lokasi_kejadian' => $validated['lokasi_kejadian'],
                'latitude'        => $validated['latitude'] ?? null,
                'longitude'       => $validated['longitude'] ?? null,
                'foto_lampiran'   => $fotoPath,
                'status'          => 'Diajukan',
                'is_anonim'       => $validated['is_anonim'] ?? false,
            ]);

            if ($fileMeta) {
                DokumenPengaduan::create([
                    'pengaduan_masyarakat_id' => $pengaduan->id,
                    'diunggah_oleh'           => Auth::id(),
                    'jenis_dokumen_lampiran'  => 'Bukti Laporan Awal',
                    'nama_file_asli'          => $fileMeta['nama_file_asli'],
                    'path_file'               => $fileMeta['path_file'],
                    'ukuran_file'             => $fileMeta['ukuran_file'],
                    'tipe_mime'               => $fileMeta['tipe_mime'],
                    'keterangan'              => "Lampiran bukti laporan awal pengaduan {$nomorPengaduan}",
                ]);
            }

            // Catat Audit Log & Notifikasi
            AuditLog::catat('Pengajuan Pengaduan', 'Pengaduan', "Pengaduan {$nomorPengaduan} diajukan oleh " . Auth::user()->name);
            Notifikasi::kirim(
                Auth::id(),
                'Pengaduan Berhasil Dikirim',
                "Laporan '{$validated['judul_pengaduan']}' ({$nomorPengaduan}) telah diterima dan menunggu verifikasi petugas kelurahan.",
                route('warga.pengaduan.show', $nomorPengaduan),
                'info'
            );

            // Notifikasi untuk Petugas Kelurahan agar segera meninjau aduan masuk
            Notifikasi::kirimKePeran(
                'petugas',
                "Pengaduan Baru #{$nomorPengaduan}",
                "Laporan '{$validated['judul_pengaduan']}' ({$validated['kategori']}) masuk dan menunggu verifikasi petugas.",
                route('petugas.pengaduan.show', $nomorPengaduan),
                'pengaduan'
            );

            // Notifikasi informasi untuk Ketua RT & Ketua RW wilayah pelapor
            Notifikasi::kirimKePengurusWilayah(
                Auth::user(),
                'semua',
                "Pengaduan Lingkungan #{$nomorPengaduan}",
                "Warga wilayah Anda melaporkan '{$validated['judul_pengaduan']}' ({$validated['kategori']}) di {$validated['lokasi_kejadian']}.",
                route('rtrw.pengaduan.index'),
                'pengaduan'
            );

            DB::commit();

            return redirect()->route('warga.pengaduan.show', $pengaduan->nomor_pengaduan)
                ->with('success', "Pengaduan berhasil dikirim dengan Nomor Aduan: {$nomorPengaduan}. Petugas kelurahan akan segera meninjau laporan Anda.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan sistem saat mengirim pengaduan: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan detail pengaduan milik warga yang login.
     */
    public function show(string $nomorPengaduan)
    {
        $pengaduan = PengaduanMasyarakat::with(['pelapor', 'tindakLanjut.petugas', 'dokumenLampiran'])
            ->where('nomor_pengaduan', $nomorPengaduan)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $gisConfig = WilayahPorisJaya::leafletConfig();

        return view('warga.pengaduan.show', compact('pengaduan', 'gisConfig'));
    }
}
