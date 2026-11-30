@extends('layouts.guest', ['title' => $layanan->nama_layanan . ' — Kelurahan Poris Jaya'])

@section('content')

{{-- Page Header --}}
<div class="bg-[#0a2647] border-b border-[#144272]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
        <nav class="flex items-center gap-2 text-xs text-slate-300 mb-3">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span class="text-slate-500">/</span>
            <a href="{{ route('layanan.index') }}" class="hover:text-white transition">Katalog Layanan Surat</a>
            <span class="text-slate-500">/</span>
            <span class="text-white font-medium">{{ $layanan->nama_layanan }}</span>
        </nav>
        <div class="mb-2">
            <span class="px-2.5 py-0.5 rounded bg-white/15 text-slate-200 font-mono text-xs font-semibold">
                {{ str_replace('_', ' ', $layanan->kode_layanan) }}
            </span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">{{ $layanan->nama_layanan }}</h1>
        <p class="text-sm text-slate-300 mt-2 max-w-3xl leading-relaxed">
            {{ $layanan->deskripsi }}
        </p>
    </div>
</div>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        {{-- Kolom Kiri: Persyaratan & Prosedur --}}
        <div class="lg:col-span-8 space-y-6">
            
            {{-- Daftar Persyaratan Berkas --}}
            <div class="bg-white rounded-xl p-6 sm:p-8 border border-slate-200 space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Dokumen Persyaratan Pengajuan</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Kelengkapan berkas yang perlu disiapkan oleh pemohon</p>
                    </div>
                    <span class="text-xs font-semibold text-slate-600 bg-slate-100 px-3 py-1 rounded-md self-start sm:self-center">
                        {{ $layanan->syarat->count() }} Dokumen
                    </span>
                </div>

                <div class="space-y-3">
                    @forelse($layanan->syarat as $index => $syarat)
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 flex items-start gap-3.5">
                            <span class="w-7 h-7 rounded-md bg-white border border-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">
                                {{ $index + 1 }}
                            </span>
                            <div class="space-y-1 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-sm font-semibold text-slate-900">{{ $syarat->nama_syarat }}</h3>
                                    @if($syarat->is_wajib)
                                        <span class="px-2 py-0.5 text-[10px] font-semibold rounded bg-slate-200/80 text-slate-700">Wajib</span>
                                    @else
                                        <span class="px-2 py-0.5 text-[10px] font-medium rounded bg-slate-100 text-slate-500">Pendukung</span>
                                    @endif
                                </div>
                                @if($syarat->keterangan)
                                    <p class="text-xs text-slate-600 leading-relaxed">{{ $syarat->keterangan }}</p>
                                @endif
                                <p class="text-[11px] text-slate-400 pt-0.5">
                                    Format berkas: {{ strtoupper($syarat->tipe_file ?? 'PDF, JPG, PNG') }} (Maks. {{ round(($syarat->max_size_kb ?? 2048) / 1024, 1) }} MB)
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Tidak ada berkas persyaratan khusus yang ditentukan.</p>
                    @endforelse
                </div>
            </div>

            {{-- Tahapan & Prosedur Pelayanan --}}
            <div class="bg-white rounded-xl p-6 sm:p-8 border border-slate-200 space-y-5">
                <div class="pb-4 border-b border-slate-100">
                    <h2 class="text-lg font-bold text-slate-900">Tahapan Pengajuan Layanan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Prosedur pengurusan surat keterangan di Kelurahan Poris Jaya</p>
                </div>

                <div class="space-y-3.5 text-xs sm:text-sm text-slate-600 leading-relaxed">
                    <div class="flex items-start gap-3.5">
                        <span class="w-6 h-6 rounded-full bg-slate-100 border border-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">1</span>
                        <p><strong class="text-slate-800">Masuk Akun Warga:</strong> Pemohon masuk menggunakan akun warga yang telah terdaftar sesuai Nomor Induk Kependudukan (NIK).</p>
                    </div>
                    <div class="flex items-start gap-3.5">
                        <span class="w-6 h-6 rounded-full bg-slate-100 border border-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">2</span>
                        <p><strong class="text-slate-800">Pengisian Formulir &amp; Unggah Berkas:</strong> Pemohon mengisi keperluan pengajuan surat serta melampirkan dokumen persyaratan yang diminta.</p>
                    </div>
                    <div class="flex items-start gap-3.5">
                        <span class="w-6 h-6 rounded-full bg-slate-100 border border-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">3</span>
                        <p><strong class="text-slate-800">Pemeriksaan &amp; Verifikasi Berkas:</strong> Petugas memeriksa kelengkapan serta keabsahan dokumen permohonan sesuai prosedur yang berlaku.</p>
                    </div>
                    <div class="flex items-start gap-3.5">
                        <span class="w-6 h-6 rounded-full bg-slate-100 border border-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">4</span>
                        <p><strong class="text-slate-800">Penerbitan Dokumen Surat:</strong> Setelah disahkan oleh pejabat berwenang, surat keterangan dapat diunduh melalui akun warga atau diambil di loket kelurahan.</p>
                    </div>
                </div>
            </div>

        </div>

        {{-- Kolom Kanan: Panel Pengajuan & Layanan Lainnya --}}
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-xl p-6 border border-slate-200 space-y-5">
                <div class="space-y-1.5">
                    <h3 class="text-base font-bold text-slate-900">Pengajuan Permohonan Surat</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Pastikan dokumen persyaratan telah disiapkan dalam bentuk PDF atau foto yang jelas sebelum mengisi formulir permohonan.
                    </p>
                </div>

                <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/80 space-y-2 text-xs">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Kode Layanan</span>
                        <span class="font-mono font-semibold text-slate-800">{{ str_replace('_', ' ', $layanan->kode_layanan) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Estimasi Penyelesaian</span>
                        <span class="font-semibold text-slate-800">{{ $layanan->estimasi_hari }} Hari Kerja</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Jumlah Persyaratan</span>
                        <span class="font-semibold text-slate-800">{{ $layanan->syarat->count() }} Dokumen</span>
                    </div>
                </div>

                @auth
                    @if(auth()->user()->isWarga())
                        <a href="{{ route('warga.permohonan.form', $layanan->slug) }}" class="w-full block text-center py-2.5 px-4 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs sm:text-sm transition-colors">
                            Buka Formulir Pengajuan
                        </a>
                    @else
                        <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-center text-xs text-slate-600">
                            Anda masuk sebagai aparatur ({{ ucfirst(auth()->user()->role->nama_role ?? '') }}). Pengajuan surat dilakukan melalui akun Warga.
                        </div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="w-full block text-center py-2.5 px-4 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs sm:text-sm transition-colors">
                        Masuk untuk Mengajukan
                    </a>
                    <p class="text-center text-xs text-slate-500">
                        Belum memiliki akun? <a href="{{ route('register') }}" class="text-[#0a2647] font-semibold hover:underline">Daftar Akun Warga</a>
                    </p>
                @endauth
            </div>

            {{-- Layanan Administrasi Lainnya --}}
            @if($layananTerkait->count() > 0)
                <div class="bg-white rounded-xl p-6 border border-slate-200 space-y-4">
                    <h4 class="text-sm font-bold text-slate-900 pb-2 border-b border-slate-100">
                        Layanan Surat Lainnya
                    </h4>
                    <div class="space-y-2">
                        @foreach($layananTerkait as $terkait)
                            <a href="{{ route('layanan.show', $terkait->slug) }}" class="block p-3 rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200/70 transition-colors">
                                <div class="text-xs font-semibold text-slate-800">{{ $terkait->nama_layanan }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Estimasi {{ $terkait->estimasi_hari }} Hari Kerja &bull; {{ $terkait->syarat->count() }} Persyaratan</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

    </div>
</section>
@endsection
