<?php

namespace App\Http\Controllers\Warga;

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
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PermohonanController extends Controller
{
    /**
     * Menampilkan daftar seluruh riwayat permohonan surat milik warga yang login.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();
        $statusFilter = $request->query('status', 'semua');
        $search = trim($request->query('q', ''));
        $sort = $request->query('sort', 'created_at');
        $dir = strtolower((string) $request->query('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $allowedSorts = ['nomor_tiket', 'jenis_layanan', 'created_at', 'status'];
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'created_at';
        }

        $statusDiproses = [
            'Diverifikasi',
            'Menunggu Persetujuan Lurah',
            'Disetujui',
            'Diproses',
        ];

        $query = PermohonanLayanan::with(['jenisLayanan', 'dokumen'])
            ->where('t_permohonan_layanan.user_id', $userId);

        if ($statusFilter === 'Diproses') {
            $query->whereIn('t_permohonan_layanan.status', $statusDiproses);
        } elseif ($statusFilter !== 'semua' && !empty($statusFilter)) {
            $query->where('t_permohonan_layanan.status', $statusFilter);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('t_permohonan_layanan.nomor_tiket', 'like', "%{$search}%")
                  ->orWhere('t_permohonan_layanan.catatan_pemohon', 'like', "%{$search}%")
                  ->orWhereHas('jenisLayanan', function ($sub) use ($search) {
                      $sub->where('nama_layanan', 'like', "%{$search}%")
                          ->orWhere('kode_layanan', 'like', "%{$search}%");
                  });
            });
        }

        if ($sort === 'jenis_layanan') {
            $query->leftJoin('m_jenis_layanan', 'm_jenis_layanan.id', '=', 't_permohonan_layanan.jenis_layanan_id')
                ->select('t_permohonan_layanan.*')
                ->orderBy('m_jenis_layanan.nama_layanan', $dir);
        } else {
            $query->orderBy("t_permohonan_layanan.{$sort}", $dir);
        }

        $permohonanList = $query->paginate(10)->withQueryString();

        // Statistik ringkas untuk tab filter: satu kueri pengelompokan.
        $perStatus = PermohonanLayanan::where('user_id', $userId)->groupBy('status')->selectRaw('status, count(*) as total')->pluck('total', 'status');
        $counts = [
            'semua'     => (int) $perStatus->sum(),
            'Diajukan'  => (int) ($perStatus['Diajukan'] ?? 0),
            'Diproses'  => (int) collect($statusDiproses)->sum(fn ($s) => $perStatus[$s] ?? 0),
            'Selesai'   => (int) ($perStatus['Selesai'] ?? 0),
            'Perbaikan' => (int) ($perStatus['Perlu Perbaikan'] ?? 0),
            'Ditolak'   => (int) ($perStatus['Ditolak'] ?? 0),
            'Dibatalkan' => (int) ($perStatus['Dibatalkan'] ?? 0),
        ];

        return view('warga.permohonan.index', compact('permohonanList', 'statusFilter', 'search', 'counts', 'sort', 'dir'));
    }

    /**
     * Katalog pemilihan jenis surat yang ingin diajukan.
     */
    public function create(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $alurFilter = (string) $request->query('alur', 'semua');

        $layananList = JenisLayanan::with('syarat')
            ->where('is_aktif', true)
            ->get();

        return view('warga.permohonan.create', compact('layananList', 'search', 'alurFilter'));
    }

    /**
     * Menampilkan formulir pengajuan surat untuk layanan tertentu.
     */
    public function form(string $slug)
    {
        $layanan = JenisLayanan::with(['syarat' => function ($q) {
            $q->orderBy('urutan', 'asc');
        }])->where('slug', $slug)->where('is_aktif', true)->firstOrFail();

        $user = Auth::user();

        return view('warga.permohonan.form', compact('layanan', 'user'));
    }

    /**
     * Memproses pengajuan surat baru dan menyimpan dokumen persyaratan.
     */
    public function store(Request $request)
    {
        // Layanan harus ada dan masih aktif (mencegah pengajuan layanan nonaktif lewat kiriman langsung).
        $request->validate([
            'jenis_layanan_id' => ['required', Rule::exists('m_jenis_layanan', 'id')->where('is_aktif', true)],
        ], [
            'jenis_layanan_id.required' => 'Pilih jenis surat yang ingin diajukan.',
            'jenis_layanan_id.exists'   => 'Layanan surat ini sedang tidak tersedia. Silakan pilih layanan lain.',
        ]);

        $layanan = JenisLayanan::with('syarat')->findOrFail($request->input('jenis_layanan_id'));

        // 1. Validasi Keperluan dan Pernyataan
        $rules = [
            'jenis_layanan_id' => 'required|exists:m_jenis_layanan,id',
            'catatan_pemohon'  => 'required|string|min:5|max:1000',
            'pernyataan'       => 'required|accepted',
        ];

        $messages = [
            'catatan_pemohon.required' => 'Keperluan pengajuan surat wajib diisi.',
            'catatan_pemohon.min'      => 'Keperluan pengajuan surat minimal 5 karakter.',
            'pernyataan.accepted'      => 'Anda wajib mencentang pernyataan kebenaran data.',
        ];

        // 2. Validasi Dinamis untuk Setiap Dokumen Persyaratan
        foreach ($layanan->syarat as $syarat) {
            $fieldName = 'syarat_' . $syarat->id;
            $maxKb = $syarat->max_size_kb ?? 2048;

            if ($syarat->is_wajib) {
                $rules[$fieldName] = "required|file|mimes:pdf,jpg,jpeg,png|max:{$maxKb}";
                $messages["{$fieldName}.required"] = "Berkas '{$syarat->nama_syarat}' wajib diunggah.";
            } else {
                $rules[$fieldName] = "nullable|file|mimes:pdf,jpg,jpeg,png|max:{$maxKb}";
            }

            $messages["{$fieldName}.mimes"] = "Berkas '{$syarat->nama_syarat}' harus berformat PDF, JPG, JPEG, atau PNG.";
            $messages["{$fieldName}.max"]   = "Ukuran berkas '{$syarat->nama_syarat}' maksimal " . round($maxKb / 1024, 1) . " MB.";
        }

        $isSku = strtoupper((string) $layanan->kode_layanan) === 'SKU';
        if ($isSku) {
            $rules['nama_usaha']   = 'required|string|min:3|max:150';
            $rules['jenis_usaha']  = 'required|string|min:3|max:150';
            $rules['alamat_usaha'] = 'required|string|min:5|max:255';

            $messages['nama_usaha.required']   = 'Nama usaha wajib diisi untuk pengajuan SKU.';
            $messages['jenis_usaha.required']  = 'Jenis / bidang usaha wajib diisi untuk pengajuan SKU.';
            $messages['alamat_usaha.required'] = 'Alamat lokasi usaha wajib diisi untuk pengajuan SKU.';
        }

        $validated = $request->validate($rules, $messages);

        $dataTambahan = $isSku ? [
            'nama_usaha'   => trim($validated['nama_usaha']),
            'jenis_usaha'  => trim($validated['jenis_usaha']),
            'alamat_usaha' => trim($validated['alamat_usaha']),
        ] : null;

        $berkasTersimpan = [];

        DB::beginTransaction();
        try {
            // 3. Generate Nomor Tiket Resmi: PJ-SRV-YYYYMM-XXXX
            $prefix = 'PJ-SRV-' . date('Ym') . '-';
            $latestPermohonan = PermohonanLayanan::where('nomor_tiket', 'like', "{$prefix}%")
                ->lockForUpdate()
                ->latest('id')
                ->first();

            $nextSequence = 1;
            if ($latestPermohonan) {
                $lastNum = (int) substr($latestPermohonan->nomor_tiket, -4);
                $nextSequence = $lastNum + 1;
            }
            $nomorTiket = $prefix . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);

            // 4. Buat Rekord Permohonan
            $permohonan = PermohonanLayanan::create([
                'nomor_tiket'       => $nomorTiket,
                'user_id'           => Auth::id(),
                'jenis_layanan_id'  => $layanan->id,
                'catatan_pemohon'   => $validated['catatan_pemohon'],
                'data_tambahan'     => $dataTambahan,
                'status'            => 'Diajukan',
                'rekomendasi_rt_rw' => $layanan->perlu_pengantar_rt_rw ? 'Menunggu Verifikasi RT' : 'Tidak Diperlukan',
            ]);

            // 5. Upload Dokumen Persyaratan
            foreach ($layanan->syarat as $syarat) {
                $fieldName = 'syarat_' . $syarat->id;

                if ($request->hasFile($fieldName)) {
                    $file = $request->file($fieldName);
                    $originalName = $file->getClientOriginalName();
                    $extension = $file->guessExtension() ?: 'bin';
                    $fileSize = $file->getSize(); // bytes
                    $mimeType = $file->getMimeType();

                    // Penamaan file yang aman & terstruktur
                    $storedName = 'syarat_' . $syarat->id . '_' . Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '_' . time() . '.' . $extension;
                    $path = $file->storeAs("dokumen_permohonan/{$nomorTiket}", $storedName, 'local');
                    $berkasTersimpan[] = $path;

                    DokumenPermohonan::create([
                        'permohonan_layanan_id' => $permohonan->id,
                        'syarat_layanan_id'     => $syarat->id,
                        'nama_file_asli'        => $originalName,
                        'path_file'             => $path,
                        'ukuran_file'           => $fileSize,
                        'tipe_mime'             => $mimeType,
                        'status_validasi'       => 'Menunggu',
                    ]);
                }
            }

            // 6. Buat Log Riwayat Status Pertama
            $keteranganAwal = $layanan->perlu_pengantar_rt_rw
                ? 'Permohonan berhasil dikirim oleh pemohon. Menunggu verifikasi pengantar oleh Ketua RT setempat.'
                : 'Permohonan berhasil dikirim oleh pemohon. Menunggu pemeriksaan berkas oleh petugas kelurahan.';

            RiwayatStatusPermohonan::create([
                'permohonan_layanan_id' => $permohonan->id,
                'user_id'               => Auth::id(),
                'status_sebelumnya'     => null,
                'status_baru'           => 'Diajukan',
                'keterangan'            => $keteranganAwal,
            ]);

            DB::commit();

            // Audit Log
            AuditLog::catat(
                "Pengajuan Surat #{$permohonan->nomor_tiket}",
                'Pelayanan',
                "Warga mengajukan permohonan {$layanan->nama_layanan}"
            );

            // Notifikasi untuk Pemohon
            $pemohon = Auth::user();
            $pesanPemohon = $layanan->perlu_pengantar_rt_rw
                ? "Permohonan {$layanan->nama_layanan} berhasil dikirim dan menunggu verifikasi Ketua RT."
                : "Permohonan {$layanan->nama_layanan} berhasil dikirim dan menunggu pemeriksaan petugas.";

            Notifikasi::kirim(
                $pemohon->id,
                "Permohonan Surat #{$permohonan->nomor_tiket} Terkirim",
                $pesanPemohon,
                route('warga.permohonan.show', $permohonan->nomor_tiket),
                'pelayanan'
            );

            // Notifikasi berjenjang: jika perlu pengantar RT/RW, kirim ke Ketua RT wilayah warga;
            // jika langsung loket, kirim ke Petugas Kelurahan.
            if ($layanan->perlu_pengantar_rt_rw) {
                Notifikasi::kirimKePengurusWilayah(
                    $pemohon,
                    'rt',
                    "Verifikasi Pengantar RT #{$permohonan->nomor_tiket}",
                    "Permohonan {$layanan->nama_layanan} dari {$pemohon->name} (RT {$pemohon->rt}/RW {$pemohon->rw}) menunggu verifikasi Ketua RT.",
                    route('rtrw.permohonan.show', $permohonan->nomor_tiket),
                    'pelayanan'
                );
            } else {
                Notifikasi::kirimKePeran(
                    'petugas',
                    "Permohonan Surat Baru #{$permohonan->nomor_tiket}",
                    "Permohonan {$layanan->nama_layanan} baru dari {$pemohon->name} menunggu verifikasi.",
                    route('petugas.permohonan.show', $permohonan->nomor_tiket),
                    'pelayanan'
                );
            }

            $pesanFlash = $layanan->perlu_pengantar_rt_rw
                ? "Permohonan berhasil diajukan dengan Nomor Tiket: {$nomorTiket}. Pengajuan Anda menunggu verifikasi pengantar Ketua RT setempat."
                : "Permohonan berhasil diajukan dengan Nomor Tiket: {$nomorTiket}. Petugas kami akan segera memverifikasi berkas Anda.";

            return redirect()->route('warga.permohonan.show', $permohonan->nomor_tiket)
                ->with('success', $pesanFlash);

        } catch (\Throwable $e) {
            DB::rollBack();
            // Bersihkan berkas yang sudah terlanjur tersimpan agar tidak menjadi berkas yatim.
            Storage::disk('local')->delete($berkasTersimpan);
            Log::error('Gagal menyimpan permohonan surat', ['user_id' => Auth::id(), 'pesan' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Maaf, permohonan Anda belum berhasil disimpan karena gangguan sistem. Silakan coba lagi beberapa saat lagi.');
        }
    }

    /**
     * Menampilkan detail status permohonan, riwayat verifikasi, dan dokumen yang diunggah.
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
        ])
        ->where('nomor_tiket', $nomorTiket)
        ->where('user_id', Auth::id())
        ->firstOrFail();

        return view('warga.permohonan.show', compact('permohonan'));
    }

    /**
     * Warga memperbaiki permohonan berstatus "Perlu Perbaikan":
     * mengganti berkas yang ditandai tidak valid, lalu permohonan kembali ke antrean pemeriksaan.
     * Jika sebelumnya ditolak pengurus RT/RW, verifikasi pengantar diulang dari Ketua RT.
     */
    public function perbaikan(Request $request, string $nomorTiket)
    {
        $permohonan = PermohonanLayanan::with(['dokumen.syarat', 'jenisLayanan'])
            ->where('nomor_tiket', $nomorTiket)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($permohonan->status !== 'Perlu Perbaikan') {
            return back()->with('error', 'Permohonan ini tidak sedang menunggu perbaikan dari Anda.');
        }

        $rules = ['catatan_perbaikan' => 'required|string|min:5|max:1000'];
        $messages = [
            'catatan_perbaikan.required' => 'Jelaskan secara singkat apa yang sudah Anda perbaiki.',
            'catatan_perbaikan.min'      => 'Penjelasan perbaikan minimal 5 karakter.',
        ];

        foreach ($permohonan->dokumen as $dok) {
            $field = "dokumen_{$dok->id}";
            $maxKb = $dok->syarat->max_size_kb ?? 2048;
            $nama = $dok->syarat->nama_syarat ?? 'berkas';
            $wajib = $dok->status_validasi === 'Tidak Valid' ? 'required' : 'nullable';

            $rules[$field] = "{$wajib}|file|mimes:pdf,jpg,jpeg,png|max:{$maxKb}";
            $messages["{$field}.required"] = "Berkas '{$nama}' dinyatakan perlu diperbaiki, silakan unggah berkas penggantinya.";
            $messages["{$field}.mimes"] = "Berkas '{$nama}' harus berformat PDF, JPG, JPEG, atau PNG.";
            $messages["{$field}.max"] = "Ukuran berkas '{$nama}' maksimal " . round($maxKb / 1024, 1) . ' MB.';
        }

        $validated = $request->validate($rules, $messages);

        $berkasBaru = [];
        $berkasLama = [];
        $ulangDariRt = $permohonan->rekomendasi_rt_rw === 'Ditolak RT/RW';

        try {
            DB::transaction(function () use ($request, $permohonan, $validated, $ulangDariRt, &$berkasBaru, &$berkasLama) {
                foreach ($permohonan->dokumen as $dok) {
                    $file = $request->file("dokumen_{$dok->id}");
                    if (!$file) {
                        continue;
                    }

                    $namaSimpan = 'syarat_' . $dok->syarat_layanan_id . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                        . '_' . time() . '.' . ($file->guessExtension() ?: 'bin');
                    $path = $file->storeAs("dokumen_permohonan/{$permohonan->nomor_tiket}", $namaSimpan, 'local');
                    $berkasBaru[] = $path;
                    $berkasLama[] = $dok->path_file;

                    $dok->update([
                        'nama_file_asli'   => $file->getClientOriginalName(),
                        'path_file'        => $path,
                        'ukuran_file'      => $file->getSize(),
                        'tipe_mime'        => $file->getMimeType(),
                        'status_validasi'  => 'Menunggu',
                        'catatan_validasi' => null,
                    ]);
                }

                $permohonan->update(array_filter([
                    'status'            => 'Diajukan',
                    'rekomendasi_rt_rw' => $ulangDariRt ? 'Menunggu Verifikasi RT' : null,
                ]));

                RiwayatStatusPermohonan::create([
                    'permohonan_layanan_id' => $permohonan->id,
                    'user_id'               => Auth::id(),
                    'status_sebelumnya'     => 'Perlu Perbaikan',
                    'status_baru'           => 'Diajukan',
                    'keterangan'            => 'Pemohon mengirim perbaikan berkas. Catatan pemohon: ' . $validated['catatan_perbaikan'],
                ]);
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($berkasBaru);
            Log::error('Gagal menyimpan perbaikan permohonan', ['tiket' => $nomorTiket, 'pesan' => $e->getMessage()]);

            return back()->with('error', 'Maaf, perbaikan belum berhasil disimpan karena gangguan sistem. Silakan coba lagi.');
        }

        // Berkas lama dihapus setelah data tersimpan dengan aman.
        foreach ($berkasLama as $path) {
            foreach (['local', 'public'] as $disk) {
                Storage::disk($disk)->delete($path);
            }
        }

        AuditLog::catat("Perbaikan Berkas #{$permohonan->nomor_tiket}", 'Pelayanan', 'Pemohon mengirim perbaikan berkas permohonan.');

        if ($ulangDariRt) {
            Notifikasi::kirimKePengurusWilayah(
                Auth::user(),
                'rt',
                "Perbaikan Berkas Pengantar #{$permohonan->nomor_tiket}",
                'Pemohon (' . Auth::user()->name . ') telah mengirim perbaikan berkas dan menunggu verifikasi ulang Ketua RT.',
                route('rtrw.permohonan.show', $permohonan->nomor_tiket),
                'pelayanan'
            );
        } else {
            Notifikasi::kirimKePeran(
                'petugas',
                "Perbaikan Berkas #{$permohonan->nomor_tiket}",
                'Pemohon telah mengirim perbaikan berkas dan permohonan kembali menunggu pemeriksaan.',
                route('petugas.permohonan.show', $permohonan->nomor_tiket),
                'pelayanan'
            );
        }

        $pesan = $ulangDariRt
            ? 'Perbaikan berhasil dikirim. Permohonan Anda akan diperiksa kembali oleh Ketua RT, lalu Ketua RW.'
            : 'Perbaikan berhasil dikirim. Petugas kelurahan akan memeriksa kembali berkas Anda.';

        return redirect()->route('warga.permohonan.show', $permohonan->nomor_tiket)->with('success', $pesan);
    }

    /**
     * Warga membatalkan permohonan surat secara mandiri selama belum diverifikasi petugas
     * (status masih 'Diajukan' atau 'Perlu Perbaikan').
     */
    public function batal(string $nomorTiket)
    {
        $permohonan = PermohonanLayanan::with(['jenisLayanan', 'pemohon'])
            ->where('nomor_tiket', $nomorTiket)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (!in_array($permohonan->status, ['Diajukan', 'Perlu Perbaikan'], true)) {
            return back()->with('error', 'Permohonan surat hanya dapat dibatalkan selama masih berstatus Diajukan atau Perlu Perbaikan (sebelum diverifikasi petugas).');
        }

        $statusLama = $permohonan->status;

        $gagal = DB::transaction(function () use ($permohonan, $statusLama) {
            $terkini = PermohonanLayanan::whereKey($permohonan->id)->lockForUpdate()->first();
            if (!$terkini || !in_array($terkini->status, ['Diajukan', 'Perlu Perbaikan'], true)) {
                return 'Permohonan sudah diproses sehingga tidak dapat dibatalkan lagi.';
            }

            $terkini->update([
                'status'          => 'Dibatalkan',
                'catatan_petugas' => 'Dibatalkan oleh pemohon secara mandiri.',
            ]);

            RiwayatStatusPermohonan::create([
                'permohonan_layanan_id' => $terkini->id,
                'user_id'               => Auth::id(),
                'status_sebelumnya'     => $statusLama,
                'status_baru'           => 'Dibatalkan',
                'keterangan'            => 'Permohonan surat dibatalkan secara mandiri oleh pemohon.',
            ]);

            return null;
        });

        if ($gagal) {
            return back()->with('error', $gagal);
        }

        AuditLog::catat(
            "Pembatalan Surat #{$permohonan->nomor_tiket}",
            'Pelayanan',
            'Pemohon membatalkan permohonan ' . ($permohonan->jenisLayanan->nama_layanan ?? 'surat') . " secara mandiri (sebelumnya: {$statusLama})."
        );

        if ($permohonan->jenisLayanan?->perlu_pengantar_rt_rw && !$permohonan->pengantarRtRwSelesai()) {
            Notifikasi::kirimKePengurusWilayah(
                Auth::user(),
                'semua',
                "Permohonan Surat #{$permohonan->nomor_tiket} Dibatalkan",
                'Pemohon membatalkan permohonan ' . ($permohonan->jenisLayanan->nama_layanan ?? 'surat') . ' secara mandiri.',
                route('rtrw.permohonan.show', $permohonan->nomor_tiket),
                'info'
            );
        } else {
            Notifikasi::kirimKePeran(
                'petugas',
                "Permohonan Surat #{$permohonan->nomor_tiket} Dibatalkan",
                'Pemohon membatalkan permohonan ' . ($permohonan->jenisLayanan->nama_layanan ?? 'surat') . ' secara mandiri.',
                route('petugas.permohonan.show', $permohonan->nomor_tiket),
                'info'
            );
        }

        return redirect()->route('warga.permohonan.index')
            ->with('success', "Permohonan surat {$nomorTiket} berhasil dibatalkan.");
    }

    /**
     * Tampilan cetak bukti tanda terima resmi untuk dibawa atau disimpan warga.
     */
    public function tandaTerima(string $nomorTiket)
    {
        $query = PermohonanLayanan::with([
            'pemohon',
            'jenisLayanan',
            'dokumen.syarat',
            'arsipSurat',
        ])->where('nomor_tiket', $nomorTiket);

        if (Auth::user()->isWarga()) {
            $query->where('user_id', Auth::id());
        }

        $permohonan = $query->firstOrFail();

        if ($permohonan->dibatalkanPemohon() || $permohonan->status === 'Ditolak') {
            return redirect()->route('warga.permohonan.show', $permohonan->nomor_tiket)
                ->with('error', 'Tanda terima tidak tersedia untuk permohonan yang telah dibatalkan atau ditolak.');
        }

        return view('warga.permohonan.tanda-terima', compact('permohonan'));
    }
}
