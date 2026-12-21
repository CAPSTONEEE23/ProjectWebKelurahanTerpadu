@php
    $isRt = !empty($nomorRt);
@endphp
@extends('layouts.rtrw', ['title' => 'Detail Verifikasi Permohonan'])

@section('content')
<div class="max-w-5xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Ringkas --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-3">
        <div class="min-w-0">
            <nav class="flex flex-wrap items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('rtrw.dashboard') }}" class="hover:text-[#0d5c9f] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('rtrw.permohonan.index') }}" class="hover:text-[#0d5c9f] transition-colors">Verifikasi Permohonan</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold font-mono">{{ $permohonan->nomor_tiket }}</span>
            </nav>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">
                {{ $permohonan->jenisLayanan->nama_layanan ?? 'Permohonan Surat' }}
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Nomor Tiket <strong class="font-mono text-slate-700">{{ $permohonan->nomor_tiket }}</strong> &middot;
                Diajukan {{ $permohonan->created_at->translatedFormat('d F Y, H:i') }} WIB
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            @if($permohonan->pengantarRtRwSelesai() && $permohonan->rekomendasi_rt_rw !== 'Tidak Diperlukan' && !$permohonan->dibatalkanPemohon())
                <a href="{{ route('surat.pengantar-rtrw', $permohonan->nomor_tiket) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-[#0d5c9f] hover:text-white hover:border-[#0d5c9f] text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Surat Pengantar RT/RW</span>
                </a>
            @endif
            @if(!$permohonan->dibatalkanPemohon() && $permohonan->status !== 'Ditolak')
                <a href="{{ route('surat.tanda-terima', $permohonan->nomor_tiket) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                    Tanda Terima
                </a>
            @endif
            <a href="{{ route('rtrw.permohonan.index') }}"
               class="inline-flex items-center px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                Kembali
            </a>
        </div>
    </div>

    {{-- 1. Identitas Warga Pemohon & Keperluan --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-5">
        <div class="pb-3.5 border-b border-slate-100">
            <h2 class="text-[15px] font-bold text-slate-900">Identitas Warga &amp; Keperluan</h2>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-5">
            <div>
                <dt class="text-xs text-slate-500">Nama Lengkap</dt>
                <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $permohonan->pemohon->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">NIK Pemohon</dt>
                <dd class="font-mono text-[13px] font-medium text-slate-900 mt-1">{{ $permohonan->pemohon->nik ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Wilayah Domisili</dt>
                <dd class="text-[13px] font-medium text-slate-900 mt-1">RT {{ $permohonan->pemohon->rt ?? '-' }} / RW {{ $permohonan->pemohon->rw ?? '-' }}, Kel. Poris Jaya</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Nomor HP / WhatsApp</dt>
                <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $permohonan->pemohon->no_hp ?? '-' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs text-slate-500">Alamat Domisili</dt>
                <dd class="text-[13px] font-medium text-slate-900 mt-1 leading-relaxed">{{ $permohonan->pemohon->alamat ?? '-' }}</dd>
            </div>
            @php $pendudukPemohon = $permohonan->pemohon?->penduduk; @endphp
            @if($pendudukPemohon)
                <div>
                    <dt class="text-xs text-slate-500">Nomor KK</dt>
                    <dd class="font-mono text-[13px] font-medium text-slate-900 mt-1">{{ $pendudukPemohon->no_kk ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Tempat, Tanggal Lahir</dt>
                    <dd class="text-[13px] font-medium text-slate-900 mt-1">
                        {{ trim(implode(', ', array_filter([$pendudukPemohon->tempat_lahir, $pendudukPemohon->tanggal_lahir?->translatedFormat('d F Y')]))) ?: '-' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Jenis Kelamin</dt>
                    <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $pendudukPemohon->jenis_kelamin === 'P' ? 'Perempuan' : 'Laki-laki' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Agama</dt>
                    <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $pendudukPemohon->agama ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Status Perkawinan</dt>
                    <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $pendudukPemohon->status_perkawinan ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Pekerjaan</dt>
                    <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $pendudukPemohon->pekerjaan ?? '-' }}</dd>
                </div>
            @endif
            @if(!empty($permohonan->data_tambahan['nama_usaha']))
                <div>
                    <dt class="text-xs text-slate-500">Nama Usaha</dt>
                    <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $permohonan->data_tambahan['nama_usaha'] }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Jenis / Bidang Usaha</dt>
                    <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $permohonan->data_tambahan['jenis_usaha'] ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Alamat Lokasi Usaha</dt>
                    <dd class="text-[13px] font-medium text-slate-900 mt-1 leading-relaxed">{{ $permohonan->data_tambahan['alamat_usaha'] ?? '-' }}</dd>
                </div>
            @endif
            <div class="sm:col-span-2 lg:col-span-3 pt-1">
                <dt class="text-xs text-slate-500">Keperluan Pengajuan</dt>
                <dd class="text-[13px] font-medium text-slate-900 mt-1.5 leading-relaxed p-3.5 rounded-xl bg-slate-50/70 border border-slate-200/80">
                    {{ $permohonan->catatan_pemohon ?: 'Tidak ada catatan khusus dari pemohon.' }}
                </dd>
            </div>
        </dl>

        @if($permohonan->catatan_rt_rw)
            <div class="pt-4 border-t border-slate-100">
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-1 text-xs">
                    <span class="text-xs font-bold text-slate-900 block">Catatan Pengurus RT/RW Sebelumnya</span>
                    <p class="text-[13px] text-slate-700 leading-relaxed">{{ $permohonan->catatan_rt_rw }}</p>
                    @if($permohonan->verifikatorRtRw)
                        <p class="text-xs text-slate-500 pt-1">
                            Oleh <strong class="font-semibold text-slate-700">{{ $permohonan->verifikatorRtRw->name }}</strong>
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
        <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 gap-2">
            <h2 class="text-[15px] font-bold text-slate-900">Dokumen Persyaratan</h2>
            <span class="text-xs font-semibold text-slate-500">{{ $permohonan->dokumen->count() }} berkas</span>
        </div>

        <div class="space-y-3">
            @forelse($permohonan->dokumen as $dok)
                @php
                    $ext = strtoupper(pathinfo((string) $dok->nama_file_asli, PATHINFO_EXTENSION) ?: 'FILE');
                    $isPdf = $ext === 'PDF';
                @endphp
                <div class="p-4 rounded-xl border border-slate-200 bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-9 h-11 shrink-0 {{ $isPdf ? 'text-slate-900' : 'text-[#0d5c9f]' }}">
                            <svg class="w-full h-full" viewBox="0 0 48 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M12 2H40C43.3137 2 46 4.68629 46 8V48C46 51.3137 43.3137 54 40 54H8C4.68629 54 2 51.3137 2 48V14L12 2Z" fill="#FFFFFF" stroke="currentColor" stroke-width="2.4"/>
                                <path d="M2 14L12 2H40C43.3137 2 46 4.68629 46 8V19H2V14Z" fill="currentColor"/>
                                <path d="M12 2V11C12 12.6569 10.6569 14 9 14H2L12 2Z" fill="#CBD5E1"/>
                                <path d="M13 30H35M13 38H35M13 45H25" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-slate-900">{{ $dok->syarat->nama_syarat ?? 'Dokumen Lampiran' }}</p>
                            <p class="text-[11px] text-slate-500 font-mono truncate mt-0.5">
                                {{ $dok->nama_file_asli }} &middot; {{ round(($dok->ukuran_file ?? 0) / 1024, 1) }} KB &middot; {{ $ext }}
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('berkas.permohonan', $dok->id) }}" target="_blank"
                       class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors shrink-0">
                        Lihat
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
        <div class="pb-3.5 border-b border-slate-100">
            <h2 class="text-[15px] font-bold text-slate-900">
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
                    <label class="flex items-start gap-2.5 p-3.5 rounded-xl border border-slate-300 bg-white hover:border-[#0d5c9f] cursor-pointer transition-colors has-[:checked]:border-[#0d5c9f] has-[:checked]:bg-slate-50">
                        <input type="radio" name="keputusan" value="setuju" @checked(old('keputusan', 'setuju') === 'setuju')
                               class="mt-0.5 accent-[#0d5c9f] w-4 h-4 shrink-0">
                        <div>
                            <span class="font-bold text-slate-900 block">
                                {{ $isRt ? 'Setujui & Teruskan ke Ketua RW' : 'Sahkan & Teruskan ke Kelurahan' }}
                            </span>
                            <span class="text-[11px] text-slate-500 leading-snug block mt-0.5">
                                {{ $isRt ? 'Warga berdomisili benar dan data sesuai untuk diteruskan ke Ketua RW.' : 'Pengantar RT/RW disahkan sehingga Petugas Kelurahan dapat langsung memproses berkas.' }}
                            </span>
                        </div>
                    </label>

                    <label class="flex items-start gap-2.5 p-3.5 rounded-xl border border-slate-300 bg-white hover:border-[#0d5c9f] cursor-pointer transition-colors has-[:checked]:border-[#0d5c9f] has-[:checked]:bg-slate-50">
                        <input type="radio" name="keputusan" value="tolak" @checked(old('keputusan') === 'tolak')
                               class="mt-0.5 accent-[#0d5c9f] w-4 h-4 shrink-0">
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
                              class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0d5c9f] focus:ring-2 focus:ring-[#0d5c9f]/15">{{ old('catatan_rt_rw') }}</textarea>
                    @error('catatan_rt_rw')
                        <p class="text-[11px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit"
                            class="px-5 py-2.5 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white text-xs font-bold shadow-2xs transition-colors cursor-pointer">
                        Simpan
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
