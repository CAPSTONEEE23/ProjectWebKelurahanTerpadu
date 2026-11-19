<?php

namespace App\Http\Controllers\Lurah;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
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
    /**
     * Daftar permohonan surat sesuai kewenangan Lurah.
     */
    public function index(Request $request)
    {
        $status    = $request->query('status', 'menunggu'); // 'menunggu', 'semua', 'Disetujui', 'Selesai', 'Ditolak'
        $layananId = $request->query('layanan');
        $search    = trim($request->query('q', ''));

        $query = PermohonanLayanan::with(['pemohon', 'jenisLayanan', 'petugas']);

        if ($status === 'menunggu') {
            $query->where('status', 'Menunggu Persetujuan Lurah');
        } elseif ($status === 'kewenangan_lurah') {
            $query->whereHas('jenisLayanan', fn ($q) => $q->where('perlu_persetujuan_lurah', true));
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

        $status === 'menunggu' ? $query->oldest() : $query->latest();

        $permohonanList = $query->paginate(10)->withQueryString();

        $countMenunggu = PermohonanLayanan::where('status', 'Menunggu Persetujuan Lurah')->count();
        $countDisetujui = PermohonanLayanan::whereIn('status', ['Disetujui', 'Diproses', 'Selesai'])
            ->whereHas('jenisLayanan', fn ($q) => $q->where('perlu_persetujuan_lurah', true))
            ->count();

        $layananList = JenisLayanan::orderBy('nama_layanan')->get(['id', 'nama_layanan', 'perlu_persetujuan_lurah']);

        return view('lurah.permohonan.index', compact(
            'permohonanList', 'status', 'layananId', 'search', 'countMenunggu', 'countDisetujui', 'layananList'
        ));
    }

    /**
     * Detail berkas permohonan dan panel keputusan (persetujuan/penolakan) Lurah.
     */
    public function show(string $nomorTiket)
    {
        $permohonan = PermohonanLayanan::with([
            'pemohon',
            'petugas',
            'jenisLayanan.syarat',
            'dokumen.syarat',
            'riwayatStatus.user',
            'arsipSurat',
        ])->where('nomor_tiket', $nomorTiket)->firstOrFail();

        return view('lurah.permohonan.show', compact('permohonan'));
    }

    /**
     * Keputusan Persetujuan (Disetujui) atau Penolakan (Ditolak) oleh Lurah.
     */
    public function keputusan(Request $request, string $nomorTiket)
    {
        $permohonan = PermohonanLayanan::with('jenisLayanan')
            ->where('nomor_tiket', $nomorTiket)
            ->firstOrFail();

        if ($permohonan->status !== 'Menunggu Persetujuan Lurah') {
            return back()->with('error', "Berkas ini saat ini berstatus \"{$permohonan->status}\" dan tidak sedang dalam tahap menunggu persetujuan Lurah.");
        }

        $validated = $request->validate([
            'keputusan'     => 'required|in:Disetujui,Ditolak',
            'catatan_lurah' => 'nullable|required_if:keputusan,Ditolak|string|max:1000',
        ], [
            'keputusan.required'        => 'Silakan pilih keputusan persetujuan atau penolakan.',
            'catatan_lurah.required_if' => 'Alasan penolakan wajib diisi apabila permohonan ditolak oleh Lurah.',
        ]);

        $statusLama = $permohonan->status;
        $statusBaru = $validated['keputusan'];

        $keteranganDefault = $statusBaru === 'Disetujui'
            ? 'Permohonan telah disetujui dan disahkan oleh Lurah Poris Jaya. Diteruskan kembali ke loket petugas untuk penerbitan surat.'
            : 'Permohonan ditolak oleh Lurah Poris Jaya.';

        if (!empty($validated['catatan_lurah'])) {
            $keteranganDefault .= ' Catatan Lurah: ' . $validated['catatan_lurah'];
        }

        $gagal = DB::transaction(function () use ($permohonan, $statusLama, $statusBaru, $validated, $keteranganDefault) {
            $terkini = PermohonanLayanan::whereKey($permohonan->id)->lockForUpdate()->first();
            if (!$terkini || $terkini->status !== 'Menunggu Persetujuan Lurah') {
                return 'Berkas ini sudah diputuskan sebelumnya. Silakan muat ulang halaman.';
            }

            // Keputusan Lurah disimpan terpisah; catatan petugas tidak ditimpa.
            $permohonan->update([
                'status'                  => $statusBaru,
                'catatan_lurah'           => $validated['catatan_lurah'] ?? null,
                'diputuskan_lurah_oleh'   => Auth::id(),
                'tanggal_keputusan_lurah' => now(),
            ]);

            RiwayatStatusPermohonan::create([
                'permohonan_layanan_id' => $permohonan->id,
                'user_id'               => Auth::id(),
                'status_sebelumnya'     => $statusLama,
                'status_baru'           => $statusBaru,
                'keterangan'            => $keteranganDefault,
            ]);

            return null;
        });

        if ($gagal) {
            return back()->with('error', $gagal);
        }

        // Catat Audit Log
        AuditLog::catat(
            "Keputusan Lurah #{$permohonan->nomor_tiket}: {$statusBaru}",
            'Pelayanan',
            "Lurah memberikan keputusan '{$statusBaru}' untuk permohonan {$permohonan->jenisLayanan->nama_layanan}"
        );

        // Kirim Notifikasi ke Warga Pemohon
        Notifikasi::kirim(
            $permohonan->user_id,
            "Keputusan Lurah: Permohonan {$statusBaru}",
            "Berkas {$permohonan->nomor_tiket} ({$permohonan->jenisLayanan->nama_layanan}) telah {$statusBaru} oleh Lurah Poris Jaya.",
            route('warga.permohonan.show', $permohonan->nomor_tiket),
            $statusBaru === 'Disetujui' ? 'success' : 'danger'
        );

        // Kirim Notifikasi ke Petugas Verifikator agar bisa segera menyelesaikan cetak surat
        $petugasUsers = User::whereHas('role', fn ($r) => $r->where('nama_role', 'petugas'))->get();
        foreach ($petugasUsers as $ptg) {
            Notifikasi::kirim(
                $ptg->id,
                "Berkas {$permohonan->nomor_tiket} Telah {$statusBaru} Lurah",
                "Permohonan {$permohonan->jenisLayanan->nama_layanan} telah diputuskan oleh Lurah ({$statusBaru}). Silakan tindak lanjuti.",
                route('petugas.permohonan.show', $permohonan->nomor_tiket),
                'info'
            );
        }

        return redirect()->route('lurah.permohonan.show', $permohonan->nomor_tiket)
            ->with('success', "Keputusan Lurah untuk berkas {$permohonan->nomor_tiket} ({$statusBaru}) berhasil disimpan.");
    }
}
