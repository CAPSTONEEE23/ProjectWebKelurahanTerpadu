@extends('layouts.guest', ['title' => 'Pengumuman Resmi'])

@section('content')

<x-portal-header
    title="Pengumuman Kelurahan Poris Jaya"
    subtitle="Informasi surat edaran, jadwal pelayanan, imbauan ketertiban lingkungan, serta pemberitahuan resmi bagi warga Kelurahan Poris Jaya."
    :breadcrumb="[
        ['label' => 'Berita & Informasi', 'url' => route('berita')],
        ['label' => 'Pengumuman Resmi'],
    ]"
/>

<section class="bg-white py-12 sm:py-16">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="divide-y divide-slate-200 border-t border-b border-slate-200">
            @forelse($pengumumanList as $p)
                <article class="py-8 first:pt-6 grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-8 items-start">
                    {{-- Kolom Tanggal & Label --}}
                    <div class="md:col-span-3 space-y-1">
                        <span class="inline-block text-xs font-semibold text-[#0d5c9f]">
                            Pengumuman Resmi
                        </span>
                        <p class="text-xs sm:text-sm text-slate-500">
                            {{ $p->published_at ? $p->published_at->translatedFormat('d F Y') : '-' }}
                        </p>
                    </div>

                    {{-- Kolom Isi Pengumuman --}}
                    <div class="md:col-span-9 space-y-3">
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900 leading-snug">
                            <a href="{{ route('berita.detail', $p->slug) }}" class="hover:text-[#0d5c9f] transition-colors">
                                {{ $p->judul }}
                            </a>
                        </h2>
                        <div class="text-sm sm:text-[15px] text-slate-600 leading-[1.8] text-justify space-y-2">
                            {!! \App\Support\HtmlBersih::bersihkan($p->konten) !!}
                        </div>
                        <div class="pt-1">
                            <a href="{{ route('berita.detail', $p->slug) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0d5c9f] hover:underline transition-colors">
                                Detail Pengumuman
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <article class="py-10 grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-8 items-start">
                    <div class="md:col-span-3 space-y-1">
                        <span class="inline-block text-xs font-semibold text-[#0d5c9f]">Pemberitahuan Layanan</span>
                        <p class="text-xs text-slate-500">Informasi Tetap</p>
                    </div>
                    <div class="md:col-span-9 space-y-2.5">
                        <h2 class="text-lg font-bold text-slate-900">
                            Layanan Pengajuan Administrasi Surat Keterangan Kelurahan Poris Jaya
                        </h2>
                        <p class="text-sm sm:text-[15px] text-slate-600 leading-[1.8]">
                            Warga Kelurahan Poris Jaya dapat mengajukan permohonan surat keterangan secara daring melalui portal resmi kelurahan atau datang langsung ke loket pelayanan pada jam kerja ({{ $pengaturan->jam_pelayanan ?? 'Senin–Jumat pukul 08.00–15.30 WIB' }}) dengan membawa dokumen KTP-el, Kartu Keluarga, serta berkas pendukung sesuai persyaratan jenis layanan.
                        </p>
                    </div>
                </article>
            @endforelse
        </div>

        <div class="pt-8">
            <x-pagination :paginator="$pengumumanList" label="pengumuman" />
        </div>

    </div>
</section>

@endsection
