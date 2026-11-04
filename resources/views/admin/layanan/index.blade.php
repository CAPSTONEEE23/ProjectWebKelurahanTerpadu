@extends('layouts.admin', ['title' => 'Master Layanan Surat'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Master Jenis Layanan Surat</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Kelola jenis surat administrasi kependudukan yang tersedia bagi warga, estimasi waktu proses, dan daftar dokumen persyaratan.
            </p>
        </div>
    </div>

    @include('components.alert')

    <!-- Service Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($layananList as $l)
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-2xs hover:shadow-md transition flex flex-col justify-between space-y-4">
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-1 text-[11px] font-bold rounded-lg font-mono {{ $l->is_aktif ? 'bg-teal-50 text-teal-800 border border-teal-200' : 'bg-slate-100 text-slate-500' }}">
                        {{ $l->kode_layanan }}
                    </span>
                    <form action="{{ route('admin.layanan.toggle', $l) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold transition {{ $l->is_aktif ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200' : 'bg-slate-100 text-slate-500 hover:bg-slate-200' }}" title="Klik untuk mengaktifkan/menonaktifkan">
                            <span class="w-2 h-2 rounded-full {{ $l->is_aktif ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                            {{ $l->is_aktif ? 'Aktif' : 'Nonaktif' }}
                        </button>
                    </form>
                </div>

                <div>
                    <h3 class="text-base font-extrabold text-slate-900 leading-snug">{{ $l->nama_layanan }}</h3>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $l->deskripsi }}</p>
                </div>

                <div class="pt-2 border-t border-slate-100 grid grid-cols-2 gap-2 text-xs">
                    <div class="bg-slate-50 p-2.5 rounded-xl">
                        <div class="text-[10px] text-slate-400 uppercase font-bold">Estimasi</div>
                        <div class="font-bold text-slate-800">{{ $l->estimasi_hari }} Hari Kerja</div>
                    </div>
                    <div class="bg-slate-50 p-2.5 rounded-xl">
                        <div class="text-[10px] text-slate-400 uppercase font-bold">Persyaratan</div>
                        <div class="font-bold text-teal-700">{{ $l->syarat_count }} Dokumen</div>
                    </div>
                </div>

                <div class="space-y-1.5">
                    @if($l->perlu_pengantar_rt_rw)
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-indigo-50 text-indigo-800 border border-indigo-200 w-full justify-center">
                            <span>🏘️ Perlu Konfirmasi Fakta Lingkungan RT/RW</span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200 w-full justify-center">
                            <span>📄 Tanpa Pengantar RT/RW (Langsung Loket)</span>
                        </span>
                    @endif

                    @if($l->perlu_persetujuan_lurah)
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200 w-full justify-center">
                            <span>✒️ Otorisasi Akhir: Persetujuan Lurah</span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 w-full justify-center">
                            <span>⚡ Otorisasi Cepat: Verifikasi & Penerbitan Petugas</span>
                        </span>
                    @endif
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs text-slate-400 font-medium">
                    Total: <strong class="text-slate-700">{{ $l->permohonan_count }} permohonan</strong>
                </span>
                <a href="{{ route('admin.layanan.edit', $l) }}" class="inline-flex items-center gap-1 text-xs font-bold text-teal-700 hover:text-teal-800 hover:underline">
                    <span>Atur Syarat & Detail</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection
