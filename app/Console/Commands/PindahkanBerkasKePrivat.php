<?php

namespace App\Console\Commands;

use App\Models\DokumenPengaduan;
use App\Models\DokumenPermohonan;
use App\Models\PengaduanMasyarakat;
use App\Models\TindakLanjutPengaduan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PindahkanBerkasKePrivat extends Command
{
    protected $signature = 'berkas:pindahkan-ke-privat {--dry-run : Hanya tampilkan yang akan dipindahkan, tanpa memindahkan}';

    protected $description = 'Pindahkan berkas pribadi lama (KTP/KK, foto pengaduan) dari disk publik ke penyimpanan privat';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');

        $paths = collect()
            ->merge(DokumenPermohonan::pluck('path_file'))
            ->merge(DokumenPengaduan::pluck('path_file'))
            ->merge(PengaduanMasyarakat::whereNotNull('foto_lampiran')->pluck('foto_lampiran'))
            ->merge(TindakLanjutPengaduan::whereNotNull('foto_bukti_tindak_lanjut')->pluck('foto_bukti_tindak_lanjut'))
            ->filter(fn ($p) => filled($p) && !str_contains($p, '..'))
            ->unique()
            ->values();

        $publik = Storage::disk('public');
        $privat = Storage::disk('local');
        $dipindah = $sudahPrivat = $hilang = 0;

        foreach ($paths as $path) {
            if (!$publik->exists($path)) {
                $privat->exists($path) ? $sudahPrivat++ : $hilang++;
                continue;
            }

            if ($dryRun) {
                $this->line("[uji coba] akan dipindahkan: {$path}");
                $dipindah++;
                continue;
            }

            // Salin dulu, pastikan ukuran sama, baru hapus asli agar tidak ada berkas yang hilang.
            $privat->put($path, $publik->get($path));
            if ($privat->size($path) !== $publik->size($path)) {
                $privat->delete($path);
                $this->error("Gagal memverifikasi salinan, dilewati: {$path}");
                continue;
            }
            $publik->delete($path);
            $dipindah++;
        }

        $this->info(($dryRun ? '[uji coba] ' : '') . "Selesai. Dipindahkan: {$dipindah}, sudah privat: {$sudahPrivat}, tidak ditemukan: {$hilang}.");

        return self::SUCCESS;
    }
}
