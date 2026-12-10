<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DokumenPengaduan;
use App\Models\Notifikasi;
use App\Models\KategoriPengaduan;
use App\Models\PengaduanMasyarakat;
use App\Models\TindakLanjutPengaduan;
use App\Models\WilayahRw;
use App\Support\WilayahPorisJaya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PengaduanController extends Controller
{
    /**
     * Alur status pengaduan yang diizinkan.
     */
    public const ALUR_STATUS = [
        'Diajukan'                       => ['Diterima', 'Ditolak'],
        'Diterima'                       => ['Ditindaklanjuti', 'Diteruskan ke Instansi Terkait', 'Selesai'],
        'Ditindaklanjuti'                => ['Selesai', 'Diteruskan ke Instansi Terkait'],
        'Diteruskan ke Instansi Terkait' => ['Selesai'],
        'Selesai'                        => [],
        'Ditolak'                        => [],
    ];

    /**
     * Daftar seluruh pengaduan masuk dengan filter, pencarian, dan pengurutan aman.
     */
    public function index(Request $request)
    {
        $status    = $request->query('status', 'aktif');
        $kategori  = $request->query('kategori');
        $search    = trim((string) $request->query('q', ''));

        $allowedSorts = ['nomor_pengaduan', 'judul_pengaduan', 'kategori', 'created_at', 'status'];
        $sortParam    = $request->query('sort');
        $sort         = in_array($sortParam, $allowedSorts, true) ? $sortParam : 'created_at';
        $defaultDir   = ($status === 'aktif' && empty($sortParam)) ? 'asc' : 'desc';
        $dir          = strtolower((string) $request->query('dir', $defaultDir)) === 'asc' ? 'asc' : 'desc';

        $query = PengaduanMasyarakat::with(['pelapor', 'tindakLanjut']);

        if ($status === 'aktif') {
            $query->whereIn('status', ['Diajukan', ...PengaduanMasyarakat::STATUS_DALAM_PROSES]);
        } elseif ($status !== 'semua') {
            $query->where('status', $status);
        }

        if (!empty($kategori)) {
            $query->where('kategori', $kategori);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_pengaduan', 'like', "%{$search}%")
                  ->orWhere('judul_pengaduan', 'like', "%{$search}%")
                  ->orWhere('lokasi_kejadian', 'like', "%{$search}%")
                  ->orWhereHas('pelapor', function ($sub) use ($search) {
                      $sub->where('name', 'like', "%{$search}%")
                          ->orWhere('nik', 'like', "%{$search}%");
                  });
            });
        }

        $query->orderBy($sort, $dir);

        $pengaduanList = $query->paginate(10)->withQueryString();

        $counts = PengaduanMasyarakat::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $kategoriList = KategoriPengaduan::daftarNamaUntukFilter();

        return view('petugas.pengaduan.index', compact(
            'pengaduanList', 'status', 'kategori', 'search', 'counts', 'kategoriList', 'sort', 'dir'
        ));
    }

    /**
     * Detail pengaduan dan halaman penanganan.
     */
    public function show(string $nomorPengaduan)
    {
        $pengaduan = PengaduanMasyarakat::with(['pelapor', 'tindakLanjut.petugas'])
            ->where('nomor_pengaduan', $nomorPengaduan)
            ->firstOrFail();

        $statusTujuan = self::ALUR_STATUS[$pengaduan->status] ?? [];
        $gisConfig = WilayahPorisJaya::leafletConfig();

        return view('petugas.pengaduan.show', compact('pengaduan', 'statusTujuan', 'gisConfig'));
    }

    /**
     * Menambahkan tindak lanjut pada pengaduan dan mengubah statusnya.
     */
    public function tindakLanjut(Request $request, string $nomorPengaduan)
    {
        $pengaduan = PengaduanMasyarakat::where('nomor_pengaduan', $nomorPengaduan)
            ->firstOrFail();

        $statusLama   = $pengaduan->status;
        $statusTujuan = self::ALUR_STATUS[$statusLama] ?? [];
        $statusDipilih = (string) $request->input('status');
        $butuhTindakan = in_array($statusDipilih, ['Ditindaklanjuti', 'Diteruskan ke Instansi Terkait', 'Selesai'], true);
        $butuhKeterangan = $statusDipilih !== 'Diterima';

        $validated = $request->validate([
            'status'                    => 'required|in:' . implode(',', $statusTujuan ?: ['-']),
            'tindakan'                  => $butuhTindakan ? 'required|string|min:5|max:200' : 'nullable|string|max:200',
            'keterangan'                => $butuhKeterangan ? 'required|string|min:10|max:2000' : 'nullable|string|max:2000',
            'foto_bukti_tindak_lanjut'  => $butuhTindakan ? 'nullable|image|mimes:jpg,jpeg,png|max:3072' : 'nullable',
        ], [
            'status.in'            => "Status tidak dapat diubah dari \"{$statusLama}\" ke status tersebut.",
            'tindakan.required'    => 'Ringkasan tindakan wajib diisi (contoh: Pengecekan Lapangan, Perbaikan Jalan, dll.)',
            'tindakan.min'         => 'Ringkasan tindakan minimal 5 karakter.',
            'keterangan.required'  => $statusDipilih === 'Ditolak'
                ? 'Alasan penolakan wajib diisi agar pelapor mengetahui pertimbangannya.'
                : 'Keterangan penanganan wajib diisi secara rinci.',
            'keterangan.min'       => $statusDipilih === 'Ditolak'
                ? 'Alasan penolakan minimal 10 karakter.'
                : 'Keterangan penanganan minimal 10 karakter.',
            'foto_bukti_tindak_lanjut.image' => 'Bukti foto harus berupa gambar (JPG, JPEG, PNG).',
            'foto_bukti_tindak_lanjut.max'   => 'Ukuran bukti foto maksimal 3 MB.',
        ]);

        $tindakanText = trim((string) ($validated['tindakan'] ?? ''));
        $keteranganText = trim((string) ($validated['keterangan'] ?? ''));

        if ($validated['status'] === 'Diterima') {
            $tindakanText = $tindakanText !== '' ? $tindakanText : 'Laporan Diterima';
            $keteranganText = $keteranganText !== ''
                ? $keteranganText
                : 'Laporan pengaduan telah diterima oleh petugas kelurahan dan masuk dalam agenda penanganan.';
        } elseif ($validated['status'] === 'Ditolak') {
            $tindakanText = $tindakanText !== '' ? $tindakanText : 'Laporan Ditolak';
        }

        // Upload bukti tindak lanjut hanya untuk tahap penanganan lapangan / koordinasi / selesai
        $fotoBuktiPath = null;
        $fileMeta = null;
        if ($butuhTindakan && $request->hasFile('foto_bukti_tindak_lanjut')) {
            $file = $request->file('foto_bukti_tindak_lanjut');
            $originalName = $file->getClientOriginalName();
            $fileSize = $file->getSize();
            $mimeType = $file->getMimeType();
            $storedName = 'tindak_' . Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '_' . time() . '.' . ($file->guessExtension() ?: 'jpg');
            $fotoBuktiPath = $file->storeAs("pengaduan/{$nomorPengaduan}/tindak_lanjut", $storedName, 'local');
            $fileMeta = [
                'nama_file_asli' => $originalName,
                'path_file'      => $fotoBuktiPath,
                'ukuran_file'    => $fileSize,
                'tipe_mime'      => $mimeType,
            ];
        }

        DB::transaction(function () use ($pengaduan, $validated, $tindakanText, $keteranganText, $fotoBuktiPath, $fileMeta) {
            $pengaduan->update([
                'status' => $validated['status'],
            ]);

            TindakLanjutPengaduan::create([
                'pengaduan_masyarakat_id'   => $pengaduan->id,
                'petugas_id'                => Auth::id(),
                'status_pengaduan'          => $validated['status'],
                'tindakan'                  => $tindakanText,
                'keterangan'                => $keteranganText,
                'foto_bukti_tindak_lanjut'  => $fotoBuktiPath,
            ]);

            if ($fileMeta) {
                DokumenPengaduan::create([
                    'pengaduan_masyarakat_id' => $pengaduan->id,
                    'diunggah_oleh'           => Auth::id(),
                    'jenis_dokumen_lampiran'  => 'Bukti Tindak Lanjut Petugas',
                    'nama_file_asli'          => $fileMeta['nama_file_asli'],
                    'path_file'               => $fileMeta['path_file'],
                    'ukuran_file'             => $fileMeta['ukuran_file'],
                    'tipe_mime'               => $fileMeta['tipe_mime'],
                    'keterangan'              => "Bukti penanganan: {$tindakanText}",
                ]);
            }
        });

        // Audit Log
        AuditLog::catat(
            "Update Pengaduan #{$pengaduan->nomor_pengaduan}",
            'Pengaduan',
            "Status diperbarui menjadi {$validated['status']}. Tindakan: {$tindakanText}"
        );

        // Notifikasi In-App untuk Warga
        $pesanNotif = $validated['status'] === 'Diterima'
            ? "Pengaduan {$pengaduan->nomor_pengaduan} telah diterima oleh petugas kelurahan dan masuk agenda penanganan."
            : "Status pengaduan Anda saat ini: {$validated['status']}. {$tindakanText}.";

        Notifikasi::kirim(
            $pengaduan->user_id,
            "Pengaduan {$pengaduan->nomor_pengaduan} Diperbarui",
            $pesanNotif,
            route('warga.pengaduan.show', $pengaduan->nomor_pengaduan),
            'pengaduan'
        );

        return redirect()->route('petugas.pengaduan.show', $pengaduan->nomor_pengaduan)
            ->with('success', "Status pengaduan {$pengaduan->nomor_pengaduan} berhasil diperbarui menjadi \"{$validated['status']}\".");
    }

    /**
     * Tampilan Pemetaan Peta GIS Pengaduan Masyarakat.
     */
    public function petaGis(Request $request)
    {
        $status    = $request->query('status', 'semua');
        $kategori  = $request->query('kategori');

        $query = PengaduanMasyarakat::with('pelapor')->latest();

        if ($status !== 'semua' && !empty($status)) {
            $query->where('status', $status);
        }

        if (!empty($kategori)) {
            $query->where('kategori', $kategori);
        }

        $allPengaduan = $query->get();

        // Pisahkan data yang memiliki koordinat valid dan tanpa koordinat
        $points = [];
        $tanpaKoordinat = [];

        foreach ($allPengaduan as $item) {
            if (!empty($item->latitude) && !empty($item->longitude) && is_numeric($item->latitude) && is_numeric($item->longitude)) {
                $points[] = [
                    'id'               => $item->id,
                    'nomor'            => $item->nomor_pengaduan,
                    'judul'            => $item->judul_pengaduan,
                    'kategori'         => $item->kategori,
                    'status'           => $item->status,
                    'lokasi'           => $item->lokasi_kejadian,
                    'latitude'         => (float) $item->latitude,
                    'longitude'        => (float) $item->longitude,
                    'di_dalam_wilayah' => WilayahPorisJaya::isInside((float) $item->latitude, (float) $item->longitude),
                    'pelapor'          => $item->is_anonim ? 'Warga (Anonim)' : ($item->pelapor->name ?? 'Warga Poris Jaya'),
                    'tanggal'          => $item->created_at->translatedFormat('d M Y, H:i'),
                    'foto'             => $item->foto_lampiran ? route('berkas.pengaduan', $item->nomor_pengaduan) : null,
                    'url'              => route('petugas.pengaduan.show', $item->nomor_pengaduan),
                ];
            } else {
                $tanpaKoordinat[] = $item;
            }
        }

        $rwPoints = WilayahRw::where('is_aktif', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('nomor_rw')
            ->get()
            ->map(fn ($rw) => [
                'nomor_rw'  => $rw->nomor_rw,
                'ketua'     => $rw->nama_ketua_rw,
                'alamat'    => $rw->alamat_sekretariat,
                'latitude'  => (float) $rw->latitude,
                'longitude' => (float) $rw->longitude,
            ])
            ->values()
            ->all();

        $gisConfig = WilayahPorisJaya::leafletConfig();

        $kategoriList = KategoriPengaduan::daftarNamaUntukFilter();

        $statusList = [
            'Diajukan',
            'Diterima',
            'Ditindaklanjuti',
            'Diteruskan ke Instansi Terkait',
            'Selesai',
            'Ditolak',
        ];

        return view('petugas.pengaduan.gis', compact(
            'points', 'tanpaKoordinat', 'status', 'kategori', 'kategoriList', 'statusList', 'rwPoints', 'gisConfig'
        ));
    }
}
