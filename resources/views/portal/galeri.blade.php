@extends('layouts.guest', ['title' => 'Galeri Dokumentasi Kegiatan — Kelurahan Poris Jaya'])

@section('content')

@php
    $currentTab = request()->get('tab', $tab ?? 'foto');
@endphp

{{-- Page Header --}}
<div class="bg-[#0a2647] border-b border-[#144272]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
        <nav class="flex items-center gap-2 text-xs text-slate-300 mb-3">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
            <span class="text-slate-500">/</span>
            <span class="text-white font-medium">{{ $currentTab === 'video' ? 'Galeri Video' : 'Galeri Foto' }}</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">
            {{ $currentTab === 'video' ? 'Galeri Video & Liputan Kegiatan' : 'Galeri Foto Dokumentasi Kegiatan' }}
        </h1>
        <p class="text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
            Dokumentasi kegiatan penyelenggaraan pemerintahan, pelayanan masyarakat, serta aktivitas warga di lingkungan Kelurahan Poris Jaya.
        </p>
    </div>
</div>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">

    @if($currentTab === 'video')
        {{-- ==================== GALERI VIDEO ==================== --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            {{-- Video 1: Profil Kelurahan --}}
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden hover:border-slate-300 transition-all group">
                <div class="relative aspect-video bg-slate-900 overflow-hidden">
                    <img src="{{ asset('images/slider/slide-1.jpg') }}" alt="Profil Kelurahan Poris Jaya" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-85">
                    <div class="absolute inset-0 bg-black/30 flex items-center justify-center">
                        <span class="w-11 h-11 rounded-full bg-white/90 text-slate-900 flex items-center justify-center shadow-sm">
                            <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </span>
                    </div>
                    <span class="absolute bottom-2 right-2 px-2 py-0.5 bg-black/75 text-white text-[10px] font-mono rounded">
                        04:15
                    </span>
                </div>
                <div class="p-5 space-y-1.5">
                    <span class="inline-block text-[10px] font-semibold uppercase tracking-wider text-slate-600 bg-slate-100 px-2 py-0.5 rounded">Profil Wilayah</span>
                    <h3 class="font-bold text-slate-900 text-sm">Video Profil Resmi Kelurahan Poris Jaya</h3>
                    <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                        Mengenal potensi wilayah, sarana prasarana, serta komitmen aparatur Kelurahan Poris Jaya dalam melayani masyarakat.
                    </p>
                </div>
            </div>

            {{-- Video 2: Tutorial Pelayanan Online --}}
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden hover:border-slate-300 transition-all group">
                <div class="relative aspect-video bg-slate-900 overflow-hidden">
                    <img src="{{ asset('images/galeri/pelayanan.jpg') }}" alt="Tutorial Layanan Surat" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-85">
                    <div class="absolute inset-0 bg-black/30 flex items-center justify-center">
                        <span class="w-11 h-11 rounded-full bg-white/90 text-slate-900 flex items-center justify-center shadow-sm">
                            <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </span>
                    </div>
                    <span class="absolute bottom-2 right-2 px-2 py-0.5 bg-black/75 text-white text-[10px] font-mono rounded">
                        03:20
                    </span>
                </div>
                <div class="p-5 space-y-1.5">
                    <span class="inline-block text-[10px] font-semibold uppercase tracking-wider text-slate-600 bg-slate-100 px-2 py-0.5 rounded">Panduan Layanan</span>
                    <h3 class="font-bold text-slate-900 text-sm">Panduan Pengajuan Surat Administrasi Warga</h3>
                    <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                        Tata cara melengkapi berkas persyaratan dan mengajukan surat keterangan melalui portal resmi Kelurahan Poris Jaya.
                    </p>
                </div>
            </div>

            {{-- Video 3: Musrenbang --}}
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden hover:border-slate-300 transition-all group">
                <div class="relative aspect-video bg-slate-900 overflow-hidden">
                    <img src="{{ asset('images/galeri/musyawarah.jpg') }}" alt="Musrenbang Poris Jaya" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-85">
                    <div class="absolute inset-0 bg-black/30 flex items-center justify-center">
                        <span class="w-11 h-11 rounded-full bg-white/90 text-slate-900 flex items-center justify-center shadow-sm">
                            <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </span>
                    </div>
                    <span class="absolute bottom-2 right-2 px-2 py-0.5 bg-black/75 text-white text-[10px] font-mono rounded">
                        05:48
                    </span>
                </div>
                <div class="p-5 space-y-1.5">
                    <span class="inline-block text-[10px] font-semibold uppercase tracking-wider text-slate-600 bg-slate-100 px-2 py-0.5 rounded">Kegiatan Kewilayahan</span>
                    <h3 class="font-bold text-slate-900 text-sm">Liputan Musrenbang Kelurahan Poris Jaya</h3>
                    <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                        Penetapan skala prioritas usulan pembangunan sarana prasarana lingkungan bersama pengurus RT, RW, dan tokoh masyarakat.
                    </p>
                </div>
            </div>

        </div>

    @else
        {{-- ==================== GALERI FOTO ==================== --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

            @php
                $fotoGaleri = [
                    ['img' => 'images/slider/slide-1.jpg', 'judul' => 'Gedung Kantor Kelurahan Poris Jaya', 'ket' => 'Fasilitas pelayanan administrasi terpadu tingkat kelurahan', 'kat' => 'Sarana Publik'],
                    ['img' => 'images/galeri/pelayanan.jpg', 'judul' => 'Pelayanan Administrasi Terpadu', 'ket' => 'Petugas melayani pengurusan berkas surat keterangan warga', 'kat' => 'Pelayanan'],
                    ['img' => 'images/galeri/musyawarah.jpg', 'judul' => 'Musyawarah Perencanaan Pembangunan', 'ket' => 'Forum Musrenbang bersama perwakilan RT/RW dan LPM', 'kat' => 'Pembangunan'],
                    ['img' => 'images/galeri/kerja-bakti.jpg', 'judul' => 'Kerja Bakti Gotong Royong Lingkungan', 'ket' => 'Kegiatan Jumat Bersih bersama warga dan perangkat lingkungan', 'kat' => 'Kewilayahan'],
                    ['img' => 'images/galeri/posyandu.jpg', 'judul' => 'Pelayanan Posyandu Balita & Lansia', 'ket' => 'Pemeriksaan kesehatan rutin bulanan bersama kader PKK', 'kat' => 'Kemasyarakatan'],
                    ['img' => 'images/galeri/upacara.jpg', 'judul' => 'Upacara Peringatan Hari Besar Nasional', 'ket' => 'Pelaksanaan apel dan upacara di halaman kantor kelurahan', 'kat' => 'Pemerintahan'],
                    ['img' => 'images/galeri/sosialisasi.jpg', 'judul' => 'Sosialisasi Program Pemerintah Kota', 'ket' => 'Penyuluhan layanan kependudukan dan ketertiban umum', 'kat' => 'Sosialisasi'],
                    ['img' => 'images/slider/slide-2.jpg', 'judul' => 'Verifikasi Berkas Administrasi Warga', 'ket' => 'Pemeriksaan kelengkapan dokumen persyaratan oleh petugas loket', 'kat' => 'Pelayanan'],
                    ['img' => 'images/slider/slide-3.jpg', 'judul' => 'Rapat Koordinasi Pengurus RT dan RW', 'ket' => 'Evaluasi bulanan ketertiban dan pelayanan lingkungan', 'kat' => 'Pemerintahan'],
                ];
            @endphp

            @foreach($fotoGaleri as $fg)
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden hover:border-slate-300 transition-all group">
                <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden border-b border-slate-100">
                    <img src="{{ asset($fg['img']) }}" alt="{{ $fg['judul'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-white/95 text-slate-800 border border-slate-200/80 text-[10px] font-semibold uppercase tracking-wider">
                        {{ $fg['kat'] }}
                    </span>
                </div>
                <div class="p-4">
                    <h3 class="text-sm font-bold text-slate-900">{{ $fg['judul'] }}</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ $fg['ket'] }}</p>
                </div>
            </div>
            @endforeach

        </div>
    @endif

</section>

@endsection
