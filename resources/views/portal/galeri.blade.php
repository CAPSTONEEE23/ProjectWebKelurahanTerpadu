@extends('layouts.guest', ['title' => 'Galeri Dokumentasi Kegiatan'])

@section('content')

@php
    $currentTab = request()->get('tab', $tab ?? 'foto');

    $videoGaleri = [
        [
            'img'    => 'images/slider/slide-1.jpg',
            'durasi' => '04:15',
            'kat'    => 'Profil Wilayah',
            'judul'  => 'Video Profil Resmi Kelurahan Poris Jaya',
            'ket'    => 'Mengenal potensi wilayah, sarana prasarana, serta komitmen aparatur Kelurahan Poris Jaya dalam melayani masyarakat.',
        ],
        [
            'img'    => 'images/galeri/pelayanan.jpg',
            'durasi' => '03:20',
            'kat'    => 'Panduan Layanan',
            'judul'  => 'Panduan Pengajuan Surat Administrasi Warga',
            'ket'    => 'Tata cara melengkapi berkas persyaratan dan mengajukan surat keterangan melalui portal resmi Kelurahan Poris Jaya.',
        ],
        [
            'img'    => 'images/galeri/musyawarah.jpg',
            'durasi' => '05:48',
            'kat'    => 'Kegiatan Kewilayahan',
            'judul'  => 'Liputan Musrenbang Kelurahan Poris Jaya',
            'ket'    => 'Penetapan skala prioritas usulan pembangunan sarana prasarana lingkungan bersama pengurus RT, RW, dan tokoh masyarakat.',
        ],
    ];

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

<x-portal-header
    :title="$currentTab === 'video' ? 'Galeri Video & Liputan Kegiatan' : 'Galeri Foto Dokumentasi Kegiatan'"
    subtitle="Dokumentasi kegiatan penyelenggaraan pemerintahan, pelayanan masyarakat, serta aktivitas warga di lingkungan Kelurahan Poris Jaya."
    :breadcrumb="[
        ['label' => 'Galeri', 'url' => route('galeri')],
        ['label' => $currentTab === 'video' ? 'Galeri Video' : 'Galeri Foto'],
    ]"
/>

