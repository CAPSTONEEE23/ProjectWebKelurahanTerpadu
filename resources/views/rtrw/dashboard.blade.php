@php
    $isRt = !empty($nomorRt);
    $cleanName = trim(preg_replace('/\s*\(.*?\)\s*/', '', $user->name));
    $labelWilayah = $isRt ? "RT {$nomorRt} / RW {$nomorRw}" : "RW {$nomorRw}";
@endphp
@extends('layouts.rtrw', ['title' => 'Dashboard Kewilayahan'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Banner Utama --}}
    <div class="bg-[#0a2647] rounded-3xl p-6 sm:p-8 text-white shadow-md flex flex-col md:flex-row md:items-center justify-between gap-6"
         style="background: linear-gradient(135deg, #071e3d 0%, #0a2647 50%, #144272 100%);">
        <div class="space-y-2 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-400/20 border border-amber-300/40 text-amber-300 text-[11px] font-extrabold uppercase tracking-wider">
                Portal Layanan Kewilayahan
            </span>
            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">
                Selamat Datang, {{ $cleanName }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-200 leading-relaxed">
                Kelola verifikasi surat pengantar warga, pantau tindak lanjut pengaduan lingkungan, dan lihat direktori kependudukan di wilayah kerja Anda secara terpadu.
            </p>
        </div>

        <div class="bg-white/10 border border-white/20 rounded-2xl p-4 shrink-0 space-y-1 text-xs" style="background-color: rgba(255,255,255,0.10);">
            <span class="text-[10px] font-bold uppercase tracking-wider text-amber-300 block">Wilayah Kerja</span>
            <div class="text-lg font-extrabold text-white font-mono">
                {{ $isRt ? "RT {$nomorRt} • RW {$nomorRw}" : "RW {$nomorRw} ({$stats['total_rt']} RT)" }}
            </div>
            <p class="text-[11px] text-slate-200">{{ $wilayahRw->alamat_sekretariat ?? 'Kelurahan Poris Jaya, Kec. Batuceper' }}</p>
        </div>
    </div>

    @include('components.alert')

    {{-- 4 Kartu Ringkasan Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-2xs space-y-1">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Perlu Verifikasi</span>
                <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold">⏳</span>
            </div>
            <div class="text-2xl font-extrabold text-amber-600">{{ $stats['menunggu_rekomendasi'] }}</div>
            <p class="text-[11px] text-slate-500">Permohonan menunggu persetujuan</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-2xs space-y-1">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Telah Diverifikasi</span>
                <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">✅</span>
            </div>
            <div class="text-2xl font-extrabold text-emerald-700">{{ $stats['sudah_direkomendasi'] }}</div>
            <p class="text-[11px] text-slate-500">Dari {{ $stats['total_permohonan'] }} total pengajuan surat</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-2xs space-y-1">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Pengaduan Warga</span>
                <span class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold">📢</span>
            </div>
            <div class="text-2xl font-extrabold text-slate-900">{{ $stats['total_pengaduan'] }}</div>
            <p class="text-[11px] text-slate-500">Laporan lingkungan di {{ $labelWilayah }}</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-2xs space-y-1">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Warga Terdaftar</span>
                <span class="w-8 h-8 rounded-xl bg-blue-50 text-[#144272] flex items-center justify-center font-bold">👥</span>
            </div>
            <div class="text-2xl font-extrabold text-[#0a2647]">{{ $stats['total_warga'] }}</div>
            <p class="text-[11px] text-slate-500">
                {{ $isRt ? "Akun warga aktif di RT {$nomorRt}" : "Tersebar di {$stats['total_rt']} RT" }}
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- Kolom Kiri (7 Cols): Permohonan Surat Terbaru --}}
        <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Permohonan Surat Terbaru</h2>
                    <p class="text-[11px] text-slate-500">Daftar pengajuan administrasi surat dari warga {{ $labelWilayah }}</p>
                </div>
                <a href="{{ route('rtrw.permohonan.index') }}" class="text-xs font-bold text-[#144272] hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="space-y-3">
                @forelse($permohonanTerbaru as $item)
                    @php
                        $butuhAksi = $isRt
                            ? in_array($item->rekomendasi_rt_rw, ['Menunggu', 'Menunggu Verifikasi RT'])
                            : in_array($item->rekomendasi_rt_rw, ['Menunggu Verifikasi RW', 'Menunggu', 'Menunggu Verifikasi RT']);
                    @endphp
                    <div class="p-4 rounded-2xl border {{ $butuhAksi ? 'border-amber-300 bg-amber-50/40' : 'border-slate-200/80 bg-slate-50/60' }} flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono font-bold text-[#0a2647]">{{ $item->nomor_tiket }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $item->rekomendasi_rt_rw_badge }}">
                                    {{ $item->label_pengantar_wilayah }}
                                </span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $item->status_badge }}">
                                    {{ $item->status }}
                                </span>
                            </div>
                            <p class="font-extrabold text-slate-900 text-sm">{{ $item->jenisLayanan->nama_layanan ?? '-' }}</p>
                            <p class="text-slate-500 text-[11px]">
                                {{ trim(preg_replace('/\s*\(.*?\)\s*/', '', $item->pemohon->name ?? '-')) }} &bull; RT {{ $item->pemohon->rt ?? '-' }} / RW {{ $item->pemohon->rw ?? '-' }}
                            </p>
                        </div>

                        <div class="shrink-0">
                            <a href="{{ route('rtrw.permohonan.show', $item->nomor_tiket) }}"
                               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl font-bold transition {{ $butuhAksi ? 'bg-[#0a2647] hover:bg-[#144272] text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-100' }}">
                                <span>{{ $butuhAksi ? 'Periksa Berkas' : 'Detail' }}</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center text-xs text-slate-400">
                        Belum ada permohonan surat dari warga di wilayah ini.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Kolom Kanan (5 Cols): Pengaduan & Informasi Alur --}}
        <div class="lg:col-span-5 space-y-6">

            {{-- Pengaduan Wilayah --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">Pengaduan Lingkungan</h2>
                        <p class="text-[11px] text-slate-500">Laporan masyarakat di sekitar wilayah kerja Anda</p>
                    </div>
                    <a href="{{ route('rtrw.pengaduan.index') }}" class="text-xs font-bold text-[#144272] hover:underline">
                        Selengkapnya &rarr;
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse($pengaduanWilayah as $aduan)
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-1.5 text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono font-bold text-slate-500 text-[10px]">{{ $aduan->nomor_pengaduan }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $aduan->status_badge }}">
                                    {{ $aduan->status }}
                                </span>
                            </div>
                            <p class="font-bold text-slate-800">{{ $aduan->judul_pengaduan }}</p>
                            <p class="text-[11px] text-slate-500">📍 {{ $aduan->lokasi_kejadian }}</p>
                        </div>
                    @empty
                        <div class="py-6 text-center text-xs text-slate-400">
                            Belum ada laporan pengaduan warga.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Informasi Alur Pelayanan --}}
            <div class="bg-blue-50/70 rounded-3xl border border-blue-200/80 p-5 space-y-3 text-xs">
                <h3 class="font-extrabold text-[#0a2647] flex items-center gap-2 text-xs uppercase tracking-wider">
                    <span>ℹ️</span> Ketentuan Verifikasi Surat Pengantar
                </h3>
                <ul class="space-y-2 text-slate-700 leading-relaxed">
                    <li class="flex items-start gap-2">
                        <span class="font-bold text-emerald-600">1.</span>
                        <span><strong>Layanan Kependudukan Langsung:</strong> Pengantar SKCK, Keterangan Domisili, dan Belum Menikah langsung diproses oleh Kelurahan menggunakan KTP-el & KK.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="font-bold text-amber-600">2.</span>
                        <span><strong>Layanan Berpengantar Lingkungan:</strong> Surat Keterangan Usaha (SKU), SKTM, dan Keterangan Kematian diverifikasi secara berjenjang oleh Ketua RT dan Ketua RW sebelum diterbitkan Kelurahan.</span>
                    </li>
                </ul>
            </div>

        </div>

    </div>

</div>
@endsection
