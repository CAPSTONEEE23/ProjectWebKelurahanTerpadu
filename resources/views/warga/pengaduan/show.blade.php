@extends('layouts.warga', ['title' => 'Detail Pengaduan ' . $pengaduan->nomor_pengaduan])

@if($pengaduan->latitude && $pengaduan->longitude)
    @push('styles')
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
    <style>
        #warga-detail-map { z-index: 1; }
    </style>
    @endpush
@endif

@section('content')
@php
    $latestTindakLanjut = $pengaduan->tindakLanjut->first();
@endphp

<div class="max-w-5xl mx-auto space-y-6">

    {{-- Page Header Standar (Konsisten dengan Detail Pengajuan Surat) --}}
    <x-page-header
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('warga.dashboard')],
            ['label' => 'Riwayat Pengaduan', 'url' => route('warga.pengaduan.index')],
            ['label' => $pengaduan->nomor_pengaduan],
        ]"
        title="Detail Pengaduan Masyarakat"
        :description="'Nomor Pengaduan ' . $pengaduan->nomor_pengaduan . ' — ' . $pengaduan->judul_pengaduan"
    >
        <x-slot:actions>
            <a href="{{ route('warga.pengaduan.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                <span>Kembali</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('components.alert')

    {{-- Banner Status Selesai / Ditolak --}}
    @if($pengaduan->status === 'Ditolak')
        <div class="p-4 sm:p-5 rounded-xl bg-rose-50 border border-rose-200 text-rose-950 space-y-1.5">
            <div class="flex items-center gap-2 font-bold text-xs sm:text-sm text-rose-900">
                <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Laporan Pengaduan Ditolak</span>
            </div>
            <p class="text-xs text-rose-900 leading-relaxed">
                Keterangan Petugas: <strong>{{ $latestTindakLanjut->keterangan ?? 'Laporan tidak dapat ditindaklanjuti karena data atau bukti tidak sesuai ketentuan.' }}</strong>
            </p>
        </div>
    @elseif($pengaduan->status === 'Selesai')
        <div class="p-4 sm:p-5 rounded-xl bg-emerald-50/80 border border-emerald-200 text-emerald-950 space-y-1.5">
            <div class="flex items-center gap-2 font-bold text-xs sm:text-sm text-emerald-900">
                <svg class="w-5 h-5 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Penanganan Pengaduan Telah Selesai</span>
            </div>
            @if($latestTindakLanjut?->keterangan)
                <p class="text-xs text-emerald-800 leading-relaxed">
                    Hasil Penanganan: <strong>{{ $latestTindakLanjut->keterangan }}</strong>
                </p>
            @endif
        </div>
    @endif

    {{-- Tahapan Penanganan Pengaduan (Seragam dengan Tahapan Proses Pelayanan Surat, Tanpa Badge Status Redundan) --}}
    @php
        $stages = [
            ['label' => 'Laporan Dikirim', 'desc' => 'Pengaduan tercatat'],
            ['label' => 'Verifikasi Petugas', 'desc' => 'Pemeriksaan laporan'],
            ['label' => 'Tindak Lanjut', 'desc' => 'Penanganan lapangan'],
            ['label' => 'Selesai', 'desc' => 'Penanganan tuntas'],
        ];

        $doneUpTo = match($pengaduan->status) {
            'Ditolak'                                          => 0,
            'Diajukan'                                         => 1,
            'Diverifikasi'                                     => 2,
            'Ditindaklanjuti', 'Diteruskan ke Instansi Terkait'=> 2,
            'Selesai'                                          => 4,
            default                                            => 1,
        };

        $activeStage = ($pengaduan->status === 'Selesai' || $pengaduan->status === 'Ditolak') ? 0 : ($doneUpTo + 1);
    @endphp

    <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 space-y-4">
        <div>
            <h2 class="text-sm font-bold text-slate-900">Tahapan Penanganan Pengaduan</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            @foreach($stages as $idx => $stage)
                @php
                    $num = $idx + 1;
                    $isDone = $num <= $doneUpTo;
                    $isActive = $num === $activeStage;
                @endphp
                <div class="p-3.5 rounded-lg border {{ $isDone ? 'border-emerald-200 bg-emerald-50/50' : ($isActive ? 'border-[#144272]/30 bg-slate-50' : 'border-slate-200 bg-white') }} space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="w-6 h-6 rounded-full flex items-center justify-center font-bold text-xs {{ $isDone ? 'bg-emerald-600 text-white' : ($isActive ? 'bg-[#0a2647] text-white' : 'bg-slate-200 text-slate-600') }}">
                            {{ $num }}
                        </span>
                        @if($isDone)
                            <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        @endif
                    </div>
                    <p class="text-xs font-bold text-slate-900 pt-0.5">{{ $stage['label'] }}</p>
                    <p class="text-[11px] text-slate-500 leading-snug">{{ $stage['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Informasi Pengaduan & Bukti Pendukung --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:items-stretch">

        {{-- Kartu Informasi Pengaduan --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-5 sm:p-6 flex flex-col justify-between gap-5">
            <div class="space-y-5">
                <div class="pb-3 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-sm font-bold text-slate-900">Informasi Pengaduan</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold border {{ $pengaduan->status_badge }}">
                        {{ $pengaduan->status }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-500 block">Nomor Pengaduan</span>
                        <p class="font-bold text-slate-900 mt-0.5">{{ $pengaduan->nomor_pengaduan }}</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Tanggal Pelaporan</span>
                        <p class="font-semibold text-slate-800 mt-0.5">{{ $pengaduan->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Kategori Permasalahan</span>
                        <p class="font-semibold text-slate-800 mt-0.5">{{ $pengaduan->kategori }}</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Privasi Pelapor</span>
                        <p class="font-semibold text-slate-800 mt-0.5">
                            {{ $pengaduan->is_anonim ? 'Laporan Anonim (Identitas Disembunyikan)' : 'Standar (Terlindungi pada Publik)' }}
                        </p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Petugas Penanganan</span>
                        <p class="text-slate-700 mt-0.5">{{ $latestTindakLanjut?->petugas?->name ?? 'Menunggu Verifikasi Petugas' }}</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Pembaruan Terakhir</span>
                        <p class="text-slate-700 mt-0.5">{{ $pengaduan->updated_at->translatedFormat('d F Y, H:i') }} WIB</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Nama Pelapor</span>
                        <p class="font-semibold text-slate-800 mt-0.5">{{ $pengaduan->pelapor->name ?? '-' }}</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">NIK Pelapor</span>
                        <p class="font-semibold text-slate-700 mt-0.5">{{ $pengaduan->pelapor?->masked_nik ?? '-' }}</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Nomor HP / WhatsApp</span>
                        <p class="text-slate-700 mt-0.5">{{ $pengaduan->pelapor->no_hp ?? '-' }}</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Wilayah Domisili</span>
                        <p class="text-slate-700 mt-0.5">RT {{ $pengaduan->pelapor->rt ?? '001' }} / RW {{ $pengaduan->pelapor->rw ?? '001' }}, Kel. Poris Jaya</p>
                    </div>
                    <div class="sm:col-span-2">
                        <span class="text-slate-500 block">Judul Pengaduan</span>
                        <p class="font-semibold text-slate-800 mt-0.5">{{ $pengaduan->judul_pengaduan }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <span class="text-slate-500 block">Lokasi Kejadian</span>
                        <p class="text-slate-700 mt-0.5 leading-relaxed">{{ $pengaduan->lokasi_kejadian }}</p>
                        @if($pengaduan->latitude && $pengaduan->longitude)
                            <p class="text-[11px] text-[#0a2647] font-medium mt-1">
                                Koordinat: {{ $pengaduan->latitude }}, {{ $pengaduan->longitude }}
                            </p>
                        @endif
                    </div>

                    <div class="sm:col-span-2 pt-3 border-t border-slate-100">
                        <span class="text-slate-500 block mb-1">Uraian Permasalahan</span>
                        <p class="text-slate-800 leading-relaxed whitespace-pre-line">{{ $pengaduan->isi_laporan }}</p>
                    </div>

                    @if($latestTindakLanjut && !in_array($pengaduan->status, ['Ditolak', 'Selesai'], true))
                        <div class="sm:col-span-2 pt-3 border-t border-slate-100">
                            <span class="text-slate-500 block mb-1">Catatan Petugas Terbaru ({{ $latestTindakLanjut->tindakan }})</span>
                            <p class="text-slate-700 leading-relaxed">
                                {{ $latestTindakLanjut->keterangan }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-start gap-2 text-[11px] text-slate-500 leading-relaxed">
                <svg class="w-4 h-4 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>
                    Setiap perkembangan verifikasi dan tindak lanjut petugas kelurahan akan tercatat secara kronologis pada riwayat penanganan di bawah ini.
                </span>
            </div>
        </div>

        {{-- Kartu Bukti Pendukung & Peta Lokasi --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 flex flex-col justify-between gap-4">
            <div class="space-y-4">
                <div class="pb-3 border-b border-slate-200 flex items-center justify-between gap-2">
                    <h2 class="text-sm font-bold text-slate-900">Bukti &amp; Lokasi</h2>
                    @if($pengaduan->foto_lampiran)
                        <span class="text-xs text-slate-500 font-medium">1 foto</span>
                    @endif
                </div>

                {{-- Foto Bukti Pendukung --}}
                <div class="space-y-2 text-xs">
                    <span class="text-slate-500 font-medium block">Foto Bukti Pendukung</span>
                    @if($pengaduan->foto_lampiran)
                        <div class="space-y-2">
                            <div class="rounded-lg border border-slate-200 overflow-hidden bg-white">
                                <img src="{{ route('berkas.pengaduan', $pengaduan->nomor_pengaduan) }}"
                                     alt="Bukti Foto Pengaduan {{ $pengaduan->nomor_pengaduan }}"
                                     class="w-full h-44 object-cover">
                            </div>
                            <div class="flex items-center justify-between text-[11px]">
                                <span class="text-slate-500">Lampiran foto lapangan</span>
                                <a href="{{ route('berkas.pengaduan', $pengaduan->nomor_pengaduan) }}" target="_blank"
                                   class="font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors inline-flex items-center gap-1">
                                    <span>Lihat Foto</span>
                                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="py-5 px-3 text-center rounded-lg border border-slate-200/80 space-y-1">
                            <p class="text-xs font-semibold text-slate-700">Bukti foto belum dilampirkan</p>
                            <p class="text-[11px] text-slate-500">Laporan ini dikirim tanpa unggahan foto pendukung.</p>
                        </div>
                    @endif
                </div>

                {{-- Peta Titik Lokasi Kejadian --}}
                <div class="space-y-2 text-xs pt-3 border-t border-slate-100">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-slate-500 font-medium">Titik Lokasi Peta</span>
                        @if($pengaduan->latitude && $pengaduan->longitude)
                            <a href="https://www.google.com/maps?q={{ $pengaduan->latitude }},{{ $pengaduan->longitude }}" target="_blank" rel="noopener"
                               class="text-[11px] font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors inline-flex items-center gap-1">
                                <span>Google Maps</span>
                                <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        @endif
                    </div>

                    @if($pengaduan->latitude && $pengaduan->longitude)
                        <div id="warga-detail-map" class="w-full h-44 rounded-lg border border-slate-200 overflow-hidden"></div>
                    @else
                        <div class="py-5 px-3 text-center rounded-lg border border-slate-200/80 space-y-1">
                            <p class="text-xs font-semibold text-slate-700">Titik peta tidak ditandai</p>
                            <p class="text-[11px] text-slate-500">Petugas merujuk pada alamat lokasi kejadian tertulis.</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-500 leading-relaxed">
                Data identitas sensitif pelapor dilindungi dan tidak ditampilkan pada halaman pelacakan publik.
            </div>
        </div>

    </div>

    {{-- Riwayat Tindak Lanjut & Catatan Petugas --}}
    <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 space-y-4">
        <div class="pb-3 border-b border-slate-200">
            <h2 class="text-sm font-bold text-slate-900">Riwayat Tindak Lanjut Petugas</h2>
        </div>

        <div class="relative pl-6 space-y-5 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-px before:bg-slate-200">
            @foreach($pengaduan->tindakLanjut as $tl)
                @php
                    $tlBadge = match($tl->status_pengaduan) {
                        'Diajukan' => 'bg-amber-50 text-amber-800 border-amber-200',
                        'Diverifikasi', 'Ditindaklanjuti', 'Diteruskan ke Instansi Terkait' => 'bg-blue-50 text-blue-800 border-blue-200',
                        'Selesai' => 'bg-emerald-100 text-emerald-900 border-emerald-300',
                        'Ditolak' => 'bg-rose-50 text-rose-800 border-rose-200',
                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                    };
                @endphp
                <div class="relative space-y-1">
                    <span class="absolute -left-[21px] top-1 w-2.5 h-2.5 rounded-full bg-[#0a2647] ring-4 ring-white"></span>
                    <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs">
                        <span class="font-bold text-slate-900">{{ $tl->tindakan }}</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold border {{ $tlBadge }}">
                            {{ $tl->status_pengaduan }}
                        </span>
                        <span class="text-slate-300">&bull;</span>
                        <span class="text-slate-500 text-[11px]">{{ $tl->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                        @if($tl->petugas)
                            <span class="text-slate-300">&bull;</span>
                            <span class="text-slate-600 font-medium text-[11px]">{{ $tl->petugas->name }}</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">{{ $tl->keterangan }}</p>
                    @if($tl->foto_bukti_tindak_lanjut)
                        <div class="pt-0.5">
                            <a href="{{ route('berkas.tindak-lanjut', $tl->id) }}" target="_blank"
                               class="inline-flex items-center gap-1 text-xs font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors">
                                <span>Lihat Foto Bukti Penanganan</span>
                                <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>
            @endforeach

            {{-- Entri Awal Pengiriman Laporan --}}
            <div class="relative space-y-1">
                <span class="absolute -left-[21px] top-1 w-2.5 h-2.5 rounded-full bg-[#0a2647] ring-4 ring-white"></span>
                <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs">
                    <span class="font-bold text-slate-900">Diajukan</span>
                    <span class="text-slate-300">&bull;</span>
                    <span class="text-slate-500 text-[11px]">{{ $pengaduan->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                    @if(!$pengaduan->is_anonim && $pengaduan->pelapor)
                        <span class="text-slate-300">&bull;</span>
                        <span class="text-slate-600 font-medium text-[11px]">{{ $pengaduan->pelapor->name }}</span>
                    @endif
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Laporan pengaduan berhasil dikirim dan tercatat di sistem pelayanan Kelurahan Poris Jaya.
                </p>
            </div>
        </div>
    </div>

</div>
@endsection

@if($pengaduan->latitude && $pengaduan->longitude)
@push('scripts')
<script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const lat = {{ (float) $pengaduan->latitude }};
    const lng = {{ (float) $pengaduan->longitude }};

    const map = L.map('warga-detail-map').setView([lat, lng], 16);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    L.marker([lat, lng]).addTo(map).bindPopup('Titik Lokasi Kejadian').openPopup();

    setTimeout(function () { map.invalidateSize(); }, 300);
});
</script>
@endpush
@endif
