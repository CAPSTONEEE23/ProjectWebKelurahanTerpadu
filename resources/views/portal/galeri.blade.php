@extends('layouts.guest', ['title' => 'Galeri Dokumentasi Kegiatan — Kelurahan Poris Jaya'])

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

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8">

    {{-- Tab Switcher Galeri Foto / Video --}}
    <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-slate-200">
        <div class="inline-flex items-center p-1 rounded-xl bg-slate-100 border border-slate-200/80">
            <a href="{{ route('galeri', ['tab' => 'foto']) }}"
               class="px-4 py-2 rounded-lg text-xs transition-colors {{ $currentTab !== 'video' ? 'bg-[#0a2647] text-white font-bold shadow-2xs' : 'text-slate-600 hover:text-[#0a2647] font-semibold' }}">
                Galeri Foto ({{ count($fotoGaleri) }})
            </a>
            <a href="{{ route('galeri', ['tab' => 'video']) }}"
               class="px-4 py-2 rounded-lg text-xs transition-colors {{ $currentTab === 'video' ? 'bg-[#0a2647] text-white font-bold shadow-2xs' : 'text-slate-600 hover:text-[#0a2647] font-semibold' }}">
                Galeri Video ({{ count($videoGaleri) }})
            </a>
        </div>

        <p class="text-xs text-slate-500">
            {{ $currentTab === 'video' ? 'Klik kartu untuk melihat ringkasan dokumentasi video' : 'Klik foto untuk memperbesar tampilan' }}
        </p>
    </div>

    @if($currentTab === 'video')
        {{-- ==================== GALERI VIDEO ==================== --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($videoGaleri as $vg)
                <button type="button"
                        class="btn-video-preview text-left bg-white rounded-xl border border-slate-200 overflow-hidden hover:border-slate-300 hover:shadow-md transition-all group cursor-pointer"
                        data-img="{{ asset($vg['img']) }}"
                        data-kat="{{ $vg['kat'] }}"
                        data-durasi="{{ $vg['durasi'] }}"
                        data-judul="{{ $vg['judul'] }}"
                        data-ket="{{ $vg['ket'] }}">
                    <div class="relative aspect-video bg-slate-900 overflow-hidden">
                        <img src="{{ asset($vg['img']) }}" alt="{{ $vg['judul'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-85">
                        <div class="absolute inset-0 bg-black/30 flex items-center justify-center">
                            <span class="w-12 h-12 rounded-full bg-white/95 group-hover:scale-110 text-[#0a2647] flex items-center justify-center shadow-md transition-transform">
                                <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </span>
                        </div>
                        <span class="absolute bottom-2 right-2 px-2 py-0.5 bg-black/75 text-white text-[10px] font-mono rounded">
                            {{ $vg['durasi'] }}
                        </span>
                    </div>
                    <div class="p-5 space-y-1.5">
                        <span class="inline-block text-[10px] font-semibold uppercase tracking-wider text-slate-600 bg-slate-100 px-2 py-0.5 rounded">{{ $vg['kat'] }}</span>
                        <h3 class="font-bold text-slate-900 group-hover:text-[#0a2647] text-sm transition-colors">{{ $vg['judul'] }}</h3>
                        <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">{{ $vg['ket'] }}</p>
                    </div>
                </button>
            @endforeach
        </div>
    @else
        {{-- ==================== GALERI FOTO ==================== --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($fotoGaleri as $fg)
                <button type="button"
                        class="btn-foto-lightbox text-left bg-white rounded-xl border border-slate-200 overflow-hidden hover:border-slate-300 hover:shadow-md transition-all group cursor-pointer"
                        data-img="{{ asset($fg['img']) }}"
                        data-kat="{{ $fg['kat'] }}"
                        data-judul="{{ $fg['judul'] }}"
                        data-ket="{{ $fg['ket'] }}">
                    <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden border-b border-slate-100">
                        <img src="{{ asset($fg['img']) }}" alt="{{ $fg['judul'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-white/95 text-slate-800 border border-slate-200/80 text-[10px] font-semibold uppercase tracking-wider">
                            {{ $fg['kat'] }}
                        </span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-sm font-bold text-slate-900 group-hover:text-[#0a2647] transition-colors">{{ $fg['judul'] }}</h3>
                        <p class="text-xs text-slate-500 mt-1">{{ $fg['ket'] }}</p>
                    </div>
                </button>
            @endforeach
        </div>
    @endif

</section>

{{-- Lightbox Foto / Pratinjau Video Modal (Tailwind v4 Safe) --}}
<div id="galeriModal" class="hidden fixed inset-0 z-50 bg-slate-900/75 backdrop-blur-[2px] items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-slate-200 w-full max-w-3xl overflow-hidden shadow-2xl">
        <div class="relative bg-slate-950">
            <img id="gmImg" src="" alt="" class="w-full max-h-[65vh] object-contain mx-auto">
            <button type="button" id="gmClose"
                    class="absolute top-3 right-3 w-9 h-9 rounded-full bg-black/60 hover:bg-black/80 text-white inline-flex items-center justify-center transition cursor-pointer"
                    aria-label="Tutup pratinjau">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="p-5 sm:p-6 space-y-2">
            <div class="flex flex-wrap items-center gap-2">
                <span id="gmKat" class="px-2.5 py-0.5 rounded bg-slate-100 border border-slate-200 text-[10px] font-bold uppercase tracking-wider text-[#0a2647]"></span>
                <span id="gmDurasi" class="hidden px-2 py-0.5 rounded bg-[#0a2647] text-[#e2b86b] text-[10px] font-mono font-bold"></span>
            </div>
            <h3 id="gmJudul" class="text-base font-extrabold text-[#0a2647]"></h3>
            <p id="gmKet" class="text-xs sm:text-sm text-slate-600 leading-relaxed"></p>
            <p id="gmVideoNote" class="hidden pt-2 text-[11px] text-slate-500 border-t border-slate-100">
                Dokumentasi video resmi Kelurahan Poris Jaya tersimpan pada arsip dokumentasi kelurahan dan dapat diminta melalui layanan PPID / Kontak Resmi.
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
