<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\DokumenPermohonan;
use App\Models\JenisLayanan;
use App\Models\PermohonanLayanan;
use App\Models\RiwayatStatusPermohonan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PermohonanController extends Controller
{
    /**
     * Alur status yang diizinkan (status sekarang => daftar status tujuan).
     * Menjaga agar petugas tidak melompati tahapan verifikasi.
     */
    public const ALUR_STATUS = [
        'Diajukan'        => ['Diverifikasi', 'Perlu Perbaikan', 'Ditolak'],
        'Perlu Perbaikan' => ['Diverifikasi', 'Ditolak'],
        'Diverifikasi'    => ['Diproses', 'Perlu Perbaikan'],
        'Diproses'        => ['Selesai'],
        'Selesai'         => [],
        'Ditolak'         => [],
    ];

    /**
     * Daftar seluruh permohonan masuk dengan filter status, layanan, dan pencarian.
     */
    public function index(Request $request)
    {
        $status    = $request->query('status', 'aktif');
        $layananId = $request->query('layanan');
        $search    = trim($request->query('q', ''));

        $query = PermohonanLayanan::with(['pemohon', 'jenisLayanan', 'dokumen']);

        if ($status === 'aktif') {
            $query->whereIn('status', ['Diajukan', 'Perlu Perbaikan', 'Diverifikasi', 'Diproses']);
        } elseif ($status !== 'semua') {
            $query->where('status', $status);
        }

        if (!empty($layananId)) {
            $query->where('jenis_layanan_id', $layananId);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_tiket', 'like', "%{$search}%")
                  ->orWhereHas('pemohon', function ($sub) use ($search) {
                      $sub->where('name', 'like', "%{$search}%")
                          ->orWhere('nik', 'like', "%{$search}%");
                  });
            });
        }

        // Antrean aktif: yang paling lama masuk ditangani lebih dulu (FIFO)
        $status === 'aktif' ? $query->oldest() : $query->latest();

        $permohonanList = $query->paginate(10)->withQueryString();

        $counts = PermohonanLayanan::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $layananList = JenisLayanan::orderBy('nama_layanan')->get(['id', 'nama_layanan']);

        return view('petugas.permohonan.index', compact(
            'permohonanList', 'status', 'layananId', 'search', 'counts', 'layananList'
        ));
    }

    /**
     * Halaman pemeriksaan detail berkas permohonan.
     */
    public function show(string $nomorTiket)
    {
        $permohonan = PermohonanLayanan::with([
            'pemohon',
            'petugas',
            'jenisLayanan.syarat',
            'dokumen.syarat',
            'riwayatStatus.user',
        ])->where('nomor_tiket', $nomorTiket)->firstOrFail();

        $statusTujuan = self::ALUR_STATUS[$permohonan->status] ?? [];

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

        if (in_array($permohonan->status, ['Selesai', 'Ditolak'])) {
            return back()->with('error', 'Dokumen tidak dapat diubah karena permohonan sudah ' . strtolower($permohonan->status) . '.');
        }

        $dokumen->update([
            'status_validasi'  => $validated['status_validasi'],
            'catatan_validasi' => $validated['status_validasi'] === 'Valid' ? null : $validated['catatan_validasi'],
        ]);

        return back()->with('success', "Dokumen \"{$dokumen->syarat->nama_syarat}\" ditandai {$validated['status_validasi']}.");
    }

    /**
     * Mengubah status permohonan sesuai alur yang diizinkan dan mencatat riwayatnya.
     */
    public function updateStatus(Request $request, string $nomorTiket)
    {
        $permohonan = PermohonanLayanan::with('dokumen.syarat')
            ->where('nomor_tiket', $nomorTiket)
            ->firstOrFail();

        $statusLama   = $permohonan->status;
        $statusTujuan = self::ALUR_STATUS[$statusLama] ?? [];

        $validated = $request->validate([
            'status'          => 'required|in:' . implode(',', $statusTujuan ?: ['-']),
            'catatan_petugas' => 'nullable|required_if:status,Perlu Perbaikan,Ditolak|string|max:1000',
        ], [
            'status.in'                    => "Status tidak dapat diubah dari \"{$statusLama}\" ke status tersebut.",
            'catatan_petugas.required_if'  => 'Catatan/alasan wajib diisi untuk status Perlu Perbaikan atau Ditolak.',
        ]);

        $statusBaru = $validated['status'];

        // Aturan bisnis: verifikasi hanya bila semua dokumen wajib sudah valid
        if ($statusBaru === 'Diverifikasi') {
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
            'Diverifikasi'    => 'Seluruh berkas persyaratan telah diperiksa dan dinyatakan lengkap serta valid.',
            'Diproses'        => 'Surat sedang dalam proses pembuatan, penomoran, dan penandatanganan oleh pejabat berwenang.',
            'Selesai'         => 'Surat telah selesai diterbitkan dan dapat diambil di loket pelayanan Kantor Kelurahan Poris Jaya.',
            'Perlu Perbaikan' => 'Terdapat berkas yang perlu diperbaiki oleh pemohon.',
            'Ditolak'         => 'Permohonan ditolak oleh petugas.',
        ];

        DB::transaction(function () use ($permohonan, $statusLama, $statusBaru, $validated, $keteranganDefault) {
            $permohonan->update([
                'status'          => $statusBaru,
                'petugas_id'      => Auth::id(),
                'catatan_petugas' => $validated['catatan_petugas'] ?? $permohonan->catatan_petugas,
                'tanggal_selesai' => $statusBaru === 'Selesai' ? now() : $permohonan->tanggal_selesai,
            ]);

            $keterangan = $keteranganDefault[$statusBaru];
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
        });

        return redirect()->route('petugas.permohonan.show', $permohonan->nomor_tiket)
            ->with('success', "Status permohonan {$permohonan->nomor_tiket} berhasil diubah menjadi \"{$statusBaru}\".");
    }
}
