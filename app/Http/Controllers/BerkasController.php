<?php

namespace App\Http\Controllers;

use App\Models\DokumenPermohonan;
use App\Models\PeminjamanInventaris;
use App\Models\PengaduanMasyarakat;
use App\Models\TindakLanjutPengaduan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pelayanan berkas pribadi (KTP/KK, foto pengaduan) yang tersimpan privat.
 * Berkas tidak punya URL publik; setiap unduhan diperiksa hak aksesnya.
 */
class BerkasController extends Controller
{
    /** Berkas persyaratan permohonan surat. */
    public function permohonan(DokumenPermohonan $dokumen): Response
    {
        $permohonan = $dokumen->permohonan()->with('pemohon')->firstOrFail();

        $this->pastikanBerhak($permohonan->user_id, $permohonan->pemohon);

        return $this->kirim($dokumen->path_file, $dokumen->nama_file_asli);
    }

    /** Foto lampiran pengaduan. */
    public function fotoPengaduan(string $nomorPengaduan): Response
    {
        $pengaduan = PengaduanMasyarakat::with('pelapor')->where('nomor_pengaduan', $nomorPengaduan)->firstOrFail();

        $this->pastikanBerhak($pengaduan->user_id, $pengaduan->pelapor);

        return $this->kirim($pengaduan->foto_lampiran);
    }

    /** Foto bukti tindak lanjut petugas atas pengaduan. */
    public function buktiTindakLanjut(TindakLanjutPengaduan $tindakLanjut): Response
    {
        $pengaduan = $tindakLanjut->pengaduan()->with('pelapor')->firstOrFail();

        $this->pastikanBerhak($pengaduan->user_id, $pengaduan->pelapor);

        return $this->kirim($tindakLanjut->foto_bukti_tindak_lanjut);
    }

    /** Surat permohonan / pengantar peminjaman fasilitas. */
    public function suratPeminjaman(string $nomorPeminjaman): Response
    {
        $peminjaman = PeminjamanInventaris::with('peminjam')->where('nomor_peminjaman', $nomorPeminjaman)->firstOrFail();

        $this->pastikanBerhak($peminjaman->user_id, $peminjaman->peminjam);

        return $this->kirim($peminjaman->surat_permohonan, $peminjaman->nama_surat_asli);
    }

    /**
     * Pemilik berkas, aparatur kelurahan (admin, petugas, lurah),
     * dan pengurus RT/RW yang berwenang atas warga pemilik berkas.
     */
    protected function pastikanBerhak(int $pemilikId, ?User $pemilik): void
    {
        $user = Auth::user();

        $berhak = $user->id === $pemilikId
            || $user->hasRole(['admin', 'petugas', 'lurah'])
            || ($user->isRtRw() && $user->berwenangAtasWarga($pemilik));

        abort_unless($berhak, 403, 'Anda tidak memiliki akses terhadap berkas ini.');
    }

    /**
     * Kirim berkas dari penyimpanan privat. Berkas lama yang masih di disk publik
     * tetap dilayani lewat sini sampai dipindahkan (php artisan berkas:pindahkan-ke-privat).
     */
    protected function kirim(?string $path, ?string $namaAsli = null): Response
    {
        abort_if(blank($path) || str_contains($path, '..'), 404);

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return Storage::disk($disk)->response($path, $namaAsli, [
                    'X-Content-Type-Options' => 'nosniff',
                    'Cache-Control'          => 'private, no-store',
                ]);
            }
        }

        abort(404, 'Berkas tidak ditemukan.');
    }
}
