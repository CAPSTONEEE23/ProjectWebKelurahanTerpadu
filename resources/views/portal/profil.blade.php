@extends('layouts.guest', ['title' => 'Tentang Kelurahan Poris Jaya'])

@section('content')

{{-- Page Header --}}
<div class="bg-[#0a2647] border-b border-[#144272]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
        <nav class="flex items-center gap-2 text-xs text-slate-300 mb-3">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span class="text-slate-500">/</span>
            <span class="text-white font-medium">Tentang Kelurahan</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Tentang Kelurahan Poris Jaya</h1>
        <p class="text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
            Informasi profil wilayah administratif, karakteristik demografi, serta kedudukan Kantor Kelurahan Poris Jaya, Kecamatan Batuceper, Kota Tangerang.
        </p>
    </div>
</div>

{{-- Gambaran Umum Wilayah --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <div class="lg:col-span-7 space-y-5">
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Gambaran Umum Wilayah</h2>

            <div class="space-y-4 text-sm text-slate-600 leading-relaxed">
                <p>
                    <strong class="text-slate-800">Kelurahan Poris Jaya</strong> merupakan salah satu kelurahan di wilayah Kecamatan Batuceper, Kota Tangerang, Provinsi Banten. Berada di kawasan strategis yang menghubungkan pusat Kota Tangerang dengan akses transportasi komuter serta jalur menuju Bandara Internasional Soekarno-Hatta, wilayah ini berkembang sebagai kawasan permukiman, jasa, dan niaga.
                </p>
                <p>
                    Secara administratif, Kelurahan Poris Jaya memiliki luas wilayah sekitar <strong class="text-slate-800">± 2,52 km²</strong> yang terbagi ke dalam <strong class="text-slate-800">{{ $totalRw ?? 8 }} Rukun Warga (RW)</strong> dan <strong class="text-slate-800">{{ $totalRt ?? 42 }} Rukun Tetangga (RT)</strong>. Pengurus RT dan RW berperan sebagai mitra kewilayahan dalam membantu pelayanan administrasi dan menjaga ketertiban lingkungan.
                </p>
                <p>
                    Kantor Kelurahan Poris Jaya berlokasi di <strong class="text-slate-800">{{ $pengaturan->alamat_kantor ?? 'Jl. Poris Jaya Raya No. 1, Kecamatan Batuceper, Kota Tangerang, Kode Pos 15122' }}</strong>, menyelenggarakan pelayanan administrasi kependudukan, surat keterangan, dan kegiatan kemasyarakatan pada setiap hari kerja.
                </p>
            </div>

            {{-- Ringkasan Angka Wilayah --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                    <span class="text-[11px] text-slate-500 block">Kode Wilayah</span>
                    <span class="text-sm font-mono font-bold text-slate-900 mt-0.5 block">36.71.04.1005</span>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                    <span class="text-[11px] text-slate-500 block">Luas Wilayah</span>
                    <span class="text-sm font-bold text-slate-900 mt-0.5 block">± 2,52 km²</span>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                    <span class="text-[11px] text-slate-500 block">Rukun Warga</span>
                    <span class="text-sm font-bold text-slate-900 mt-0.5 block">{{ $totalRw ?? 8 }} RW</span>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                    <span class="text-[11px] text-slate-500 block">Rukun Tetangga</span>
                    <span class="text-sm font-bold text-slate-900 mt-0.5 block">{{ $totalRt ?? 42 }} RT</span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="rounded-xl overflow-hidden border border-slate-200 bg-white">
                <img src="{{ asset('images/slider/slide-1.jpg') }}" alt="Gedung Kantor Kelurahan Poris Jaya" class="w-full h-64 sm:h-72 object-cover">
                <div class="p-4 bg-slate-50 border-t border-slate-200/80">
                    <p class="text-xs font-bold text-slate-900">Kantor Kelurahan Poris Jaya</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $pengaturan->alamat_kantor ?? 'Jl. Poris Jaya Raya No. 1, Kec. Batuceper, Kota Tangerang' }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Tabel Data Administratif & Batas Wilayah --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-14">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Identitas Administratif --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-4 sm:px-6 py-4 bg-slate-50 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">Identitas Administrasi Pemerintahan</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-[13px]">
                    <tbody class="divide-y divide-slate-100">
                        <tr><td class="px-4 sm:px-6 py-3.5 text-slate-500 w-2/5">Nama Instansi</td><td class="px-4 sm:px-6 py-3.5 font-semibold text-slate-900">Kelurahan Poris Jaya</td></tr>
                        <tr><td class="px-4 sm:px-6 py-3.5 text-slate-500">Kecamatan</td><td class="px-4 sm:px-6 py-3.5 text-slate-800">Batuceper</td></tr>
                        <tr><td class="px-4 sm:px-6 py-3.5 text-slate-500">Kota / Kabupaten</td><td class="px-4 sm:px-6 py-3.5 text-slate-800">Kota Tangerang</td></tr>
                        <tr><td class="px-4 sm:px-6 py-3.5 text-slate-500">Provinsi</td><td class="px-4 sm:px-6 py-3.5 text-slate-800">Banten</td></tr>
                        <tr><td class="px-4 sm:px-6 py-3.5 text-slate-500">Kode Pos</td><td class="px-4 sm:px-6 py-3.5 font-mono text-slate-800">15122</td></tr>
                        <tr><td class="px-4 sm:px-6 py-3.5 text-slate-500">Lurah Menjabat</td><td class="px-4 sm:px-6 py-3.5 font-semibold text-slate-900">{{ $pengaturan->nama_lurah ?? 'H. Saiful Anwar, S.Sos, M.Si' }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Batas Geografis Wilayah --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-4 sm:px-6 py-4 bg-slate-50 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">Batas Geografis Wilayah</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-[13px]">
                    <tbody class="divide-y divide-slate-100">
                        <tr><td class="px-4 sm:px-6 py-3.5 text-slate-500 w-2/5">Sebelah Utara</td><td class="px-4 sm:px-6 py-3.5 text-slate-800">Kelurahan Batuceper &amp; Kelurahan Kebon Besar</td></tr>
                        <tr><td class="px-4 sm:px-6 py-3.5 text-slate-500">Sebelah Selatan</td><td class="px-4 sm:px-6 py-3.5 text-slate-800">Kelurahan Poris Plawad Indah (Kec. Cipondoh)</td></tr>
                        <tr><td class="px-4 sm:px-6 py-3.5 text-slate-500">Sebelah Timur</td><td class="px-4 sm:px-6 py-3.5 text-slate-800">Kelurahan Poris Gaga &amp; Poris Gaga Baru</td></tr>
                        <tr><td class="px-4 sm:px-6 py-3.5 text-slate-500">Sebelah Barat</td><td class="px-4 sm:px-6 py-3.5 text-slate-800">Kelurahan Tanah Tinggi (Kec. Tangerang)</td></tr>
                        <tr><td class="px-4 sm:px-6 py-3.5 text-slate-500">Cakupan Lingkungan</td><td class="px-4 sm:px-6 py-3.5 font-semibold text-slate-900">{{ $totalRw ?? 8 }} Rukun Warga (RW) &amp; {{ $totalRt ?? 42 }} Rukun Tetangga (RT)</td></tr>
                        <tr><td class="px-4 sm:px-6 py-3.5 text-slate-500">Jam Operasional</td><td class="px-4 sm:px-6 py-3.5 text-slate-800">{{ $pengaturan->jam_pelayanan ?? 'Senin – Jumat, 08.00 – 15.30 WIB' }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>

@endsection
