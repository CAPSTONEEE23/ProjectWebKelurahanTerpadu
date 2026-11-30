<?php

namespace App\Http\Controllers;

use App\Models\ArsipSuratKeluar;
use App\Models\PengaturanKelurahan;
use App\Models\PermohonanLayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuratResmiController extends Controller
{
    /**
     * Cetak / Unduh Dokumen Surat Keterangan Resmi Ber-QR Code
     * Dapat diakses oleh Warga pemilik tiket (jika status Selesai) atau Aparatur (Petugas, Lurah, Admin).
     */
    public function cetakSuratResmi(string $nomorTiket)
    {
        $permohonan = PermohonanLayanan::with([
            'pemohon.wilayahRw',
            'pemohon.wilayahRt',
            'petugas',
            'jenisLayanan',
            'arsipSurat',
        ])->where('nomor_tiket', $nomorTiket)->firstOrFail();

        $user = Auth::user();

        if ($user->isWarga()) {
            if ($permohonan->user_id !== $user->id) {
                abort(403, 'Anda tidak memiliki akses terhadap dokumen permohonan ini.');
            }
            if ($permohonan->status !== 'Selesai') {
                return redirect()->route('warga.permohonan.show', $permohonan->nomor_tiket)
                    ->with('error', 'Dokumen surat resmi hanya dapat dicetak/diunduh setelah permohonan berstatus Selesai.');
            }
        } elseif (!$user->hasRole(['admin', 'petugas', 'lurah'])) {
            abort(403, 'Akses ditolak.');
        }

        // Surat resmi ber-QR hanya ada setelah permohonan dinyatakan Selesai oleh petugas.
        if ($permohonan->status !== 'Selesai') {
            return back()->with('error', 'Surat resmi baru dapat dicetak setelah permohonan berstatus Selesai.');
        }

        $arsip = $permohonan->arsipSurat;
        if (!$arsip) {
            return back()->with('error', 'Arsip surat untuk permohonan ini belum tersedia. Silakan hubungi petugas loket kelurahan.');
        }
        $pengaturan = PengaturanKelurahan::getAktif();

        return view('surat.cetak-resmi', compact('permohonan', 'arsip', 'pengaturan'));
    }

    /**
     * Cetak Bukti Tanda Terima Pengajuan (Dapat diakses oleh Warga pemilik maupun Petugas/Lurah/Admin).
     */
    public function tandaTerima(string $nomorTiket)
    {
        $permohonan = PermohonanLayanan::with([
            'pemohon',
            'petugas',
            'jenisLayanan',
            'dokumen.syarat',
            'arsipSurat',
        ])->where('nomor_tiket', $nomorTiket)->firstOrFail();

        $user = Auth::user();

        if ($user->isWarga()) {
            abort_unless($permohonan->user_id === $user->id, 403, 'Anda tidak memiliki akses terhadap tanda terima ini.');
        } elseif ($user->isRtRw()) {
            // Pengurus RT/RW hanya untuk warga di wilayahnya.
            abort_unless($user->berwenangAtasWarga($permohonan->pemohon), 403, 'Tanda terima ini bukan untuk warga di wilayah Anda.');
        } elseif (!$user->hasRole(['admin', 'petugas', 'lurah'])) {
            abort(403, 'Akses ditolak.');
        }

        return view('warga.permohonan.tanda-terima', compact('permohonan'));
    }

    /**
     * Halaman Publik Verifikasi Keaslian Surat Elektronik (Saat Scan QR Code / Input Kode Verifikasi).
     */
    public function verifikasiPublik(Request $request, ?string $kode = null)
    {
        $kodeInput = trim($kode ?? $request->query('kode', ''));
        $arsip = null;

        if (!empty($kodeInput)) {
            $arsip = ArsipSuratKeluar::with([
                'permohonan.pemohon.wilayahRw',
                'permohonan.jenisLayanan',
                'permohonan.petugas',
                'petugasPenerbit',
            ])
            ->where('kode_verifikasi', $kodeInput)
            ->orWhere('nomor_surat_resmi', $kodeInput)
            ->orWhereHas('permohonan', function ($q) use ($kodeInput) {
                $q->where('nomor_tiket', $kodeInput);
            })
            ->first();
        }

        $pengaturan = PengaturanKelurahan::getAktif();

        return view('portal.verifikasi-surat', compact('kodeInput', 'arsip', 'pengaturan'));
    }
}

