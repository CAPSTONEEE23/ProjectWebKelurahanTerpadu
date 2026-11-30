@extends('layouts.guest', ['title' => 'Program & Kegiatan — Kelurahan Poris Jaya'])

@section('content')

{{-- Page Header --}}
<div class="bg-[#0a2647] border-b border-[#144272]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
        <nav class="flex items-center gap-2 text-xs text-slate-300 mb-3">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span class="text-slate-500">/</span>
            <span class="text-white font-medium">Program &amp; Kegiatan</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Program Kerja &amp; Kegiatan Rutin</h1>
        <p class="text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
            Program kerja pelayanan publik serta jadwal kegiatan rutin kemasyarakatan di lingkungan Kelurahan Poris Jaya.
        </p>
    </div>
</div>

<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-10">

    {{-- Program Prioritas Kelurahan --}}
    <div class="space-y-4">
        <h2 class="text-lg sm:text-xl font-bold text-slate-900">Program Kerja Kelurahan</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-2">
                <h3 class="text-base font-bold text-slate-900">Pelayanan Administrasi Terpadu</h3>
                <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                    Penyelenggaraan pelayanan pengurusan surat pengantar dan surat keterangan warga yang tertib dan terukur.
                </p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-2">
                <h3 class="text-base font-bold text-slate-900">Kebersihan &amp; Penataan Lingkungan</h3>
                <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                    Kegiatan kerja bakti warga, pemeliharaan saluran drainase lingkungan, pengelolaan bank sampah, serta penghijauan di wilayah {{ $totalRw ?? 8 }} RW.
                </p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-2">
                <h3 class="text-base font-bold text-slate-900">Kesehatan Masyarakat &amp; Pemberdayaan</h3>
                <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                    Pelaksanaan Posyandu Balita dan Lansia secara berkala, pemantauan tumbuh kembang anak, serta pendampingan usaha mikro warga.
                </p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-2">
                <h3 class="text-base font-bold text-slate-900">Ketentraman &amp; Ketertiban Lingkungan</h3>
                <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                    Koordinasi pengamanan lingkungan, pembinaan siskamling warga, serta tindak lanjut laporan warga bersama unsur Tiga Pilar Kelurahan.
                </p>
            </div>
        </div>
    </div>

    {{-- Jadwal Kegiatan Rutin --}}
    <div class="space-y-4">
        <h2 class="text-lg sm:text-xl font-bold text-slate-900">Jadwal Kegiatan Rutin Kemasyarakatan</h2>

        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-[13px]">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-700">
                        <tr>
                            <th class="px-4 sm:px-6 py-3.5 text-left font-bold">Nama Kegiatan</th>
                            <th class="px-4 sm:px-6 py-3.5 text-left font-bold">Waktu Pelaksanaan</th>
                            <th class="px-4 sm:px-6 py-3.5 text-left font-bold hidden sm:table-cell">Lokasi / Sasaran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr>
                            <td class="px-4 sm:px-6 py-3.5 font-semibold text-slate-900">Posyandu Balita, Ibu Hamil &amp; Lansia</td>
                            <td class="px-4 sm:px-6 py-3.5 text-slate-600">Minggu ke-1 &amp; ke-2 setiap bulan</td>
                            <td class="px-4 sm:px-6 py-3.5 text-slate-600 hidden sm:table-cell">Posyandu di masing-masing RW (001–008)</td>
                        </tr>
                        <tr>
                            <td class="px-4 sm:px-6 py-3.5 font-semibold text-slate-900">Jumat Bersih &amp; Gotong Royong Warga</td>
                            <td class="px-4 sm:px-6 py-3.5 text-slate-600">Setiap hari Jumat / Minggu pagi</td>
                            <td class="px-4 sm:px-6 py-3.5 text-slate-600 hidden sm:table-cell">Lingkungan RT/RW se-Kelurahan Poris Jaya</td>
                        </tr>
                        <tr>
                            <td class="px-4 sm:px-6 py-3.5 font-semibold text-slate-900">Rapat Koordinasi Pengurus RT &amp; RW</td>
                            <td class="px-4 sm:px-6 py-3.5 text-slate-600">Bulanan (Minggu ke-4)</td>
                            <td class="px-4 sm:px-6 py-3.5 text-slate-600 hidden sm:table-cell">Aula Kantor Kelurahan Poris Jaya</td>
                        </tr>
                        <tr>
                            <td class="px-4 sm:px-6 py-3.5 font-semibold text-slate-900">Pembinaan TP-PKK &amp; Kader Dasawisma</td>
                            <td class="px-4 sm:px-6 py-3.5 text-slate-600">Minggu ke-3 setiap bulan</td>
                            <td class="px-4 sm:px-6 py-3.5 text-slate-600 hidden sm:table-cell">Aula Kantor Kelurahan Poris Jaya</td>
                        </tr>
                        <tr>
                            <td class="px-4 sm:px-6 py-3.5 font-semibold text-slate-900">Musyawarah Perencanaan Pembangunan (Musrenbang)</td>
                            <td class="px-4 sm:px-6 py-3.5 text-slate-600">Tahunan (Awal Tahun Anggaran)</td>
                            <td class="px-4 sm:px-6 py-3.5 text-slate-600 hidden sm:table-cell">Aula Kantor Kelurahan Poris Jaya</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</section>
@endsection
