<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pengajuan layanan baru (surat dan peminjaman) hanya untuk warga yang NIK-nya
 * tercatat dan masih aktif di data kependudukan kelurahan.
 * Riwayat pengajuan lama tetap bisa dibuka; pengaduan tetap terbuka untuk semua warga.
 */
class PastikanPendudukAktif
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $alasan = $user?->isWarga() ? $user->alasanTidakBolehMengajukanLayanan() : null;

        if ($alasan === null) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            abort(403, $alasan);
        }

        return redirect()->route('warga.dashboard')->with('error', $alasan);
    }
}
