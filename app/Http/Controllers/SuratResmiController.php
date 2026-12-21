<?php

namespace App\Http\Controllers;

use App\Models\ArsipSuratKeluar;
use App\Models\Penduduk;
use App\Models\PengaturanKelurahan;
use App\Models\PermohonanLayanan;
use App\Rules\NikPorisJaya;
use App\Support\Samarkan;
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
        $penduduk = $permohonan->pemohon?->nik
            ? Penduduk::where('nik', $permohonan->pemohon->nik)->first()
            : null;

        return view('surat.cetak-resmi', compact('permohonan', 'arsip', 'pengaturan', 'penduduk'));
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

        if ($permohonan->dibatalkanPemohon() || $permohonan->status === 'Ditolak') {
            return back()->with('error', 'Tanda terima tidak tersedia untuk permohonan yang telah dibatalkan atau ditolak.');
        }

        $pengaturan = PengaturanKelurahan::getAktif();

        return view('warga.permohonan.tanda-terima', compact('permohonan', 'pengaturan'));
    }

    /**
     * Cetak / Lihat Surat Pengantar RT/RW Elektronik (terbit setelah disetujui Ketua RT & disahkan Ketua RW).
     * Dapat diakses oleh Warga pemilik, Pengurus RT/RW wilayah terkait, serta Petugas/Lurah/Admin.
     */
    public function pengantarRtRw(string $nomorTiket)
    {
        $permohonan = PermohonanLayanan::with([
            'pemohon.wilayahRw',
            'pemohon.wilayahRt',
            'jenisLayanan',
            'verifikatorRtRw',
            'riwayatStatus.user',
        ])->where('nomor_tiket', $nomorTiket)->firstOrFail();

        $user = Auth::user();

        if ($user->isWarga()) {
            abort_unless($permohonan->user_id === $user->id, 403, 'Anda tidak memiliki akses terhadap surat pengantar ini.');
        } elseif ($user->isRtRw()) {
            abort_unless($user->berwenangAtasWarga($permohonan->pemohon), 403, 'Surat pengantar ini bukan untuk warga di wilayah Anda.');
        } elseif (!$user->hasRole(['admin', 'petugas', 'lurah'])) {
            abort(403, 'Akses ditolak.');
        }

        if ($permohonan->dibatalkanPemohon()) {
            return back()->with('error', 'Surat Pengantar RT/RW tidak berlaku karena permohonan telah dibatalkan oleh pemohon.');
        }

        if ($permohonan->rekomendasi_rt_rw === 'Tidak Diperlukan' || !$permohonan->pengantarRtRwSelesai()) {
            return back()->with('error', 'Surat Pengantar RT/RW baru tersedia setelah diverifikasi Ketua RT dan disahkan Ketua RW.');
        }

        $pengaturan = PengaturanKelurahan::getAktif();
        $penduduk = $permohonan->pemohon?->nik
            ? Penduduk::where('nik', $permohonan->pemohon->nik)->first()
            : null;

        // Nomor surat pengantar mengikuti format Kelurahan Poris Jaya: 001/RT-004/XII/2026
        $tanggalSah = $permohonan->tanggal_rekomendasi_rt_rw ?? $permohonan->updated_at ?? now();
        $romawi = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'];
        $rtNomor = str_pad(preg_replace('/\D/', '', (string) ($permohonan->pemohon->rt ?? '001')) ?: '001', 3, '0', STR_PAD_LEFT);
        $rwNomor = str_pad(preg_replace('/\D/', '', (string) ($permohonan->pemohon->rw ?? '001')) ?: '001', 3, '0', STR_PAD_LEFT);
        $nomorPengantar = sprintf(
            '%s/RT-%s/%s/%s',
            str_pad((string) $permohonan->id, 3, '0', STR_PAD_LEFT),
            $rtNomor,
            $romawi[(int) $tanggalSah->format('n')] ?? 'I',
            $tanggalSah->format('Y')
        );

        // Ambil nama & waktu pengesahan Ketua RT dan Ketua RW dari riwayat / master wilayah
        $logRt = $permohonan->riwayatStatus->first(fn ($r) => str_contains((string) $r->keterangan, 'Diverifikasi oleh Ketua RT'));
        $logRw = $permohonan->riwayatStatus->first(fn ($r) => str_contains((string) $r->keterangan, 'Disahkan oleh Ketua RW'));

        $namaKetuaRt = $logRt?->user?->name
            ?? $permohonan->pemohon?->wilayahRt?->nama_ketua_rt
            ?? "Ketua RT {$rtNomor}";
        $namaKetuaRw = $logRw?->user?->name
            ?? $permohonan->verifikatorRtRw?->name
            ?? $permohonan->pemohon?->wilayahRw?->nama_ketua_rw
            ?? "Ketua RW {$rwNomor}";

        // Deteksi jenis kelamin dari data penduduk atau NIK
        $jkKode = $penduduk?->jenis_kelamin ?? NikPorisJaya::deteksiJenisKelamin((string) ($permohonan->pemohon->nik ?? ''));
        $jenisKelamin = match ($jkKode) {
            'P' => 'Perempuan',
            'L' => 'Laki-laki',
            default => '-',
        };

        return view('surat.pengantar-rtrw', compact(
            'permohonan',
            'pengaturan',
            'penduduk',
            'nomorPengantar',
            'rtNomor',
            'rwNomor',
            'tanggalSah',
            'namaKetuaRt',
            'namaKetuaRw',
            'logRt',
            'logRw',
            'jenisKelamin'
        ));
    }

    /**
     * Halaman Publik Verifikasi Keaslian Surat Elektronik (Saat Scan QR Code / Input Kode Verifikasi).
     */
    public function verifikasiPublik(Request $request, ?string $kode = null)
    {
        $kodeInput = trim($kode ?? $request->query('kode', ''));
        $arsip = null;

        if (!empty($kodeInput)) {
            // Hanya kode verifikasi (dari QR) atau nomor surat resmi. Nomor tiket tidak diterima
            // karena berurutan dan mudah ditebak.
            $arsip = ArsipSuratKeluar::with(['permohonan.pemohon', 'permohonan.jenisLayanan'])
                ->where(fn ($q) => $q->where('kode_verifikasi', $kodeInput)->orWhere('nomor_surat_resmi', $kodeInput))
                ->first();
        }

        // Pemegang kode verifikasi memegang suratnya, sehingga nama lengkap boleh dicocokkan.
        // Pencarian lewat nomor surat (berurutan) hanya mendapat nama yang disamarkan.
        $lewatKode = $arsip && strcasecmp($arsip->kode_verifikasi, $kodeInput) === 0;
        $namaPemohon = $arsip?->permohonan?->pemohon?->name;
        if ($namaPemohon && !$lewatKode) {
            $namaPemohon = Samarkan::nama($namaPemohon);
        }

        $pengaturan = PengaturanKelurahan::getAktif();

        return view('portal.verifikasi-surat', compact('kodeInput', 'arsip', 'pengaturan', 'lewatKode', 'namaPemohon'));
    }
}

