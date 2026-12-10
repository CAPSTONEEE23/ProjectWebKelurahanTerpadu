@extends('layouts.guest', ['title' => 'Program & Kegiatan'])

@section('content')

<x-portal-header
    title="Program Kerja & Kegiatan Rutin"
    subtitle="Fokus program kerja pelayanan publik serta jadwal kegiatan rutin kemasyarakatan di lingkungan Kelurahan Poris Jaya."
    :breadcrumb="[['label' => 'Profil', 'url' => route('profil')], ['label' => 'Program & Kegiatan']]"
/>

<section class="bg-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">

        {{-- BAGIAN 1: 4 PILAR PROGRAM KERJA DENGAN IKON GRAFIS BERWARNA --}}
        <div class="space-y-8">
            <div class="max-w-2xl space-y-2">
                <h2 class="text-2xl sm:text-[28px] font-bold text-[#0d5c9f]">
                    Program Kerja Prioritas Kelurahan
                </h2>
                <p class="text-sm sm:text-[15px] text-slate-600 leading-relaxed">
                    Empat bidang utama pelayanan dan pemberdayaan yang dijalankan bersama perangkat RT/RW serta lembaga kemasyarakatan Kelurahan Poris Jaya.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Pilar 1 --}}
                <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(15,23,42,0.06)] border border-slate-100 p-6 sm:p-7 flex items-start gap-5">
                    <span class="w-12 h-12 rounded-xl bg-[#0d5c9f] text-white flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </span>
                    <div class="space-y-1.5">
                        <h3 class="text-base sm:text-lg font-bold text-[#0d5c9f]">Pelayanan Administrasi Terpadu</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Penyelenggaraan pelayanan pengurusan surat pengantar dan surat keterangan warga yang tertib, transparan, dan terukur baik di loket kelurahan maupun secara daring.
                        </p>
                    </div>
                </div>

                {{-- Pilar 2 --}}
                <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(15,23,42,0.06)] border border-slate-100 p-6 sm:p-7 flex items-start gap-5">
                    <span class="w-12 h-12 rounded-xl bg-[#0f766e] text-white flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <div class="space-y-1.5">
                        <h3 class="text-base sm:text-lg font-bold text-[#0d5c9f]">Kebersihan &amp; Penataan Lingkungan</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Kegiatan kerja bakti warga, pemeliharaan saluran drainase, peningkatan jalan lingkungan, pengelolaan bank sampah, serta penghijauan di seluruh wilayah {{ $totalRw ?? 7 }} RW.
                        </p>
                    </div>
                </div>

                {{-- Pilar 3 --}}
                <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(15,23,42,0.06)] border border-slate-100 p-6 sm:p-7 flex items-start gap-5">
                    <span class="w-12 h-12 rounded-xl bg-[#ea580c] text-white flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </span>
                    <div class="space-y-1.5">
                        <h3 class="text-base sm:text-lg font-bold text-[#0d5c9f]">Kesehatan Masyarakat &amp; Pemberdayaan</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Pelaksanaan 7 Posyandu Cempaka (Balita, Ibu Hamil &amp; Lansia) secara berkala bersama 35 kader, pemantauan gizi, serta pendampingan 71 pelaku UMKM warga.
                        </p>
                    </div>
                </div>

                {{-- Pilar 4 --}}
                <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(15,23,42,0.06)] border border-slate-100 p-6 sm:p-7 flex items-start gap-5">
                    <span class="w-12 h-12 rounded-xl bg-[#1b7ec2] text-white flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </span>
                    <div class="space-y-1.5">
                        <h3 class="text-base sm:text-lg font-bold text-[#0d5c9f]">Ketenteraman &amp; Ketertiban Lingkungan</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Koordinasi pengamanan lingkungan, pembinaan siskamling bersama POKDARKAMTIBMAS, serta tindak lanjut laporan warga bersama unsur Tiga Pilar Kelurahan.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pemisah Halus --}}
        <hr class="border-slate-200">

        {{-- BAGIAN 2: JADWAL KEGIATAN RUTIN KEMASYARAKATAN --}}
        <div class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-[#0d5c9f]">
                        Jadwal Kegiatan Rutin Kemasyarakatan
                    </h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Dilaksanakan secara berkala bersama pengurus RT/RW dan lembaga kemasyarakatan.
                    </p>
                </div>
            </div>

            <div class="overflow-x-auto border border-slate-200">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-[#0d5c9f] text-white">
                        <tr>
                            <th class="py-4 px-5 text-left font-semibold">Nama Kegiatan</th>
                            <th class="py-4 px-5 text-left font-semibold">Waktu Pelaksanaan</th>
                            <th class="py-4 px-5 text-left font-semibold hidden sm:table-cell">Lokasi / Sasaran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white text-slate-700">
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="py-4 px-5 font-semibold text-slate-900">Posyandu Balita, Ibu Hamil &amp; Lansia</td>
                            <td class="py-4 px-5 text-slate-600">Minggu ke-1 &amp; ke-2 setiap bulan</td>
                            <td class="py-4 px-5 text-slate-600 hidden sm:table-cell">7 Posyandu Cempaka (Cempaka 1–7) di RW 001–00{{ $totalRw ?? 7 }}</td>
                        </tr>
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="py-4 px-5 font-semibold text-slate-900">Jumat Bersih &amp; Gotong Royong Warga</td>
                            <td class="py-4 px-5 text-slate-600">Setiap hari Jumat / Minggu pagi</td>
                            <td class="py-4 px-5 text-slate-600 hidden sm:table-cell">Lingkungan RT/RW se-Kelurahan Poris Jaya</td>
                        </tr>
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="py-4 px-5 font-semibold text-slate-900">Rapat Koordinasi Pengurus RT &amp; RW</td>
                            <td class="py-4 px-5 text-slate-600">Bulanan (Minggu ke-4)</td>
                            <td class="py-4 px-5 text-slate-600 hidden sm:table-cell">Aula Kantor Kelurahan Poris Jaya</td>
                        </tr>
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="py-4 px-5 font-semibold text-slate-900">Pertemuan Rutin TP-PKK &amp; Majelis Ta&apos;lim (FORMAT)</td>
                            <td class="py-4 px-5 text-slate-600">Bulanan sesuai jadwal kelurahan</td>
                            <td class="py-4 px-5 text-slate-600 hidden sm:table-cell">Aula Kantor Kelurahan &amp; Masjid/Musala setempat</td>
                        </tr>
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="py-4 px-5 font-semibold text-slate-900">Musyawarah Perencanaan Pembangunan (Musrenbang)</td>
                            <td class="py-4 px-5 text-slate-600">Tahunan (Januari – Februari)</td>
                            <td class="py-4 px-5 text-slate-600 hidden sm:table-cell">Perwakilan {{ $totalRw ?? 7 }} RW, LPM &amp; Tokoh Masyarakat</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>

@endsection