<section class="bg-white py-10 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        {{-- Filter Media Inline --}}
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200">
            <div class="flex items-center gap-6 -mb-px">
                <a href="{{ route('galeri', ['tab' => 'foto']) }}"
                   class="pb-3.5 text-sm transition-colors border-b-2 {{ $currentTab !== 'video' ? 'border-[#0d5c9f] text-[#0d5c9f] font-semibold' : 'border-transparent text-slate-500 hover:text-[#0d5c9f] font-normal' }}">
                    Galeri Foto <span class="text-xs text-slate-400">({{ count($fotoGaleri) }})</span>
                </a>
                <a href="{{ route('galeri', ['tab' => 'video']) }}"
                   class="pb-3.5 text-sm transition-colors border-b-2 {{ $currentTab === 'video' ? 'border-[#0d5c9f] text-[#0d5c9f] font-semibold' : 'border-transparent text-slate-500 hover:text-[#0d5c9f] font-normal' }}">
                    Arsip Video <span class="text-xs text-slate-400">({{ count($videoGaleri) }})</span>
                </a>
            </div>

            <p class="pb-3.5 text-xs text-slate-500">
                {{ $currentTab === 'video' ? 'Pilih liputan untuk melihat ringkasan arsip video' : 'Klik foto untuk memperbesar tampilan' }}
            </p>
        </div>

        @if($currentTab === 'video')
            {{-- ARSIP VIDEO --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($videoGaleri as $vg)
                    <button type="button"
                            class="btn-video-preview text-left bg-white rounded-2xl overflow-hidden shadow-[0_4px_24px_rgba(15,23,42,0.06)] hover:shadow-[0_10px_30px_rgba(13,92,159,0.12)] border border-slate-100 transition-all group cursor-pointer flex flex-col"
                            data-img="{{ asset($vg['img']) }}"
                            data-kat="{{ $vg['kat'] }}"
                            data-durasi="{{ $vg['durasi'] }}"
                            data-judul="{{ $vg['judul'] }}"
                            data-ket="{{ $vg['ket'] }}">
                        <div class="relative aspect-video bg-slate-900 overflow-hidden w-full">
                            <img src="{{ asset($vg['img']) }}"
                                 alt="{{ $vg['judul'] }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-85">
                            <div class="absolute inset-0 bg-[#0d5c9f]/25 group-hover:bg-[#0d5c9f]/15 transition-colors flex items-center justify-center">
                                <span class="w-12 h-12 rounded-full bg-white/95 group-hover:scale-110 text-[#0d5c9f] flex items-center justify-center shadow-md transition-transform">
                                    <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </span>
                            </div>
                            <span class="absolute bottom-2.5 right-2.5 px-2 py-0.5 bg-slate-900/80 text-white text-[10px] font-mono font-semibold rounded">
                                {{ $vg['durasi'] }}
                            </span>
                        </div>
                        <div class="p-5 space-y-1.5">
                            <span class="block text-xs font-semibold text-[#0d5c9f]">{{ $vg['kat'] }}</span>
                            <h3 class="font-bold text-slate-900 group-hover:text-[#0d5c9f] text-sm sm:text-base transition-colors leading-snug">
                                {{ $vg['judul'] }}
                            </h3>
                            <p class="text-xs sm:text-[13px] text-slate-600 line-clamp-2 leading-relaxed">{{ $vg['ket'] }}</p>
                        </div>
                    </button>
                @endforeach
            </div>
        @else
            {{-- GALERI FOTO --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($fotoGaleri as $fg)
                    <button type="button"
                            class="btn-foto-lightbox text-left bg-white rounded-2xl overflow-hidden shadow-[0_4px_24px_rgba(15,23,42,0.06)] hover:shadow-[0_10px_30px_rgba(13,92,159,0.12)] border border-slate-100 transition-all group cursor-pointer flex flex-col"
                            data-img="{{ asset($fg['img']) }}"
                            data-kat="{{ $fg['kat'] }}"
                            data-judul="{{ $fg['judul'] }}"
                            data-ket="{{ $fg['ket'] }}">
                        <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden w-full">
                            <img src="{{ asset($fg['img']) }}"
                                 alt="{{ $fg['judul'] }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-5 space-y-1">
                            <span class="block text-xs font-semibold text-[#0d5c9f]">{{ $fg['kat'] }}</span>
                            <h3 class="text-sm sm:text-[15px] font-bold text-slate-900 group-hover:text-[#0d5c9f] transition-colors leading-snug">
                                {{ $fg['judul'] }}
                            </h3>
                            <p class="text-xs text-slate-500 leading-relaxed">{{ $fg['ket'] }}</p>
                        </div>
                    </button>
                @endforeach
            </div>
        @endif

    </div>
</section>

{{-- Lightbox Foto / Pratinjau Arsip Video --}}
<div id="galeriModal" class="hidden fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-[2px] items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-3xl overflow-hidden shadow-2xl">
        <div class="relative bg-slate-950">
            <img id="gmImg" src="" alt="" class="w-full max-h-[65vh] object-contain mx-auto">
            <button type="button" id="gmClose"
                    class="absolute top-3 right-3 w-9 h-9 rounded-full bg-black/60 hover:bg-black/85 text-white inline-flex items-center justify-center transition cursor-pointer"
                    aria-label="Tutup pratinjau">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="p-6 space-y-2">
            <div class="flex flex-wrap items-center gap-2">
                <span id="gmKat" class="text-xs font-semibold text-[#0d5c9f]"></span>
                <span id="gmDurasi" class="hidden px-2 py-0.5 rounded bg-[#0d5c9f] text-white text-[10px] font-mono font-semibold"></span>
            </div>
            <h3 id="gmJudul" class="text-base sm:text-lg font-bold text-slate-900"></h3>
            <p id="gmKet" class="text-xs sm:text-sm text-slate-600 leading-relaxed"></p>
            <p id="gmVideoNote" class="hidden pt-3 text-xs text-slate-500 border-t border-slate-100 leading-relaxed">
                Dokumentasi video resmi Kelurahan Poris Jaya tersimpan pada arsip dokumentasi kelurahan dan dapat dimintakan melalui layanan PPID atau Kontak Resmi.
            </p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('galeriModal');
    const imgEl = document.getElementById('gmImg');
    const katEl = document.getElementById('gmKat');
    const durasiEl = document.getElementById('gmDurasi');
    const judulEl = document.getElementById('gmJudul');
    const ketEl = document.getElementById('gmKet');
    const videoNote = document.getElementById('gmVideoNote');

    function openPreview(btn, isVideo) {
        if (!modal) return;
        imgEl.src = btn.dataset.img || '';
        imgEl.alt = btn.dataset.judul || '';
        katEl.textContent = btn.dataset.kat || '';
        judulEl.textContent = btn.dataset.judul || '';
        ketEl.textContent = btn.dataset.ket || '';

        if (isVideo && btn.dataset.durasi) {
            durasiEl.textContent = 'Durasi ' + btn.dataset.durasi;
            durasiEl.classList.remove('hidden');
            videoNote.classList.remove('hidden');
        } else {
            durasiEl.classList.add('hidden');
            videoNote.classList.add('hidden');
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closePreview() {
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.querySelectorAll('.btn-foto-lightbox').forEach(btn => {
        btn.addEventListener('click', () => openPreview(btn, false));
    });

    document.querySelectorAll('.btn-video-preview').forEach(btn => {
        btn.addEventListener('click', () => openPreview(btn, true));
    });

    document.getElementById('gmClose')?.addEventListener('click', closePreview);
    modal?.addEventListener('click', function (e) {
        if (e.target === modal) closePreview();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) closePreview();
    });
});
</script>

@endsection
