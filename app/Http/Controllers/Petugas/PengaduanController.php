<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DokumenPengaduan;
use App\Models\Notifikasi;
use App\Models\PengaduanMasyarakat;
use App\Models\TindakLanjutPengaduan;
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
        'Diajukan'                       => ['Diverifikasi', 'Ditolak'],
        'Diverifikasi'                   => ['Ditindaklanjuti', 'Diteruskan ke Instansi Terkait', 'Ditolak'],
        'Ditindaklanjuti'                => ['Selesai', 'Diteruskan ke Instansi Terkait'],
        'Diteruskan ke Instansi Terkait' => ['Selesai'],
        'Selesai'                        => [],
        'Ditolak'                        => [],
    ];

    /**
     * Daftar seluruh pengaduan masuk dengan filter & pencarian.
     */
    public function index(Request $request)
    {
        $status    = $request->query('status', 'aktif');
        $kategori  = $request->query('kategori');
        $search    = trim($request->query('q', ''));

        $query = PengaduanMasyarakat::with(['pelapor', 'tindakLanjut']);

        if ($status === 'aktif') {
            $query->whereIn('status', ['Diajukan', 'Diverifikasi', 'Ditindaklanjuti', 'Diteruskan ke Instansi Terkait']);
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

        $status === 'aktif' ? $query->oldest() : $query->latest();

        $pengaduanList = $query->paginate(10)->withQueryString();

        $counts = PengaduanMasyarakat::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $kategoriList = [
            'Infrastruktur',
            'Kebersihan & Lingkungan',
            'Ketertiban & Keamanan',
            'Pelayanan Administrasi',
            'Sosial & Kemasyarakatan',
            'Lainnya',
        ];

        return view('petugas.pengaduan.index', compact(
            'pengaduanList', 'status', 'kategori', 'search', 'counts', 'kategoriList'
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

        return view('petugas.pengaduan.show', compact('pengaduan', 'statusTujuan'));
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

        $validated = $request->validate([
            'status'                    => 'required|in:' . implode(',', $statusTujuan ?: ['-']),
            'tindakan'                  => 'required|string|min:5|max:200',
            'keterangan'                => 'required|string|min:10|max:2000',
            'foto_bukti_tindak_lanjut'  => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
        ], [
            'status.in'            => "Status tidak dapat diubah dari \"{$statusLama}\" ke status tersebut.",
            'tindakan.required'    => 'Ringkasan tindakan wajib diisi (contoh: Pengecekan Lapangan, Perbaikan Jalan, dll.)',
            'tindakan.min'         => 'Ringkasan tindakan minimal 5 karakter.',
            'keterangan.required'  => 'Keterangan penanganan wajib diisi secara rinci.',
            'keterangan.min'       => 'Keterangan penanganan minimal 10 karakter.',
            'foto_bukti_tindak_lanjut.image' => 'Bukti foto harus berupa gambar (JPG, JPEG, PNG).',
            'foto_bukti_tindak_lanjut.max'   => 'Ukuran bukti foto maksimal 3 MB.',
        ]);

        // Upload bukti tindak lanjut jika ada
        $fotoBuktiPath = null;
        $fileMeta = null;
        if ($request->hasFile('foto_bukti_tindak_lanjut')) {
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

        DB::transaction(function () use ($pengaduan, $validated, $fotoBuktiPath, $fileMeta) {
            $pengaduan->update([
                'status' => $validated['status'],
            ]);

            TindakLanjutPengaduan::create([
                'pengaduan_masyarakat_id'   => $pengaduan->id,
                'petugas_id'                => Auth::id(),
                'status_pengaduan'          => $validated['status'],
                'tindakan'                  => $validated['tindakan'],
                'keterangan'                => $validated['keterangan'],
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
                    'keterangan'              => "Bukti penanganan: {$validated['tindakan']}",
                ]);
            }
        });

        // Audit Log
        AuditLog::catat(
            "Update Pengaduan #{$pengaduan->nomor_pengaduan}",
            'Pengaduan',
            "Status diperbarui menjadi {$validated['status']}. Tindakan: {$validated['tindakan']}"
        );

        // Notifikasi In-App untuk Warga
        Notifikasi::kirim(
            $pengaduan->user_id,
            "Pengaduan {$pengaduan->nomor_pengaduan} Diperbarui",
            "Status pengaduan Anda saat ini: {$validated['status']}. Tindakan petugas: {$validated['tindakan']}.",
            route('warga.pengaduan.show', $pengaduan->nomor_pengaduan),
            'pengaduan'
        );

        return redirect()->route('petugas.pengaduan.show', $pengaduan->nomor_pengaduan)
            ->with('success', "Tindak lanjut berhasil dicatat. Status pengaduan {$pengaduan->nomor_pengaduan} diubah menjadi \"{$validated['status']}\".");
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
                    'pelapor'          => $item->is_anonim ? 'Warga (Anonim)' : ($item->pelapor->name ?? 'Warga Poris Jaya'),
                    'tanggal'          => $item->created_at->translatedFormat('d M Y, H:i'),
                    'foto'             => $item->foto_lampiran ? route('berkas.pengaduan', $item->nomor_pengaduan) : null,
                    'url'              => route('petugas.pengaduan.show', $item->nomor_pengaduan),
                ];
            } else {
                $tanpaKoordinat[] = $item;
            }
        }

        $kategoriList = [
            'Infrastruktur',
            'Kebersihan & Lingkungan',
            'Ketertiban & Keamanan',
            'Pelayanan Administrasi',
            'Sosial & Kemasyarakatan',
            'Lainnya',
        ];

        $statusList = [
            'Diajukan',
            'Diverifikasi',
            'Ditindaklanjuti',
            'Diteruskan ke Instansi Terkait',
            'Selesai',
            'Ditolak',
        ];

        return view('petugas.pengaduan.gis', compact(
            'points', 'tanpaKoordinat', 'status', 'kategori', 'kategoriList', 'statusList'
        ));
    }
}
