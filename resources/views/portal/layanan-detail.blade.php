@extends('layouts.guest', ['title' => $layanan->nama_layanan])

@section('content')
@php
    $kodeTampil = str_replace('_', ' ', $layanan->kode_layanan);
@endphp

<x-portal-header
    :title="$layanan->nama_layanan"
    :subtitle="$layanan->deskripsi"
    :breadcrumb="[
        ['label' => 'Katalog Layanan Surat', 'url' => route('layanan.index')],
        ['label' => $layanan->nama_layanan],
    ]"
/>

<section class="bg-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

            {{-- Kolom Kiri: Persyaratan & Prosedur (8 Kolom) --}}
            <div class="lg:col-span-8 space-y-12">

                {{-- Daftar Persyaratan Berkas --}}
                <div class="space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold text-[#0d5c9f]">Dokumen Persyaratan Pengajuan</h2>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1">Kelengkapan berkas yang perlu disiapkan sebelum mengisi formulir permohonan.</p>
                        </div>
                        <span class="text-xs font-semibold text-[#0d5c9f] shrink-0">
                            {{ $layanan->syarat->count() }} Dokumen
                        </span>
                    </div>

                    <ol class="divide-y divide-slate-100 border-t border-b border-slate-200">
                        @forelse($layanan->syarat as $index => $syarat)
                            <li class="py-5 flex items-start gap-4">
                                <span class="w-7 h-7 rounded-full bg-[#0d5c9f] text-white text-xs font-semibold flex items-center justify-center shrink-0 mt-0.5">
                                    {{ $index + 1 }}
                                </span>
                                <div class="space-y-1.5 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-sm sm:text-[15px] font-semibold text-slate-900">{{ $syarat->nama_syarat }}</h3>
                                        @if($syarat->is_wajib)
                                            <span class="px-2 py-0.5 text-[10px] font-semibold rounded bg-[#ea580c] text-white">Wajib</span>
                                        @else
                                            <span class="px-2 py-0.5 text-[10px] font-medium rounded border border-slate-200 text-slate-500">Pendukung</span>
                                        @endif
                                    </div>
                                    @if($syarat->keterangan)
                                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed text-justify">{{ $syarat->keterangan }}</p>
                                    @endif
                                    <p class="text-[11px] text-slate-400">
                                        Format berkas: {{ strtoupper($syarat->tipe_file ?? 'PDF, JPG, PNG') }} &middot; Maks. {{ round(($syarat->max_size_kb ?? 2048) / 1024, 1) }} MB
                                    </p>
                                </div>
                            </li>
                        @empty
                            <li class="py-6 text-sm text-slate-500">
                                Tidak ada berkas persyaratan khusus yang ditentukan.
                            </li>
                        @endforelse
                    </ol>
                </div>

                {{-- Tahapan & Prosedur Pelayanan dengan Ikon Grafis Berwarna --}}
                <div class="space-y-6">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-[#0d5c9f]">Tahapan Pengajuan Layanan</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">Alur pengurusan surat keterangan secara daring maupun tatap muka di Kelurahan Poris Jaya.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        {{-- Langkah 1 --}}
                        <div class="bg-white rounded-2xl shadow-[0_4px_20px_rgba(15,23,42,0.06)] border border-slate-100 p-5 flex items-start gap-4">
                            <span class="w-11 h-11 rounded-xl bg-[#0d5c9f] text-white flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </span>
                            <div class="space-y-1">
                                <p class="text-[11px] font-semibold text-[#0d5c9f]">Langkah 1</p>
                                <h3 class="text-sm font-bold text-slate-900">Masuk Akun Warga</h3>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    Pemohon masuk menggunakan akun warga yang telah terdaftar sesuai Nomor Induk Kependudukan (NIK).
                                </p>
                            </div>
                        </div>

                        {{-- Langkah 2 --}}
                        <div class="bg-white rounded-2xl shadow-[0_4px_20px_rgba(15,23,42,0.06)] border border-slate-100 p-5 flex items-start gap-4">
                            <span class="w-11 h-11 rounded-xl bg-[#0f766e] text-white flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            </span>
                            <div class="space-y-1">
                                <p class="text-[11px] font-semibold text-[#0f766e]">Langkah 2</p>
                                <h3 class="text-sm font-bold text-slate-900">Isi Formulir &amp; Unggah Berkas</h3>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    Pemohon mengisi keperluan pengajuan surat serta melampirkan dokumen persyaratan dalam format digital yang jelas.
                                </p>
                            </div>
                        </div>

                        {{-- Langkah 3 --}}
                        <div class="bg-white rounded-2xl shadow-[0_4px_20px_rgba(15,23,42,0.06)] border border-slate-100 p-5 flex items-start gap-4">
                            <span class="w-11 h-11 rounded-xl bg-[#ea580c] text-white flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </span>
                            <div class="space-y-1">
                                <p class="text-[11px] font-semibold text-[#ea580c]">Langkah 3</p>
                                <h3 class="text-sm font-bold text-slate-900">Pemeriksaan &amp; Verifikasi</h3>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    Ketua RT/RW dan petugas kelurahan memeriksa kelengkapan serta keabsahan dokumen permohonan sesuai prosedur.
                                </p>
                            </div>
                        </div>

                        {{-- Langkah 4 --}}
                        <div class="bg-white rounded-2xl shadow-[0_4px_20px_rgba(15,23,42,0.06)] border border-slate-100 p-5 flex items-start gap-4">
                            <span class="w-11 h-11 rounded-xl bg-[#1b7ec2] text-white flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </span>
                            <div class="space-y-1">
                                <p class="text-[11px] font-semibold text-[#1b7ec2]">Langkah 4</p>
                                <h3 class="text-sm font-bold text-slate-900">Penerbitan Dokumen Surat</h3>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    Setelah disahkan pejabat berwenang, surat dapat diunduh melalui akun warga atau diambil di loket kelurahan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Kolom Kanan: Ilustrasi, Panel Pengajuan & Layanan Lainnya (4 Kolom, Statis / Tidak Sticky) --}}
            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(15,23,42,0.06)] border border-slate-100 p-6 space-y-5">
                    {{-- Ilustrasi Vektor Ringkas Berkas Layanan --}}
                    <div class="flex justify-center pt-1">
                        <svg viewBox="0 0 220 140" class="w-44 h-auto" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Pengajuan Dokumen Surat">
                            <circle cx="110" cy="70" r="56" fill="#e8f3fc"/>
                            <rect x="64" y="20" width="84" height="102" rx="10" fill="#0d5c9f"/>
                            <rect x="72" y="28" width="68" height="86" rx="6" fill="#ffffff"/>
                            <rect x="82" y="42" width="40" height="6" rx="3" fill="#0d5c9f"/>
                            <rect x="82" y="56" width="48" height="5" rx="2.5" fill="#cbd5e1"/>
                            <rect x="82" y="68" width="42" height="5" rx="2.5" fill="#cbd5e1"/>
                            <rect x="82" y="80" width="34" height="5" rx="2.5" fill="#cbd5e1"/>
                            {{-- Lencana Centang Hijau/Oranye --}}
                            <circle cx="148" cy="96" r="22" fill="#ea580c"/>
                            <path d="M139 96 L145 102 L158 89" stroke="#ffffff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="52" cy="46" r="5" fill="#fde047"/>
                            <circle cx="168" cy="42" r="6" fill="#1b7ec2"/>
                        </svg>
                    </div>

                    <div class="space-y-1.5 text-center">
                        <h3 class="text-lg font-bold text-[#0d5c9f]">Pengajuan Permohonan Surat</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Siapkan berkas persyaratan dalam format PDF atau foto yang jelas sebelum mengisi formulir.
                        </p>
                    </div>

                    <dl class="divide-y divide-slate-100 border-t border-b border-slate-200 text-xs sm:text-sm">
                        <div class="py-3 flex justify-between items-center gap-3">
                            <dt class="text-slate-500">Kode Layanan</dt>
                            <dd class="font-mono font-semibold text-[#0d5c9f]">{{ $kodeTampil }}</dd>
                        </div>
                        <div class="py-3 flex justify-between items-center gap-3">
                            <dt class="text-slate-500">Estimasi Penyelesaian</dt>
                            <dd class="font-medium text-slate-900">{{ $layanan->estimasi_hari }} Hari Kerja</dd>
                        </div>
                        <div class="py-3 flex justify-between items-center gap-3">
                            <dt class="text-slate-500">Jumlah Persyaratan</dt>
                            <dd class="font-medium text-slate-900">{{ $layanan->syarat->count() }} Dokumen</dd>
                        </div>
                        <div class="py-3 flex justify-between items-center gap-3">
                            <dt class="text-slate-500">Biaya Layanan</dt>
                            <dd class="font-semibold text-emerald-700">Gratis (Rp0)</dd>
                        </div>
                    </dl>

                    @auth
                        @if(auth()->user()->isWarga())
                            <a href="{{ route('warga.permohonan.form', $layanan->slug) }}"
                               class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-semibold text-xs sm:text-sm transition-colors">
                                Buka Formulir Pengajuan
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        @else
                            <div class="pl-4 py-2.5 border-l-3 border-[#ea580c] text-xs text-slate-600 leading-relaxed">
                                Anda masuk sebagai aparatur ({{ ucfirst(auth()->user()->role->nama_role ?? '') }}). Pengajuan surat dilakukan melalui akun Warga.
                            </div>
                        @endif
                    @else
                        <div class="space-y-3">
                            <a href="{{ route('login') }}"
                               class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-semibold text-xs sm:text-sm transition-colors">
                                Masuk untuk Mengajukan
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                            <p class="text-center text-xs text-slate-500">
                                Belum memiliki akun?
                                <a href="{{ route('register') }}" class="text-[#0d5c9f] font-semibold hover:underline">Daftar Akun Warga</a>
                            </p>
                        </div>
                    @endauth
                </div>

                {{-- Layanan Administrasi Lainnya --}}
                @if($layananTerkait->count() > 0)
                    <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(15,23,42,0.06)] border border-slate-100 p-6 space-y-3">
                        <h4 class="text-base font-bold text-[#0d5c9f]">Layanan Surat Lainnya</h4>
                        <div class="divide-y divide-slate-100">
                            @foreach($layananTerkait as $terkait)
                                <a href="{{ route('layanan.show', $terkait->slug) }}" class="group block py-3 first:pt-1 last:pb-0 transition-colors">
                                    <div class="text-sm font-semibold text-slate-800 group-hover:text-[#0d5c9f] transition-colors">
                                        {{ $terkait->nama_layanan }}
                                    </div>
                                    <div class="text-xs text-slate-500 mt-0.5">
                                        Estimasi {{ $terkait->estimasi_hari }} Hari Kerja &middot; {{ $terkait->syarat->count() }} Persyaratan
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>

        </div>
    </div>
</section>
@endsection
