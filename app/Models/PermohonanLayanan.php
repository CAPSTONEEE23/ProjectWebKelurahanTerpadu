<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PermohonanLayanan extends Model
{
    use HasFactory;

    protected $table = 't_permohonan_layanan';

    protected $fillable = [
        'nomor_tiket',
        'user_id',
        'jenis_layanan_id',
        'catatan_pemohon',
        'status',
        'rekomendasi_rt_rw',
        'catatan_petugas',
        'catatan_rt_rw',
        'petugas_id',
        'diverifikasi_rt_rw_oleh',
        'tanggal_selesai',
        'tanggal_rekomendasi_rt_rw',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_selesai'           => 'datetime',
            'tanggal_rekomendasi_rt_rw' => 'datetime',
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
     * Pastikan data arsip surat keluar tersedia jika permohonan telah disetujui/selesai.
     */
    public function ensureArsipSurat(): ArsipSuratKeluar
    {
        if ($this->arsipSurat) {
            return $this->arsipSurat;
        }

        $pengaturan = PengaturanKelurahan::getAktif();
        $kodeLayanan = strtoupper($this->jenisLayanan->kode_layanan ?? 'SRV');
        $nomorUrut = str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
        $tahun = ($this->tanggal_selesai ?? now())->format('Y');
        $nomorSuratResmi = "470/{$nomorUrut}-{$kodeLayanan}/KEL.PJ/{$tahun}";

        $arsip = ArsipSuratKeluar::firstOrCreate(
            ['permohonan_layanan_id' => $this->id],
            [
                'nomor_surat_resmi'     => $nomorSuratResmi,
                'tanggal_terbit'        => ($this->tanggal_selesai ?? now())->toDateString(),
                'pejabat_penandatangan' => $pengaturan->nama_lurah ?? 'H. Saiful Anwar, S.Sos, M.Si',
                'nip_penandatangan'     => $pengaturan->nip_lurah ?? '19760515 200312 1 005',
                'jabatan_penandatangan' => $pengaturan->jabatan_penandatangan ?? 'LURAH PORIS JAYA',
                'diterbitkan_oleh'      => $this->petugas_id ?? auth()->id(),
                'kode_verifikasi'       => strtoupper(\Illuminate\Support\Str::random(16)),
                'keterangan'            => "Arsip resmi surat keluar untuk tiket {$this->nomor_tiket}",
            ]
        );

        $this->setRelation('arsipSurat', $arsip);

        return $arsip;
    }

    /**
     * Standar warna badge status:
     * Menunggu = kuning, Diproses = biru, Disetujui = hijau, Selesai = hijau tua, Ditolak = merah, Perlu Revisi = oranye
     */
    public function getStatusBadgeAttribute(): string
    {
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
