@extends('layouts.guest')

@section('content')
<div class="bg-[#0a2647]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <p class="text-emerald-400 text-[11px] font-bold uppercase tracking-[0.2em]">Profil</p>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Program & Kegiatan</h1>
        <p class="text-sm text-gray-400 mt-2">Program kerja dan kegiatan rutin Kelurahan Poris Jaya</p>
    </div>
</div>

<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-10">

    {{-- Program Utama --}}
    <div class="space-y-4">
        <h2 class="text-xl font-extrabold text-gray-900">Program Unggulan</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-white rounded-xl border border-gray-100 p-5 space-y-2">
                <div class="w-10 h-10 rounded-lg bg-[#144272]/10 text-[#144272] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="text-sm font-bold text-gray-900">Pelayanan Administrasi Online</h3>
                <p class="text-[12px] text-gray-500">Digitalisasi pelayanan surat keterangan agar warga tidak perlu antre di kantor kelurahan.</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-5 space-y-2">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/></svg>
                </div>
                <h3 class="text-sm font-bold text-gray-900">Kelurahan Bersih & Hijau</h3>
                <p class="text-[12px] text-gray-500">Program penghijauan, pengelolaan sampah, dan kerja bakti rutin tiap hari Jumat.</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-5 space-y-2">
                <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/></svg>
                </div>
                <h3 class="text-sm font-bold text-gray-900">Pemberdayaan UMKM</h3>
                <p class="text-[12px] text-gray-500">Pelatihan dan pendampingan usaha mikro kecil menengah bagi warga Poris Jaya.</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-5 space-y-2">
                <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3 class="text-sm font-bold text-gray-900">Siskamling & Kamtibmas</h3>
                <p class="text-[12px] text-gray-500">Koordinasi keamanan lingkungan bersama Babinsa dan Bhabinkamtibmas secara berkala.</p>
            </div>
        </div>
    </div>

    {{-- Kegiatan Rutin --}}
    <div class="space-y-4">
        <h2 class="text-xl font-extrabold text-gray-900">Kegiatan Rutin</h2>
        <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
            <table class="w-full text-[13px]">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3 text-left font-bold text-gray-700">Kegiatan</th>
                        <th class="px-5 py-3 text-left font-bold text-gray-700">Jadwal</th>
                        <th class="px-5 py-3 text-left font-bold text-gray-700 hidden sm:table-cell">Lokasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 text-gray-600">Posyandu Balita & Lansia</td>
                        <td class="px-5 py-3 text-gray-500">Minggu ke-2 setiap bulan</td>
                        <td class="px-5 py-3 text-gray-500 hidden sm:table-cell">Setiap RW</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 text-gray-600">Jumat Bersih / Kerja Bakti</td>
                        <td class="px-5 py-3 text-gray-500">Setiap Jumat pagi</td>
                        <td class="px-5 py-3 text-gray-500 hidden sm:table-cell">Seluruh wilayah RW</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 text-gray-600">Rapat Koordinasi RT/RW</td>
                        <td class="px-5 py-3 text-gray-500">Bulanan</td>
                        <td class="px-5 py-3 text-gray-500 hidden sm:table-cell">Aula Kelurahan</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 text-gray-600">Pertemuan PKK Kelurahan</td>
                        <td class="px-5 py-3 text-gray-500">Minggu ke-3 setiap bulan</td>
                        <td class="px-5 py-3 text-gray-500 hidden sm:table-cell">Aula Kelurahan</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 text-gray-600">Musrenbang Kelurahan</td>
                        <td class="px-5 py-3 text-gray-500">Tahunan (Januari)</td>
                        <td class="px-5 py-3 text-gray-500 hidden sm:table-cell">Aula Kelurahan</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</section>
@endsection
