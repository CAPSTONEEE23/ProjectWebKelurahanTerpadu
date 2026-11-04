@extends('layouts.guest', ['title' => $layanan->nama_layanan . ' - Persyaratan & Ketentuan'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <!-- Breadcrumbs -->
    <nav class="flex text-xs font-semibold text-slate-500 gap-2 items-center">
        <a href="{{ route('home') }}" class="hover:text-blue-900">Beranda</a>
        <span>/</span>
        <a href="{{ route('layanan.index') }}" class="hover:text-blue-900">Katalog Layanan</a>
        <span>/</span>
        <span class="text-blue-950 font-bold">{{ $layanan->nama_layanan }}</span>
    </nav>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left: Detail Information & Requirements -->
        <div class="lg:col-span-8 space-y-8">
            <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-xs space-y-6">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <span class="px-3 py-1 rounded-lg bg-blue-50 text-blue-900 text-xs font-bold border border-blue-100">
                            {{ $layanan->kode_layanan }}
                        </span>
                        @if($layanan->perlu_pengantar_rt_rw)
                            <span class="px-3 py-1 rounded-lg bg-amber-50 text-amber-800 text-xs font-bold border border-amber-200">
                                Alur: Verifikasi RT/RW &rarr; Kelurahan
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold border border-slate-200">
                                Alur: Langsung Kelurahan
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-blue-950">
                        {{ $layanan->nama_layanan }}
                    </h1>

                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                        {{ $layanan->deskripsi }}
                    </p>
                </div>

                <!-- Persyaratan Berkas Section -->
                <div class="pt-6 border-t border-slate-100 space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-bold text-blue-950">
                            Dokumen & Berkas Persyaratan
                        </h2>
                        <span class="text-xs font-semibold text-slate-500">
                            {{ $layanan->syarat->count() }} Persyaratan Terdata
                        </span>
                    </div>

                    <div class="space-y-3">
                        @forelse($layanan->syarat as $index => $syarat)
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-start gap-4">
                                <div class="w-8 h-8 rounded-xl bg-blue-900 text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">
                                    {{ $index + 1 }}
                                </div>
                                <div class="space-y-1 flex-1">
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-sm font-bold text-slate-800">{{ $syarat->nama_syarat }}</h3>
                                        @if($syarat->is_wajib)
                                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-rose-50 text-rose-700 border border-rose-200">Wajib</span>
                                        @else
                                            <span class="px-2 py-0.5 text-[10px] font-semibold rounded-md bg-slate-200 text-slate-700">Opsional</span>
                                        @endif
                                    </div>
                                    @if($syarat->keterangan)
                                        <p class="text-xs text-slate-500">{{ $syarat->keterangan }}</p>
                                    @endif
                                    <p class="text-[11px] text-slate-400 font-medium">Format file yang didukung: {{ strtoupper($syarat->tipe_file) }} (Maks. {{ round($syarat->max_size_kb / 1024, 1) }}MB)</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500 italic">Tidak ada berkas persyaratan khusus.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Prosedur / Alur Pengajuan -->
                <div class="pt-6 border-t border-slate-100 space-y-4">
                    <h2 class="text-lg font-bold text-blue-950">Tahapan & Prosedur Penerbitan</h2>
                    <ol class="list-decimal list-inside space-y-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        <li>Warga melakukan pendaftaran / masuk ke akun Sistem Pelayanan Terpadu Kelurahan Poris Jaya.</li>
                        <li>Mengisi form permohonan dan mengunggah seluruh berkas persyaratan yang ditentukan di atas.</li>
                        <li>Petugas Pelayanan Umum Kelurahan Poris Jaya memeriksa kelengkapan dan keabsahan berkas (estimasi {{ $layanan->estimasi_hari }} hari kerja).</li>
                        <li>Jika berkas valid, surat keterangan akan ditandatangani oleh Kepala Seksi Pelayanan / Lurah.</li>
                        <li>Warga menerima pemberitahuan status selesai dan dapat mengambil berkas fisik di Kantor Kelurahan atau mengunduh dokumen legal.</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Right: Action Sidebar -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-gradient-to-br from-blue-950 to-blue-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl space-y-6">
                <div class="space-y-2">
                    <span class="text-teal-300 text-xs font-bold uppercase tracking-wider">Aksi Cepat</span>
                    <h3 class="text-xl font-extrabold text-white">Siap Mengajukan Layanan Ini?</h3>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Pastikan Anda telah menyiapkan dokumen persyaratan sebelum mengisi formulir permohonan.
                    </p>
                </div>

                <div class="p-4 rounded-2xl bg-white/10 border border-white/10 space-y-2 text-xs text-slate-200">
                    <div class="flex justify-between">
                        <span>Biaya Pelayanan:</span>
                        <span class="font-bold text-teal-300">Tidak Dipungut Biaya</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Waktu Pengerjaan:</span>
                        <span class="font-bold text-white">{{ $layanan->estimasi_hari }} Hari Kerja</span>
                    </div>
                </div>

                @auth
                    <a href="{{ route('warga.permohonan.form', $layanan->slug) }}" class="w-full inline-flex items-center justify-center gap-2 py-3.5 px-4 rounded-xl bg-teal-400 hover:bg-teal-300 text-blue-950 font-bold text-sm shadow-md transition-all">
                        <span>Buka Formulir Pengajuan</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center gap-2 py-3.5 px-4 rounded-xl bg-teal-400 hover:bg-teal-300 text-blue-950 font-bold text-sm shadow-md transition-all">
                        <span>Masuk untuk Mengajukan</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    </a>
                    <p class="text-center text-xs text-slate-300">
                        Belum punya akun? <a href="{{ route('register') }}" class="text-teal-300 font-bold underline">Daftar Akun Warga</a>
                    </p>
                @endauth
            </div>

            <!-- Layanan Terkait -->
            @if($layananTerkait->count() > 0)
                <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-4">
                    <h4 class="text-sm font-bold text-blue-950 uppercase tracking-wider">Layanan Lainnya</h4>
                    <div class="space-y-2">
                        @foreach($layananTerkait as $terkait)
                            <a href="{{ route('layanan.show', $terkait->slug) }}" class="block p-3 rounded-xl bg-slate-50 hover:bg-blue-50 border border-slate-100 hover:border-blue-200 transition-all">
                                <div class="text-xs font-bold text-blue-950">{{ $terkait->nama_layanan }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Estimasi {{ $terkait->estimasi_hari }} Hari Kerja</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

    </div>

</div>
@endsection
