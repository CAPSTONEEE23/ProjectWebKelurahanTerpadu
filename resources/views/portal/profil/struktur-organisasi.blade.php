@extends('layouts.guest', ['title' => 'Struktur Organisasi'])

@section('content')

<x-portal-header
    title="Struktur Organisasi Kelurahan"
    subtitle="Susunan organisasi dan tata kerja perangkat Kelurahan Poris Jaya, Kecamatan Batuceper, Kota Tangerang."
    :breadcrumb="[['label' => 'Profil', 'url' => route('profil')], ['label' => 'Struktur Organisasi']]"
/>

{{-- BAGIAN 1: BAGAN SOTK ORTOGONAL DI KANVAS PUTIH MURNI --}}
<section class="bg-white py-12 sm:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Kop Bagan Resmi --}}
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pb-7 mb-10 border-b border-slate-200">
            <img src="{{ asset('images/logo-kota-tangerang.png') }}"
                 alt="Logo Pemerintah Kota Tangerang"
                 class="w-14 h-14 sm:w-16 sm:h-16 object-contain shrink-0">
            <div class="text-center sm:text-left leading-tight">
                <h2 class="text-xl sm:text-2xl font-bold text-[#0d5c9f]">
                    Bagan Struktur Organisasi {{ $pengaturan->nama_kelurahan ?? 'Kelurahan Poris Jaya' }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    {{ $pengaturan->kecamatan ?? 'Kecamatan Batuceper' }} &mdash; {{ $pengaturan->kota ?? 'Kota Tangerang' }}
                </p>
            </div>
        </div>

        {{-- LEVEL 1: LURAH --}}
        <div class="flex justify-center">
            <div class="w-full max-w-sm rounded-2xl overflow-hidden bg-white shadow-[0_6px_24px_rgba(13,92,159,0.12)] border border-[#0d5c9f]/25">
                <div class="bg-[#0d5c9f] px-5 py-3 text-center">
                    <span class="text-xs font-semibold uppercase tracking-widest text-white">Lurah</span>
                </div>
                <div class="px-5 py-4 text-center">
                    <p class="text-sm sm:text-base font-bold text-slate-900">
                        {{ strtoupper($pengaturan->nama_lurah ?? 'INDRA JANUSUBEKTI, S.STP, M.Si') }}
                    </p>
                    @if(!empty($pengaturan->nip_lurah))
                        <p class="text-[11px] font-mono text-slate-500 mt-1">NIP. {{ $pengaturan->nip_lurah }}</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- LEVEL 2: BATANG VERTIKAL UTAMA + CABANG KANAN SEKRETARIS LURAH (DESKTOP) --}}
        <div class="relative hidden md:grid md:grid-cols-12 items-center">
            <div class="pointer-events-none absolute left-1/2 top-0 bottom-0 -translate-x-1/2 w-[2px] bg-[#0d5c9f]/45"></div>
            <div class="md:col-span-6 h-36"></div>
            <div class="md:col-span-6 flex items-center py-6">
                <div class="w-10 lg:w-14 h-[2px] bg-[#0d5c9f]/45 shrink-0"></div>
                <div class="w-full max-w-xs rounded-2xl overflow-hidden bg-white shadow-[0_4px_20px_rgba(15,23,42,0.08)] border border-[#1b7ec2]/25">
                    <div class="bg-[#1b7ec2] px-4 py-2.5 text-center">
                        <span class="text-[11px] font-semibold uppercase tracking-widest text-white">Sekretaris Lurah</span>
                    </div>
                    <div class="px-4 py-3.5 text-center">
                        <p class="text-sm font-bold text-slate-900">WINIH WINDARI, SE</p>
                        <p class="text-xs text-slate-500 mt-1 leading-snug">
                            Ketatausahaan, Kepegawaian, Keuangan &amp; Perencanaan
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- LEVEL 2 VERSI MOBILE --}}
        <div class="md:hidden">
            <div class="flex justify-center"><div class="w-[2px] h-6 bg-[#0d5c9f]/45"></div></div>
            <div class="flex justify-center">
                <div class="w-full max-w-sm rounded-2xl overflow-hidden bg-white shadow-[0_4px_20px_rgba(15,23,42,0.08)] border border-[#1b7ec2]/25">
                    <div class="bg-[#1b7ec2] px-4 py-2.5 text-center">
                        <span class="text-[11px] font-semibold uppercase tracking-widest text-white">Sekretaris Lurah</span>
                    </div>
                    <div class="px-4 py-3.5 text-center">
                        <p class="text-sm font-bold text-slate-900">WINIH WINDARI, SE</p>
                        <p class="text-xs text-slate-500 mt-1 leading-snug">
                            Ketatausahaan, Kepegawaian, Keuangan &amp; Perencanaan
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex justify-center"><div class="w-[2px] h-6 bg-[#0d5c9f]/45"></div></div>
        </div>

        {{-- GARIS DISTRIBUSI HORIZONTAL KE 3 KEPALA SEKSI (DESKTOP) --}}
        <div class="hidden md:grid md:grid-cols-3">
            <div class="relative h-8">
                <div class="absolute right-0 left-1/2 top-0 h-[2px] bg-[#0d5c9f]/45"></div>
                <div class="absolute left-1/2 top-0 bottom-0 -translate-x-1/2 w-[2px] bg-[#0d5c9f]/45"></div>
            </div>
            <div class="relative h-8">
                <div class="absolute inset-x-0 top-0 h-[2px] bg-[#0d5c9f]/45"></div>
                <div class="absolute left-1/2 top-0 bottom-0 -translate-x-1/2 w-[2px] bg-[#0d5c9f]/45"></div>
            </div>
            <div class="relative h-8">
                <div class="absolute left-0 right-1/2 top-0 h-[2px] bg-[#0d5c9f]/45"></div>
                <div class="absolute left-1/2 top-0 bottom-0 -translate-x-1/2 w-[2px] bg-[#0d5c9f]/45"></div>
            </div>
        </div>

        {{-- LEVEL 3: 3 KEPALA SEKSI --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Kasi Tata Pemerintahan --}}
            <div class="rounded-2xl overflow-hidden bg-white shadow-[0_4px_20px_rgba(15,23,42,0.06)] border border-slate-100 flex flex-col">
                <div class="bg-[#0f766e] px-4 py-3 text-center">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-white block leading-snug">
                        Kepala Seksi<br>Tata Pemerintahan
                    </span>
                </div>
                <div class="p-5 text-center flex-1 flex flex-col justify-center space-y-2">
                    <p class="text-sm font-bold text-slate-900">NIA KURNIATI, SIP</p>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Administrasi Kependudukan, Pembinaan RT/RW &amp; Ketenteraman Umum
                    </p>
                </div>
            </div>

            {{-- Kasi Ekonomi Pembangunan --}}
            <div class="rounded-2xl overflow-hidden bg-white shadow-[0_4px_20px_rgba(15,23,42,0.06)] border border-slate-100 flex flex-col">
                <div class="bg-[#d97706] px-4 py-3 text-center">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-white block leading-snug">
                        Kepala Seksi<br>Ekonomi Pembangunan
                    </span>
                </div>
                <div class="p-5 text-center flex-1 flex flex-col justify-center space-y-2">
                    <p class="text-sm font-bold text-slate-900">CHAIRUL FITRI, S.IP</p>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Pembangunan Sarana Wilayah, Kebersihan &amp; Pembinaan UMKM
                    </p>
                </div>
            </div>

            {{-- Kasi Kemasyarakatan --}}
            <div class="rounded-2xl overflow-hidden bg-white shadow-[0_4px_20px_rgba(15,23,42,0.06)] border border-slate-100 flex flex-col">
                <div class="bg-[#2563eb] px-4 py-3 text-center">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-white block leading-snug">
                        Kepala Seksi<br>Kemasyarakatan
                    </span>
                </div>
                <div class="p-5 text-center flex-1 flex flex-col justify-center space-y-2">
                    <p class="text-sm font-bold text-slate-900">SRI KUNTARI, SE</p>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Kesejahteraan Sosial, Posyandu &amp; Pembinaan Lembaga Kemasyarakatan
                    </p>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection
