@extends('layouts.warga', ['title' => 'Detail Pengaduan: ' . $pengaduan->nomor_pengaduan])

@if($pengaduan->latitude && $pengaduan->longitude)
    @push('styles')
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
    <style>
        #warga-detail-map { z-index: 1; }
    </style>
    @endpush
@endif

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-slate-400">
        <a href="{{ route('warga.dashboard') }}" class="hover:text-emerald-700 transition">Dashboard</a>
        <span>/</span>
        <a href="{{ route('warga.pengaduan.index') }}" class="hover:text-emerald-700 transition">Riwayat Pengaduan</a>
        <span>/</span>
        <span class="text-slate-700 font-semibold">{{ $pengaduan->nomor_pengaduan }}</span>
    </nav>

    {{-- Header --}}
    <div class="bg-gradient-to-r from-[#071e3d] via-[#0a2647] to-[#144272] rounded-3xl p-6 sm:p-8 text-white shadow-lg border border-emerald-500/20 space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-bold uppercase tracking-wider border border-amber-500/30 mb-1">
                    Pengaduan Masyarakat
                </span>
                <h1 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                    {{ $pengaduan->judul_pengaduan }}
                </h1>
                <p class="text-xs text-slate-300 font-mono mt-1">
                    Nomor Aduan: <strong class="text-white">{{ $pengaduan->nomor_pengaduan }}</strong> &bull; Dikirim {{ $pengaduan->created_at->isoFormat('dddd, D MMMM Y [pukul] HH:mm') }} WIB
                </p>
            </div>
            <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-extrabold border {{ $pengaduan->status_badge }} shrink-0">
                {{ $pengaduan->status }}
            </span>
        </div>
    </div>

    @include('components.alert')

    {{-- Main Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left: Detail Laporan --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Detail Permasalahan --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-600"></span>
                    <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Detail Permasalahan</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Kategori</span>
                        <p class="font-bold text-slate-900 mt-0.5">{{ $pengaduan->kategori }}</p>
                    </div>
                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Lokasi Kejadian</span>
                        <p class="font-bold text-slate-800 mt-0.5">{{ $pengaduan->lokasi_kejadian }}</p>
                        @if($pengaduan->latitude && $pengaduan->longitude)
                            <span class="text-[10px] font-mono font-bold text-emerald-700 block mt-1">
                                📍 Koordinat GPS: {{ $pengaduan->latitude }}, {{ $pengaduan->longitude }}
                            </span>
                        @endif
                    </div>
                </div>

                @if($pengaduan->latitude && $pengaduan->longitude)
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-500 font-bold text-[11px]">Titik Peta GIS Lokasi Kejadian</span>
                            <a href="https://www.google.com/maps?q={{ $pengaduan->latitude }},{{ $pengaduan->longitude }}" target="_blank"
                               class="text-emerald-700 hover:text-emerald-900 font-bold text-[11px] inline-flex items-center gap-1">
                                <span>Buka Google Maps &rarr;</span>
                            </a>
                        </div>
                        <div id="warga-detail-map" class="w-full h-44 rounded-xl border border-slate-200 overflow-hidden shadow-inner"></div>
                    </div>
                @endif

                <div class="bg-amber-50/50 p-4 rounded-2xl border border-amber-200/70">
                    <span class="text-amber-800 text-[10px] font-extrabold uppercase tracking-wider block flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Uraian Permasalahan:
                    </span>
                    <p class="text-slate-800 text-xs mt-1.5 leading-relaxed bg-white/80 p-3 rounded-xl border border-amber-200/50">
                        {{ $pengaduan->isi_laporan }}
                    </p>
                </div>

                @if($pengaduan->foto_lampiran)
                    <div>
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block mb-2">Bukti Foto Lampiran:</span>
                        <div class="rounded-2xl border border-slate-200 overflow-hidden bg-slate-50">
                            <img src="{{ asset('storage/' . $pengaduan->foto_lampiran) }}" alt="Bukti Foto Pengaduan"
                                 class="w-full max-h-80 object-contain">
                        </div>
                    </div>
                @endif
            </div>

            {{-- Timeline Tindak Lanjut --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                        <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Riwayat Penanganan Petugas</h2>
                    </div>
                    <span class="text-[11px] text-slate-400">{{ $pengaduan->tindakLanjut->count() }} Catatan</span>
                </div>

                <div class="relative pl-6 space-y-5 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                    @forelse($pengaduan->tindakLanjut as $tl)
                        <div class="relative space-y-1.5">
                            <span class="absolute -left-[27px] top-1 w-3.5 h-3.5 rounded-full bg-emerald-700 ring-4 ring-white shadow-2xs"></span>
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="font-extrabold text-[#0a2647]">{{ $tl->tindakan }}</span>
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold border {{ match($tl->status_pengaduan) {
                                    'Diverifikasi' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                                    'Ditindaklanjuti' => 'bg-purple-100 text-purple-800 border-purple-200',
                                    'Diteruskan ke Instansi Terkait' => 'bg-amber-100 text-amber-800 border-amber-200',
                                    'Selesai' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                    'Ditolak' => 'bg-rose-100 text-rose-800 border-rose-200',
                                    default => 'bg-slate-100 text-slate-800 border-slate-200',
                                } }}">
                                    {{ $tl->status_pengaduan }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2 text-[11px] text-slate-400">
                                <span>{{ $tl->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                                @if($tl->petugas)
                                    <span>&bull;</span>
                                    <span class="text-slate-500 font-semibold">Oleh: {{ $tl->petugas->name }}</span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed bg-slate-50 p-2.5 rounded-xl border border-slate-200/70">
                                {{ $tl->keterangan }}
                            </p>
                            @if($tl->foto_bukti_tindak_lanjut)
                                <div class="pt-1">
                                    <a href="{{ asset('storage/' . $tl->foto_bukti_tindak_lanjut) }}" target="_blank"
                                       class="inline-flex items-center gap-1.5 text-[11px] font-bold text-emerald-700 hover:underline">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        Lihat Bukti Foto Penanganan
                                    </a>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <p class="text-xs text-slate-400 italic">Belum ada tindak lanjut dari petugas kelurahan. Laporan Anda sedang dalam antrean pemeriksaan.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right: Info Ringkas --}}
        <div class="space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-3.5">
                <div class="flex items-center gap-2.5 pb-2 border-b border-slate-100">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                    <h3 class="text-xs font-extrabold text-[#0a2647] uppercase tracking-wider">Informasi Laporan</h3>
                </div>

                <div class="space-y-2.5 text-xs">
                    <div>
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Nomor Pengaduan</span>
                        <p class="font-mono font-extrabold text-[#0a2647]">{{ $pengaduan->nomor_pengaduan }}</p>
                    </div>
                    <div>
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Status Terkini</span>
                        <p>
                            <span class="inline-flex px-2.5 py-1 rounded-lg text-[10px] font-extrabold border {{ $pengaduan->status_badge }}">{{ $pengaduan->status }}</span>
                        </p>
                    </div>
                    <div>
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Tanggal Dilaporkan</span>
                        <p class="font-semibold text-slate-700">{{ $pengaduan->created_at->isoFormat('D MMMM Y') }}</p>
                    </div>
                    <div>
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Identitas Pelapor</span>
                        <p class="font-semibold text-slate-700">{{ $pengaduan->is_anonim ? 'Disembunyikan (Anonim)' : ($pengaduan->pelapor->name ?? '-') }}</p>
                    </div>
                    <div>
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Jumlah Tindak Lanjut</span>
                        <p class="font-bold text-emerald-700">{{ $pengaduan->tindakLanjut->count() }} Catatan</p>
                    </div>
                </div>
            </div>

            {{-- Pelacakan Publik --}}
            <div class="bg-gradient-to-br from-[#0a2647] to-[#144272] rounded-3xl p-5 text-white shadow-xs space-y-2.5">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <h4 class="text-xs font-bold text-emerald-300 uppercase tracking-wider">Pelacakan Publik</h4>
                </div>
                <p class="text-[11px] text-slate-200 leading-relaxed">
                    Pengaduan ini juga dapat dilacak oleh siapa saja melalui halaman <strong>Lacak Status</strong> di portal publik kelurahan menggunakan nomor aduan di atas.
                </p>
                <a href="{{ route('tracking') }}?nomor_tiket={{ $pengaduan->nomor_pengaduan }}" target="_blank"
                   class="inline-flex items-center gap-1 text-xs font-bold text-emerald-300 hover:text-white transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Buka Halaman Pelacakan
                </a>
            </div>

            {{-- Kembali --}}
            <a href="{{ route('warga.pengaduan.index') }}"
               class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs shadow-2xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Riwayat Pengaduan
            </a>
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

    setTimeout(() => { map.invalidateSize(); }, 300);
});
</script>
@endpush
@endif
