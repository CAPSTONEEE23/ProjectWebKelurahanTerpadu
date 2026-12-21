@extends('layouts.warga', ['title' => 'Dashboard'])

@section('content')
@php
    $user = auth()->user();
    $namaDepan = \Illuminate\Support\Str::of($user->name)->explode(' ')->first();

    // Pengelompokan status untuk tab filter tabel pengajuan surat
    $kelompokStatus = function (string $status): string {
        return match ($status) {
            'Selesai'         => 'selesai',
            'Perlu Perbaikan' => 'perbaikan',
            'Ditolak'         => 'ditolak',
            'Dibatalkan'      => 'dibatalkan',
            default           => 'proses',
        };
    };
    $hitungKelompok = $permohonanTerbaru->countBy(fn ($p) => $kelompokStatus($p->status));

    // Gaya badge status solid tegas ala portal pemerintahan
    $badgeStatusSolid = function (string $status): string {
        return match ($status) {
            'Diajukan' => 'bg-amber-500 text-white',
            'Perlu Perbaikan' => 'bg-orange-600 text-white',
            'Diverifikasi', 'Diterima', 'Menunggu Persetujuan Lurah', 'Diproses', 'Ditindaklanjuti', 'Diteruskan ke Instansi Terkait', 'Sedang Dipinjam' => 'bg-blue-600 text-white',
            'Disetujui', 'Selesai', 'Dikembalikan' => 'bg-emerald-600 text-white',
            'Ditolak' => 'bg-rose-600 text-white',
            'Dibatalkan' => 'bg-slate-500 text-white',
            default => 'bg-slate-600 text-white',
        };
    };
@endphp

