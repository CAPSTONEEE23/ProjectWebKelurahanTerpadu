@php
    $isRt = !empty($nomorRt);

    $badgeStatusSolid = match ($permohonan->status) {
        'Diajukan' => 'bg-amber-500 text-white',
        'Perlu Perbaikan' => 'bg-orange-600 text-white',
        'Diverifikasi', 'Diproses' => 'bg-blue-600 text-white',
        'Menunggu Persetujuan Lurah' => 'bg-indigo-600 text-white',
        'Disetujui', 'Selesai' => 'bg-emerald-600 text-white',
        'Ditolak' => 'bg-rose-600 text-white',
        default => 'bg-slate-600 text-white',
    };

    $badgePengantarSolid = match ($permohonan->rekomendasi_rt_rw) {
        'Menunggu', 'Menunggu Verifikasi RT', 'Menunggu Verifikasi RW' => 'bg-amber-500 text-white',
        'Disetujui', 'Disetujui RT & RW' => 'bg-emerald-600 text-white',
        'Ditolak RT/RW' => 'bg-rose-600 text-white',
        default => 'bg-slate-500 text-white',
    };
@endphp
@extends('layouts.rtrw', ['title' => 'Detail Verifikasi Permohonan'])

@section('content')
<div class="max-w-5xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Ringkas --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-3">
        <div class="min-w-0">
            <nav class="flex flex-wrap items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('rtrw.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('rtrw.permohonan.index') }}" class="hover:text-[#0a2647] transition-colors">Verifikasi Permohonan</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold font-mono">{{ $permohonan->nomor_tiket }}</span>
            </nav>
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">
                    {{ $permohonan->jenisLayanan->nama_layanan ?? 'Permohonan Surat' }}
                </h1>
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold leading-none shadow-2xs {{ $badgePengantarSolid }}">
                    {{ $permohonan->label_pengantar_wilayah }}
                </span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold leading-none shadow-2xs {{ $badgeStatusSolid }}">
                    {{ $permohonan->status }}
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Nomor Tiket <strong class="font-mono text-slate-700">{{ $permohonan->nomor_tiket }}</strong> &middot;
                Diajukan {{ $permohonan->created_at->translatedFormat('d F Y, H:i') }} WIB
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('surat.tanda-terima', $permohonan->nomor_tiket) }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                Tanda Terima
            </a>
            <a href="{{ route('rtrw.permohonan.index') }}"
               class="inline-flex items-center px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                Kembali
            </a>
        </div>
    </div>

    {{-- 1. Identitas Warga Pemohon & Keperluan --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-5">
        <div class="pb-3.5 border-b border-slate-200/80">
            <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Data Pemohon</p>
            <h2 class="text-sm sm:text-base font-extrabold text-[#0a2647] mt-0.5">Identitas Warga &amp; Keperluan</h2>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-4 text-xs">
            <div>
                <dt class="text-[11px] text-slate-500">Nama Lengkap</dt>
                <dd class="font-semibold text-slate-900 mt-0.5">{{ $permohonan->pemohon->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-[11px] text-slate-500">NIK Pemohon</dt>
                <dd class="font-mono font-semibold text-[#0a2647] mt-0.5">{{ $permohonan->pemohon->nik ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-[11px] text-slate-500">Wilayah Domisili</dt>
                <dd class="text-slate-700 mt-0.5">RT {{ $permohonan->pemohon->rt ?? '-' }} / RW {{ $permohonan->pemohon->rw ?? '-' }}, Kel. Poris Jaya</dd>
            </div>
            <div>
                <dt class="text-[11px] text-slate-500">Nomor HP / WhatsApp</dt>
                <dd class="text-slate-700 mt-0.5">{{ $permohonan->pemohon->no_hp ?? '-' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-[11px] text-slate-500">Alamat Domisili</dt>
                <dd class="text-slate-700 mt-0.5 leading-relaxed">{{ $permohonan->pemohon->alamat ?? '-' }}</dd>
            </div>
            <div class="sm:col-span-2 lg:col-span-3 pt-1">
                <dt class="text-[11px] text-slate-500">Keperluan Pengajuan</dt>
                <dd class="text-slate-800 mt-1 leading-relaxed p-3 rounded-lg bg-white border border-slate-300">
                    {{ $permohonan->catatan_pemohon ?: 'Tidak ada catatan khusus dari pemohon.' }}
                </dd>
            </div>
        </dl>

        @if($permohonan->catatan_rt_rw)
            <div class="pt-3 border-t border-slate-100">
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-1 text-xs">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#b58942] block">Catatan Pengurus RT/RW Sebelumnya</span>
                    <p class="text-slate-700 leading-relaxed">{{ $permohonan->catatan_rt_rw }}</p>
                    @if($permohonan->verifikatorRtRw)
                        <p class="text-[11px] text-slate-500 pt-1">
                            Oleh <strong class="text-slate-700">{{ $permohonan->verifikatorRtRw->name }}</strong>
                            @if($permohonan->tanggal_rekomendasi_rt_rw)
                                &middot; {{ $permohonan->tanggal_rekomendasi_rt_rw->translatedFormat('d M Y, H:i') }} WIB
                            @endif
                        </p>
                    @endif
                </div>
            </div>
        @endif
    </section>

    {{-- 2. Berkas Persyaratan Warga --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 gap-2">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Lampiran Warga</p>
                <h2 class="text-sm sm:text-base font-extrabold text-[#0a2647] mt-0.5">Dokumen Persyaratan</h2>
            </div>
            <span class="text-xs font-semibold text-slate-500">{{ $permohonan->dokumen->count() }} berkas</span>
        </div>

        <div class="space-y-3">
            @forelse($permohonan->dokumen as $dok)
                @php
                    $ext = strtoupper(pathinfo((string) $dok->nama_file_asli, PATHINFO_EXTENSION) ?: 'FILE');
                @endphp
                <div class="p-4 rounded-xl border border-slate-200 bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div class="min-w-0">
                        <p class="font-bold text-slate-900">{{ $dok->syarat->nama_syarat ?? 'Dokumen Lampiran' }}</p>
                        <p class="text-[11px] text-slate-500 font-mono truncate mt-0.5">
                            {{ $dok->nama_file_asli }} &middot; {{ round(($dok->ukuran_file ?? 0) / 1024, 1) }} KB &middot; {{ $ext }}
                        </p>
                    </div>
                    <a href="{{ route('berkas.permohonan', $dok->id) }}" target="_blank"
                       class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors shrink-0">
                        Lihat Berkas
                    </a>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-slate-500 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                    Tidak ada berkas persyaratan yang diunggah.
                </div>
            @endforelse
        </div>
    </section>

    {{-- 3. Form Keputusan Verifikasi Ketua RT / Pengesahan Ketua RW --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-5">
        <div class="pb-3.5 border-b border-slate-200/80">
            <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Pengantar Kewilayahan</p>
            <h2 class="text-sm sm:text-base font-extrabold text-[#0a2647] mt-0.5">
                {{ $isRt ? 'Verifikasi Pengantar Ketua RT' : 'Pengesahan Pengantar Ketua RW' }}
            </h2>
        </div>

        @if($bolehMemutuskan)
            <form action="{{ route('rtrw.permohonan.rekomendasi', $permohonan->nomor_tiket) }}"
                  method="POST"
                  data-confirm-title="Konfirmasi Verifikasi Pengantar"
                  data-confirm-message="Apakah Anda yakin ingin menyimpan keputusan verifikasi untuk permohonan {{ $permohonan->nomor_tiket }}?"
                  class="space-y-4 text-xs">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="flex items-start gap-2.5 p-3.5 rounded-xl border border-slate-300 bg-white hover:border-[#0a2647] cursor-pointer transition-colors has-[:checked]:border-[#0a2647] has-[:checked]:bg-slate-50">
                        <input type="radio" name="keputusan" value="setuju" @checked(old('keputusan', 'setuju') === 'setuju')
                               class="mt-0.5 accent-[#0a2647] w-4 h-4 shrink-0">
                        <div>
                            <span class="font-bold text-slate-900 block">
                                {{ $isRt ? 'Setujui & Teruskan ke Ketua RW' : 'Sahkan & Teruskan ke Kelurahan' }}
                            </span>
                            <span class="text-[11px] text-slate-500 leading-snug block mt-0.5">
                                {{ $isRt ? 'Warga berdomisili benar dan data sesuai untuk diteruskan ke Ketua RW.' : 'Pengantar RT/RW disahkan sehingga Petugas Kelurahan dapat langsung memproses berkas.' }}
                            </span>
                        </div>
                    </label>

                    <label class="flex items-start gap-2.5 p-3.5 rounded-xl border border-slate-300 bg-white hover:border-rose-500 cursor-pointer transition-colors has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50/40">
                        <input type="radio" name="keputusan" value="tolak" @checked(old('keputusan') === 'tolak')
                               class="mt-0.5 accent-rose-600 w-4 h-4 shrink-0">
                        <div>
                            <span class="font-bold text-slate-900 block">Kembalikan untuk Perbaikan</span>
                            <span class="text-[11px] text-slate-500 leading-snug block mt-0.5">
                                Kembalikan permohonan kepada warga dengan catatan perbaikan data atau berkas.
                            </span>
                        </div>
                    </label>
                </div>

                <div class="space-y-1.5">
                    <label for="catatan_rt_rw" class="block font-bold text-slate-800">
                        Catatan / Nomor Pengantar <span class="text-rose-600">*</span>
                    </label>
                    <textarea id="catatan_rt_rw" name="catatan_rt_rw" rows="3" required
                              placeholder="Contoh: Warga berdomisili tetap di RT {{ $nomorRt ?? '001' }}/RW {{ $nomorRw }}, data sesuai. Pengantar disetujui."
                              class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">{{ old('catatan_rt_rw') }}</textarea>
                    @error('catatan_rt_rw')
                        <p class="text-[11px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit"
                            class="px-5 py-2.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold shadow-2xs transition-colors cursor-pointer">
                        Simpan Keputusan
                    </button>
                </div>
            </form>
        @else
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 leading-relaxed">
                {{ $alasanTerkunci }}
            </div>
        @endif
    </section>

</div>
@endsection
