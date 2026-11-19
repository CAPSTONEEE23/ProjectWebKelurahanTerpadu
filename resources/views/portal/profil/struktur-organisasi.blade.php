@extends('layouts.guest', ['title' => 'Struktur Organisasi — Kelurahan Poris Jaya'])

@section('content')

{{-- Page Header --}}
<div class="bg-[#0a2647] border-b border-[#144272]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
        <nav class="flex items-center gap-2 text-xs text-slate-300 mb-3">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span class="text-slate-500">/</span>
            <span class="text-white font-medium">Struktur Organisasi</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Struktur Organisasi Kelurahan</h1>
        <p class="text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
            Susunan organisasi dan tata kerja perangkat Kelurahan Poris Jaya, Kecamatan Batuceper berdasarkan Peraturan Wali Kota Tangerang.
        </p>
    </div>
</div>

<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">

    <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-10">
        <div class="text-center mb-8 pb-4 border-b border-slate-100">
            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Bagan Struktur Organisasi Kelurahan Poris Jaya</h2>
            <p class="text-xs text-slate-500 mt-1">Kecamatan Batuceper, Kota Tangerang</p>
        </div>

        {{-- Level 1: Lurah --}}
        <div class="flex justify-center">
            <div class="bg-[#0a2647] text-white rounded-xl p-5 text-center w-full max-w-xs">
                <span class="text-[11px] font-medium text-slate-300 block mb-1">Lurah Poris Jaya</span>
                <p class="text-base font-bold text-white">{{ $pengaturan->nama_lurah ?? 'H. Saiful Anwar, S.Sos, M.Si' }}</p>
                @if(!empty($pengaturan->nip_lurah))
                    <p class="text-[11px] font-mono text-slate-300 mt-1">NIP. {{ $pengaturan->nip_lurah }}</p>
                @endif
            </div>
        </div>

        {{-- Konektor Vertikal --}}
        <div class="flex justify-center"><div class="w-px h-7 bg-slate-300"></div></div>

        {{-- Level 2: Sekretaris Kelurahan --}}
        <div class="flex justify-center">
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-center w-full max-w-xs">
                <p class="text-sm font-bold text-slate-900">Sekretaris Kelurahan</p>
                <p class="text-[11px] text-slate-500 mt-1">Ketatausahaan, Kepegawaian, Keuangan &amp; Perencanaan</p>
            </div>
        </div>

        {{-- Konektor Vertikal --}}
        <div class="flex justify-center"><div class="w-px h-7 bg-slate-300"></div></div>

        {{-- Level 3: 3 Kepala Seksi (Kasi) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 space-y-2">
                <span class="text-[11px] font-medium text-slate-500 block">Seksi Teknis</span>
                <h3 class="text-sm font-bold text-slate-900">Kasi Tata Pemerintahan</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Pelayanan administrasi kependudukan, surat keterangan, pembinaan RT/RW, serta ketentraman dan ketertiban umum.
                </p>
            </div>

            <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 space-y-2">
                <span class="text-[11px] font-medium text-slate-500 block">Seksi Teknis</span>
                <h3 class="text-sm font-bold text-slate-900">Kasi Ekonomi &amp; Pembangunan</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Perencanaan pembangunan partisipatif (Musrenbang), pemeliharaan prasarana lingkungan, kebersihan, dan fasilitasi UMKM.
                </p>
            </div>

            <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 space-y-2">
                <span class="text-[11px] font-medium text-slate-500 block">Seksi Teknis</span>
                <h3 class="text-sm font-bold text-slate-900">Kasi Kemasyarakatan</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Pemberdayaan sosial masyarakat, fasilitasi bantuan sosial, pembinaan Posyandu, PKK, LPM, serta kepemudaan.
                </p>
            </div>
        </div>

        {{-- Konektor Vertikal --}}
        <div class="flex justify-center"><div class="w-px h-7 bg-slate-300"></div></div>

        {{-- Level 4: Pelaksana Pelayanan & Mitra Kewilayahan --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-white border border-slate-200 rounded-xl p-5 space-y-1.5">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Jabatan Pelaksana &amp; Petugas Pelayanan</h4>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Staf administrasi pelayanan terpadu, pengelola inventaris kelurahan, operator data kependudukan, dan petugas kearsipan.
                </p>
            </div>
            <div class="bg-white border border-slate-200 rounded-xl p-5 space-y-1.5">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Mitra Kewilayahan ({{ $totalRw ?? 8 }} RW &amp; {{ $totalRt ?? 42 }} RT)</h4>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Pengurus Rukun Warga (RW) dan Rukun Tetangga (RT), Lembaga Pemberdayaan Masyarakat (LPM), TP-PKK, Karang Taruna, Babinsa, dan Bhabinkamtibmas.
                </p>
            </div>
        </div>
    </div>

</section>
@endsection
