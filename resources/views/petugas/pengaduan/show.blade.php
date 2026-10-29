@extends('layouts.petugas', ['title' => 'Penanganan Pengaduan: ' . $pengaduan->nomor_pengaduan])

@if($pengaduan->latitude && $pengaduan->longitude)
    @push('styles')
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
    <style>
        #detail-map { z-index: 1; }
    </style>
    @endpush
@endif

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Breadcrumb & Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-teal-700 transition">Dashboard</a>
                <span>/</span>
                <a href="{{ route('petugas.pengaduan.index') }}" class="hover:text-teal-700 transition">Penanganan Pengaduan</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">{{ $pengaduan->nomor_pengaduan }}</span>
            </nav>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-xl sm:text-2xl font-extrabold text-[#0a2647] tracking-tight">
                    {{ $pengaduan->judul_pengaduan }}
                </h1>
                <span class="px-2.5 py-1 rounded-lg text-xs font-extrabold border {{ $pengaduan->status_badge }}">
                    {{ $pengaduan->status }}
                </span>
                @if($pengaduan->is_anonim)
                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                        Aduan Anonim
                    </span>
                @endif
            </div>
            <p class="text-xs text-slate-500 mt-1 font-mono">
                Nomor Tiket Aduan: <strong class="text-[#0a2647]">{{ $pengaduan->nomor_pengaduan }}</strong> &bull; Dilaporkan pada {{ $pengaduan->created_at->isoFormat('dddd, D MMMM Y [pukul] HH:mm') }} WIB
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('petugas.pengaduan.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs shadow-2xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Antrean Aduan</span>
            </a>
        </div>
    </div>

    @include('components.alert')

    {{-- Main Content Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- LEFT COLUMN: Detail Pelapor, Permasalahan, & Riwayat Timeline (8 Cols) --}}
        <div class="lg:col-span-8 space-y-6">

            {{-- 1. Data Pelapor & Kontak --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                        <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Identitas Pelapor</h2>
                    </div>
                    @if($pengaduan->is_anonim)
                        <span class="text-[11px] font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-md border border-amber-200">
                            Privasi: Dirahasiakan ke Publik (Terbuka untuk Petugas)
                        </span>
                    @else
                        <span class="text-[11px] font-mono text-slate-400">ID Warga #{{ $pengaduan->pelapor->id ?? '-' }}</span>
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Nama Pelapor</span>
                        <p class="font-bold text-slate-900 text-sm mt-0.5">
                            {{ $pengaduan->pelapor->name ?? 'Warga Poris Jaya' }}
                            @if($pengaduan->is_anonim)
                                <span class="text-[10px] font-normal text-amber-600 ml-1">(Mode Anonim)</span>
                            @endif
                        </p>
                    </div>

                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">NIK Kependudukan</span>
                        <p class="font-mono font-bold text-[#0a2647] text-sm mt-0.5">{{ $pengaduan->pelapor->nik ?? '-' }}</p>
                    </div>

                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Nomor Telepon / WhatsApp</span>
                        <div class="flex items-center justify-between mt-0.5">
                            <p class="font-bold text-slate-800">{{ $pengaduan->pelapor->no_hp ?? '-' }}</p>
                            @if(!empty($pengaduan->pelapor->no_hp))
                                @php
                                    $cleanHp = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $pengaduan->pelapor->no_hp));
                                @endphp
                                <a href="https://wa.me/{{ $cleanHp }}?text=Halo%20Bpk/Ibu%20{{ urlencode($pengaduan->pelapor->name ?? 'Warga') }},%20kami%20dari%20Petugas%20Kelurahan%20Poris%20Jaya%20mengenai%20laporan%20pengaduan%20dengan%20nomor%20tiket%20{{ $pengaduan->nomor_pengaduan }}%20({{ urlencode($pengaduan->judul_pengaduan) }})."
                                   target="_blank"
                                   class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-100 hover:bg-emerald-200 px-2 py-0.5 rounded-md transition">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                                    Hubungi WA
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Domisili Warga</span>
                        <p class="font-bold text-slate-800 mt-0.5">
                            RT {{ $pengaduan->pelapor->rt ?? '001' }} / RW {{ $pengaduan->pelapor->rw ?? '001' }}, Kel. Poris Jaya
                        </p>
                    </div>
                </div>
            </div>

            {{-- 2. Uraian & Lokasi Pengaduan --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Uraian & Bukti Pengaduan</h2>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                        {{ $pengaduan->kategori }}
                    </span>
                </div>

                {{-- Lokasi Kejadian & GIS --}}
                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200/80 space-y-3 text-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Lokasi / Alamat Kejadian</span>
                            <p class="font-bold text-slate-800 text-sm mt-0.5 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $pengaduan->lokasi_kejadian }}
                            </p>
                            @if($pengaduan->latitude && $pengaduan->longitude)
                                <p class="text-[11px] font-mono text-emerald-700 font-bold mt-1">
                                    📍 Koordinat GPS: {{ $pengaduan->latitude }}, {{ $pengaduan->longitude }}
                                </p>
                            @endif
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            @if($pengaduan->latitude && $pengaduan->longitude)
                                <a href="https://www.google.com/maps?q={{ $pengaduan->latitude }},{{ $pengaduan->longitude }}"
                                   target="_blank"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-2xs transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Buka Koordinat GPS
                                </a>
                            @else
                                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($pengaduan->lokasi_kejadian . ', Poris Jaya, Tangerang') }}"
                                   target="_blank"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-teal-800 font-bold text-xs shadow-2xs transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    Cari Alamat di Peta
                                </a>
                            @endif
                        </div>
                    </div>

                    @if($pengaduan->latitude && $pengaduan->longitude)
                        <div id="detail-map" class="w-full h-48 rounded-xl border border-slate-200 overflow-hidden shadow-inner mt-2"></div>
                    @endif
                </div>

                {{-- Isi Laporan --}}
                <div class="bg-amber-50/40 p-4 rounded-2xl border border-amber-200/60">
                    <span class="text-amber-800 text-[10px] font-extrabold uppercase tracking-wider block flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Uraian Laporan dari Warga:
                    </span>
                    <p class="text-slate-800 text-xs sm:text-sm mt-2 leading-relaxed bg-white/90 p-4 rounded-xl border border-amber-200/50 whitespace-pre-line">
                        {{ $pengaduan->isi_laporan }}
                    </p>
                </div>

                {{-- Foto Bukti Lampiran Warga --}}
                @if($pengaduan->foto_lampiran)
                    <div class="space-y-2">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Foto Bukti dari Pelapor:</span>
                        <div class="rounded-2xl border border-slate-200 overflow-hidden bg-slate-50 p-2">
                            <a href="{{ asset('storage/' . $pengaduan->foto_lampiran) }}" target="_blank" class="block group relative">
                                <img src="{{ asset('storage/' . $pengaduan->foto_lampiran) }}" alt="Foto Aduan"
                                     class="w-full max-h-96 object-contain rounded-xl bg-white border border-slate-100 group-hover:opacity-95 transition">
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 bg-slate-900/30 rounded-xl transition">
                                    <span class="px-3 py-1.5 rounded-lg bg-white/95 text-slate-800 font-bold text-xs shadow-md flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                        Buka Gambar Resolusi Penuh
                                    </span>
                                </div>
                            </a>
                        </div>
                    </div>
                @else
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-500 italic">
                        Pelapor tidak menyertakan foto lampiran pada aduan ini.
                    </div>
                @endif
            </div>

            {{-- 3. Riwayat Tindak Lanjut Petugas (Timeline) --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                        <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Log Riwayat Penanganan</h2>
                    </div>
                    <span class="text-[11px] font-semibold text-slate-400">Total: {{ $pengaduan->tindakLanjut->count() }} Tindakan</span>
                </div>

                @if($pengaduan->tindakLanjut->isEmpty())
                    <div class="text-center py-8 px-4 rounded-2xl border border-dashed border-slate-200 bg-slate-50/50">
                        <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        <p class="text-xs font-bold text-slate-600">Belum ada catatan tindak lanjut</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Gunakan formulir penanganan di sebelah kanan untuk memperbarui status dan menambahkan tindak lanjut.</p>
                    </div>
                @else
                    <div class="relative pl-6 space-y-6 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                        @foreach($pengaduan->tindakLanjut as $tl)
                            <div class="relative space-y-2">
                                <span class="absolute -left-[27px] top-1.5 w-3.5 h-3.5 rounded-full bg-teal-600 ring-4 ring-white shadow-2xs"></span>
                                
                                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200/80 space-y-2.5">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2 border-b border-slate-200/60">
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-[#0a2647] text-xs sm:text-sm">{{ $tl->tindakan }}</span>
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
                                        <div class="text-[11px] text-slate-400 font-mono">
                                            {{ $tl->created_at->isoFormat('D MMM Y, HH:mm') }} WIB
                                        </div>
                                    </div>

                                    <p class="text-xs text-slate-700 leading-relaxed whitespace-pre-line">
                                        {{ $tl->keterangan }}
                                    </p>

                                    @if($tl->foto_bukti_tindak_lanjut)
                                        <div class="pt-2">
                                            <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block mb-1">Bukti Foto Penanganan Petugas:</span>
                                            <a href="{{ asset('storage/' . $tl->foto_bukti_tindak_lanjut) }}" target="_blank"
                                               class="inline-block rounded-xl overflow-hidden border border-slate-200 hover:opacity-90 transition">
                                                <img src="{{ asset('storage/' . $tl->foto_bukti_tindak_lanjut) }}" alt="Bukti Penanganan"
                                                     class="h-32 w-auto object-cover rounded-xl bg-white">
                                            </a>
                                        </div>
                                    @endif

                                    <div class="flex items-center gap-1.5 text-[11px] text-slate-400 pt-1">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        <span>Dicatat oleh petugas: <strong class="text-slate-600">{{ $tl->petugas->name ?? 'Petugas Kelurahan' }}</strong></span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

        {{-- RIGHT COLUMN: Form Pembaruan Status & Aksi Petugas (4 Cols) --}}
        <div class="lg:col-span-4 space-y-6">

            {{-- Card Formulir Penanganan / Status Closed --}}
            @if(empty($statusTujuan))
                {{-- Status Aduan Sudah Ditutup (Selesai atau Ditolak) --}}
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <span class="w-2.5 h-2.5 rounded-full {{ $pengaduan->status === 'Selesai' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                        <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Status Penanganan</h2>
                    </div>

                    @if($pengaduan->status === 'Selesai')
                        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-4 text-emerald-900 space-y-2">
                            <div class="flex items-center gap-2 text-sm font-extrabold text-emerald-800">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Pengaduan Telah Selesai</span>
                            </div>
                            <p class="text-xs text-emerald-800 leading-relaxed">
                                Laporan pengaduan warga ini telah berhasil dituntaskan dan statusnya telah ditutup. Tidak diperlukan tindak lanjut lanjutan.
                            </p>
                        </div>
                    @else
                        <div class="bg-rose-50 border border-rose-200 rounded-2xl p-4 text-rose-900 space-y-2">
                            <div class="flex items-center gap-2 text-sm font-extrabold text-rose-800">
                                <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Pengaduan Ditolak</span>
                            </div>
                            <p class="text-xs text-rose-800 leading-relaxed">
                                Laporan pengaduan ini telah ditolak oleh petugas. Penanganan telah dihentikan.
                            </p>
                        </div>
                    @endif
                </div>
            @else
                {{-- Form Tindak Lanjut Aktif --}}
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                        <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Form Tindak Lanjut</h2>
                    </div>

                    <form action="{{ route('petugas.pengaduan.tindak-lanjut', $pengaduan->nomor_pengaduan) }}"
                          method="POST"
                          enctype="multipart/form-data"
                          class="space-y-4"
                          onsubmit="return confirm('Apakah Anda yakin ingin menyimpan tindak lanjut dan memperbarui status pengaduan ini?')">
                        @csrf

                        {{-- Pilihan Status Tujuan --}}
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-700">
                                Perbarui Status Pengaduan <span class="text-rose-500">*</span>
                            </label>
                            <div class="space-y-2">
                                @foreach($statusTujuan as $st)
                                    <label class="flex items-start gap-2.5 p-3 rounded-xl border border-slate-200 hover:border-teal-500 hover:bg-teal-50/30 cursor-pointer transition has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50/50">
                                        <input type="radio" name="status" value="{{ $st }}"
                                               class="mt-0.5 text-teal-600 focus:ring-teal-500"
                                               {{ old('status') === $st || (count($statusTujuan) === 1 && $loop->first) ? 'checked' : '' }} required>
                                        <div class="text-xs">
                                            <span class="font-extrabold text-slate-900 block">{{ $st }}</span>
                                            <span class="text-[11px] text-slate-500 block mt-0.5">
                                                @if($st === 'Diverifikasi')
                                                    Aduan valid dan masuk ke agenda penanganan lapangan.
                                                @elseif($st === 'Ditindaklanjuti')
                                                    Petugas kelurahan sedang/telah melakukan penanganan teknis.
                                                @elseif($st === 'Diteruskan ke Instansi Terkait')
                                                    Dikoordinasikan ke dinas teknis (DLH, Dishub, PLN, PUPR, dsb).
                                                @elseif($st === 'Selesai')
                                                    Permasalahan telah tuntas terselesaikan di lapangan.
                                                @elseif($st === 'Ditolak')
                                                    Aduan fiktif, tidak relevan, atau di luar yurisdiksi.
                                                @endif
                                            </span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            @error('status')
                                <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Ringkasan Tindakan --}}
                        <div class="space-y-1.5">
                            <label for="tindakan" class="block text-xs font-bold text-slate-700">
                                Ringkasan Tindakan <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="tindakan" name="tindakan" value="{{ old('tindakan') }}" required
                                   placeholder="Contoh: Pengecekan Drainase RT 03"
                                   class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                            @error('tindakan')
                                <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Keterangan Rinci --}}
                        <div class="space-y-1.5">
                            <label for="keterangan" class="block text-xs font-bold text-slate-700">
                                Uraian & Keterangan Hasil Penanganan <span class="text-rose-500">*</span>
                            </label>
                            <textarea id="keterangan" name="keterangan" rows="4" required
                                      placeholder="Jelaskan secara detail tindakan yang telah dilakukan, hasil observasi, atau koordinasi lanjutan..."
                                      class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600 leading-relaxed">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Upload Foto Bukti Tindak Lanjut --}}
                        <div class="space-y-1.5">
                            <label for="foto_bukti_tindak_lanjut" class="block text-xs font-bold text-slate-700">
                                Foto Bukti Penanganan Petugas <span class="text-slate-400 font-normal">(Disarankan)</span>
                            </label>
                            <input type="file" id="foto_bukti_tindak_lanjut" name="foto_bukti_tindak_lanjut" accept="image/png,image/jpeg,image/jpg"
                                   class="w-full text-xs file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 text-slate-500 cursor-pointer">
                            <p class="text-[10px] text-slate-400">Format: JPG, JPEG, PNG (Maksimal 3 MB).</p>
                            @error('foto_bukti_tindak_lanjut')
                                <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tombol Submit --}}
                        <button type="submit"
                                class="w-full py-2.5 px-4 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-bold text-xs shadow-md shadow-teal-700/20 transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Simpan Pembaruan & Tindak Lanjut</span>
                        </button>
                    </form>
                </div>
            @endif

            {{-- Card Info SOP Pelayanan Aduan --}}
            <div class="bg-slate-50 rounded-3xl border border-slate-200/80 p-5 space-y-3">
                <div class="flex items-center gap-2 text-xs font-extrabold text-[#0a2647] uppercase tracking-wider">
                    <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>SOP Penanganan Aduan</span>
                </div>
                <ul class="text-[11px] text-slate-600 space-y-2 list-disc pl-4 leading-relaxed">
                    <li>Pastikan memeriksa keabsahan lokasi kejadian sebelum turun ke lapangan.</li>
                    <li>Untuk aduan berstatus anonim, identitas pelapor tetap dirahasiakan dari publik demi kenyamanan warga.</li>
                    <li>Sertakan dokumentasi foto sebelum dan sesudah penanganan agar akuntabilitas pekerjaan terverifikasi.</li>
                    <li>Jika permasalahan berada di luar wewenang kelurahan, alihkan status ke <em>"Diteruskan ke Instansi Terkait"</em>.</li>
                </ul>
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

    const map = L.map('detail-map').setView([lat, lng], 16);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const marker = L.marker([lat, lng]).addTo(map);
    marker.bindPopup(`
        <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 11px;">
            <strong style="color: #0a2647;">{{ $pengaduan->nomor_pengaduan }}</strong><br>
            {{ addslashes($pengaduan->lokasi_kejadian) }}
        </div>
    `).openPopup();

    setTimeout(() => { map.invalidateSize(); }, 300);
});
</script>
@endpush
@endif
