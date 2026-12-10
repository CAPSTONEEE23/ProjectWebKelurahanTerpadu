@extends('layouts.guest', ['title' => 'Sejarah, Visi & Misi'])

@section('content')

<x-portal-header
    title="Sejarah, Visi & Misi"
    subtitle="Latar belakang perkembangan wilayah serta arah kebijakan pelayanan Pemerintah Kelurahan Poris Jaya, Kecamatan Batuceper, Kota Tangerang."
    :breadcrumb="[['label' => 'Profil', 'url' => route('profil')], ['label' => 'Sejarah, Visi & Misi']]"
/>

{{-- BAGIAN 1: VISI & MISI (GAYA BERSIH PPID KOTA TANGERANG DI ATAS PUTIH MURNI) --}}
<section class="bg-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">

            {{-- Konten Visi & Misi (8 Kolom) --}}
            <div class="lg:col-span-8 space-y-10">

                {{-- Visi --}}
                <div class="space-y-3">
                    <h2 class="text-2xl sm:text-[28px] font-bold text-[#0d5c9f]">Visi</h2>
                    <p class="text-base sm:text-lg font-medium text-slate-800 leading-relaxed">
                        &ldquo;Mewujudkan Kelurahan Poris Jaya yang Maju, Bersih, Tertib, dan Berdaya Saing melalui Pelayanan Publik yang Prima dan Partisipatif.&rdquo;
                    </p>
                    <p class="text-xs sm:text-sm text-slate-500">
                        Selaras dengan arah pembangunan Pemerintah Kota Tangerang.
                    </p>
                </div>

                {{-- Misi --}}
                <div class="space-y-4">
                    <h2 class="text-2xl sm:text-[28px] font-bold text-[#0d5c9f]">Misi</h2>

                    @php
                        $misiList = [
                            'Meningkatkan kualitas pelayanan administrasi kependudukan dan surat keterangan warga yang tertib, tepat waktu, dan akurat.',
                            'Mendorong partisipasi aktif masyarakat serta sinergi pengurus RT/RW dalam perencanaan pembangunan dan musyawarah kelurahan.',
                            'Mewujudkan lingkungan permukiman yang bersih, hijau, sehat, aman, dan tertib di seluruh wilayah RW dan RT.',
                            'Memberdayakan potensi ekonomi lokal, kelembagaan masyarakat (PKK, Posyandu, Karang Taruna, LPM), serta pelaku UMKM warga Kelurahan Poris Jaya.',
                            'Mengoptimalkan pemanfaatan teknologi informasi dalam tata kelola pelayanan kelurahan guna mendukung keterbukaan informasi publik.',
                        ];
                    @endphp

                    <ol class="space-y-3.5">
                        @foreach($misiList as $idx => $misi)
                            <li class="flex items-start gap-3.5 text-sm sm:text-[15px] text-slate-600 leading-[1.8]">
                                <span class="w-6 h-6 rounded-full bg-[#0d5c9f] text-white text-xs font-semibold flex items-center justify-center shrink-0 mt-1">
                                    {{ $idx + 1 }}
                                </span>
                                <span>{{ $misi }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>

            </div>

            {{-- Ilustrasi Vektor Datar Arah & Target Pelayanan (4 Kolom) --}}
            <div class="lg:col-span-4 flex flex-col items-center justify-center lg:pt-6">
                <svg viewBox="0 0 280 260" class="w-56 sm:w-64 h-auto" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Visi dan Misi Pelayanan Publik">
                    {{-- Latar Lingkaran Grafis Ringan --}}
                    <circle cx="140" cy="130" r="102" fill="#e8f3fc"/>
                    <circle cx="140" cy="130" r="76" fill="#cfe6f9"/>

                    {{-- Target / Sasaran Pelayanan --}}
                    <circle cx="140" cy="130" r="56" fill="#ffffff" stroke="#0d5c9f" stroke-width="6"/>
                    <circle cx="140" cy="130" r="34" fill="#ffffff" stroke="#1b7ec2" stroke-width="5"/>
                    <circle cx="140" cy="130" r="14" fill="#ea580c"/>

                    {{-- Anak Panah Menuju Sasaran --}}
                    <line x1="214" y1="56" x2="148" y2="122" stroke="#0b4f8a" stroke-width="6" stroke-linecap="round"/>
                    <polygon points="140,130 156,126 144,114" fill="#0b4f8a"/>
                    <path d="M204 46 L216 58 L228 46 L216 34 Z" fill="#ea580c"/>
                    <path d="M194 56 L206 68 L216 58 L204 46 Z" fill="#f59e0b"/>

                    {{-- Aksen Bintang Kecil --}}
                    <circle cx="56" cy="72" r="5" fill="#f59e0b"/>
                    <circle cx="232" cy="186" r="6" fill="#1b7ec2"/>
                    <circle cx="64" cy="196" r="4" fill="#0d5c9f"/>
                </svg>

                <p class="text-xs text-slate-500 text-center max-w-xs mt-4 leading-relaxed">
                    Pelayanan publik yang prima, transparan, dan partisipatif bagi seluruh warga Kelurahan Poris Jaya.
                </p>
            </div>

        </div>
    </div>
</section>

{{-- PEMISAH HALUS --}}
<div class="bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <hr class="border-slate-200">
    </div>
</div>

{{-- BAGIAN 2: SEJARAH SINGKAT KELURAHAN PORIS JAYA (KANVAS PUTIH MURNI) --}}
<section class="bg-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">

            {{-- Narasi Sejarah (8 Kolom) --}}
            <div class="lg:col-span-8 space-y-5">
                <h2 class="text-2xl sm:text-[28px] font-bold text-[#0d5c9f] leading-snug">
                    Sejarah Singkat Kelurahan Poris Jaya
                </h2>

                <div class="space-y-4 text-sm sm:text-[15px] text-slate-600 leading-[1.85] text-justify">
                    <p>
                        Kelurahan Poris Jaya merupakan salah satu kelurahan yang berada di bawah administrasi Kecamatan Batuceper, Kota Tangerang, Provinsi Banten. Nama &ldquo;Poris&rdquo; berasal dari toponimi lokal masyarakat setempat yang telah dikenal sejak masa pemerintahan Kabupaten Tangerang sebelum terbentuknya Kota Otonom Tangerang berdasarkan Undang-Undang Nomor 2 Tahun 1993.
                    </p>
                    <p>
                        Pada mulanya, kawasan Poris Jaya didominasi oleh lahan pertanian, rawa, dan perkebunan rakyat. Seiring pembangunan infrastruktur perkotaan, hadirnya jalur kereta api komuter, serta kedekatannya dengan Bandara Internasional Soekarno-Hatta, wilayah ini berkembang pesat menjadi kawasan permukiman, perdagangan, serta jasa.
                    </p>
                    <p>
                        Saat ini, Kelurahan Poris Jaya membentang di atas luas wilayah 102 Ha (± 1,02 km²) yang terbagi ke dalam {{ $totalRw ?? 7 }} Rukun Warga (RW) dan {{ $totalRt ?? 30 }} Rukun Tetangga (RT) dengan dukungan 12 lembaga kemasyarakatan yang aktif bermitra bersama pemerintah kelurahan.
                    </p>
                </div>
            </div>

            {{-- Tonggak Perkembangan Wilayah (4 Kolom) --}}
            <div class="lg:col-span-4">
                <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(15,23,42,0.06)] border border-slate-100 p-6 space-y-5">
                    <h3 class="text-base font-bold text-[#0d5c9f]">Tonggak Perkembangan Wilayah</h3>

                    <ol class="space-y-5 pl-3 border-l-2 border-[#0d5c9f]/25 ml-1">
                        <li class="relative pl-5">
                            <span class="absolute -left-[1.15rem] top-1.5 w-2.5 h-2.5 rounded-full bg-[#0d5c9f] ring-4 ring-white"></span>
                            <p class="text-sm font-semibold text-[#0d5c9f]">Sebelum 1993</p>
                            <p class="text-xs sm:text-[13px] text-slate-600 mt-0.5 leading-relaxed">
                                Bagian dari wilayah administratif Kabupaten Tangerang dengan karakter agraris.
                            </p>
                        </li>
                        <li class="relative pl-5">
                            <span class="absolute -left-[1.15rem] top-1.5 w-2.5 h-2.5 rounded-full bg-[#0d5c9f] ring-4 ring-white"></span>
                            <p class="text-sm font-semibold text-[#0d5c9f]">UU Nomor 2 Tahun 1993</p>
                            <p class="text-xs sm:text-[13px] text-slate-600 mt-0.5 leading-relaxed">
                                Masuk dalam wilayah Kota Otonom Tangerang di bawah Kecamatan Batuceper.
                            </p>
                        </li>
                        <li class="relative pl-5">
                            <span class="absolute -left-[1.15rem] top-1.5 w-2.5 h-2.5 rounded-full bg-[#ea580c] ring-4 ring-white"></span>
                            <p class="text-sm font-semibold text-[#0d5c9f]">Kondisi Saat Ini</p>
                            <p class="text-xs sm:text-[13px] text-slate-600 mt-0.5 leading-relaxed">
                                Luas 102 Ha (± 1,02 km²), menaungi {{ $totalRw ?? 7 }} RW, {{ $totalRt ?? 30 }} RT, dan 11.714 penduduk.
                            </p>
                        </li>
                    </ol>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
