@extends('layouts.guest', ['title' => 'PPID — Pejabat Pengelola Informasi dan Dokumentasi'])

@section('content')

<x-portal-header
    title="PPID Pelaksana Kelurahan Poris Jaya"
    subtitle="Pejabat Pengelola Informasi dan Dokumentasi (PPID) Pembantu tingkat Kelurahan dalam mewujudkan tata kelola pemerintahan yang transparan, tertib, dan akuntabel."
    breadcrumb="PPID"
/>

{{-- BAGIAN 1: PROFIL PPID + ILUSTRASI VEKTOR UNDANG-UNDANG (GAYA PPID KOTA TANGERANG) --}}
<section class="bg-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            {{-- Ilustrasi Vektor Undang-Undang & Palu (Gaya Referensi PPID Kota Tangerang) --}}
            <div class="lg:col-span-5 flex justify-center">
                <svg viewBox="0 0 320 250" class="w-64 sm:w-72 h-auto" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Undang-Undang Keterbukaan Informasi Publik">
                    {{-- Gulungan Dokumen Undang-Undang --}}
                    <rect x="46" y="34" width="128" height="172" rx="18" fill="#1b7ec2"/>
                    <path d="M58 34 H174 C184 34 192 42 192 52 V64 H164 V48 C164 40 160 34 154 34 Z" fill="#0d5c9f"/>
                    <path d="M28 186 H148 C148 198 140 206 128 206 H46 C36 206 28 198 28 186 Z" fill="#0d5c9f"/>

                    {{-- Garis Teks di Dokumen --}}
                    <rect x="68" y="62" width="84" height="10" rx="5" fill="#ffffff"/>
                    <rect x="68" y="84" width="84" height="10" rx="5" fill="#ffffff"/>
                    <rect x="68" y="106" width="58" height="10" rx="5" fill="#ffffff"/>

                    {{-- Label Undang-Undang --}}
                    <rect x="64" y="130" width="90" height="46" rx="6" fill="#ffffff"/>
                    <text x="109" y="150" fill="#ea580c" font-size="14" font-weight="700" text-anchor="middle">Undang</text>
                    <text x="109" y="168" fill="#ea580c" font-size="14" font-weight="700" text-anchor="middle">Undang</text>

                    {{-- Palu Hakim / Hukum (Oranye Hangat & Biru) --}}
                    <g transform="translate(216, 128) rotate(36)">
                        <rect x="-8" y="0" width="16" height="92" rx="8" fill="#ea580c"/>
                        <rect x="-32" y="-22" width="64" height="28" rx="6" fill="#f97316"/>
                        <rect x="-36" y="-26" width="12" height="36" rx="4" fill="#0d5c9f"/>
                        <rect x="24" y="-26" width="12" height="36" rx="4" fill="#0d5c9f"/>
                    </g>

                    {{-- Tatakan Palu --}}
                    <rect x="174" y="182" width="88" height="12" rx="6" fill="#f97316"/>
                    <rect x="164" y="194" width="108" height="14" rx="7" fill="#ea580c"/>
                </svg>
            </div>

            {{-- Teks Profil & Dasar Hukum PPID --}}
            <div class="lg:col-span-7 space-y-4">
                <h2 class="text-2xl sm:text-[30px] font-bold text-[#0d5c9f] leading-snug">
                    Profil PPID<br>Kelurahan Poris Jaya
                </h2>
                <p class="text-sm sm:text-[15px] text-slate-600 leading-[1.85] text-justify">
                    Sesuai dengan amanat Pasal 13 Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik, Pemerintah {{ $pengaturan->nama_kelurahan ?? 'Kelurahan Poris Jaya' }} menyelenggarakan layanan Pejabat Pengelola Informasi dan Dokumentasi (PPID) Pelaksana sebagai bagian dari ekosistem keterbukaan informasi Pemerintah Kota Tangerang.
                </p>
                <p class="text-sm sm:text-[15px] text-slate-600 leading-[1.85] text-justify">
                    Pelaksanaan layanan informasi publik berpedoman pada Peraturan Wali Kota Tangerang tentang Standar Layanan Informasi Publik, menjamin hak warga memperoleh data publik secara tertib dan tepat waktu dengan tetap melindungi data pribadi setiap warga negara.
                </p>
                <div class="pt-2">
                    <a href="https://ppid.tangerangkota.go.id"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white text-xs sm:text-sm font-semibold transition-colors shadow-xs">
                        <span>Portal PPID Kota Tangerang</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>