<div class="max-w-7xl mx-auto space-y-5">

    {{-- Alert Notifikasi Sistem --}}
    @include('components.alert')

    {{-- Status kependudukan: pengajuan layanan baru ditahan bila NIK tidak tercatat / tidak aktif --}}
    @if($alasanLayananDitahan = $user->alasanTidakBolehMengajukanLayanan())
        <div class="p-4 bg-white border border-slate-200 border-l-4 border-l-amber-500 rounded-xl shadow-xs space-y-1" role="status">
            <p class="text-sm font-bold text-slate-900">Pengajuan layanan baru belum dapat dilakukan</p>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $alasanLayananDitahan }}</p>
            <p class="text-xs text-slate-500">Riwayat pengajuan Anda tetap dapat dilihat, dan pengaduan masyarakat tetap dapat dikirim.</p>
        </div>
    @endif

    {{-- ========== 1. BANNER SAMBUTAN PUTIH DENGAN ILUSTRASI KELURAHAN ========== --}}
    <section class="overflow-hidden rounded-2xl bg-white border border-slate-200/80 shadow-xs">
        {{-- Bagian Atas: Sapaan (Kiri) & Ilustrasi Kelurahan Utuh (Kanan, Tanpa Tertimpa) --}}
        <div class="relative overflow-hidden px-5 sm:px-6 py-6 md:py-7 md:min-h-[168px] lg:min-h-[192px] flex items-center">
            <img src="{{ asset('images/banner-warga-ilustrasi.jpg') }}"
                 alt=""
                 aria-hidden="true"
                 class="pointer-events-none select-none hidden md:block absolute right-0 top-[51%] -translate-y-1/2 h-[132%] lg:h-[136%] w-auto max-w-none object-contain object-right">

            <div class="pointer-events-none hidden md:block lg:hidden absolute inset-0 bg-gradient-to-r from-white via-white/90 to-transparent"></div>

            <div class="relative z-10 space-y-1.5 max-w-md lg:max-w-lg">
                <h1 class="text-xl sm:text-2xl lg:text-[26px] font-bold text-slate-900">
                    Halo, {{ $namaDepan }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Pantau pengajuan surat, laporan pengaduan, dan peminjaman fasilitas Anda secara langsung dalam satu halaman.
                </p>
            </div>
        </div>

        {{-- Bagian Bawah: Bar Penuh Informasi Tanggal & Aksi Cepat (Menyatu di Bawah Ilustrasi) --}}
        <div class="border-t border-slate-100 bg-white px-5 sm:px-6 py-3.5 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="px-2.5 py-1 rounded-md bg-[#0d5c9f] text-white text-[10px] font-semibold uppercase tracking-wider">Hari ini</span>
                <span class="text-xs sm:text-sm font-semibold text-slate-800">{{ now()->translatedFormat('l, d F Y') }}</span>
                <span class="hidden sm:inline text-slate-300">|</span>
                <span class="text-xs font-medium text-slate-500">RT {{ $user->rt ?? '-' }} / RW {{ $user->rw ?? '-' }}</span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('warga.permohonan.create') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white text-xs font-semibold shadow-2xs transition-colors">
                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    Ajukan Surat
                </a>
                <a href="{{ route('warga.pengaduan.create') }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                    Buat Pengaduan
                </a>
                <a href="{{ route('warga.peminjaman.katalog') }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                    Pinjam Fasilitas
                </a>
            </div>
        </div>
    </section>

    {{-- ========== 2. PERINGATAN PERBAIKAN BERKAS ========== --}}
    @if($permohonanRevisi > 0)
        <div class="relative overflow-hidden bg-white border border-orange-200 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
            <span class="absolute inset-y-0 left-0 w-1.5 bg-orange-600"></span>
            <div class="flex items-start gap-3 pl-2">
                <span class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </span>
                <div>
                    <p class="text-sm font-bold text-slate-900">{{ $permohonanRevisi }} pengajuan surat perlu diperbaiki</p>
                    <p class="text-xs text-slate-500 mt-0.5">Pengurus RT/RW atau petugas meminta Anda melengkapi/mengunggah ulang berkas sesuai catatan pemeriksaan agar proses dapat dilanjutkan.</p>
                </div>
            </div>
            <a href="{{ route('warga.permohonan.index', ['status' => 'Perlu Perbaikan']) }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-orange-600 hover:bg-orange-700 text-white font-semibold text-xs shrink-0 transition-colors">
                Perbaiki Sekarang
            </a>
        </div>
    @endif

    {{-- ========== 3. EMPAT KARTU KPI ========== --}}
    @php
        $kpiList = [
            [
                'label' => 'Pengajuan Surat Aktif',
                'nilai' => $permohonanAktif,
                'sub'   => "Dari {$totalPermohonan} total pengajuan",
                'url'   => route('warga.permohonan.index'),
                'dot'   => 'bg-amber-500',
                'aksen' => 'bg-amber-100',
                'warna' => 'text-slate-900',
            ],
            [
                'label' => 'Surat Selesai Terbit',
                'nilai' => $permohonanSelesai,
                'sub'   => 'Siap dicetak / diambil di loket',
                'url'   => route('warga.permohonan.index', ['status' => 'Selesai']),
                'dot'   => 'bg-emerald-600',
                'aksen' => 'bg-emerald-100',
                'warna' => 'text-emerald-700',
            ],
            [
                'label' => 'Pengaduan Masyarakat',
                'nilai' => $totalPengaduan,
                'sub'   => "{$pengaduanAktif} laporan sedang diproses",
                'url'   => route('warga.pengaduan.index'),
                'dot'   => 'bg-rose-600',
                'aksen' => 'bg-rose-100',
                'warna' => 'text-slate-900',
            ],
            [
                'label' => 'Peminjaman Fasilitas',
                'nilai' => $peminjamanAktif,
                'sub'   => "Dari {$totalPeminjaman} riwayat peminjaman",
                'url'   => route('warga.peminjaman.index'),
                'dot'   => 'bg-sky-600',
                'aksen' => 'bg-sky-100',
                'warna' => 'text-slate-900',
            ],
        ];
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach($kpiList as $kpi)
            <a href="{{ $kpi['url'] }}"
               class="group relative overflow-hidden bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all">
                <span class="pointer-events-none absolute -bottom-8 -right-8 w-24 h-24 rounded-full {{ $kpi['aksen'] }} opacity-70 group-hover:scale-110 transition-transform"></span>
                <div class="relative space-y-2.5">
                    <p class="text-xs font-semibold text-slate-500">{{ $kpi['label'] }}</p>
                    <p class="text-3xl font-bold {{ $kpi['warna'] }}">{{ $kpi['nilai'] }}</p>
                    <p class="flex items-center gap-1.5 text-[11px] text-slate-500">
                        <span class="w-1.5 h-1.5 rounded-full {{ $kpi['dot'] }} shrink-0"></span>
                        <span class="truncate">{{ $kpi['sub'] }}</span>
                    </p>
                </div>
            </a>
        @endforeach
    </div>

    {{-- ========== 4. BARIS KONTEN UTAMA 1: PENGAJUAN SURAT (8) & INFORMASI KEGIATAN MASYARAKAT (4) ========== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">

        {{-- Kolom Kiri (8): Pengajuan Surat Terbaru --}}
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden flex flex-col">
            <div class="p-5 sm:p-6 pb-4 flex items-start justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Pengajuan Surat Terbaru</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Perkembangan 5 permohonan surat keterangan terakhir Anda.</p>
                </div>
                <a href="{{ route('warga.permohonan.index') }}"
                   class="text-xs font-semibold text-[#0d5c9f] hover:underline transition-colors shrink-0 mt-1">
                    Lihat Semua
                </a>
            </div>

            @if($permohonanTerbaru->isNotEmpty())
                {{-- Tab pill filter --}}
                <div class="px-5 sm:px-6 pb-4 flex flex-wrap gap-2" id="tab-permohonan">
                    @foreach([
                        'semua'     => ['Semua', $permohonanTerbaru->count()],
                        'proses'    => ['Diproses', $hitungKelompok['proses'] ?? 0],
                        'perbaikan' => ['Perlu Perbaikan', $hitungKelompok['perbaikan'] ?? 0],
                        'selesai'   => ['Selesai', $hitungKelompok['selesai'] ?? 0],
                    ] as $kunci => [$label, $jumlah])
                        <button type="button" data-filter="{{ $kunci }}"
                                class="tab-pill px-3.5 py-1.5 rounded-full text-xs font-semibold border transition-colors cursor-pointer {{ $kunci === 'semua' ? 'bg-[#0d5c9f] text-white border-[#0d5c9f]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                            {{ $label }} ({{ $jumlah }})
                        </button>
                    @endforeach
                </div>

                {{-- Tampilan ponsel: kartu bertumpuk agar label status tidak terpotong / perlu geser ke samping --}}
                <div class="sm:hidden border-t border-slate-100 divide-y divide-slate-100 flex-1" id="kartu-permohonan">
                    @foreach($permohonanTerbaru as $p)
                        <a href="{{ route('warga.permohonan.show', $p->nomor_tiket) }}"
                           data-kelompok="{{ $kelompokStatus($p->status) }}"
                           class="block px-5 py-4 hover:bg-slate-50/70 transition-colors space-y-1.5">
                            <div class="flex items-start justify-between gap-3">
                                <p class="text-[13px] font-semibold text-slate-800 leading-snug min-w-0">{{ $p->jenisLayanan->nama_layanan ?? '-' }}</p>
                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-md text-[11px] font-bold leading-tight text-center shrink-0 max-w-[48%] shadow-2xs {{ $p->dibatalkanPemohon() ? 'bg-slate-500 text-white' : $badgeStatusSolid($p->status) }}">
                                    {{ $p->label_status }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between gap-3 text-[11px] text-slate-500">
                                <span class="font-mono font-medium text-[#0d5c9f] truncate">{{ $p->nomor_tiket }}</span>
                                <span class="shrink-0">{{ $p->created_at->translatedFormat('d M Y') }}</span>
                            </div>
                        </a>
                    @endforeach
                    <p id="kartu-kosong-filter" class="hidden py-8 px-5 text-center text-xs text-slate-500">Tidak ada pengajuan pada kategori ini.</p>
                </div>

                <div class="hidden sm:block overflow-x-auto border-t border-slate-100 flex-1">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50/80 text-slate-500 uppercase tracking-wider text-[10px] border-b border-slate-100">
                                <th class="py-3 px-5 sm:px-6 font-bold">Nomor Tiket</th>
                                <th class="py-3 px-4 font-bold">Jenis Surat</th>
                                <th class="py-3 px-4 font-bold text-center w-[150px]">Status</th>
                                <th class="py-3 px-5 sm:px-6 font-bold text-center w-[100px]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100" id="tabel-permohonan">
                            @foreach($permohonanTerbaru as $p)
                                <tr class="hover:bg-slate-50/70 transition-colors" data-kelompok="{{ $kelompokStatus($p->status) }}">
                                    <td class="py-3.5 px-5 sm:px-6 whitespace-nowrap">
                                        <span class="font-mono font-semibold text-[#0d5c9f]">{{ $p->nomor_tiket }}</span>
                                        <span class="block text-[11px] text-slate-400 mt-0.5">{{ $p->created_at->translatedFormat('d M Y') }}</span>
                                    </td>
                                    <td class="py-3.5 px-4 min-w-[200px]">
                                        <p class="font-semibold text-slate-800">{{ $p->jenisLayanan->nama_layanan ?? '-' }}</p>
                                        @if($p->catatan_pemohon)
                                            <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ $p->catatan_pemohon }}</p>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center justify-center min-w-[88px] px-3 py-1 rounded-md text-[11px] font-bold leading-none shadow-2xs {{ $p->dibatalkanPemohon() ? 'bg-slate-500 text-white' : $badgeStatusSolid($p->status) }}">
                                            {{ $p->label_status }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-5 sm:px-6 text-center whitespace-nowrap">
                                        <a href="{{ route('warga.permohonan.show', $p->nomor_tiket) }}"
                                           class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-[#0d5c9f] hover:text-white hover:border-[#0d5c9f] text-slate-700 font-semibold text-xs transition-colors">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                            <tr id="baris-kosong-filter" class="hidden">
                                <td colspan="4" class="py-8 px-5 text-center text-xs text-slate-500">Tidak ada pengajuan pada kategori ini.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @else
                <div class="mx-5 sm:mx-6 mb-6 py-10 px-5 text-center space-y-3 rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 flex-1 flex flex-col justify-center items-center">
                    <p class="text-sm font-semibold text-slate-700">Belum ada pengajuan surat</p>
                    <p class="text-xs text-slate-500 max-w-sm mx-auto">Pengajuan surat pengantar dan keterangan yang Anda kirimkan akan tampil di sini.</p>
                    <a href="{{ route('warga.permohonan.create') }}"
                       class="inline-flex items-center px-4 py-2 rounded-xl bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-semibold text-xs transition-colors">
                        Ajukan Surat Pertama
                    </a>
                </div>
            @endif
        </div>

        {{-- Kolom Kanan (4): Informasi Kegiatan Masyarakat --}}
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden flex flex-col">
            <div class="p-5 sm:p-6 pb-4 border-b border-slate-100 flex items-start justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Informasi Kegiatan Masyarakat</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Jadwal kegiatan warga Kelurahan Poris Jaya.</p>
                </div>
                <a href="{{ route('warga.kegiatan.index') }}"
                   class="text-xs font-semibold text-[#0d5c9f] hover:underline transition-colors shrink-0 mt-1">
                    Lihat Semua
                </a>
            </div>

            @if($kegiatanTerbaru->isNotEmpty())
                <div class="p-4 sm:p-5 space-y-3 flex-1">
                    @foreach($kegiatanTerbaru as $kegiatan)
                        @php
                            $mendatang = $kegiatan->tanggal_kegiatan && $kegiatan->tanggal_kegiatan->gte(now()->startOfDay());
                        @endphp
                        <a href="{{ route('warga.kegiatan.show', $kegiatan->slug) }}"
                           class="group flex items-start gap-3 p-3 rounded-xl border border-slate-200/80 hover:border-[#0d5c9f]/40 hover:bg-slate-50/70 transition-colors">
                            {{-- Kotak Tanggal Kalender --}}
                            <div class="w-12 h-12 rounded-xl flex flex-col items-center justify-center shrink-0 {{ $mendatang ? 'bg-[#0d5c9f] text-white' : 'bg-slate-100 text-slate-600' }}">
                                <span class="text-sm font-bold leading-none">{{ $kegiatan->tanggal_kegiatan ? $kegiatan->tanggal_kegiatan->format('d') : '--' }}</span>
                                <span class="text-[9px] font-semibold uppercase tracking-wider mt-0.5 {{ $mendatang ? 'text-[#fde047]' : 'text-slate-500' }}">
                                    {{ $kegiatan->tanggal_kegiatan ? $kegiatan->tanggal_kegiatan->translatedFormat('M') : '-' }}
                                </span>
                            </div>

                            {{-- Detail Kegiatan --}}
                            <div class="min-w-0 flex-1 space-y-1">
                                <div class="flex items-center gap-1.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold {{ $mendatang ? 'bg-[#0d5c9f] text-white' : 'bg-slate-500 text-white' }}">
                                        {{ $mendatang ? 'Mendatang' : 'Selesai' }}
                                    </span>
                                    @if($kegiatan->kategori)
                                        <span class="text-[10px] font-medium text-slate-500 truncate">{{ $kegiatan->kategori }}</span>
                                    @endif
                                </div>
                                <p class="text-xs font-semibold text-slate-800 group-hover:text-[#0d5c9f] line-clamp-2 leading-snug">
                                    {{ $kegiatan->nama_kegiatan }}
                                </p>
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-0.5 text-[11px] text-slate-500">
                                    @if($kegiatan->waktu_mulai)
                                        <span>{{ substr($kegiatan->waktu_mulai, 0, 5) }} WIB</span>
                                    @endif
                                    @if($kegiatan->lokasi)
                                        <span class="truncate">{{ $kegiatan->lokasi }}</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="m-5 py-10 px-5 text-center space-y-2 rounded-xl border border-dashed border-slate-200 bg-slate-50/50 flex-1 flex flex-col justify-center items-center">
                    <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-xs font-semibold text-slate-700">Belum ada jadwal kegiatan</p>
                    <p class="text-[11px] text-slate-500">Agenda kegiatan masyarakat Kelurahan Poris Jaya akan tampil di sini.</p>
                </div>
            @endif
        </div>

    </div>

    {{-- ========== 5. BARIS KONTEN UTAMA 2: PENGADUAN TERBARU (6) & PEMINJAMAN FASILITAS (6) ========== --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-stretch">

        {{-- Pengaduan Terbaru --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden flex flex-col">
            <div class="p-5 sm:p-6 pb-4 border-b border-slate-100 flex items-start justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Pengaduan Terbaru</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Ringkasan laporan lingkungan yang Anda kirimkan.</p>
                </div>
                <a href="{{ route('warga.pengaduan.index') }}"
                   class="text-xs font-semibold text-[#0d5c9f] hover:underline transition-colors shrink-0 mt-1">
                    Lihat Semua
                </a>
            </div>

            @if($pengaduanTerbaru->isNotEmpty())
                <div class="divide-y divide-slate-100 flex-1">
                    @foreach($pengaduanTerbaru as $aduan)
                        <a href="{{ route('warga.pengaduan.show', $aduan->nomor_pengaduan) }}"
                           class="block px-5 sm:px-6 py-4 hover:bg-slate-50/80 transition-colors space-y-1.5">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-xs sm:text-[13px] font-bold text-slate-800 line-clamp-1">{{ $aduan->judul_pengaduan }}</p>
                                <span class="inline-flex items-center justify-center min-w-[82px] px-2.5 py-1 rounded-md text-[10px] font-bold leading-none shrink-0 shadow-2xs {{ $badgeStatusSolid($aduan->status) }}">
                                    {{ $aduan->status }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-slate-500">
                                <span class="font-mono font-medium">{{ $aduan->nomor_pengaduan }}</span>
                                <span>{{ $aduan->created_at->translatedFormat('d M Y') }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="m-5 py-8 px-5 text-center space-y-2 rounded-xl border border-dashed border-slate-200 bg-slate-50/50 flex-1 flex flex-col justify-center items-center">
                    <p class="text-xs font-semibold text-slate-700">Belum ada laporan pengaduan</p>
                    <p class="text-[11px] text-slate-500">Sampaikan keluhan lingkungan atau fasilitas umum di wilayah Anda.</p>
                    <div class="pt-1">
                        <a href="{{ route('warga.pengaduan.create') }}"
                           class="inline-flex items-center px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                            Buat Pengaduan
                        </a>
                    </div>
                </div>
            @endif
        </div>

        {{-- Peminjaman Fasilitas Terbaru --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden flex flex-col">
            <div class="p-5 sm:p-6 pb-4 border-b border-slate-100 flex items-start justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Peminjaman Fasilitas</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Status pengajuan dan jadwal pemakaian inventaris.</p>
                </div>
                <a href="{{ route('warga.peminjaman.index') }}"
                   class="text-xs font-semibold text-[#0d5c9f] hover:underline transition-colors shrink-0 mt-1">
                    Lihat Semua
                </a>
            </div>

            @if($peminjamanTerbaru->isNotEmpty())
                <div class="divide-y divide-slate-100 flex-1">
                    @foreach($peminjamanTerbaru as $pinjam)
                        <a href="{{ route('warga.peminjaman.show', $pinjam->nomor_peminjaman) }}"
                           class="block px-5 sm:px-6 py-4 hover:bg-slate-50/80 transition-colors space-y-1.5">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-xs sm:text-[13px] font-bold text-slate-800 line-clamp-1">
                                    {{ $pinjam->barang->nama_barang ?? '-' }} ({{ $pinjam->jumlah_pinjam }} unit)
                                </p>
                                <span class="inline-flex items-center justify-center min-w-[82px] px-2.5 py-1 rounded-md text-[10px] font-bold leading-none shrink-0 shadow-2xs {{ $pinjam->dibatalkanPemohon() ? 'bg-slate-500 text-white' : $badgeStatusSolid($pinjam->status) }}">
                                    {{ $pinjam->label_status }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-slate-500">
                                <span class="font-mono font-medium">{{ $pinjam->nomor_peminjaman }}</span>
                                <span>{{ $pinjam->tanggal_mulai->translatedFormat('d M') }} &ndash; {{ $pinjam->tanggal_selesai_rencana->translatedFormat('d M Y') }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="m-5 py-8 px-5 text-center space-y-2 rounded-xl border border-dashed border-slate-200 bg-slate-50/50 flex-1 flex flex-col justify-center items-center">
                    <p class="text-xs font-semibold text-slate-700">Belum ada peminjaman fasilitas</p>
                    <p class="text-[11px] text-slate-500">Lihat ketersediaan sarana dan prasarana sosial kelurahan.</p>
                    <div class="pt-1">
                        <a href="{{ route('warga.peminjaman.katalog') }}"
                           class="inline-flex items-center px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                            Lihat Katalog Fasilitas
                        </a>
                    </div>
                </div>
            @endif
        </div>

    </div>

</div>

{{-- Filter tab pengajuan surat (sisi klien, tanpa memuat ulang halaman) --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tabs = document.querySelectorAll('#tab-permohonan .tab-pill');
        // Baris tabel (layar lebar) dan kartu (ponsel) disaring bersamaan.
        const rows = document.querySelectorAll('#tabel-permohonan tr[data-kelompok]');
        const kartu = document.querySelectorAll('#kartu-permohonan [data-kelompok]');
        const kosong = document.getElementById('baris-kosong-filter');
        const kartuKosong = document.getElementById('kartu-kosong-filter');
        const aktif = ['bg-[#0d5c9f]', 'text-white', 'border-[#0d5c9f]'];
        const pasif = ['bg-white', 'text-slate-600', 'border-slate-200', 'hover:bg-slate-50'];

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                const filter = tab.dataset.filter;
                let tampil = 0;

                tabs.forEach(function (t) {
                    t.classList.remove(...aktif, ...pasif);
                    t.classList.add(...(t === tab ? aktif : pasif));
                });

                rows.forEach(function (row) {
                    const cocok = filter === 'semua' || row.dataset.kelompok === filter;
                    row.classList.toggle('hidden', !cocok);
                    if (cocok) tampil++;
                });

                kartu.forEach(function (item) {
                    item.classList.toggle('hidden', !(filter === 'semua' || item.dataset.kelompok === filter));
                });

                if (kosong) kosong.classList.toggle('hidden', tampil > 0);
                if (kartuKosong) kartuKosong.classList.toggle('hidden', tampil > 0);
            });
        });
    });
</script>
@endsection
