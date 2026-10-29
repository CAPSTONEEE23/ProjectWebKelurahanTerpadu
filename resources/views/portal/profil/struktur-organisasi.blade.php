@extends('layouts.guest')

@section('content')
<div class="bg-[#0a2647]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <p class="text-emerald-400 text-[11px] font-bold uppercase tracking-[0.2em]">Profil</p>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Struktur Organisasi</h1>
        <p class="text-sm text-gray-400 mt-2">Susunan perangkat Kelurahan Poris Jaya berdasarkan Peraturan Walikota Tangerang</p>
    </div>
</div>

<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    {{-- Lurah --}}
    <div class="flex justify-center mb-6">
        <div class="bg-[#0a2647] rounded-xl p-6 text-center min-w-[220px]">
            <div class="w-16 h-16 mx-auto rounded-full bg-white/10 flex items-center justify-center text-white mb-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <p class="text-base font-bold text-white">Lurah</p>
            <p class="text-[11px] text-gray-400 mt-0.5">Kepala Kelurahan Poris Jaya</p>
        </div>
    </div>

    {{-- Garis --}}
    <div class="flex justify-center mb-6"><div class="w-px h-8 bg-gray-300"></div></div>

    {{-- Sekretaris --}}
    <div class="flex justify-center mb-6">
        <div class="bg-[#144272] rounded-xl p-5 text-center min-w-[200px]">
            <p class="text-sm font-bold text-white">Sekretaris Lurah</p>
            <p class="text-[10px] text-gray-400">Sekretariat Kelurahan</p>
        </div>
    </div>

    {{-- Garis --}}
    <div class="flex justify-center mb-6"><div class="w-px h-8 bg-gray-300"></div></div>

    {{-- Kasi --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-10">
        <div class="bg-white border border-gray-200 rounded-xl p-5 text-center">
            <div class="w-12 h-12 mx-auto rounded-lg bg-blue-50 text-[#144272] flex items-center justify-center mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <p class="text-sm font-bold text-gray-900">Kasi Pemerintahan</p>
            <p class="text-[11px] text-gray-400 mt-1">Bidang tata pemerintahan, ketentraman, dan ketertiban umum</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-5 text-center">
            <div class="w-12 h-12 mx-auto rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
            </div>
            <p class="text-sm font-bold text-gray-900">Kasi Pembangunan</p>
            <p class="text-[11px] text-gray-400 mt-1">Bidang perencanaan pembangunan dan pemberdayaan masyarakat</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-5 text-center">
            <div class="w-12 h-12 mx-auto rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/></svg>
            </div>
            <p class="text-sm font-bold text-gray-900">Kasi Kesejahteraan</p>
            <p class="text-[11px] text-gray-400 mt-1">Bidang kesejahteraan sosial dan kemasyarakatan</p>
        </div>
    </div>

    {{-- Staf Kelurahan --}}
    <div class="bg-gray-50 rounded-xl border border-gray-100 p-6">
        <h3 class="text-sm font-bold text-gray-900 mb-4">Staf Kelurahan</h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div class="bg-white rounded-lg border border-gray-100 p-3 text-center">
                <p class="text-xs font-bold text-gray-700">Staf Pemerintahan</p>
                <p class="text-[10px] text-gray-400 mt-0.5">Administrasi kependudukan</p>
            </div>
            <div class="bg-white rounded-lg border border-gray-100 p-3 text-center">
                <p class="text-xs font-bold text-gray-700">Staf Pembangunan</p>
                <p class="text-[10px] text-gray-400 mt-0.5">Infrastruktur & lingkungan</p>
            </div>
            <div class="bg-white rounded-lg border border-gray-100 p-3 text-center">
                <p class="text-xs font-bold text-gray-700">Staf Kesejahteraan</p>
                <p class="text-[10px] text-gray-400 mt-0.5">Sosial & bansos</p>
            </div>
            <div class="bg-white rounded-lg border border-gray-100 p-3 text-center">
                <p class="text-xs font-bold text-gray-700">Staf Umum</p>
                <p class="text-[10px] text-gray-400 mt-0.5">Kearsipan & keuangan</p>
            </div>
        </div>
    </div>
</section>
@endsection
