@extends('layouts.guest', ['title' => 'Pengumuman Resmi — Kelurahan Poris Jaya'])

@section('content')

{{-- Page Header --}}
<div class="bg-[#0a2647] border-b border-[#144272]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
        <nav class="flex items-center gap-2 text-xs text-slate-300 mb-3">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
            <span class="text-slate-500">/</span>
            <span class="text-white font-medium">Pengumuman Warga</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Pengumuman Kelurahan Poris Jaya</h1>
        <p class="text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
            Informasi surat edaran, jadwal pelayanan, himbauan ketertiban lingkungan, serta pemberitahuan resmi bagi warga Kelurahan Poris Jaya.
        </p>
    </div>
</div>

<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-4">

    @forelse($pengumumanList as $p)
    <article class="bg-white rounded-xl border border-slate-200 p-6 hover:border-slate-300 transition-all space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded bg-slate-100 text-slate-700 border border-slate-200">
                Pengumuman Resmi
            </span>
            <span class="text-xs text-slate-400">
                Diterbitkan: {{ $p->published_at ? $p->published_at->translatedFormat('d F Y') : '-' }}
            </span>
        </div>
        <h2 class="text-base sm:text-lg font-bold text-slate-900 leading-snug">
            <a href="{{ route('berita.detail', $p->slug) }}" class="hover:text-[#0a2647] transition-colors">
                {{ $p->judul }}
            </a>
        </h2>
        <div class="text-xs sm:text-sm text-slate-600 leading-relaxed space-y-2">
            {!! \App\Support\HtmlBersih::bersihkan($p->konten) !!}
        </div>
        <div class="pt-2 border-t border-slate-100 flex items-center justify-end">
            <a href="{{ route('berita.detail', $p->slug) }}" class="text-xs font-semibold text-slate-700 hover:text-[#0a2647] transition-colors">
                Detail Pengumuman
            </a>
        </div>
    </article>
    @empty
    <article class="bg-white rounded-xl border border-slate-200 p-6 space-y-3">
        <div class="flex items-center justify-between gap-3">
            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded bg-slate-100 text-slate-700 border border-slate-200">
                Pemberitahuan Layanan
            </span>
            <span class="text-xs text-slate-400">Informasi Tetap</span>
        </div>
        <h2 class="text-base font-bold text-slate-900">Layanan Pengajuan Administrasi Surat Keterangan Kelurahan Poris Jaya</h2>
        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
            Warga Kelurahan Poris Jaya dapat mengajukan permohonan surat keterangan secara daring melalui portal resmi kelurahan atau datang langsung ke loket pelayanan pada jam kerja (Senin–Jumat pukul 08.00–15.30 WIB) dengan membawa dokumen KTP-el, Kartu Keluarga, dan dokumen pendukung sesuai persyaratan jenis layanan.
        </p>
    </article>
    @endforelse

    @if($pengumumanList->hasPages())
    <div class="pt-6">
        {{ $pengumumanList->links() }}
    </div>
    @endif

</section>
@endsection
