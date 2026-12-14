<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PermohonanLayanan extends Model
{
    use HasFactory;

    protected $table = 't_permohonan_layanan';

    /** Sudah lolos pemeriksaan awal dan sedang berjalan menuju penerbitan surat. */
    public const STATUS_DALAM_PROSES = ['Diverifikasi', 'Menunggu Persetujuan Lurah', 'Disetujui', 'Diproses'];

    /** Antrean kerja petugas loket (tidak termasuk yang sedang di meja Lurah). */
    public const STATUS_ANTREAN_PETUGAS = ['Diajukan', 'Perlu Perbaikan', 'Diverifikasi', 'Disetujui', 'Diproses'];

    protected $fillable = [
        'nomor_tiket',
        'user_id',
        'jenis_layanan_id',
        'catatan_pemohon',
        'data_tambahan',
        'status',
        'rekomendasi_rt_rw',
        'catatan_petugas',
        'catatan_rt_rw',
        'catatan_lurah',
        'diputuskan_lurah_oleh',
        'tanggal_keputusan_lurah',
        'petugas_id',
        'diverifikasi_rt_rw_oleh',
        'tanggal_selesai',
        'tanggal_rekomendasi_rt_rw',
    ];

    protected function casts(): array
    {
        return [
            'data_tambahan'             => 'array',
            'tanggal_selesai'           => 'datetime',
            'tanggal_rekomendasi_rt_rw' => 'datetime',
            'tanggal_keputusan_lurah'   => 'datetime',
        ];
    }

    public function pemohon(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function verifikatorRtRw(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_rt_rw_oleh');
    }

    public function lurahPemutus(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diputuskan_lurah_oleh');
    }

    public function jenisLayanan(): BelongsTo
    {
        return $this->belongsTo(JenisLayanan::class, 'jenis_layanan_id');
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenPermohonan::class, 'permohonan_layanan_id');
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatStatusPermohonan::class, 'permohonan_layanan_id')->latest();
    }

    public function arsipSurat(): HasOne
    {
        return $this->hasOne(ArsipSuratKeluar::class, 'permohonan_layanan_id');
    }

    /**
     * Apakah pengantar RT/RW sudah tuntas (atau memang tidak diperlukan layanan ini)?
     * Petugas baru boleh memproses permohonan ke tahap berikutnya bila ini bernilai true.
     */
    public function pengantarRtRwSelesai(): bool
    {
        if (!$this->jenisLayanan?->perlu_pengantar_rt_rw) {
            return true;
        }

        return in_array($this->rekomendasi_rt_rw, ['Disetujui RT & RW', 'Disetujui'], true);
    }

    /**
     * Terbitkan arsip surat keluar (nomor resmi + kode verifikasi QR) tepat satu kali.
     * Jika arsip sudah ada, arsip lama dikembalikan apa adanya — kode QR yang sudah tercetak tidak pernah berganti.
     * Hanya dipanggil saat permohonan dinyatakan Selesai (bukan saat halaman dibuka).
     */
    public function terbitkanArsipSurat(?int $penerbitId = null): ArsipSuratKeluar
    {
        return DB::transaction(function () use ($penerbitId) {
            $ada = ArsipSuratKeluar::where('permohonan_layanan_id', $this->id)->lockForUpdate()->first();
            if ($ada) {
                $this->setRelation('arsipSurat', $ada);

                return $ada;
            }

            $tanggal = $this->tanggal_selesai ?? now();
            $tahun = (int) $tanggal->format('Y');
            $kodeLayanan = strtoupper($this->jenisLayanan->kode_layanan ?? 'SRV');

            // Nomor urut berikutnya pada tahun berjalan (dikunci agar dua penerbitan bersamaan tidak bentrok).
            $urut = (int) ArsipSuratKeluar::where('tahun_surat', $tahun)->lockForUpdate()->max('nomor_urut');
            do {
                $urut++;
                $nomor = sprintf('470/%04d-%s/KEL.PJ/%d', $urut, $kodeLayanan, $tahun);
            } while (ArsipSuratKeluar::where('nomor_surat_resmi', $nomor)->exists());

            do {
                $kode = strtoupper(Str::random(16));
            } while (ArsipSuratKeluar::where('kode_verifikasi', $kode)->exists());

            $pengaturan = PengaturanKelurahan::getAktif();

            $arsip = ArsipSuratKeluar::create([
                'permohonan_layanan_id' => $this->id,
                'nomor_surat_resmi'     => $nomor,
                'tahun_surat'           => $tahun,
                'nomor_urut'            => $urut,
                'tanggal_terbit'        => $tanggal->toDateString(),
                'pejabat_penandatangan' => $pengaturan->nama_lurah ?? 'Lurah Poris Jaya',
                'nip_penandatangan'     => $pengaturan->nip_lurah,
                'jabatan_penandatangan' => $pengaturan->jabatan_penandatangan ?? 'LURAH PORIS JAYA',
                'diterbitkan_oleh'      => $penerbitId ?? $this->petugas_id,
                'kode_verifikasi'       => $kode,
                'keterangan'            => "Arsip resmi surat keluar untuk tiket {$this->nomor_tiket}",
            ]);

            $this->setRelation('arsipSurat', $arsip);

            return $arsip;
        });
    }

    /**
     * Apakah permohonan dibatalkan secara mandiri oleh pemohon.
     * Pembatalan punya status sendiri agar tidak terhitung sebagai penolakan.
     */
    public function dibatalkanPemohon(): bool
    {
        return $this->status === 'Dibatalkan';
    }

    /** Status akhir: permohonan tidak akan diproses lagi. */
    public function sudahBerakhir(): bool
    {
        return in_array($this->status, ['Selesai', 'Ditolak', 'Dibatalkan'], true);
    }

    /**
     * Di meja siapa berkas ini sekarang (ditampilkan ke pemohon).
     */
    public function getPosisiBerkasAttribute(): string
    {
        $rt = $this->pemohon?->rt;
        $rw = $this->pemohon?->rw;

        return match (true) {
            $this->status === 'Dibatalkan'                 => 'Dibatalkan oleh pemohon',
            $this->status === 'Ditolak'                    => 'Proses dihentikan (permohonan ditolak)',
            $this->status === 'Selesai'                    => 'Selesai, surat telah terbit',
            $this->status === 'Perlu Perbaikan'            => 'Menunggu perbaikan berkas dari pemohon',
            $this->status === 'Menunggu Persetujuan Lurah' => 'Lurah Poris Jaya (menunggu persetujuan)',
            in_array($this->status, ['Disetujui', 'Diproses', 'Diverifikasi'], true) => 'Petugas Loket Kelurahan (penerbitan surat)',
            !$this->pengantarRtRwSelesai() && $this->rekomendasi_rt_rw === 'Menunggu Verifikasi RW'
                => 'Ketua RW' . ($rw ? " {$rw}" : '') . ' (verifikasi pengantar)',
            !$this->pengantarRtRwSelesai()
                => 'Ketua RT' . ($rt ? " {$rt}" : '') . ($rw ? " / RW {$rw}" : '') . ' (verifikasi pengantar)',
            default                                        => 'Petugas Loket Kelurahan (pemeriksaan berkas)',
        };
    }

    /**
     * Label status ramah-pengguna untuk badge UI (nilai kolom database tetap sesuai enum).
     */
    public function getLabelStatusAttribute(): string
    {
        if ($this->dibatalkanPemohon()) {
            return 'Dibatalkan';
        }

        if ($this->status === 'Diajukan') {
            return $this->pengantarRtRwSelesai()
                ? 'Menunggu Verifikasi'
                : 'Menunggu RT/RW';
        }

        if ($this->status === 'Menunggu Persetujuan Lurah') {
            return 'Menunggu Persetujuan';
        }

        return $this->status;
    }

    /**
     * Standar warna badge status:
     * Menunggu = kuning, Diproses = biru, Disetujui = hijau, Selesai = hijau tua, Ditolak = merah, Perlu Revisi = oranye
     */
    public function getStatusBadgeAttribute(): string
    {
        if ($this->dibatalkanPemohon()) {
            return 'bg-slate-100 text-slate-700 border-slate-200';
        }

        return match($this->status) {
            'Diajukan'                                               => 'bg-amber-50 text-amber-800 border-amber-200',
            'Perlu Perbaikan'                                        => 'bg-orange-50 text-orange-800 border-orange-200',
            'Diverifikasi', 'Menunggu Persetujuan Lurah', 'Diproses' => 'bg-blue-50 text-blue-800 border-blue-200',
            'Disetujui'                                              => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'Selesai'                                                => 'bg-emerald-100 text-emerald-900 border-emerald-300',
            'Ditolak'                                                => 'bg-rose-50 text-rose-800 border-rose-200',
            default                                                  => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    /**
     * Badge status verifikasi berjenjang RT -> RW
     */
    public function getRekomendasiRtRwBadgeAttribute(): string
    {
        return match($this->rekomendasi_rt_rw) {
            'Menunggu', 'Menunggu Verifikasi RT', 'Menunggu Verifikasi RW' => 'bg-amber-50 text-amber-800 border-amber-200',
            'Disetujui', 'Disetujui RT & RW'                               => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'Catatan Khusus'                                               => 'bg-orange-50 text-orange-800 border-orange-200',
            'Ditolak RT/RW'                                                => 'bg-rose-50 text-rose-800 border-rose-200',
            default                                                        => 'bg-slate-100 text-slate-600 border-slate-200',
        };
    }

    /**
     * Label status pengantar RT -> RW yang konsisten
     */
    public function getLabelPengantarWilayahAttribute(): string
    {
        if ($this->dibatalkanPemohon()) {
            return 'Dibatalkan';
        }

        return match($this->rekomendasi_rt_rw) {
            'Menunggu', 'Menunggu Verifikasi RT' => 'Menunggu Verifikasi RT',
            'Menunggu Verifikasi RW'             => 'Menunggu Verifikasi RW',
            'Disetujui', 'Disetujui RT & RW'     => 'Disetujui RT/RW',
            'Catatan Khusus'                     => 'Perlu Revisi RT/RW',
            'Ditolak RT/RW'                      => 'Ditolak RT/RW',
            default                              => 'Langsung ke Kelurahan',
        };
    }
}
