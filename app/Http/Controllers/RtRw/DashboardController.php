<?php

namespace App\Http\Controllers\RtRw;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\KegiatanMasyarakat;
use App\Models\Notifikasi;
use App\Models\PengaduanMasyarakat;
use App\Models\PermohonanLayanan;
use App\Models\RiwayatStatusPermohonan;
use App\Models\User;
use App\Models\WilayahRt;
use App\Models\WilayahRw;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller implements HasMiddleware
{
    /**
     * Akun pengurus wajib memiliki data RW. Tanpa itu cakupan wilayahnya tidak diketahui,
     * sehingga akses ditolak (bukan diarahkan ke RW tertentu).
     */
    public static function middleware(): array
    {
        return [
            function ($request, $next) {
                if (User::nomorWilayah(optional($request->user())->rw) === null) {
                    abort(403, 'Akun Anda belum terhubung ke wilayah RW. Silakan hubungi admin kelurahan untuk melengkapi data wilayah.');
                }

                return $next($request);
            },
        ];
    }

    /**
     * Helper untuk mendapatkan nomor RW 3 digit (misal: '005') dari akun Pengurus RT/RW
     */
    protected function getNomorRw(): string
    {
        $rw = User::nomorWilayah(Auth::user()->rw) ?? 0;
        return str_pad((string) $rw, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Pastikan pemohon permohonan berada dalam cakupan wilayah pengurus yang login.
     * Di luar cakupan dijawab 404 agar keberadaan tiket tidak terbuka.
     */
    protected function pastikanDalamCakupan(PermohonanLayanan $permohonan): void
    {
        abort_unless(Auth::user()->berwenangAtasWarga($permohonan->pemohon), 404);
    }

    /**
     * Cek apakah keputusan pengantar boleh diambil pada tahap sekarang.
     * Mengembalikan pesan kesalahan, atau null bila boleh.
     */
    protected function alasanTidakBolehMemutuskan(PermohonanLayanan $permohonan, User $pengurus): ?string
    {
        if (!$permohonan->jenisLayanan?->perlu_pengantar_rt_rw) {
            return 'Layanan ini tidak memerlukan surat pengantar RT/RW.';
        }

        if ($permohonan->dibatalkanPemohon()) {
            return 'Permohonan ini telah dibatalkan oleh pemohon, sehingga pengantar tidak dapat diproses lagi.';
        }

        if ($permohonan->status === 'Ditolak') {
            return 'Permohonan ini telah ditolak, sehingga pengantar tidak dapat diproses lagi.';
        }

        if ($permohonan->status !== 'Diajukan') {
            return 'Permohonan ini sudah diproses petugas kelurahan atau telah selesai, sehingga pengantar tidak dapat diubah lagi.';
        }

        $tahap = $permohonan->rekomendasi_rt_rw;

        if ($pengurus->isKetuaRt()) {
            return in_array($tahap, ['Menunggu', 'Menunggu Verifikasi RT'], true)
                ? null
                : 'Permohonan ini sudah tidak berada pada tahap verifikasi Ketua RT.';
        }

        return $tahap === 'Menunggu Verifikasi RW'
            ? null
            : 'Pengantar harus diverifikasi Ketua RT terlebih dahulu sebelum dapat disahkan Ketua RW.';
    }

    /**
     * Helper untuk mendapatkan nomor RT 3 digit jika yang login adalah Ketua RT (null jika Ketua RW)
     */
    protected function getNomorRt(): ?string
    {
        $rt = trim((string) (Auth::user()->rt ?? ''));
        if ($rt === '') {
            return null;
        }
        return str_pad(preg_replace('/[^0-9]/', '', $rt), 3, '0', STR_PAD_LEFT);
    }

    /**
     * Terapkan Role-Based Data Filtering (Ketua RT spesifik vs Ketua RW cakupan seluruh RT)
     */
    protected function applyWargaScope($query, ?WilayahRw $wilayahRw = null)
    {
        $nomorRw = $this->getNomorRw();
        $nomorRwInt = ltrim($nomorRw, '0') ?: '1';
        $nomorRt = $this->getNomorRt();

        $query->where(function ($q) use ($nomorRw, $nomorRwInt, $wilayahRw) {
            $q->where('rw', $nomorRw)
              ->orWhere('rw', $nomorRwInt);
            if ($wilayahRw) {
                $q->orWhere('wilayah_rw_id', $wilayahRw->id);
            }
        });

        // Jika yang login adalah Ketua RT spesifik, filter hanya warga RT tersebut
        if ($nomorRt !== null) {
            $nomorRtInt = ltrim($nomorRt, '0') ?: '1';
            $query->where(function ($q) use ($nomorRt, $nomorRtInt) {
                $q->where('rt', $nomorRt)
                  ->orWhere('rt', $nomorRtInt);
            });
        }

        return $query;
    }

    /**
     * Dashboard Utama Mitra Kewilayahan Pengurus RT / RW (Satu Template, Beda Judul & Cakupan Data)
     */
    public function index()
    {
        $user = Auth::user();
        $nomorRw = $this->getNomorRw();
        $nomorRt = $this->getNomorRt();

        $wilayahRw = WilayahRw::with('rtList')->where('nomor_rw', $nomorRw)->first();

        // Query warga sesuai cakupan jabatan (Ketua RT = 1 RT, Ketua RW = seluruh RT di RW tersebut)
        $wargaScopeQuery = User::whereHas('role', fn($q) => $q->where('nama_role', 'warga'));
        $this->applyWargaScope($wargaScopeQuery, $wilayahRw);

        $totalWarga = (clone $wargaScopeQuery)->count();

        // Query permohonan surat dari warga sesuai cakupan RT / RW
        $permohonanScopeQuery = PermohonanLayanan::with(['pemohon', 'jenisLayanan'])
            ->whereHas('pemohon', function ($q) use ($wilayahRw) {
                $this->applyWargaScope($q, $wilayahRw);
            });

        // Antrean menunggu sesuai level jabatan (RT vs RW) — hanya tiket aktif berstatus Diajukan
        if ($nomorRt !== null) {
            $menungguCount = (clone $permohonanScopeQuery)
                ->where('status', 'Diajukan')
                ->whereIn('rekomendasi_rt_rw', ['Menunggu', 'Menunggu Verifikasi RT'])
                ->count();
            $selesaiCount = (clone $permohonanScopeQuery)
                ->whereIn('rekomendasi_rt_rw', ['Menunggu Verifikasi RW', 'Disetujui', 'Disetujui RT & RW'])
                ->count();
        } else {
            // Ketua RW hanya mengesahkan pengantar yang sudah lolos Ketua RT
            $menungguCount = (clone $permohonanScopeQuery)
                ->where('status', 'Diajukan')
                ->where('rekomendasi_rt_rw', 'Menunggu Verifikasi RW')
                ->count();
            $selesaiCount = (clone $permohonanScopeQuery)
                ->whereIn('rekomendasi_rt_rw', ['Disetujui', 'Disetujui RT & RW'])
                ->count();
        }

        $stats = [
            'total_warga'          => $totalWarga,
            'total_rt'             => $nomorRt ? 1 : ($wilayahRw ? $wilayahRw->rtList->count() : WilayahRt::count()),
            'menunggu_rekomendasi' => $menungguCount,
            'sudah_direkomendasi'  => $selesaiCount,
            'total_permohonan'     => (clone $permohonanScopeQuery)->count(),
        ];

        $permohonanTerbaru = (clone $permohonanScopeQuery)
            ->latest()
            ->take(5)
            ->get();

        // Pengaduan warga di wilayah RT/RW ini
        $pengaduanScopeQuery = PengaduanMasyarakat::with(['pelapor', 'tindakLanjut'])
            ->whereHas('pelapor', function ($sub) use ($wilayahRw) {
                $this->applyWargaScope($sub, $wilayahRw);
            });

        $stats['total_pengaduan'] = (clone $pengaduanScopeQuery)->count();

        $pengaduanWilayah = (clone $pengaduanScopeQuery)
            ->latest()
            ->take(4)
            ->get();

        $agendaKegiatan = KegiatanMasyarakat::where('is_publikasi', true)
            ->latest('tanggal_kegiatan')
            ->take(3)
            ->get();

        return view('rtrw.dashboard', compact(
            'user',
            'nomorRw',
            'nomorRt',
            'wilayahRw',
            'stats',
            'permohonanTerbaru',
            'pengaduanWilayah',
            'agendaKegiatan'
        ));
    }

    /**
     * Daftar Permohonan Surat Warga di Lingkungan RT/RW (Verifikasi Berjenjang RT -> RW)
     */
    public function permohonanIndex(Request $request)
    {
        $nomorRw = $this->getNomorRw();
        $nomorRt = $this->getNomorRt();
        $wilayahRw = WilayahRw::where('nomor_rw', $nomorRw)->first();

        $filter = $request->query('filter', 'semua');
        $search = trim((string) $request->query('q', ''));

        $allowedSorts = ['nomor_tiket', 'created_at', 'rekomendasi_rt_rw', 'status'];
        $sort         = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'created_at';
        $dir          = strtolower((string) $request->query('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $baseQuery = PermohonanLayanan::with(['pemohon', 'jenisLayanan', 'verifikatorRtRw'])
            ->whereHas('pemohon', function ($q) use ($wilayahRw) {
                $this->applyWargaScope($q, $wilayahRw);
            });

        $counts = [
            'semua'       => (clone $baseQuery)->count(),
            'menunggu_rt' => (clone $baseQuery)->where('status', 'Diajukan')->whereIn('rekomendasi_rt_rw', ['Menunggu', 'Menunggu Verifikasi RT'])->count(),
            'menunggu_rw' => (clone $baseQuery)->where('status', 'Diajukan')->where('rekomendasi_rt_rw', 'Menunggu Verifikasi RW')->count(),
            'selesai'     => (clone $baseQuery)->whereIn('rekomendasi_rt_rw', ['Disetujui', 'Disetujui RT & RW'])->count(),
            'langsung'    => (clone $baseQuery)->where('rekomendasi_rt_rw', 'Tidak Diperlukan')->count(),
        ];

        $query = clone $baseQuery;

        if ($filter === 'menunggu') {
            $query->where('status', 'Diajukan');
            if ($nomorRt !== null) {
                $query->whereIn('rekomendasi_rt_rw', ['Menunggu', 'Menunggu Verifikasi RT']);
            } else {
                $query->where('rekomendasi_rt_rw', 'Menunggu Verifikasi RW');
            }
        } elseif ($filter === 'menunggu_rt') {
            $query->where('status', 'Diajukan')->whereIn('rekomendasi_rt_rw', ['Menunggu', 'Menunggu Verifikasi RT']);
        } elseif ($filter === 'menunggu_rw') {
            $query->where('status', 'Diajukan')->where('rekomendasi_rt_rw', 'Menunggu Verifikasi RW');
        } elseif ($filter === 'selesai') {
            $query->whereIn('rekomendasi_rt_rw', ['Disetujui', 'Disetujui RT & RW']);
        } elseif ($filter === 'langsung') {
            $query->where('rekomendasi_rt_rw', 'Tidak Diperlukan');
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_tiket', 'like', "%{$search}%")
                  ->orWhereHas('pemohon', fn($sub) => $sub->where('name', 'like', "%{$search}%")->orWhere('nik', 'like', "%{$search}%"))
                  ->orWhereHas('jenisLayanan', fn($sub) => $sub->where('nama_layanan', 'like', "%{$search}%"));
            });
        }

        $permohonanList = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();

        return view('rtrw.permohonan.index', compact(
            'permohonanList',
            'counts',
            'filter',
            'search',
            'nomorRw',
            'nomorRt',
            'sort',
            'dir'
        ));
    }

    /**
     * Detail Permohonan Warga & Form Verifikasi Berjenjang Ketua RT / Ketua RW
     */
    public function permohonanShow(string $nomorTiket)
    {
        $nomorRw = $this->getNomorRw();
        $nomorRt = $this->getNomorRt();

        $permohonan = PermohonanLayanan::with([
            'pemohon',
            'jenisLayanan',
            'dokumen.syarat',
            'riwayatStatus.user',
            'verifikatorRtRw',
            'arsipSurat',
        ])->where('nomor_tiket', $nomorTiket)->firstOrFail();

        $this->pastikanDalamCakupan($permohonan);

        $alasanTerkunci = $this->alasanTidakBolehMemutuskan($permohonan, Auth::user());
        $bolehMemutuskan = $alasanTerkunci === null;

        return view('rtrw.permohonan.show', compact(
            'permohonan',
            'nomorRw',
            'nomorRt',
            'bolehMemutuskan',
            'alasanTerkunci'
        ));
    }

    /**
     * Simpan Keputusan Verifikasi Ketua RT atau Pengesahan Ketua RW
     */
    public function permohonanRekomendasi(Request $request, string $nomorTiket)
    {
        $permohonan = PermohonanLayanan::with(['pemohon', 'jenisLayanan'])
            ->where('nomor_tiket', $nomorTiket)
            ->firstOrFail();

        $this->pastikanDalamCakupan($permohonan);

        if ($pesan = $this->alasanTidakBolehMemutuskan($permohonan, Auth::user())) {
            return back()->with('error', $pesan);
        }

        $validated = $request->validate([
            'keputusan'     => ['required', 'in:setuju,tolak'],
            'catatan_rt_rw' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'keputusan.required'     => 'Pilih keputusan verifikasi pengantar.',
            'catatan_rt_rw.required' => 'Catatan atau nomor surat pengantar wajib diisi.',
            'catatan_rt_rw.min'      => 'Catatan verifikasi minimal 5 karakter.',
        ]);

        $user = Auth::user();
        $isRt = $user->isKetuaRt();
        $jabatan = $user->label_jabatan_wilayah;
        $statusLama = $permohonan->status;

        if ($validated['keputusan'] === 'setuju') {
            if ($isRt) {
                $statusPengantarBaru = 'Menunggu Verifikasi RW';
                $labelTahap = "Diverifikasi oleh {$jabatan} (Diteruskan ke Ketua RW)";
                $pesanFlash = "Pengantar tingkat RT berhasil disetujui dan otomatis diteruskan ke antrean Ketua RW " . $this->getNomorRw() . ".";
            } else {
                $statusPengantarBaru = 'Disetujui RT & RW';
                $labelTahap = "Disahkan oleh {$jabatan} (Diteruskan ke Loket Kelurahan)";
                $pesanFlash = "Pengantar tingkat RW berhasil disahkan dan diteruskan ke Loket Petugas Kelurahan.";
            }
            $statusLoketBaru = $permohonan->status;
        } else {
            $statusPengantarBaru = 'Ditolak RT/RW';
            $statusLoketBaru = 'Perlu Perbaikan';
            $labelTahap = "Dikembalikan oleh {$jabatan} (Perlu Perbaikan)";
            $pesanFlash = "Permohonan dikembalikan kepada warga untuk perbaikan data/berkas.";
        }

        $gagal = DB::transaction(function () use ($permohonan, $user, $jabatan, $validated, $statusLoketBaru, $statusPengantarBaru, $labelTahap, $statusLama) {
            $terkini = PermohonanLayanan::with('jenisLayanan')->lockForUpdate()->find($permohonan->id);
            if (!$terkini || ($pesan = $this->alasanTidakBolehMemutuskan($terkini, $user))) {
                return $pesan ?? 'Permohonan tidak ditemukan.';
            }

            $terkini->update([
                'status'                    => $statusLoketBaru,
                'rekomendasi_rt_rw'         => $statusPengantarBaru,
                'catatan_rt_rw'             => "[{$jabatan}] " . $validated['catatan_rt_rw'],
                'diverifikasi_rt_rw_oleh'   => $user->id,
                'tanggal_rekomendasi_rt_rw' => now(),
            ]);

            RiwayatStatusPermohonan::create([
                'permohonan_layanan_id' => $terkini->id,
                'user_id'               => $user->id,
                'status_sebelumnya'     => $statusLama,
                'status_baru'           => $statusLoketBaru,
                'keterangan'            => "[{$labelTahap}] {$validated['catatan_rt_rw']}",
            ]);

            AuditLog::catat(
                "Verifikasi {$jabatan} Tiket #{$terkini->nomor_tiket}",
                'Kewilayahan RT/RW',
                "{$user->name} ({$jabatan}) menetapkan status '{$statusPengantarBaru}' untuk permohonan {$terkini->nomor_tiket}"
            );

            Notifikasi::kirim(
                $terkini->user_id,
                "Pembaruan Pengantar {$jabatan} — Tiket {$terkini->nomor_tiket}",
                "{$jabatan} ({$user->name}): {$labelTahap}. Catatan: \"{$validated['catatan_rt_rw']}\"",
                route('warga.permohonan.show', $terkini->nomor_tiket),
                $validated['keputusan'] === 'setuju' ? 'info' : 'warning'
            );

            // Rantai notifikasi berjenjang ke tahap berikutnya saat disetujui
            if ($validated['keputusan'] === 'setuju') {
                $terkini->loadMissing('pemohon', 'jenisLayanan');
                $namaLayanan = $terkini->jenisLayanan->nama_layanan ?? 'surat';
                $namaPemohon = $terkini->pemohon->name ?? 'Warga';

                if ($user->isKetuaRt() && $terkini->pemohon) {
                    // Ketua RT menyetujui -> beri tahu Ketua RW wilayah tersebut
                    Notifikasi::kirimKePengurusWilayah(
                        $terkini->pemohon,
                        'rw',
                        "Pengesahan Pengantar RW #{$terkini->nomor_tiket}",
                        "Pengantar {$namaLayanan} milik {$namaPemohon} telah disetujui {$jabatan} dan menunggu pengesahan Ketua RW.",
                        route('rtrw.permohonan.show', $terkini->nomor_tiket),
                        'pelayanan'
                    );
                } elseif (!$user->isKetuaRt()) {
                    // Ketua RW mengesahkan -> beri tahu Petugas Kelurahan bahwa berkas siap diperiksa
                    Notifikasi::kirimKePeran(
                        'petugas',
                        "Pengantar RT/RW Selesai #{$terkini->nomor_tiket}",
                        "Permohonan {$namaLayanan} dari {$namaPemohon} telah disahkan {$jabatan} dan siap diverifikasi di loket.",
                        route('petugas.permohonan.show', $terkini->nomor_tiket),
                        'pelayanan'
                    );
                }
            }

            return null;
        });

        if ($gagal) {
            return back()->with('error', $gagal);
        }

        return redirect()->route('rtrw.permohonan.show', $permohonan->nomor_tiket)
            ->with('success', $pesanFlash);
    }

    /**
     * Monitoring Laporan Pengaduan Warga di Wilayah RT/RW
     */
    public function pengaduanIndex(Request $request)
    {
        $nomorRw = $this->getNomorRw();
        $nomorRt = $this->getNomorRt();
        $wilayahRw = WilayahRw::where('nomor_rw', $nomorRw)->first();
        $statusFilter = $request->query('status', 'semua');
        $search = trim((string) $request->query('q', ''));

        $allowedSorts = ['nomor_pengaduan', 'judul_pengaduan', 'created_at', 'status'];
        $sort         = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'created_at';
        $dir          = strtolower((string) $request->query('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $query = PengaduanMasyarakat::with(['pelapor', 'tindakLanjut.petugas', 'dokumenLampiran'])
            ->whereHas('pelapor', function ($sub) use ($wilayahRw) {
                $this->applyWargaScope($sub, $wilayahRw);
            });

        if ($statusFilter !== 'semua') {
            $query->where('status', $statusFilter);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_pengaduan', 'like', "%{$search}%")
                  ->orWhere('judul_pengaduan', 'like', "%{$search}%")
                  ->orWhere('lokasi_kejadian', 'like', "%{$search}%");
            });
        }

        $pengaduanList = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();

        return view('rtrw.pengaduan.index', compact(
            'pengaduanList', 'nomorRw', 'nomorRt', 'statusFilter', 'search', 'sort', 'dir'
        ));
    }

    /**
     * Direktori Data Warga yang Berdomisili di Wilayah RT/RW
     */
    public function wargaIndex(Request $request)
    {
        $nomorRw = $this->getNomorRw();
        $nomorRt = $this->getNomorRt();
        $wilayahRw = WilayahRw::with('rtList')->where('nomor_rw', $nomorRw)->first();

        $rtFilter = $nomorRt ?: $request->query('rt');
        $search = trim((string) $request->query('q', ''));

        $allowedSorts = ['name', 'rt', 'nik'];
        $sort         = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'name';
        $dir          = strtolower((string) $request->query('dir', 'asc')) === 'desc' ? 'desc' : 'asc';

        $query = User::whereHas('role', fn($q) => $q->where('nama_role', 'warga'))
            ->withCount(['permohonanLayanan', 'pengaduanMasyarakat']);

        $this->applyWargaScope($query, $wilayahRw);

        if ($nomorRt === null && !empty($rtFilter)) {
            $rtInt = ltrim($rtFilter, '0') ?: '1';
            $query->where(function ($q) use ($rtFilter, $rtInt) {
                $q->where('rt', $rtFilter)->orWhere('rt', $rtInt);
            });
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        $wargaList = $query->orderBy($sort, $dir)->paginate(12)->withQueryString();

        return view('rtrw.warga.index', compact(
            'wargaList', 'wilayahRw', 'nomorRw', 'nomorRt', 'rtFilter', 'search', 'sort', 'dir'
        ));
    }
}
