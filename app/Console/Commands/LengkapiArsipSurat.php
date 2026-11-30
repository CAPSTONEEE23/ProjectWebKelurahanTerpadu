<?php

namespace App\Console\Commands;

use App\Models\PermohonanLayanan;
use Illuminate\Console\Command;

class LengkapiArsipSurat extends Command
{
    protected $signature = 'surat:lengkapi-arsip {--dry-run : Hanya tampilkan permohonan yang belum punya arsip}';

    protected $description = 'Terbitkan arsip surat (nomor resmi + kode QR) untuk permohonan Selesai yang belum memilikinya';

    public function handle(): int
    {
        $daftar = PermohonanLayanan::with('jenisLayanan')
            ->where('status', 'Selesai')
            ->doesntHave('arsipSurat')
            ->orderBy('tanggal_selesai')
            ->orderBy('id')
            ->get();

        foreach ($daftar as $permohonan) {
            if ($this->option('dry-run')) {
                $this->line("[uji coba] belum punya arsip: {$permohonan->nomor_tiket}");
                continue;
            }

            $arsip = $permohonan->terbitkanArsipSurat();
            $this->line("{$permohonan->nomor_tiket} -> {$arsip->nomor_surat_resmi}");
        }

        $this->info(($this->option('dry-run') ? '[uji coba] ' : '') . "Selesai. Jumlah: {$daftar->count()}.");

        return self::SUCCESS;
    }
}
