@extends('layouts.warga', ['title' => 'Detail Peminjaman'])

@section('content')
<div class="max-w-5xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas (Tanpa Kotak Banner & Tanpa Duplikasi Badge Status) --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div class="min-w-0">
            <nav class="flex flex-wrap items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('warga.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('warga.peminjaman.index') }}" class="hover:text-[#0a2647] transition-colors">Peminjaman Fasilitas</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold font-mono">{{ $peminjaman->nomor_peminjaman }}</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">
                {{ $peminjaman->barang->nama_barang ?? 'Detail Peminjaman Fasilitas' }}
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Nomor Peminjaman <strong class="font-mono text-slate-700">{{ $peminjaman->nomor_peminjaman }}</strong> &middot; Diajukan {{ $peminjaman->created_at->translatedFormat('d F Y, H:i') }} WIB
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            @if(in_array($peminjaman->status, ['Disetujui', 'Sedang Dipinjam', 'Dikembalikan'], true))
                <a href="{{ route('warga.peminjaman.tanda-terima', $peminjaman->nomor_peminjaman) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                    <svg class="w-4 h-4 text-[#0a2647] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
    @if($peminjaman->status === 'Ditolak')
        <div class="bg-white rounded-2xl border border-rose-200 shadow-xs p-5 sm:p-6 flex items-start gap-3">
            <span class="w-9 h-9 rounded-lg bg-rose-600 text-white flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </span>
            <div class="space-y-1">
                <h2 class="text-sm font-extrabold text-rose-900">Permohonan Peminjaman Ditolak / Dibatalkan</h2>
                <p class="text-xs text-slate-700 leading-relaxed">
                    Keterangan: <strong class="text-slate-900">{{ $peminjaman->catatan_petugas ?? 'Permohonan peminjaman tidak dapat diproses lebih lanjut.' }}</strong>
                </p>
            </div>
        </div>
    @elseif($peminjaman->status === 'Disetujui')
        <div class="bg-white rounded-2xl border border-emerald-200 shadow-xs p-5 sm:p-6 flex items-start gap-3">
            <span class="w-9 h-9 rounded-lg bg-emerald-600 text-white flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </span>
            <div class="space-y-1">
                <h2 class="text-sm font-extrabold text-emerald-900">Permohonan Peminjaman Telah Disetujui</h2>
                <p class="text-xs text-slate-700 leading-relaxed">
                    Silakan cetak bukti tanda terima dan tunjukkan kepada petugas di Kantor Kelurahan Poris Jaya pada tanggal <strong class="text-slate-900">{{ $peminjaman->tanggal_mulai->translatedFormat('d F Y') }}</strong> untuk pengambilan sarana.
                </p>
            </div>
        </div>
    @elseif($peminjaman->status === 'Dikembalikan')
        <div class="bg-white rounded-2xl border border-emerald-200 shadow-xs p-5 sm:p-6 flex items-start gap-3">
            <span class="w-9 h-9 rounded-lg bg-emerald-600 text-white flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </span>
            <div class="space-y-1">
                <h2 class="text-sm font-extrabold text-emerald-900">Peminjaman Fasilitas Telah Selesai</h2>
                <p class="text-xs text-slate-700 leading-relaxed">
                    Sarana inventaris telah dikembalikan{{ $peminjaman->tanggal_kembali_aktual ? ' pada ' . $peminjaman->tanggal_kembali_aktual->translatedFormat('d F Y') : '' }}. Terima kasih telah menjaga aset kelurahan dengan baik.
                </p>
            </div>
        </div>
    @endif

    {{-- ========== TAHAPAN PEMINJAMAN FASILITAS (CONNECTED HORIZONTAL STEPPER) ========== --}}
    @php
        $stages = [
            ['label' => 'Pengajuan', 'desc' => 'Permohonan dikirim'],
            ['label' => 'Persetujuan', 'desc' => 'Pemeriksaan petugas'],
            ['label' => 'Digunakan', 'desc' => 'Fasilitas sedang dipakai'],
            ['label' => 'Selesai', 'desc' => 'Peminjaman telah selesai'],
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
            <h2 class="text-xs sm:text-sm font-extrabold text-slate-800">Tahapan Peminjaman Fasilitas</h2>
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
                    <h2 class="text-sm font-extrabold text-[#0a2647]">Informasi Peminjaman</h2>
                </div>

                {{-- Sub-bagian 1: Rincian Peminjaman --}}
                <div class="space-y-3.5">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Rincian Peminjaman</p>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-xs">
                        <div>
                            <dt class="text-[11px] text-slate-500">Nomor Peminjaman</dt>
                            <dd class="font-mono font-bold text-[#0a2647] mt-0.5">{{ $peminjaman->nomor_peminjaman }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Tanggal Pengajuan</dt>
                            <dd class="font-semibold text-slate-800 mt-0.5">{{ $peminjaman->created_at->translatedFormat('d F Y, H:i') }} WIB</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Nama Fasilitas</dt>
                            <dd class="font-semibold text-slate-800 mt-0.5">{{ $peminjaman->barang->nama_barang ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Kategori &amp; Kode Inventaris</dt>
                            <dd class="font-semibold text-slate-800 mt-0.5">
                                {{ $peminjaman->barang->kategori ?? 'Umum' }}
                                @if($peminjaman->barang?->kode_barang)
                                    <span class="font-mono font-normal text-slate-500">({{ $peminjaman->barang->kode_barang }})</span>
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Jumlah Dipinjam</dt>
                            <dd class="font-semibold text-slate-800 mt-0.5">
                                {{ $peminjaman->jumlah_pinjam }} Unit
                                @if($peminjaman->barang)
                                    <span class="font-normal text-slate-500">(dari {{ $peminjaman->barang->jumlah_total }} unit)</span>
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Durasi Peminjaman</dt>
                            <dd class="font-semibold text-slate-800 mt-0.5">{{ $peminjaman->durasi_hari }} Hari</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Jadwal Pemakaian</dt>
                            <dd class="font-semibold text-slate-800 mt-0.5">
                                {{ $peminjaman->tanggal_mulai->translatedFormat('d F Y') }} – {{ $peminjaman->tanggal_selesai_rencana->translatedFormat('d F Y') }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Petugas Pemeriksa</dt>
                            <dd class="font-medium text-slate-800 mt-0.5">{{ $peminjaman->petugas->name ?? 'Menunggu Pemeriksaan Petugas' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-[11px] text-slate-500">Tujuan Peminjaman</dt>
                            <dd class="text-slate-800 mt-1 leading-relaxed whitespace-pre-line p-3 rounded-lg bg-white border border-slate-300">{{ $peminjaman->tujuan_peminjaman }}</dd>
                        </div>
                    </dl>

                    @if($peminjaman->catatan_petugas && $peminjaman->status !== 'Ditolak')
                        <div class="pt-1 text-xs">
                            <span class="text-[11px] text-slate-500 block mb-1">Catatan Petugas Kelurahan</span>
                            <p class="text-slate-800 leading-relaxed p-3 rounded-lg bg-white border border-slate-300">{{ $peminjaman->catatan_petugas }}</p>
                        </div>
                    @endif
                </div>

                {{-- Sub-bagian 2: Data Peminjam --}}
                <div class="pt-5 border-t border-slate-200/80 space-y-3.5">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Data Peminjam</p>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-xs">
                        <div>
                            <dt class="text-[11px] text-slate-500">Nama Lengkap</dt>
                            <dd class="font-semibold text-slate-800 mt-0.5">{{ $peminjaman->peminjam->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">NIK Peminjam</dt>
                            <dd class="font-mono font-semibold text-slate-800 mt-0.5">{{ $peminjaman->peminjam?->masked_nik ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Nomor HP / WhatsApp</dt>
                            <dd class="text-slate-700 mt-0.5">{{ $peminjaman->peminjam->no_hp ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-slate-500">Wilayah Domisili</dt>
                            <dd class="text-slate-700 mt-0.5">RT {{ $peminjaman->peminjam->rt ?? '001' }} / RW {{ $peminjaman->peminjam->rw ?? '001' }}, Kel. Poris Jaya</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="pt-3.5 border-t border-slate-100 flex items-start gap-2 text-[11px] text-slate-500 leading-relaxed">
                <svg class="w-4 h-4 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>
                    Pengambilan dan pengembalian sarana dilakukan secara langsung di Kantor Kelurahan Poris Jaya pada jam operasional pelayanan.
                </span>
            </div>
        </div>

        {{-- Kartu Kondisi Sarana & Tindakan --}}
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 flex flex-col justify-between gap-4">
            <div class="space-y-4">
                <div class="pb-3.5 border-b border-slate-200/80">
                    <h2 class="text-sm font-extrabold text-[#0a2647]">Kondisi Sarana &amp; Tindakan</h2>
                </div>

                <div class="divide-y divide-slate-200/80 text-xs">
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

                {{-- Lampiran Surat Permohonan --}}
                <div class="pt-3 border-t border-slate-100 space-y-2 text-xs">
                    <span class="text-[11px] text-slate-500 font-semibold block">Surat Permohonan / Pengantar</span>
                    @if($peminjaman->surat_permohonan)
                        @php
                            $extSurat = strtoupper(pathinfo((string) ($peminjaman->nama_surat_asli ?: $peminjaman->surat_permohonan), PATHINFO_EXTENSION) ?: 'PDF');
                            $isPdfSurat = $extSurat === 'PDF';
                        @endphp
                        <div class="p-3 rounded-xl border border-slate-200 bg-white flex items-center justify-between gap-2.5">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 text-[10px] font-extrabold shadow-2xs {{ $isPdfSurat ? 'bg-rose-600 text-white' : 'bg-sky-600 text-white' }}">
                                    {{ $isPdfSurat ? 'PDF' : 'IMG' }}
                                </span>
                                <span class="text-xs font-semibold text-slate-800 truncate" title="{{ $peminjaman->nama_surat_asli ?? 'Surat Permohonan' }}">
                                    {{ $peminjaman->nama_surat_asli ?? 'Surat Permohonan' }}
                                </span>
                            </div>
                            <a href="{{ route('berkas.peminjaman', $peminjaman->nomor_peminjaman) }}" target="_blank"
                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md border border-slate-300 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-[11px] transition-colors shrink-0">
                                <span>Lihat</span>
                                <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>
                    @else
                        <p class="text-[11px] text-slate-500">Tidak ada lampiran surat permohonan.</p>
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
                           class="w-full py-2.5 px-4 rounded-lg bg-[#b58942] hover:bg-[#9e7636] text-white font-bold text-xs shadow-2xs transition-colors inline-flex items-center justify-center gap-1.5">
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
                                        class="w-full py-2.5 px-4 rounded-lg border border-rose-300 bg-white hover:bg-rose-600 hover:text-white hover:border-rose-600 text-rose-700 font-bold text-xs transition-colors cursor-pointer">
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

    {{-- ========== RIWAYAT PROSES PEMINJAMAN ========== --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-4">
        <div class="pb-3.5 border-b border-slate-200/80">
            <h2 class="text-sm font-extrabold text-[#0a2647]">Riwayat Proses Peminjaman</h2>
        </div>

        <div class="relative pl-6 space-y-5 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-px before:bg-slate-200">
            @forelse($peminjaman->riwayatStatus as $log)
                <div class="relative space-y-1">
                    <span class="absolute -left-[21px] top-1 w-2.5 h-2.5 rounded-full bg-[#0a2647] ring-4 ring-white"></span>
                    <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs">
                        <span class="font-bold text-[#0a2647]">{{ $log->status_baru }}</span>
                        <span class="text-slate-300">&bull;</span>
                        <span class="text-slate-500 text-[11px]">{{ $log->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                        @if($log->user)
                            <span class="text-slate-300">&bull;</span>
                            <span class="text-slate-600 font-semibold text-[11px]">{{ $log->user->name }}</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        {{ $log->keterangan ?? 'Status peminjaman diperbarui.' }}
                    </p>
                </div>
            @empty
                <div class="relative space-y-1">
                    <span class="absolute -left-[21px] top-1 w-2.5 h-2.5 rounded-full bg-[#0a2647] ring-4 ring-white"></span>
                    <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs">
                        <span class="font-bold text-[#0a2647]">Pengajuan Terkirim</span>
                        <span class="text-slate-300">&bull;</span>
                        <span class="text-slate-500 text-[11px]">{{ $peminjaman->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                        @if($peminjaman->peminjam)
                            <span class="text-slate-300">&bull;</span>
                            <span class="text-slate-600 font-semibold text-[11px]">{{ $peminjaman->peminjam->name }}</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Permohonan peminjaman fasilitas diajukan dan diterima pada sistem Kelurahan Poris Jaya.
                    </p>
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
