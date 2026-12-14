<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DokumenPermohonan;
use App\Models\JenisLayanan;
use App\Models\Notifikasi;
use App\Models\PermohonanLayanan;
use App\Models\RiwayatStatusPermohonan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PermohonanController extends Controller
{
    /** Status yang boleh diberikan petugas walau pengantar RT/RW belum selesai. */
    private const STATUS_TANPA_PENGANTAR = ['Perlu Perbaikan', 'Ditolak'];

    /** Dokumen hanya boleh dinilai ulang selama berkas masih di tahap pemeriksaan. */
    private const STATUS_BOLEH_VALIDASI_DOKUMEN = ['Diajukan', 'Perlu Perbaikan'];

    /**
     * Menentukan daftar status tujuan yang diizinkan secara dinamis
     * berdasarkan apakah jenis layanan memerlukan persetujuan Lurah atau tidak.
     */
    public function getStatusTujuan(PermohonanLayanan $permohonan): array
    {
        $perluLurah = (bool) ($permohonan->jenisLayanan->perlu_persetujuan_lurah ?? false);

        if ($perluLurah) {
            $alur = [
                'Diajukan'                   => ['Menunggu Persetujuan Lurah', 'Perlu Perbaikan', 'Ditolak'],
                'Perlu Perbaikan'            => ['Menunggu Persetujuan Lurah', 'Ditolak'],
                'Diverifikasi'               => ['Menunggu Persetujuan Lurah'],
                'Menunggu Persetujuan Lurah' => [], // Kewenangan Lurah untuk Setujui / Tolak
                'Disetujui'                  => ['Diproses', 'Selesai'],
                'Diproses'                   => ['Selesai'],
                'Selesai'                    => [],
                'Ditolak'                    => [],
                'Dibatalkan'                 => [],
            ];
        } else {
            $alur = [
                'Diajukan'        => ['Diverifikasi', 'Perlu Perbaikan', 'Ditolak'],
                'Perlu Perbaikan' => ['Diverifikasi', 'Ditolak'],
                'Diverifikasi'    => ['Disetujui', 'Diproses'],
                'Disetujui'       => ['Diproses', 'Selesai'],
                'Diproses'        => ['Selesai'],
                'Selesai'         => [],
                'Ditolak'         => [],
                'Dibatalkan'      => [],
            ];
        }

        $tujuan = $alur[$permohonan->status] ?? [];

        // Selama pengantar RT/RW belum tuntas, petugas hanya boleh mengembalikan atau menolak.
        if (!$permohonan->pengantarRtRwSelesai()) {
            $tujuan = array_values(array_intersect($tujuan, self::STATUS_TANPA_PENGANTAR));
        }

        return $tujuan;
    }

    /**
     * Daftar seluruh permohonan masuk dengan filter status, layanan, pencarian, dan pengurutan aman.
     */
    public function index(Request $request)
    {
        $status    = $request->query('status', 'aktif');
        $layananId = $request->query('layanan');
        $search    = trim((string) $request->query('q', ''));

        $allowedSorts = ['nomor_tiket', 'pemohon', 'jenis_layanan', 'created_at', 'status'];
        $sortParam    = $request->query('sort');
        $sort         = in_array($sortParam, $allowedSorts, true) ? $sortParam : 'created_at';
        $defaultDir   = ($status === 'aktif' && empty($sortParam)) ? 'asc' : 'desc';
        $dir          = strtolower((string) $request->query('dir', $defaultDir)) === 'asc' ? 'asc' : 'desc';

        $query = PermohonanLayanan::with(['pemohon', 'petugas', 'jenisLayanan', 'dokumen'])
            ->select('t_permohonan_layanan.*');

        if ($status === 'aktif') {
            $query->whereIn('t_permohonan_layanan.status', [
                'Diajukan', 'Perlu Perbaikan', 'Diverifikasi', 'Menunggu Persetujuan Lurah', 'Disetujui', 'Diproses',
            ]);
        } elseif ($status !== 'semua') {
            $query->where('t_permohonan_layanan.status', $status);
        }

        if (!empty($layananId)) {
            $query->where('t_permohonan_layanan.jenis_layanan_id', $layananId);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('t_permohonan_layanan.nomor_tiket', 'like', "%{$search}%")
                  ->orWhereHas('pemohon', function ($sub) use ($search) {
                      $sub->where('name', 'like', "%{$search}%")
                          ->orWhere('nik', 'like', "%{$search}%");
                  })
                  ->orWhereHas('jenisLayanan', function ($sub) use ($search) {
                      $sub->where('nama_layanan', 'like', "%{$search}%");
                  });
            });
        }

        if ($sort === 'jenis_layanan') {
            $query->leftJoin('m_jenis_layanan', 't_permohonan_layanan.jenis_layanan_id', '=', 'm_jenis_layanan.id')
                ->orderBy('m_jenis_layanan.nama_layanan', $dir);
        } elseif ($sort === 'pemohon') {
            $query->leftJoin('m_users', 't_permohonan_layanan.user_id', '=', 'm_users.id')
                ->orderBy('m_users.name', $dir);
        } else {
            $query->orderBy("t_permohonan_layanan.{$sort}", $dir);
        }

        $permohonanList = $query->paginate(10)->withQueryString();

        $counts = PermohonanLayanan::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $layananList = JenisLayanan::orderBy('nama_layanan')->get(['id', 'nama_layanan']);

        return view('petugas.permohonan.index', compact(
            'permohonanList', 'status', 'layananId', 'search', 'counts', 'layananList', 'sort', 'dir'
        ));
    }

    /**
     * Halaman pemeriksaan detail berkas permohonan.
     */
    public function show(string $nomorTiket)
    {
        $permohonan = PermohonanLayanan::with([
            'pemohon.penduduk',
            'petugas',
            'jenisLayanan.syarat',
            'dokumen.syarat',
            'riwayatStatus.user',
            'arsipSurat',
        ])->where('nomor_tiket', $nomorTiket)->firstOrFail();

        $statusTujuan = $this->getStatusTujuan($permohonan);

        return view('petugas.permohonan.show', compact('permohonan', 'statusTujuan'));
    }

    /**
     * Validasi satu dokumen persyaratan (Valid / Tidak Valid) beserta catatannya.
     */
    public function validasiDokumen(Request $request, DokumenPermohonan $dokumen)
    {
        $validated = $request->validate([
            'status_validasi'  => 'required|in:Valid,Tidak Valid',
            'catatan_validasi' => 'nullable|required_if:status_validasi,Tidak Valid|string|max:500',
        ], [
            'catatan_validasi.required_if' => 'Catatan wajib diisi jika dokumen dinyatakan tidak valid, agar warga tahu apa yang harus diperbaiki.',
        ]);

        $permohonan = $dokumen->permohonan;

        if (!in_array($permohonan->status, self::STATUS_BOLEH_VALIDASI_DOKUMEN, true)) {
            return back()->with('error', "Dokumen tidak dapat dinilai ulang karena permohonan sudah berstatus \"{$permohonan->status}\".");
        }

        $dokumen->update([
            'status_validasi'  => $validated['status_validasi'],
            'catatan_validasi' => $validated['status_validasi'] === 'Valid' ? null : $validated['catatan_validasi'],
        ]);

        AuditLog::catat(
            "Validasi Dokumen #{$permohonan->nomor_tiket}",
            'Pelayanan',
            "Dokumen \"{$dokumen->syarat->nama_syarat}\" ditandai {$validated['status_validasi']} oleh " . Auth::user()->name
        );

        return back();
    }

    /**
     * Mengubah status permohonan sesuai alur yang diizinkan dan mencatat riwayatnya.
     */
    public function updateStatus(Request $request, string $nomorTiket)
    {
        $permohonan = PermohonanLayanan::with(['dokumen.syarat', 'jenisLayanan'])
            ->where('nomor_tiket', $nomorTiket)
            ->firstOrFail();

        $statusLama   = $permohonan->status;
        $statusTujuan = $this->getStatusTujuan($permohonan);

        if (!$permohonan->pengantarRtRwSelesai()
            && $request->filled('status')
            && !in_array($request->input('status'), self::STATUS_TANPA_PENGANTAR, true)) {
            return back()->with('error', "Permohonan belum dapat diproses karena surat pengantar RT/RW belum selesai (saat ini: {$permohonan->label_pengantar_wilayah}). Anda tetap dapat mengembalikan atau menolak berkas.");
        }

        $validated = $request->validate([
            'status'          => 'required|in:' . implode(',', $statusTujuan ?: ['-']),
            'catatan_petugas' => 'nullable|required_if:status,Perlu Perbaikan,Ditolak|string|max:1000',
        ], [
            'status.in'                    => "Status tidak dapat diubah dari \"{$statusLama}\" ke status tersebut.",
            'catatan_petugas.required_if'  => 'Catatan/alasan wajib diisi untuk status Perlu Perbaikan atau Ditolak.',
        ]);

        $statusBaru = $validated['status'];

        // Aturan bisnis: verifikasi / penerusan ke Lurah hanya bila semua dokumen wajib sudah valid
        if (in_array($statusBaru, ['Diverifikasi', 'Menunggu Persetujuan Lurah'], true)) {
            $belumValid = $permohonan->dokumen->filter(fn ($d) => $d->status_validasi !== 'Valid');
            if ($belumValid->isNotEmpty()) {
                return back()->with('error', 'Semua dokumen harus ditandai "Valid" sebelum permohonan dapat diverifikasi. Masih ada ' . $belumValid->count() . ' dokumen yang belum valid.');
            }
        }

        // Aturan bisnis: perbaikan harus menandai minimal satu dokumen tidak valid
        if ($statusBaru === 'Perlu Perbaikan' && !$permohonan->dokumen->contains('status_validasi', 'Tidak Valid')) {
            return back()->with('error', 'Tandai minimal satu dokumen sebagai "Tidak Valid" agar warga tahu berkas mana yang perlu diunggah ulang.');
        }

        $keteranganDefault = [
            'Diverifikasi'               => 'Seluruh berkas persyaratan telah diperiksa dan dinyatakan lengkap serta valid oleh petugas.',
            'Menunggu Persetujuan Lurah' => 'Berkas telah diverifikasi petugas dan diteruskan ke meja Lurah untuk persetujuan dan pengesahan.',
            'Disetujui'                  => 'Permohonan layanan telah disetujui dan siap untuk penerbitan surat.',
            'Diproses'                   => 'Surat sedang dalam proses pembuatan, penomoran, dan pencetakan.',
            'Selesai'                    => 'Surat telah selesai diterbitkan dan dapat diambil di loket pelayanan Kantor Kelurahan Poris Jaya.',
            'Perlu Perbaikan'            => 'Terdapat berkas yang perlu diperbaiki oleh pemohon.',
            'Ditolak'                    => 'Permohonan ditolak oleh petugas.',
        ];

        $gagal = DB::transaction(function () use ($permohonan, $statusLama, $statusBaru, $validated, $keteranganDefault) {
            // Cek ulang dengan kunci baris: tolak bila status sudah diubah orang lain sejak halaman dibuka.
            $terkini = PermohonanLayanan::whereKey($permohonan->id)->lockForUpdate()->first();
            if (!$terkini || $terkini->status !== $statusLama) {
                return 'Status permohonan baru saja diubah oleh petugas lain. Silakan muat ulang halaman.';
            }

            $permohonan->update([
                'status'          => $statusBaru,
                'petugas_id'      => Auth::id(),
                'catatan_petugas' => $validated['catatan_petugas'] ?? $permohonan->catatan_petugas,
                'tanggal_selesai' => $statusBaru === 'Selesai' ? now() : $permohonan->tanggal_selesai,
            ]);

            $keterangan = $keteranganDefault[$statusBaru] ?? "Status diubah menjadi {$statusBaru}.";
            if (!empty($validated['catatan_petugas'])) {
                $keterangan .= ' Catatan: ' . $validated['catatan_petugas'];
            }

            RiwayatStatusPermohonan::create([
                'permohonan_layanan_id' => $permohonan->id,
                'user_id'               => Auth::id(),
                'status_sebelumnya'     => $statusLama,
                'status_baru'           => $statusBaru,
                'keterangan'            => $keterangan,
            ]);

            // Arsip resmi (nomor surat + kode QR) diterbitkan tepat sekali, saat permohonan selesai.
            if ($statusBaru === 'Selesai') {
                $permohonan->terbitkanArsipSurat(Auth::id());
            }

            return null;
        });

        if ($gagal) {
            return back()->with('error', $gagal);
        }

        // Catat Audit Log
        AuditLog::catat(
            "Update Status Surat #{$permohonan->nomor_tiket}",
            'Pelayanan',
            "Status diubah dari {$statusLama} ke {$statusBaru} oleh " . Auth::user()->name
        );

        // Kirim Notifikasi In-App ke Warga Pemohon
        Notifikasi::kirim(
            $permohonan->user_id,
            "Status Surat {$permohonan->nomor_tiket}: {$statusBaru}",
            "Permohonan {$permohonan->jenisLayanan->nama_layanan} Anda saat ini berstatus: {$statusBaru}.",
            route('warga.permohonan.show', $permohonan->nomor_tiket),
            'pelayanan'
        );

        // Jika diteruskan ke Lurah, kirim notifikasi ke Lurah
        if ($statusBaru === 'Menunggu Persetujuan Lurah') {
            Notifikasi::kirimKePeran(
                'lurah',
                "Permohonan Butuh Persetujuan Lurah",
                "Berkas {$permohonan->nomor_tiket} ({$permohonan->jenisLayanan->nama_layanan}) telah diverifikasi petugas dan menunggu pengesahan Anda.",
                route('lurah.permohonan.show', $permohonan->nomor_tiket),
                'warning'
            );
        }

        return redirect()->route('petugas.permohonan.show', $permohonan->nomor_tiket)
            ->with('success', "Status permohonan {$permohonan->nomor_tiket} berhasil diubah menjadi \"{$statusBaru}\".");
    }
}
