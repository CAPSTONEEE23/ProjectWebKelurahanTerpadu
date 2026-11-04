@extends('layouts.warga', ['title' => 'Pilih Jenis Surat Layanan'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6 sm:space-y-8">

    {{-- Breadcrumb & Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('warga.dashboard') }}" class="hover:text-[#144272] transition">Dashboard</a>
                <span>/</span>
                <span class="text-[#0a2647] font-semibold">Pilih Jenis Surat</span>
            </nav>
            <h2 class="text-xl sm:text-2xl font-extrabold text-[#0a2647]">Pengajuan Surat Keterangan Online</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                Pilih jenis surat yang Anda butuhkan di bawah ini untuk memulai pengisian formulir dan pengunggahan berkas persyaratan.
            </p>
        </div>
        <a href="{{ route('warga.permohonan.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 shadow-xs transition shrink-0">
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span>Lihat Riwayat Saya</span>
        </a>
    </div>

    {{-- Info Card Prosedur --}}
    <div class="bg-blue-50/70 border border-blue-200/70 rounded-2xl p-5 flex items-start gap-4">
        <div class="w-10 h-10 rounded-xl bg-[#144272] text-white flex items-center justify-center shrink-0 mt-0.5 shadow-xs">
            <svg class="w-5 h-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div class="space-y-1 text-xs leading-relaxed text-slate-700">
            <p class="font-bold text-[#0a2647]">Petunjuk Pengajuan Surat Daring:</p>
            <ol class="list-decimal list-inside space-y-1 text-slate-600">
                <li>Siapkan foto atau pindaian dokumen asli (KTP, KK, dan berkas pendukung sesuai jenis layanan).</li>
                <li>Layanan bertanda <strong>Pengantar RT/RW</strong> akan diverifikasi secara elektronik oleh Ketua RT & RW setempat sebelum diproses Kelurahan, sedangkan layanan <strong>Langsung Kelurahan</strong> langsung masuk ke antrean loket Kelurahan.</li>
                <li>Format berkas yang diterima adalah <strong>PDF, JPG, JPEG, atau PNG</strong> (maksimal 2 MB per berkas).</li>
            </ol>
        </div>
    </div>

    {{-- Grid Kartu Pilihan Surat --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($layananList as $item)
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:border-[#144272]/50 hover:shadow-md transition-all flex flex-col justify-between p-6 group">
                <div class="space-y-3.5">
                    {{-- Header Card --}}
                    <div class="flex items-start justify-between gap-2">
                        <span class="px-2.5 py-1 text-[11px] font-extrabold rounded-md bg-[#144272]/10 text-[#144272]">
                            {{ $item->kode_layanan }}
                        </span>
                        @if($item->perlu_pengantar_rt_rw)
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-amber-50 text-amber-800 border border-amber-200">
                                Pengantar RT/RW
                            </span>
                        @else
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-slate-100 text-slate-600 border border-slate-200">
                                Langsung Kelurahan
                            </span>
                        @endif
                    </div>

                    {{-- Nama & Deskripsi --}}
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900 group-hover:text-[#144272] transition leading-snug">
                            {{ $item->nama_layanan }}
                        </h3>
                        <p class="text-xs text-slate-500 mt-1.5 line-clamp-3 leading-relaxed">
                            {{ $item->deskripsi }}
                        </p>
                    </div>

                    {{-- Estimasi & Persyaratan --}}
                    <div class="pt-3 border-t border-slate-100 space-y-2 text-xs">
                        <div class="flex items-center justify-between text-slate-600">
                            <span class="text-slate-500">Estimasi Pengerjaan:</span>
                            <span class="font-bold text-slate-800">{{ $item->estimasi_hari }} Hari Kerja</span>
                        </div>
                        <div class="space-y-1">
                            <p class="text-[11px] font-bold text-slate-700 uppercase tracking-wider">Berkas Persyaratan ({{ $item->syarat->count() }}):</p>
                            <ul class="text-[11px] text-slate-500 space-y-1 pl-1">
                                @foreach($item->syarat->take(3) as $syarat)
                                    <li class="flex items-center gap-1.5 truncate">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $syarat->is_wajib ? 'bg-rose-500' : 'bg-slate-400' }}"></span>
                                        <span class="truncate">{{ $syarat->nama_syarat }}</span>
                                        @if($syarat->is_wajib)
                                            <span class="text-[9px] font-semibold text-rose-600">*wajib</span>
                                        @endif
                                    </li>
                                @endforeach
                                @if($item->syarat->count() > 3)
                                    <li class="text-[10px] text-slate-400 italic">
                                        + {{ $item->syarat->count() - 3 }} syarat lainnya
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Action Button --}}
                <div class="pt-5 mt-4 border-t border-slate-100">
                    <a href="{{ route('warga.permohonan.form', $item->slug) }}" class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs shadow-xs transition-colors group-hover:bg-[#144272]">
                        <span>Isi Formulir & Ajukan</span>
                        <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12 bg-white rounded-2xl border border-slate-200">
                <p class="text-sm font-bold text-slate-700">Belum ada layanan yang aktif saat ini.</p>
            </div>
        @endforelse
    </div>

</div>
@endsection
