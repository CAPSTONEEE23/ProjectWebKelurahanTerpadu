@extends('layouts.guest')

@section('content')

{{-- Page Header --}}
<div class="bg-[#0a2647]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <p class="text-emerald-400 text-[11px] font-bold uppercase tracking-[0.2em]">Dokumentasi</p>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Galeri Kegiatan</h1>
        <p class="text-sm text-gray-400 mt-2">Menampilkan dokumentasi kegiatan-kegiatan yang berlangsung di Kelurahan Poris Jaya</p>
    </div>
</div>

{{-- Galeri Grid --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

        <div class="group relative rounded-xl overflow-hidden aspect-[4/3]">
            <img src="{{ asset('images/slider/slide-1.jpg') }}" alt="Kantor Kelurahan Poris Jaya" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300">
                <p class="text-white text-sm font-bold">Kantor Kelurahan Poris Jaya</p>
                <p class="text-gray-300 text-[11px]">Gedung kantor kelurahan tampak depan</p>
            </div>
        </div>

        <div class="group relative rounded-xl overflow-hidden aspect-[4/3]">
            <img src="{{ asset('images/galeri/pelayanan.jpg') }}" alt="Pelayanan Administrasi Terpadu" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300">
                <p class="text-white text-sm font-bold">Pelayanan Administrasi Terpadu</p>
                <p class="text-gray-300 text-[11px]">Loket pelayanan surat keterangan warga</p>
            </div>
        </div>

        <div class="group relative rounded-xl overflow-hidden aspect-[4/3]">
            <img src="{{ asset('images/galeri/musyawarah.jpg') }}" alt="Musyawarah Warga" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300">
                <p class="text-white text-sm font-bold">Musyawarah Perencanaan Pembangunan</p>
                <p class="text-gray-300 text-[11px]">Musrenbang Kelurahan Poris Jaya 2026</p>
            </div>
        </div>

        <div class="group relative rounded-xl overflow-hidden aspect-[4/3]">
            <img src="{{ asset('images/galeri/kerja-bakti.jpg') }}" alt="Kerja Bakti" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300">
                <p class="text-white text-sm font-bold">Kerja Bakti Gotong Royong</p>
                <p class="text-gray-300 text-[11px]">Jumat Bersih warga RW 03-05</p>
            </div>
        </div>

        <div class="group relative rounded-xl overflow-hidden aspect-[4/3]">
            <img src="{{ asset('images/galeri/posyandu.jpg') }}" alt="Posyandu" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300">
                <p class="text-white text-sm font-bold">Posyandu Balita & Lansia</p>
                <p class="text-gray-300 text-[11px]">Kegiatan penimbangan rutin bulanan</p>
            </div>
        </div>

        <div class="group relative rounded-xl overflow-hidden aspect-[4/3]">
            <img src="{{ asset('images/galeri/upacara.jpg') }}" alt="Upacara Bendera" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300">
                <p class="text-white text-sm font-bold">Upacara HUT Kemerdekaan RI</p>
                <p class="text-gray-300 text-[11px]">Peringatan 17 Agustus di halaman kantor</p>
            </div>
        </div>

        <div class="group relative rounded-xl overflow-hidden aspect-[4/3]">
            <img src="{{ asset('images/galeri/sosialisasi.jpg') }}" alt="Sosialisasi" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300">
                <p class="text-white text-sm font-bold">Sosialisasi Program Pemerintah</p>
                <p class="text-gray-300 text-[11px]">Penyuluhan bantuan sosial Pemkot</p>
            </div>
        </div>

        <div class="group relative rounded-xl overflow-hidden aspect-[4/3]">
            <img src="{{ asset('images/slider/slide-2.jpg') }}" alt="Pelayanan Warga" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300">
                <p class="text-white text-sm font-bold">Pelayanan Kependudukan</p>
                <p class="text-gray-300 text-[11px]">Pengurusan KTP, KK, dan surat keterangan</p>
            </div>
        </div>

        <div class="group relative rounded-xl overflow-hidden aspect-[4/3]">
            <img src="{{ asset('images/slider/slide-3.jpg') }}" alt="Rapat Koordinasi" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300">
                <p class="text-white text-sm font-bold">Rapat Koordinasi RT/RW</p>
                <p class="text-gray-300 text-[11px]">Koordinasi perangkat kelurahan dan LPM</p>
            </div>
        </div>

    </div>
</section>

@endsection
