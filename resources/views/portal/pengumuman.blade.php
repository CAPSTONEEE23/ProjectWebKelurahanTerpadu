@extends('layouts.guest')

@section('content')
<div class="bg-[#0a2647]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <p class="text-emerald-400 text-[11px] font-bold uppercase tracking-[0.2em]">Informasi Resmi</p>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Pengumuman Kelurahan Poris Jaya</h1>
        <p class="text-sm text-gray-300 mt-2">Pemberitahuan resmi, edaran penting, dan agenda kegiatan dari Pemerintah Kelurahan Poris Jaya</p>
    </div>
</div>

<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-4">

    @forelse($pengumumanList as $p)
    <div class="bg-white rounded-2xl border border-gray-100 p-6 hover:shadow-md transition space-y-2">
        <div class="flex items-center gap-3">
            <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-full bg-rose-50 text-rose-700 border border-rose-200">
                Pengumuman Resmi
            </span>
            <span class="text-[11px] text-gray-400">
                {{ $p->published_at ? $p->published_at->translatedFormat('d F Y') : '-' }}
            </span>
        </div>
        <h3 class="text-base font-bold text-gray-900 leading-snug">
            <a href="{{ route('berita.detail', $p->slug) }}" class="hover:text-teal-700 transition">
                {{ $p->judul }}
            </a>
        </h3>
        <div class="text-xs text-gray-600 leading-relaxed space-y-2">
            {!! $p->konten !!}
        </div>
    </div>
    @empty
    <div class="bg-white rounded-2xl border border-gray-100 p-6 hover:shadow-sm transition">
        <div class="flex items-center gap-3 mb-2">
            <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-red-50 text-red-600">Penting</span>
            <span class="text-[11px] text-gray-400">10 Oktober 2026</span>
        </div>
        <h3 class="text-sm font-bold text-gray-900">Pendaftaran Akun Warga untuk Pelayanan Online Telah Dibuka</h3>
        <p class="text-[13px] text-gray-500 mt-2 leading-relaxed">Warga Kelurahan Poris Jaya kini dapat mendaftarkan akun melalui portal resmi kelurahan untuk mengajukan permohonan surat keterangan secara daring. Registrasi memerlukan NIK dan data diri sesuai KTP.</p>
    </div>
    @endforelse

    @if($pengumumanList->hasPages())
    <div class="pt-6">
        {{ $pengumumanList->links() }}
    </div>
    @endif

</section>
@endsection