{{-- BAGIAN 2: PITA INFOGRAFIS STANDAR LAYANAN PPID --}}
<section class="bg-white py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-2xl bg-[#0d5c9f] shadow-[0_12px_32px_-12px_rgba(13,92,159,0.45)]">
            <img src="{{ asset('images/slider/slide-2.jpg') }}"
                 alt=""
                 aria-hidden="true"
                 class="absolute inset-0 w-full h-full object-cover opacity-20 grayscale">
            <div class="absolute inset-0 bg-gradient-to-r from-[#0b4f8a]/95 via-[#0d5c9f]/90 to-[#1b7ec2]/80"></div>

            <div class="relative px-6 sm:px-10 py-9 sm:py-10">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">
                    <div class="space-y-1">
                        <p class="text-3xl sm:text-4xl font-bold text-[#fde047] leading-tight">4 Kategori</p>
                        <p class="text-xs sm:text-sm font-medium text-white">Klasifikasi Informasi</p>
                        <p class="text-[11px] text-white/75">Berkala, Serta-Merta, Setiap Saat, Dikecualikan</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-3xl sm:text-4xl font-bold text-[#fde047] leading-tight">10 Hari</p>
                        <p class="text-xs sm:text-sm font-medium text-white">Batas Pemberitahuan</p>
                        <p class="text-[11px] text-white/75">Hari kerja sejak permohonan diterima</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-3xl sm:text-4xl font-bold text-[#fde047] leading-tight">Rp 0</p>
                        <p class="text-xs sm:text-sm font-medium text-white">Biaya Permohonan</p>
                        <p class="text-[11px] text-white/75">Tidak dipungut biaya pelayanan</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-3xl sm:text-4xl font-bold text-[#fde047] leading-tight">UU No. 14</p>
                        <p class="text-xs sm:text-sm font-medium text-white">Landasan Hukum</p>
                        <p class="text-[11px] text-white/75">Tahun 2008 &amp; Perwal Kota Tangerang</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- BAGIAN 3: KLASIFIKASI DAFTAR INFORMASI PUBLIK & STRUKTUR + ALUR --}}
<section class="bg-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">

        {{-- 4 Klasifikasi DIP --}}
        <div class="space-y-7">
            <div>
                <h2 class="text-2xl sm:text-[28px] font-bold text-[#0d5c9f]">Klasifikasi Informasi Publik</h2>
                <p class="text-sm text-slate-500 mt-1">Kategori Daftar Informasi Publik (DIP) yang dikelola oleh Kelurahan Poris Jaya.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(15,23,42,0.06)] border border-slate-100 p-6 flex items-start gap-4">
                    <span class="w-11 h-11 rounded-xl bg-[#0d5c9f] text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                    <div class="space-y-1">
                        <h3 class="text-base font-bold text-[#0d5c9f]">Informasi Wajib Berkala</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Profil kelembagaan kelurahan, struktur organisasi, tugas pokok dan fungsi, agregat data kependudukan, serta program kerja kegiatan tahunan.
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(15,23,42,0.06)] border border-slate-100 p-6 flex items-start gap-4">
                    <span class="w-11 h-11 rounded-xl bg-[#ea580c] text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </span>
                    <div class="space-y-1">
                        <h3 class="text-base font-bold text-[#0d5c9f]">Informasi Serta-Merta</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Peringatan dini bencana banjir/cuaca ekstrem, informasi darurat kesehatan lingkungan, serta edaran mendesak terkait ketertiban umum warga.
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(15,23,42,0.06)] border border-slate-100 p-6 flex items-start gap-4">
                    <span class="w-11 h-11 rounded-xl bg-[#0f766e] text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </span>
                    <div class="space-y-1">
                        <h3 class="text-base font-bold text-[#0d5c9f]">Informasi Tersedia Setiap Saat</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Prosedur pelayanan administrasi surat, persyaratan layanan, daftar inventaris sarana publik, dan rekapitulasi pelayanan kelurahan.
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(15,23,42,0.06)] border border-slate-100 p-6 flex items-start gap-4">
                    <span class="w-11 h-11 rounded-xl bg-[#475569] text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </span>
                    <div class="space-y-1">
                        <h3 class="text-base font-bold text-[#0d5c9f]">Informasi yang Dikecualikan</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Data pribadi warga negara (NIK, nomor KK, dokumen kependudukan individu) yang dilindungi oleh Undang-Undang Pelindungan Data Pribadi.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <hr class="border-slate-200">

        {{-- Struktur PPID Pelaksana & Tata Cara Permohonan --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

            {{-- Struktur PPID Pelaksana --}}
            <div class="lg:col-span-5 space-y-5">
                <h2 class="text-xl sm:text-2xl font-bold text-[#0d5c9f]">Struktur PPID Pelaksana</h2>

                <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(15,23,42,0.06)] border border-slate-100 p-6 space-y-5">
                    <dl class="divide-y divide-slate-100 text-xs sm:text-sm">
                        <div class="py-3 first:pt-0">
                            <dt class="text-xs text-slate-400">Atasan PPID Pelaksana</dt>
                            <dd class="font-bold text-slate-900 mt-0.5">{{ $pengaturan->nama_lurah ?? 'Indra Janusubekti, S.STP, M.Si' }}</dd>
                            <dd class="text-xs text-slate-500">Lurah Poris Jaya</dd>
                        </div>
                        <div class="py-3">
                            <dt class="text-xs text-slate-400">Ketua PPID Pelaksana</dt>
                            <dd class="font-bold text-slate-900 mt-0.5">Winih Windari, S.E.</dd>
                            <dd class="text-xs text-slate-500">Sekretaris Lurah</dd>
                        </div>
                        <div class="py-3 last:pb-0">
                            <dt class="text-xs text-slate-400">Petugas Pelayanan Informasi</dt>
                            <dd class="font-bold text-slate-900 mt-0.5">Seksi Kemasyarakatan &amp; Pelayanan Umum</dd>
                            <dd class="text-xs text-slate-500">Loket Pelayanan {{ $pengaturan->nama_kelurahan ?? 'Kelurahan Poris Jaya' }}</dd>
                        </div>
                    </dl>

                    <div class="pt-4 border-t border-slate-100 text-xs text-slate-600 space-y-1">
                        <p class="font-semibold text-[#0d5c9f]">Jadwal Meja Layanan Informasi</p>
                        <p>{{ $pengaturan->jam_pelayanan ?? 'Senin – Jumat (08:00 – 15:30 WIB)' }}</p>
                        @if(filled($pengaturan->email_resmi))
                            <a href="mailto:{{ $pengaturan->email_resmi }}" class="inline-block font-semibold text-[#0d5c9f] hover:underline break-all">
                                {{ $pengaturan->email_resmi }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Tata Cara Permohonan Informasi --}}
            <div class="lg:col-span-7 space-y-5">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-[#0d5c9f]">Tata Cara Permohonan Informasi Publik</h2>
                    <p class="text-sm text-slate-500 mt-1">Tahapan pengajuan permohonan data atau dokumen publik bagi masyarakat.</p>
                </div>

                @php
                    $alurPpid = [
                        ['no' => '1', 'judul' => 'Pengajuan Permohonan', 'ket' => 'Mengisi formulir permohonan melalui meja PPID Kelurahan atau portal PPID Kota Tangerang dengan melampirkan identitas pemohon.'],
                        ['no' => '2', 'judul' => 'Pemeriksaan & Klasifikasi', 'ket' => 'Petugas memeriksa kelengkapan identitas pemohon serta klasifikasi informasi publik yang dimohonkan.'],
                        ['no' => '3', 'judul' => 'Pemberitahuan Tertulis', 'ket' => 'PPID menyampaikan pemberitahuan tertulis dalam jangka waktu paling lambat 10 hari kerja sejak permohonan diterima.'],
                        ['no' => '4', 'judul' => 'Penyerahan Informasi', 'ket' => 'Salinan dokumen diserahkan secara cetak di loket layanan atau dalam format elektronik sesuai permintaan pemohon.'],
                    ];
                @endphp

                <ol class="divide-y divide-slate-100 border-t border-slate-200">
                    @foreach($alurPpid as $step)
                        <li class="py-4 flex items-start gap-4">
                            <span class="w-7 h-7 rounded-full bg-[#0d5c9f] text-white text-xs font-semibold flex items-center justify-center shrink-0 mt-0.5">
                                {{ $step['no'] }}
                            </span>
                            <div>
                                <h3 class="text-sm sm:text-base font-semibold text-slate-900">{{ $step['judul'] }}</h3>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mt-1">{{ $step['ket'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>

        </div>

    </div>
</section>

@endsection
