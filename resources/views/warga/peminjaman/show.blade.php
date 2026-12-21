@extends('layouts.warga', ['title' => 'Detail Peminjaman'])

@section('content')
<div class="max-w-5xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas (Tanpa Kotak Banner & Tanpa Duplikasi Badge Status) --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div class="min-w-0">
            <nav class="flex flex-wrap items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('warga.dashboard') }}" class="hover:text-[#0d5c9f] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('warga.peminjaman.index') }}" class="hover:text-[#0d5c9f] transition-colors">Peminjaman Fasilitas</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold font-mono">{{ $peminjaman->nomor_peminjaman }}</span>
            </nav>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">
                {{ $peminjaman->barang->nama_barang ?? 'Detail Peminjaman Fasilitas' }}
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Nomor Peminjaman <strong class="font-mono text-slate-700">{{ $peminjaman->nomor_peminjaman }}</strong> &middot; Diajukan {{ $peminjaman->created_at->translatedFormat('d F Y, H:i') }} WIB
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <button type="button"
                    id="btn-open-riwayat-pinjam"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors cursor-pointer"
                    title="Lihat riwayat proses peminjaman">
                <svg class="w-4 h-4 text-slate-900 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Riwayat Proses</span>
                <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-bold leading-none">{{ max(1, $peminjaman->riwayatStatus->count()) }}</span>
            </button>
            @if(!$peminjaman->dibatalkanPemohon())
                <a href="{{ route('warga.peminjaman.surat-permohonan', $peminjaman->nomor_peminjaman) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-[#0d5c9f] hover:text-white hover:border-[#0d5c9f] text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Surat Permohonan</span>
                </a>
            @endif
            @if(in_array($peminjaman->status, ['Disetujui', 'Sedang Dipinjam', 'Dikembalikan'], true))
                <a href="{{ route('warga.peminjaman.tanda-terima', $peminjaman->nomor_peminjaman) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                    <svg class="w-4 h-4 text-slate-900 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    <span>Tanda Terima</span>
                </a>
            @endif
            <a href="{{ route('warga.peminjaman.index') }}"
               class="inline-flex items-center px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                Kembali
            </a>
        </div>
    </div>

    {{-- Banner Status Kontekstual --}}
    @if(in_array($peminjaman->status, ['Ditolak', 'Dibatalkan'], true))
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-1">
            <h2 class="text-sm font-bold text-slate-900">
                {{ $peminjaman->dibatalkanPemohon() ? 'Permohonan Peminjaman Dibatalkan' : 'Permohonan Peminjaman Ditolak' }}
            </h2>
            <p class="text-xs text-slate-600 leading-relaxed">
                {{ $peminjaman->dibatalkanPemohon() ? 'Keterangan:' : 'Alasan Penolakan:' }} <strong class="text-slate-900">{{ $peminjaman->catatan_petugas ?? 'Permohonan peminjaman tidak dapat diproses lebih lanjut.' }}</strong>
            </p>
        </div>
    @elseif($peminjaman->status === 'Disetujui')
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-1">
            <h2 class="text-sm font-bold text-slate-900">Permohonan Peminjaman Telah Disetujui</h2>
            <p class="text-xs text-slate-600 leading-relaxed">
                Silakan cetak bukti tanda terima dan tunjukkan kepada petugas di Kantor Kelurahan Poris Jaya pada tanggal <strong class="text-slate-900">{{ $peminjaman->tanggal_mulai->translatedFormat('d F Y') }}</strong> untuk memulai pemakaian fasilitas.
            </p>
        </div>
    @elseif($peminjaman->status === 'Dikembalikan')
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-1">
            <h2 class="text-sm font-bold text-slate-900">Peminjaman Fasilitas Telah Selesai</h2>
            <p class="text-xs text-slate-600 leading-relaxed">
                Pemakaian fasilitas telah selesai{{ $peminjaman->tanggal_kembali_aktual ? ' pada ' . $peminjaman->tanggal_kembali_aktual->translatedFormat('d F Y') : '' }}. Terima kasih telah menjaga fasilitas kelurahan dengan baik.
            </p>
        </div>
    @endif

    {{-- ========== TAHAPAN PEMINJAMAN FASILITAS (CONNECTED HORIZONTAL STEPPER) ========== --}}
    @php
        $persetujuanDesc = match($peminjaman->status) {
            'Diajukan'                             => 'Menunggu persetujuan',
            'Disetujui', 'Sedang Dipinjam', 'Dikembalikan', 'Selesai' => 'Jadwal disetujui',
            'Ditolak', 'Dibatalkan'                => $peminjaman->dibatalkanPemohon() ? 'Dibatalkan oleh pemohon' : 'Tidak disetujui',
            default                                => 'Pemeriksaan petugas',
        };

        $pemakaianDesc = match($peminjaman->status) {
            'Disetujui'              => 'Menunggu jadwal pakai',
            'Sedang Dipinjam'        => 'Sedang digunakan',
            'Dikembalikan', 'Selesai'=> 'Pemakaian selesai',
            default                  => 'Jadwal pemakaian',
        };

        $stages = [
            ['label' => 'Diajukan', 'desc' => 'Tercatat di sistem'],
            ['label' => 'Persetujuan', 'desc' => $persetujuanDesc],
            ['label' => 'Pemakaian', 'desc' => $pemakaianDesc],
            ['label' => 'Selesai', 'desc' => 'Pemakaian tuntas'],
        ];

        $doneUpTo = match($peminjaman->status) {
            'Ditolak', 'Dibatalkan'    => 0,
            'Diajukan'                 => 1,
            'Disetujui'                => 2,
            'Sedang Dipinjam'          => 3,
            'Dikembalikan', 'Selesai'  => 4,
            default                    => 1,
        };

        $activeStage = in_array($peminjaman->status, ['Dikembalikan', 'Selesai', 'Ditolak', 'Dibatalkan'], true) ? 0 : ($doneUpTo + 1);
        $totalStages = count($stages);
    @endphp

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs px-5 py-4 space-y-3.5">
        <div class="flex items-center justify-between gap-2">
            <h2 class="text-xs sm:text-sm font-bold text-slate-800">Tahapan Peminjaman Fasilitas</h2>
            <span class="text-[11px] font-semibold text-slate-500">
                @if(in_array($peminjaman->status, ['Dikembalikan', 'Selesai'], true))
                    Semua tahap selesai
                @elseif(in_array($peminjaman->status, ['Ditolak', 'Dibatalkan'], true))
                    Proses dihentikan
                @else
                    Tahap {{ min($activeStage, $totalStages) }} dari {{ $totalStages }}
                @endif
            </span>
        </div>

        {{-- Stepper Desktop --}}
        <div class="hidden sm:flex items-start justify-between">
            @foreach($stages as $idx => $stage)
                @php
                    $num = $idx + 1;
                    $isDone = $num <= $doneUpTo;
                    $isActive = $num === $activeStage;
                    $isLast = $num === $totalStages;
                    $lineDone = $num <= $doneUpTo && !$isLast;
                @endphp
                <div class="relative flex-1 flex flex-col items-center text-center px-2">
                    @if(!$isLast)
                        <div class="absolute top-3.5 left-[calc(50%+18px)] right-[calc(-50%+18px)] h-[2px] {{ $lineDone ? 'bg-emerald-600' : 'bg-slate-200' }}"></div>
                    @endif

                    <div class="relative z-10 w-7 h-7 rounded-full flex items-center justify-center font-bold text-[11px] transition-all
                        {{ $isDone ? 'bg-emerald-600 text-white' : ($isActive ? 'bg-amber-500 text-white ring-4 ring-amber-100' : 'bg-white border-2 border-slate-300 text-slate-400') }}">
                        @if($isDone)
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        @else
                            {{ $num }}
                        @endif
                    </div>

                    <p class="mt-1.5 text-xs font-bold {{ $isDone ? 'text-emerald-700' : ($isActive ? 'text-amber-700' : 'text-slate-500') }}">
                        {{ $stage['label'] }}
                    </p>
                    <p class="text-[11px] {{ $isActive ? 'text-slate-600' : 'text-slate-400' }} leading-snug max-w-[160px]">
                        {{ $stage['desc'] }}
                    </p>
                </div>
            @endforeach
        </div>

        {{-- Stepper Mobile --}}
        <div class="sm:hidden space-y-3.5">
            @foreach($stages as $idx => $stage)
                @php
                    $num = $idx + 1;
                    $isDone = $num <= $doneUpTo;
                    $isActive = $num === $activeStage;
                    $isLast = $num === $totalStages;
                @endphp
                <div class="relative flex items-start gap-3">
                    @if(!$isLast)
                        <span class="absolute left-[13px] top-7 bottom-[-14px] w-[2px] {{ $isDone ? 'bg-emerald-600' : 'bg-slate-200' }}"></span>
                    @endif
                    <span class="relative z-10 w-7 h-7 rounded-full flex items-center justify-center font-bold text-[11px] shrink-0
                        {{ $isDone ? 'bg-emerald-600 text-white' : ($isActive ? 'bg-amber-500 text-white ring-4 ring-amber-100' : 'bg-white border-2 border-slate-300 text-slate-400') }}">
                        @if($isDone)
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        @else
                            {{ $num }}
                        @endif
                    </span>
                    <div class="pt-0.5">
                        <p class="text-xs font-bold {{ $isDone ? 'text-emerald-700' : ($isActive ? 'text-amber-700' : 'text-slate-500') }}">{{ $stage['label'] }}</p>
                        <p class="text-[11px] text-slate-500">{{ $stage['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ========== INFORMASI PEMINJAMAN (8) & KONDISI SARANA (4) ========== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:items-stretch">

        {{-- Kartu Informasi Peminjaman --}}
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 flex flex-col justify-between gap-6">
            <div class="space-y-6">
                <div class="pb-3.5 border-b border-slate-200/80">
                    <h2 class="text-[15px] font-bold text-slate-900">Informasi Peminjaman</h2>
                </div>

                {{-- Sub-bagian 1: Rincian Peminjaman --}}
                <div class="space-y-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Rincian Peminjaman</p>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5">
                        <div>
                            <dt class="text-xs font-normal text-slate-500">Nomor Peminjaman</dt>
                            <dd class="font-mono text-[13px] font-semibold text-slate-900 mt-1">{{ $peminjaman->nomor_peminjaman }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-normal text-slate-500">Tanggal Pengajuan</dt>
                            <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $peminjaman->created_at->translatedFormat('d F Y, H:i') }} WIB</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-normal text-slate-500">Nama Fasilitas</dt>
                            <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $peminjaman->barang->nama_barang ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-normal text-slate-500">Kategori &amp; Kode Inventaris</dt>
                            <dd class="text-[13px] font-medium text-slate-900 mt-1">
                                {{ $peminjaman->barang->kategori ?? 'Umum' }}
                                @if($peminjaman->barang?->kode_barang)
                                    <span class="font-mono font-normal text-slate-500">({{ $peminjaman->barang->kode_barang }})</span>
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-normal text-slate-500">Jumlah Dipinjam</dt>
                            <dd class="text-[13px] font-medium text-slate-900 mt-1">
                                {{ $peminjaman->jumlah_pinjam }} Unit
                                @if($peminjaman->barang)
                                    <span class="font-normal text-slate-500">(dari {{ $peminjaman->barang->jumlah_total }} unit)</span>
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-normal text-slate-500">Durasi Peminjaman</dt>
                            <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $peminjaman->durasi_hari }} Hari</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-normal text-slate-500">Jadwal Pemakaian</dt>
                            <dd class="text-[13px] font-medium text-slate-900 mt-1">
                                {{ $peminjaman->tanggal_mulai->translatedFormat('d F Y') }} – {{ $peminjaman->tanggal_selesai_rencana->translatedFormat('d F Y') }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-normal text-slate-500">Unit Pengelola</dt>
                            <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $peminjaman->petugas ? 'Petugas Pengelola Fasilitas' : 'Menunggu Persetujuan Petugas' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-normal text-slate-500">Tujuan Peminjaman</dt>
                            <dd class="text-[13px] font-normal text-slate-800 mt-1.5 leading-relaxed whitespace-pre-line px-3.5 py-2.5 rounded-lg bg-slate-50/70 border border-slate-200">{{ $peminjaman->tujuan_peminjaman }}</dd>
                        </div>
                    </dl>

                    @if($peminjaman->catatan_petugas && !in_array($peminjaman->status, ['Ditolak', 'Dibatalkan'], true))
                        <div class="pt-1 space-y-1.5">
                            <span class="text-xs font-normal text-slate-500 block">Catatan Petugas Kelurahan</span>
                            <p class="text-[13px] font-normal text-slate-800 leading-relaxed px-3.5 py-2.5 rounded-lg bg-slate-50/70 border border-slate-200">{{ $peminjaman->catatan_petugas }}</p>
                        </div>
                    @endif
                </div>

                {{-- Sub-bagian 2: Data Peminjam --}}
                <div class="pt-5 border-t border-slate-200/80 space-y-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Data Peminjam</p>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5">
                        <div>
                            <dt class="text-xs font-normal text-slate-500">Nama Lengkap</dt>
                            <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $peminjaman->peminjam->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-normal text-slate-500">NIK Peminjam</dt>
                            <dd class="font-mono text-[13px] font-medium text-slate-900 mt-1">{{ $peminjaman->peminjam?->nik ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-normal text-slate-500">Nomor HP / WhatsApp</dt>
                            <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $peminjaman->peminjam->no_hp ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-normal text-slate-500">Wilayah Domisili</dt>
                            <dd class="text-[13px] font-medium text-slate-900 mt-1">RT {{ $peminjaman->peminjam->rt ?? '001' }} / RW {{ $peminjaman->peminjam->rw ?? '001' }}, Kel. Poris Jaya</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="pt-3.5 border-t border-slate-100 flex items-start gap-2 text-xs text-slate-500 leading-relaxed">
                <svg class="w-4 h-4 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>
                    Konfirmasi pemakaian dan penyelesaian fasilitas dilakukan secara langsung di Kantor Kelurahan Poris Jaya pada jam operasional pelayanan.
                </span>
            </div>
        </div>

        {{-- Kartu Kondisi Sarana & Tindakan --}}
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 flex flex-col justify-between gap-4">
            <div class="space-y-4">
                <div class="pb-3.5 border-b border-slate-200/80">
                    <h2 class="text-[15px] font-bold text-slate-900">Kondisi Fasilitas &amp; Tindakan</h2>
                </div>

                <div class="divide-y divide-slate-200/80">
                    <div class="py-3 first:pt-0 space-y-0.5">
                        <span class="text-slate-500 text-[11px] block">Lokasi Fasilitas</span>
                        <p class="font-semibold text-slate-800">{{ $peminjaman->barang->lokasi_penyimpanan ?? 'Kantor Kelurahan Poris Jaya' }}</p>
                    </div>

                    <div class="py-3 space-y-0.5">
                        <span class="text-slate-500 text-[11px] block">Kondisi Awal</span>
                        <p class="font-semibold text-slate-800">{{ $peminjaman->kondisi_sebelum ?? 'Baik & Lengkap' }}</p>
                    </div>

                    <div class="py-3 last:pb-0 space-y-0.5">
                        <span class="text-slate-500 text-[11px] block">Kondisi Akhir</span>
                        <p class="font-semibold text-slate-800">
                            {{ $peminjaman->kondisi_sesudah ?? 'Menunggu Selesai Pemakaian' }}
                        </p>
                        @if($peminjaman->tanggal_kembali_aktual)
                            <p class="text-[11px] text-slate-500">Selesai: {{ $peminjaman->tanggal_kembali_aktual->translatedFormat('d F Y') }}</p>
                        @endif
                    </div>
                </div>

                {{-- Dokumen Peminjaman (Surat Otomatis + Lampiran Pendukung Opsional) --}}
                <div class="pt-3 border-t border-slate-100 space-y-2 text-xs">
                    <span class="text-[11px] text-slate-500 font-semibold block">Dokumen Peminjaman</span>
                    @if(!$peminjaman->dibatalkanPemohon())
                        <div class="p-3 rounded-xl border border-slate-200 bg-white flex items-center justify-between gap-2.5">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-7 h-9 shrink-0 text-slate-900">
                                    <svg class="w-full h-full" viewBox="0 0 48 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M12 2H40C43.3137 2 46 4.68629 46 8V48C46 51.3137 43.3137 54 40 54H8C4.68629 54 2 51.3137 2 48V14L12 2Z" fill="#FFFFFF" stroke="currentColor" stroke-width="2.4"/>
                                        <path d="M2 14L12 2H40C43.3137 2 46 4.68629 46 8V19H2V14Z" fill="currentColor"/>
                                        <path d="M12 2V11C12 12.6569 10.6569 14 9 14H2L12 2Z" fill="#CBD5E1"/>
                                        <path d="M13 30H35M13 38H35M13 45H25" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/>
                                    </svg>
                                </div>
                                <span class="text-xs font-semibold text-slate-800 truncate">
                                    Surat Permohonan Peminjaman
                                </span>
                            </div>
                            <a href="{{ route('warga.peminjaman.surat-permohonan', $peminjaman->nomor_peminjaman) }}" target="_blank"
                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md border border-slate-300 bg-white hover:bg-[#0d5c9f] hover:text-white hover:border-[#0d5c9f] text-slate-700 font-semibold text-[11px] transition-colors shrink-0">
                                <span>Lihat</span>
                            </a>
                        </div>
                    @else
                        <p class="text-[11px] text-slate-500 leading-relaxed">
                            Pengajuan telah dibatalkan sehingga surat permohonan tidak lagi berlaku.
                        </p>
                    @endif

                    @if($peminjaman->surat_permohonan)
                        @php
                            $extSurat = strtoupper(pathinfo((string) ($peminjaman->nama_surat_asli ?: $peminjaman->surat_permohonan), PATHINFO_EXTENSION) ?: 'PDF');
                            $isPdfSurat = $extSurat === 'PDF';
                        @endphp
                        <div class="p-3 rounded-xl border border-slate-200 bg-white flex items-center justify-between gap-2.5">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-7 h-9 shrink-0 {{ $isPdfSurat ? 'text-slate-900' : 'text-[#0d5c9f]' }}">
                                    <svg class="w-full h-full" viewBox="0 0 48 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M12 2H40C43.3137 2 46 4.68629 46 8V48C46 51.3137 43.3137 54 40 54H8C4.68629 54 2 51.3137 2 48V14L12 2Z" fill="#FFFFFF" stroke="currentColor" stroke-width="2.4"/>
                                        <path d="M2 14L12 2H40C43.3137 2 46 4.68629 46 8V19H2V14Z" fill="currentColor"/>
                                        <path d="M12 2V11C12 12.6569 10.6569 14 9 14H2L12 2Z" fill="#CBD5E1"/>
                                        <path d="M13 30H35M13 38H35M13 45H25" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/>
                                    </svg>
                                </div>
                                <span class="text-xs font-semibold text-slate-800 truncate" title="{{ $peminjaman->nama_surat_asli ?? 'Lampiran Pendukung' }}">
                                    {{ $peminjaman->nama_surat_asli ?? 'Lampiran Pendukung' }}
                                </span>
                            </div>
                            <a href="{{ route('berkas.peminjaman', $peminjaman->nomor_peminjaman) }}" target="_blank"
                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md border border-slate-300 bg-white hover:bg-[#0d5c9f] hover:text-white hover:border-[#0d5c9f] text-slate-700 font-semibold text-[11px] transition-colors shrink-0">
                                <span>Lihat</span>
                            </a>
                        </div>
                    @endif
                </div>

                {{-- Tombol Tindakan Kontekstual --}}
                <div class="pt-3 border-t border-slate-100 space-y-2.5 text-xs">
                    @if($peminjaman->status === 'Diajukan')
                        <p class="text-slate-600 leading-relaxed text-[11px]">
                            Permohonan Anda sedang menunggu verifikasi jadwal oleh petugas sarana prasarana kelurahan.
                        </p>

                        <form action="{{ route('warga.peminjaman.batal', $peminjaman->nomor_peminjaman) }}"
                              method="POST"
                              data-confirm-title="Batalkan Permohonan Peminjaman?"
                              data-confirm-message="Permohonan peminjaman fasilitas ini akan dibatalkan dan jadwal pada tanggal tersebut dikosongkan kembali."
                              data-confirm-btn="Ya, Batalkan Peminjaman"
                              data-confirm-type="danger">
                            @csrf
                            @method('PUT')
                            <button type="submit"
                                    class="w-full py-2.5 px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-2xs transition-colors cursor-pointer">
                                Batalkan Permohonan
                            </button>
                        </form>
                    @elseif(in_array($peminjaman->status, ['Disetujui', 'Sedang Dipinjam'], true))
                        <p class="text-slate-600 leading-relaxed text-[11px]">
                            Harap kembalikan fasilitas paling lambat tanggal <strong class="text-slate-800">{{ $peminjaman->tanggal_selesai_rencana->translatedFormat('d F Y') }}</strong> dalam keadaan bersih dan lengkap.
                        </p>
                        <a href="{{ route('warga.peminjaman.tanda-terima', $peminjaman->nomor_peminjaman) }}" target="_blank"
                           class="w-full py-2.5 px-4 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-bold text-xs shadow-2xs transition-colors inline-flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                            <span>Cetak Tanda Terima</span>
                        </a>

                        @if($peminjaman->status === 'Disetujui')
                            <form action="{{ route('warga.peminjaman.batal', $peminjaman->nomor_peminjaman) }}"
                                  method="POST"
                                  data-confirm-title="Batalkan Peminjaman?"
                                  data-confirm-message="Peminjaman yang sudah disetujui ini akan dibatalkan dan jadwal pada tanggal tersebut dikosongkan kembali."
                                  data-confirm-btn="Ya, Batalkan Peminjaman"
                                  data-confirm-type="danger">
                                @csrf
                                @method('PUT')
                                <button type="submit"
                                        class="w-full py-2.5 px-4 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-2xs transition-colors cursor-pointer">
                                    Batalkan Peminjaman
                                </button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-500 leading-relaxed">
                Apabila terdapat perubahan jadwal mendadak, harap segera informasikan kepada petugas loket Kelurahan Poris Jaya.
            </div>
        </div>

    </div>

</div>

{{-- ========== MODAL POP-UP RIWAYAT PROSES PEMINJAMAN ========== --}}
<div id="modal-riwayat-peminjaman-warga"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-riwayat-pinjam-title"
     class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50 backdrop-blur-[1px]">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-xl max-h-[82vh] flex flex-col overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3 shrink-0">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#0d5c9f]">Jejak Pelayanan</p>
                <h3 id="modal-riwayat-pinjam-title" class="text-sm sm:text-base font-bold text-slate-900 mt-0.5">
                    Riwayat Proses Peminjaman
                </h3>
            </div>
            <button type="button" id="btn-close-riwayat-pinjam" aria-label="Tutup riwayat proses"
                    class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="p-5 overflow-y-auto flex-1">
            <div class="relative pl-6 space-y-5 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-px before:bg-slate-200">
                @forelse($peminjaman->riwayatStatus as $log)
                    <div class="relative space-y-1">
                        <span class="absolute -left-[21px] top-1 w-2.5 h-2.5 rounded-full bg-[#0d5c9f] ring-4 ring-white"></span>
                        <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs">
                            <span class="font-bold text-slate-900">{{ $log->status_baru }}</span>
                            <span class="text-slate-300">&bull;</span>
                            <span class="text-slate-500 text-[11px]">{{ $log->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                            @if($log->user)
                                <span class="text-slate-300">&bull;</span>
                                <span class="text-slate-600 font-semibold text-[11px]">{{ $log->user->isWarga() ? 'Pemohon' : 'Petugas Kelurahan' }}</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            {{ $log->keterangan ?? 'Status peminjaman diperbarui.' }}
                        </p>
                    </div>
                @empty
                    <div class="relative space-y-1">
                        <span class="absolute -left-[21px] top-1 w-2.5 h-2.5 rounded-full bg-[#0d5c9f] ring-4 ring-white"></span>
                        <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs">
                            <span class="font-bold text-slate-900">Diajukan</span>
                            <span class="text-slate-300">&bull;</span>
                            <span class="text-slate-500 text-[11px]">{{ $peminjaman->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                            @if($peminjaman->peminjam)
                                <span class="text-slate-300">&bull;</span>
                                <span class="text-slate-600 font-semibold text-[11px]">{{ $peminjaman->peminjam->name }}</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Permohonan peminjaman fasilitas tercatat pada sistem Kelurahan Poris Jaya.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/70 flex justify-end shrink-0">
            <button type="button" id="btn-tutup-riwayat-pinjam"
                    class="px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 font-semibold text-xs transition-colors cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('modal-riwayat-peminjaman-warga');
        const openBtn = document.getElementById('btn-open-riwayat-pinjam');
        const closeBtn = document.getElementById('btn-close-riwayat-pinjam');
        const tutupBtn = document.getElementById('btn-tutup-riwayat-pinjam');

        function openModal() {
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeModal() {
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        openBtn?.addEventListener('click', openModal);
        closeBtn?.addEventListener('click', closeModal);
        tutupBtn?.addEventListener('click', closeModal);
        modal?.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) closeModal();
        });
    });
</script>
@endsection
