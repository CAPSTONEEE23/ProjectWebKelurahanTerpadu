@extends('layouts.guest')

@section('content')
<div class="bg-[#0a2647]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <p class="text-emerald-400 text-[11px] font-bold uppercase tracking-[0.2em]">Profil</p>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Tentang Kelurahan Poris Jaya</h1>
        <p class="text-sm text-gray-400 mt-2">Kecamatan Batuceper, Kota Tangerang, Provinsi Banten</p>
    </div>
</div>

{{-- Tentang --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">
        <div class="space-y-4">
            <h2 class="text-xl font-extrabold text-gray-900">Gambaran Umum</h2>
            <p class="text-[13px] text-gray-500 leading-relaxed">
                Kelurahan Poris Jaya adalah salah satu kelurahan di wilayah Kecamatan Batuceper, Kota Tangerang, Provinsi Banten. Terletak di kawasan strategis yang berdekatan dengan Bandara Internasional Soekarno-Hatta, kelurahan ini merupakan daerah yang berkembang pesat dari sisi pemukiman, industri, maupun perdagangan.
            </p>
            <p class="text-[13px] text-gray-500 leading-relaxed">
                Wilayah Kelurahan Poris Jaya memiliki luas sekitar 2,5 km² dengan penduduk yang terus bertambah seiring perkembangan kota. Kelurahan ini terbagi dalam 12 Rukun Warga (RW) dan 68 Rukun Tetangga (RT) yang menjadi ujung tombak pelayanan masyarakat.
            </p>
            <p class="text-[13px] text-gray-500 leading-relaxed">
                Kantor Kelurahan Poris Jaya beralamat di Jl. Poris Jaya Raya No. 1, Kode Pos 15122, dan melayani berbagai urusan administrasi kependudukan serta pemberdayaan masyarakat setiap hari kerja (Senin–Jumat) pukul 08.00 – 15.00 WIB.
            </p>
        </div>
        <div class="rounded-xl overflow-hidden shadow-sm border border-gray-100">
            <img src="{{ asset('images/slider/slide-1.jpg') }}" alt="Kantor Kelurahan Poris Jaya" class="w-full h-64 lg:h-80 object-cover">
        </div>
    </div>
</section>

{{-- Data Wilayah --}}
<section class="bg-gray-50 border-y border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <h2 class="text-xl font-extrabold text-gray-900 mb-6 text-center">Data Wilayah Administratif</h2>
        <div class="max-w-2xl mx-auto bg-white rounded-xl border border-gray-100 overflow-hidden">
            <table class="w-full text-[13px]">
                <tbody class="divide-y divide-gray-100">
                    <tr class="hover:bg-gray-50"><td class="px-5 py-3 font-semibold text-gray-700">Provinsi</td><td class="px-5 py-3 text-gray-500">Banten</td></tr>
                    <tr class="hover:bg-gray-50"><td class="px-5 py-3 font-semibold text-gray-700">Kota</td><td class="px-5 py-3 text-gray-500">Kota Tangerang</td></tr>
                    <tr class="hover:bg-gray-50"><td class="px-5 py-3 font-semibold text-gray-700">Kecamatan</td><td class="px-5 py-3 text-gray-500">Batuceper</td></tr>
                    <tr class="hover:bg-gray-50"><td class="px-5 py-3 font-semibold text-gray-700">Kelurahan</td><td class="px-5 py-3 text-gray-500">Poris Jaya</td></tr>
                    <tr class="hover:bg-gray-50"><td class="px-5 py-3 font-semibold text-gray-700">Kode Pos</td><td class="px-5 py-3 text-gray-500">15122</td></tr>
                    <tr class="hover:bg-gray-50"><td class="px-5 py-3 font-semibold text-gray-700">Luas Wilayah</td><td class="px-5 py-3 text-gray-500">± 2,5 km²</td></tr>
                    <tr class="hover:bg-gray-50"><td class="px-5 py-3 font-semibold text-gray-700">Jumlah RW</td><td class="px-5 py-3 text-gray-500">12 RW</td></tr>
                    <tr class="hover:bg-gray-50"><td class="px-5 py-3 font-semibold text-gray-700">Jumlah RT</td><td class="px-5 py-3 text-gray-500">68 RT</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

{{-- Link ke Sub-Halaman --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <h2 class="text-xl font-extrabold text-gray-900 mb-6 text-center">Informasi Profil Lainnya</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('profil.visi-misi') }}" class="bg-white rounded-xl border border-gray-100 p-5 hover:shadow-md hover:border-[#144272]/30 transition-all group text-center block">
            <div class="w-12 h-12 mx-auto rounded-xl bg-[#144272]/10 text-[#144272] flex items-center justify-center mb-3 group-hover:bg-[#144272] group-hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <p class="text-sm font-bold text-gray-900">Sejarah, Visi & Misi</p>
            <p class="text-[11px] text-gray-400 mt-1">Arah pembangunan kelurahan</p>
        </a>
        <a href="{{ route('profil.struktur') }}" class="bg-white rounded-xl border border-gray-100 p-5 hover:shadow-md hover:border-[#144272]/30 transition-all group text-center block">
            <div class="w-12 h-12 mx-auto rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3 group-hover:bg-emerald-600 group-hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <p class="text-sm font-bold text-gray-900">Struktur Organisasi</p>
            <p class="text-[11px] text-gray-400 mt-1">Susunan perangkat kelurahan</p>
        </a>
        <a href="{{ route('profil.tupoksi') }}" class="bg-white rounded-xl border border-gray-100 p-5 hover:shadow-md hover:border-[#144272]/30 transition-all group text-center block">
            <div class="w-12 h-12 mx-auto rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-3 group-hover:bg-amber-600 group-hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            </div>
            <p class="text-sm font-bold text-gray-900">Tupoksi</p>
            <p class="text-[11px] text-gray-400 mt-1">Tugas pokok dan fungsi</p>
        </a>
        <a href="{{ route('profil.program') }}" class="bg-white rounded-xl border border-gray-100 p-5 hover:shadow-md hover:border-[#144272]/30 transition-all group text-center block">
            <div class="w-12 h-12 mx-auto rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-3 group-hover:bg-indigo-600 group-hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <p class="text-sm font-bold text-gray-900">Program & Kegiatan</p>
            <p class="text-[11px] text-gray-400 mt-1">Kegiatan rutin kelurahan</p>
        </a>
    </div>
</section>
@endsection
