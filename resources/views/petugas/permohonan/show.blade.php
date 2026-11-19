@extends('layouts.petugas', ['title' => 'Pemeriksaan Berkas: ' . $permohonan->nomor_tiket])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Breadcrumb & Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-teal-700 transition">Dashboard</a>
                <span>/</span>
                <a href="{{ route('petugas.permohonan.index') }}" class="hover:text-teal-700 transition">Verifikasi Permohonan</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">{{ $permohonan->nomor_tiket }}</span>
            </nav>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-xl sm:text-2xl font-extrabold text-[#0a2647] tracking-tight">
                    {{ $permohonan->jenisLayanan->nama_layanan ?? 'Pelayanan Surat' }}
                </h1>
                <span class="px-2.5 py-1 rounded-lg text-xs font-extrabold border {{ $permohonan->status_badge }}">
                    {{ $permohonan->status }}
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1 font-mono">
                Nomor Tiket: <strong class="text-[#0a2647]">{{ $permohonan->nomor_tiket }}</strong> &bull; Diajukan pada {{ $permohonan->created_at->isoFormat('dddd, D MMMM Y [pukul] HH:mm') }} WIB
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('petugas.permohonan.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs shadow-2xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Antrean</span>
            </a>

            @if(in_array($permohonan->status, ['Disetujui', 'Diproses', 'Selesai']))
                <a href="{{ route('surat.cetak-resmi', $permohonan->nomor_tiket) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-2xs transition"
                   title="Cetak Dokumen Surat Keterangan Resmi Ber-QR Code">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Cetak Surat Resmi (QR)</span>
                </a>
            @endif

            <a href="{{ route('surat.tanda-terima', $permohonan->nomor_tiket) }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs shadow-2xs transition"
               title="Buka Cetak Lembar Tanda Terima">
                <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak Tanda Terima</span>
            </a>
        </div>
    </div>

    @include('components.alert')

    {{-- Main Content Grid: 2 Columns --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        {{-- ================= LEFT COLUMN: Data Pemohon & Verifikasi Berkas (8 Cols) ================= --}}
        <div class="lg:col-span-8 space-y-6">

            {{-- 1. Data Pemohon & Keperluan --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                        <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Identitas Pemohon</h2>
                    </div>
                    <span class="text-[11px] font-mono text-slate-400">Tiket #{{ $permohonan->nomor_tiket }}</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Nama Lengkap</span>
                        <p class="font-bold text-slate-900 text-sm mt-0.5">{{ $permohonan->pemohon->name ?? '-' }}</p>
                    </div>

                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">NIK Kependudukan</span>
                        <p class="font-mono font-bold text-[#0a2647] text-sm mt-0.5">{{ $permohonan->pemohon->nik ?? '-' }}</p>
                    </div>

                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Nomor Telepon / WhatsApp</span>
                        <div class="flex items-center justify-between mt-0.5">
                            <p class="font-bold text-slate-800">{{ $permohonan->pemohon->no_hp ?? '-' }}</p>
                            @if($permohonan->pemohon->no_hp)
                                @php
                                    $cleanHp = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $permohonan->pemohon->no_hp));
                                @endphp
                                <a href="https://wa.me/{{ $cleanHp }}?text=Halo%20Bpk/Ibu%20{{ urlencode($permohonan->pemohon->name) }},%20kami%20dari%20Kelurahan%20Poris%20Jaya%20mengenai%20permohonan%20surat%20dengan%20nomor%20tiket%20{{ $permohonan->nomor_tiket }}"
                                   target="_blank"
                                   class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-100 hover:bg-emerald-200 px-2 py-0.5 rounded-md transition">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                                    Hubungi WA
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Wilayah Domisili</span>
                        <p class="font-bold text-slate-800 mt-0.5">
                            RT {{ $permohonan->pemohon->rt ?? '001' }} / RW {{ $permohonan->pemohon->rw ?? '001' }}, Poris Jaya
                        </p>
                    </div>

                    <div class="sm:col-span-2 bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Alamat Sesuai KTP</span>
                        <p class="font-medium text-slate-700 mt-0.5 leading-relaxed">{{ $permohonan->pemohon->alamat ?? '-' }}</p>
                    </div>

                    <div class="sm:col-span-2 bg-amber-50/50 p-4 rounded-2xl border border-amber-200/70">
                        <span class="text-amber-800 text-[10px] font-extrabold uppercase tracking-wider block flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Maksud & Keperluan Permohonan Surat:
                        </span>
                        <p class="text-slate-800 font-medium text-xs mt-1.5 leading-relaxed bg-white/80 p-3 rounded-xl border border-amber-200/50">
                            {{ $permohonan->catatan_pemohon ?: 'Tidak ada catatan atau keperluan khusus yang dicantumkan oleh pemohon.' }}
                        </p>
                    </div>

                    @if(($permohonan->rekomendasi_rt_rw && $permohonan->rekomendasi_rt_rw !== 'Tidak Diperlukan') || $permohonan->catatan_rt_rw)
                        <div class="sm:col-span-2 bg-teal-50/60 p-4 rounded-2xl border border-teal-200/80">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-teal-900 text-[10px] font-extrabold uppercase tracking-wider flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Status Pengantar Berjenjang (Ketua RT &rarr; Ketua RW):
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $permohonan->rekomendasi_rt_rw_badge }}">
                                    {{ $permohonan->label_pengantar_wilayah }}
                                </span>
                            </div>
                            @if($permohonan->catatan_rt_rw)
                                <p class="text-slate-800 font-medium text-xs mt-2 leading-relaxed bg-white/90 p-3 rounded-xl border border-teal-200/60">
                                    "{{ $permohonan->catatan_rt_rw }}"
                                </p>
                            @endif
                            @if($permohonan->verifikatorRtRw)
                                <p class="text-[10px] text-teal-800 mt-1.5 font-semibold">
                                    Dikonfirmasi oleh: {{ $permohonan->verifikatorRtRw->name }}
                                    @if($permohonan->tanggal_rekomendasi_rt_rw)
                                        ({{ $permohonan->tanggal_rekomendasi_rt_rw->translatedFormat('d M Y, H:i') }} WIB)
                                    @endif
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            {{-- 2. Lembar Pemeriksaan Berkas Dokumen Persyaratan --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3 border-b border-slate-100 gap-2">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                        <div>
                            <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Pemeriksaan Berkas Persyaratan</h2>
                            <p class="text-[11px] text-slate-400">Periksa keabsahan dan kejelasan file yang diunggah pemohon</p>
                        </div>
                    </div>
                    
                    @php
                        $totalDok = $permohonan->dokumen->count();
                        $validDok = $permohonan->dokumen->where('status_validasi', 'Valid')->count();
                        $invalidDok = $permohonan->dokumen->where('status_validasi', 'Tidak Valid')->count();
                        $pendingDok = $permohonan->dokumen->where('status_validasi', 'Belum Diperiksa')->count();
                        $allValid = ($totalDok > 0) && ($validDok === $totalDok);
                    @endphp

                    <div class="flex items-center gap-1.5">
                        <span class="px-2.5 py-1 rounded-xl text-xs font-bold {{ $allValid ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                            {{ $validDok }} / {{ $totalDok }} Valid
                        </span>
                    </div>
                </div>

                {{-- Status Alert Verifikasi --}}
                @if(!$allValid && in_array($permohonan->status, ['Diajukan', 'Perlu Perbaikan']))
                    <div class="flex items-start gap-3 p-3.5 bg-amber-50 rounded-2xl border border-amber-200 text-amber-900 text-xs">
                        <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <div>
                            <span class="font-bold">Instruksi Petugas:</span>
                            Silakan buka berkas satu per satu untuk memastikan foto/dokumen jelas dan sesuai. Klik tombol <strong>"Tandai Valid"</strong> jika berkas sesuai, atau <strong>"Tandai Tidak Valid"</strong> dan sertakan alasan jika berkas kabur/salah.
                        </div>
                    </div>
                @elseif($allValid && in_array($permohonan->status, ['Diajukan', 'Perlu Perbaikan']))
                    <div class="flex items-center gap-3 p-3.5 bg-emerald-50 rounded-2xl border border-emerald-200 text-emerald-900 text-xs font-medium">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div>
                            <strong>Seluruh berkas persyaratan telah dinyatakan Valid!</strong> Anda sekarang dapat memperbarui status permohonan ke <strong>"Diverifikasi"</strong> pada panel di samping kanan.
                        </div>
                    </div>
                @endif

                {{-- List Dokumen --}}
                <div class="space-y-4">
                    @forelse($permohonan->dokumen as $dok)
                        <div class="p-4 sm:p-5 rounded-2xl border transition-all {{ $dok->status_validasi === 'Valid' ? 'border-emerald-200 bg-emerald-50/20' : ($dok->status_validasi === 'Tidak Valid' ? 'border-rose-200 bg-rose-50/20' : 'border-slate-200 bg-white hover:border-slate-300') }}">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                                
                                {{-- Detail Berkas --}}
                                <div class="space-y-1.5 flex-1 min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h4 class="text-xs sm:text-sm font-bold text-slate-900">
                                            {{ $dok->syarat->nama_syarat ?? 'Persyaratan Surat' }}
                                        </h4>
                                        
                                        {{-- Badge Validasi --}}
                                        @if($dok->status_validasi === 'Valid')
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                <svg class="w-3 h-3 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                                Lolos Validasi
                                            </span>
                                        @elseif($dok->status_validasi === 'Tidak Valid')
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-800 border border-rose-200">
                                                <svg class="w-3 h-3 text-rose-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                                Tidak Valid / Revisi
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800 border border-amber-200">
                                                ⏳ Menunggu Diperiksa
                                            </span>
                                        @endif
                                    </div>

                                    <p class="text-[11px] text-slate-500 font-mono truncate">
                                        {{ $dok->nama_file_asli }}
                                    </p>

                                    <div class="flex items-center gap-3 text-[10px] text-slate-400 pt-0.5">
                                        <span>Ukuran: <strong class="text-slate-600 font-mono">{{ round(($dok->ukuran_file ?? 0) / 1024, 1) }} KB</strong></span>
                                        <span>&bull;</span>
                                        <span>Tipe: <strong class="text-slate-600 uppercase">{{ $dok->tipe_mime ?? 'File' }}</strong></span>
                                    </div>

                                    {{-- Catatan Alasan Tidak Valid --}}
                                    @if($dok->status_validasi === 'Tidak Valid' && $dok->catatan_validasi)
                                        <div class="mt-2.5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-900 space-y-0.5">
                                            <span class="font-bold text-[10px] uppercase tracking-wider text-rose-700 block">Catatan Revisi dari Petugas:</span>
                                            <p class="leading-relaxed">{{ $dok->catatan_validasi }}</p>
                                        </div>
                                    @endif
                                </div>

                                {{-- Action Buttons Per Dokumen --}}
                                <div class="flex flex-col sm:items-end gap-2 shrink-0">
                                    {{-- Buka / Preview File --}}
                                    <a href="{{ route('berkas.permohonan', $dok->id) }}"
                                       target="_blank"
                                       class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs transition border border-slate-200 shadow-2xs w-full sm:w-auto">
                                        <svg class="w-3.5 h-3.5 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                        <span>Lihat Dokumen</span>
                                    </a>

                                    @if(!in_array($permohonan->status, ['Selesai', 'Ditolak']))
                                        <div class="flex items-center gap-1.5 w-full sm:w-auto">
                                            {{-- Form Tandai Valid --}}
                                            <form method="POST" action="{{ route('petugas.permohonan.dokumen.validasi', $dok->id) }}" class="flex-1 sm:flex-initial">
                                                @csrf
                                                <input type="hidden" name="status_validasi" value="Valid">
                                                <button type="submit"
                                                        class="w-full inline-flex items-center justify-center gap-1 px-2.5 py-1.5 rounded-xl {{ $dok->status_validasi === 'Valid' ? 'bg-emerald-700 text-white shadow-2xs ring-2 ring-emerald-400' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-300' }} font-bold text-xs transition">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                    <span>{{ $dok->status_validasi === 'Valid' ? 'Sudah Valid' : 'Valid' }}</span>
                                                </button>
                                            </form>

                                            {{-- Tombol Toggle Form Tidak Valid --}}
                                            <button type="button"
                                                    onclick="document.getElementById('form-invalid-{{ $dok->id }}').classList.toggle('hidden')"
                                                    class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1 px-2.5 py-1.5 rounded-xl {{ $dok->status_validasi === 'Tidak Valid' ? 'bg-rose-700 text-white shadow-2xs ring-2 ring-rose-400' : 'bg-rose-50 hover:bg-rose-100 text-rose-800 border border-rose-300' }} font-bold text-xs transition">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                <span>{{ $dok->status_validasi === 'Tidak Valid' ? 'Revisi...' : 'Tidak Valid' }}</span>
                                            </button>
                                        </div>

                                        {{-- Inline Form Catatan Tidak Valid (Hidden by Default) --}}
                                        <div id="form-invalid-{{ $dok->id }}" class="hidden w-full pt-2">
                                            <form method="POST" action="{{ route('petugas.permohonan.dokumen.validasi', $dok->id) }}" class="bg-rose-50/70 p-3.5 rounded-xl border border-rose-200 space-y-2">
                                                @csrf
                                                <input type="hidden" name="status_validasi" value="Tidak Valid">
                                                <label class="block text-[11px] font-bold text-rose-900">
                                                    Alasan Berkas Dinyatakan Tidak Valid (Wajib Diisi):
                                                </label>
                                                <textarea name="catatan_validasi"
                                                          rows="2"
                                                          required
                                                          placeholder="Contoh: Foto kartu keluarga buram/tidak terbaca jelas, mohon unggah scan/foto ulang dengan pencahayaan cukup..."
                                                          class="w-full p-2 bg-white border border-rose-300 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-rose-500">{{ $dok->catatan_validasi }}</textarea>
                                                <div class="flex items-center justify-end gap-2">
                                                    <button type="button"
                                                            onclick="document.getElementById('form-invalid-{{ $dok->id }}').classList.add('hidden')"
                                                            class="px-2.5 py-1 rounded-lg text-xs font-semibold text-slate-600 hover:bg-slate-200/60 transition">
                                                        Batal
                                                    </button>
                                                    <button type="submit"
                                                            class="px-3 py-1 rounded-lg bg-rose-700 hover:bg-rose-800 text-white font-bold text-xs shadow-xs transition">
                                                        Simpan Tidak Valid
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    @endif

                                </div>

                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-slate-400 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                            Tidak ada berkas persyaratan yang terlampir pada permohonan ini.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- 3. Audit Trail: Riwayat Perubahan Status --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                        <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Log Riwayat Verifikasi & Proses</h2>
                    </div>
                    <span class="text-[11px] text-slate-400">{{ $permohonan->riwayatStatus->count() }} Catatan Aktivitas</span>
                </div>

                <div class="relative pl-6 space-y-5 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                    @forelse($permohonan->riwayatStatus as $log)
                        <div class="relative space-y-1">
                            <span class="absolute -left-[27px] top-1 w-3.5 h-3.5 rounded-full bg-teal-700 ring-4 ring-white shadow-2xs"></span>
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="font-extrabold text-[#0a2647]">{{ $log->status_baru }}</span>
                                @if($log->status_sebelumnya)
                                    <span class="text-slate-400 text-[11px]">(sebelumnya: {{ $log->status_sebelumnya }})</span>
                                @endif
                                <span class="text-slate-300">&bull;</span>
                                <span class="text-slate-500 font-mono text-[11px]">{{ $log->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                                @if($log->user)
                                    <span class="text-slate-300">&bull;</span>
                                    <span class="text-teal-800 font-semibold text-[11px]">Oleh: {{ $log->user->name }}</span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed bg-slate-50 p-2.5 rounded-xl border border-slate-200/70">
                                {{ $log->keterangan }}
                            </p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 italic">Belum ada catatan aktivitas tercatat.</p>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- ================= RIGHT COLUMN: Panel Aksi Status & Info Layanan (4 Cols) ================= --}}
        <div class="lg:col-span-4 space-y-6 lg:sticky lg:top-6">
            
            {{-- Panel Form Update Status Permohonan --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                    <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                    <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Tindak Lanjut Permohonan</h2>
                </div>

                {{-- Status Sekarang --}}
                <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70 space-y-1">
                    <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Status Berkas Saat Ini:</span>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 rounded-lg text-xs font-extrabold border {{ $permohonan->status_badge }}">
                            {{ $permohonan->status }}
                        </span>
                        @if($permohonan->tanggal_selesai)
                            <span class="text-[10px] text-slate-400">
                                Selesai: {{ $permohonan->tanggal_selesai->format('d/m/Y') }}
                            </span>
                        @endif
                    </div>
                </div>

                @if(!$permohonan->pengantarRtRwSelesai() && !in_array($permohonan->status, ['Selesai', 'Ditolak'], true))
                    <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 leading-relaxed">
                        Menunggu surat pengantar RT/RW (<strong>{{ $permohonan->label_pengantar_wilayah }}</strong>).
                        Berkas dapat diperiksa, tetapi permohonan baru bisa diproses setelah pengantar disahkan Ketua RW.
                        Sementara ini Anda hanya dapat mengembalikan atau menolak berkas.
                    </div>
                @endif

                @if(!empty($statusTujuan))
                    {{-- Form Perubahan Status --}}
                    <form method="POST" action="{{ route('petugas.permohonan.status.update', $permohonan->nomor_tiket) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-xs font-extrabold text-slate-800 mb-2">
                                Ubah Status Menjadi: <span class="text-rose-500">*</span>
                            </label>
                            
                            <div class="space-y-2">
                                @foreach($statusTujuan as $targetStatus)
                                    @php
                                        $isDisabled = false;
                                        $note = '';

                                        if ($targetStatus === 'Diverifikasi' && !$allValid) {
                                            $isDisabled = true;
                                            $note = 'Semua berkas harus ditandai Valid terlebih dahulu.';
                                        } elseif ($targetStatus === 'Perlu Perbaikan' && $invalidDok === 0) {
                                            $isDisabled = true;
                                            $note = 'Tandai minimal 1 berkas Tidak Valid terlebih dahulu.';
                                        }

                                        $statusClass = match($targetStatus) {
                                            'Diverifikasi'               => 'border-indigo-200 hover:border-indigo-400 text-indigo-900 peer-checked:border-indigo-600 peer-checked:bg-indigo-50/60',
                                            'Menunggu Persetujuan Lurah' => 'border-cyan-200 hover:border-cyan-400 text-cyan-900 peer-checked:border-cyan-600 peer-checked:bg-cyan-50/60',
                                            'Disetujui'                  => 'border-teal-200 hover:border-teal-400 text-teal-900 peer-checked:border-teal-600 peer-checked:bg-teal-50/60',
                                            'Diproses'                   => 'border-purple-200 hover:border-purple-400 text-purple-900 peer-checked:border-purple-600 peer-checked:bg-purple-50/60',
                                            'Selesai'                    => 'border-emerald-200 hover:border-emerald-400 text-emerald-900 peer-checked:border-emerald-600 peer-checked:bg-emerald-50/60',
                                            'Perlu Perbaikan'            => 'border-amber-200 hover:border-amber-400 text-amber-900 peer-checked:border-amber-600 peer-checked:bg-amber-50/60',
                                            'Ditolak'                    => 'border-rose-200 hover:border-rose-400 text-rose-900 peer-checked:border-rose-600 peer-checked:bg-rose-50/60',
                                            default                      => 'border-slate-200 hover:border-slate-400 text-slate-900',
                                        };
                                    @endphp

                                    <label class="relative flex flex-col p-3 rounded-2xl border transition-all cursor-pointer {{ $isDisabled ? 'opacity-50 cursor-not-allowed bg-slate-100 border-slate-200' : $statusClass }}">
                                        <div class="flex items-center gap-2.5">
                                            <input type="radio"
                                                   name="status"
                                                   value="{{ $targetStatus }}"
                                                   {{ $isDisabled ? 'disabled' : '' }}
                                                   {{ old('status') === $targetStatus ? 'checked' : '' }}
                                                   class="peer text-teal-700 focus:ring-teal-700/20">
                                            <span class="font-extrabold text-xs">{{ $targetStatus }}</span>
                                        </div>
                                        @if($note)
                                            <span class="text-[10px] text-rose-600 mt-1 pl-6 block font-medium">⚠️ {{ $note }}</span>
                                        @endif
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Catatan Petugas --}}
                        <div>
                            <label for="catatan_petugas" class="block text-xs font-bold text-slate-800 mb-1">
                                Catatan Petugas / Penjelasan Tambahan:
                            </label>
                            <textarea id="catatan_petugas"
                                      name="catatan_petugas"
                                      rows="3"
                                      placeholder="Tuliskan catatan verifikasi, instruksi pengambilan surat, atau alasan penolakan/perbaikan..."
                                      class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-700/30 focus:border-teal-700 leading-relaxed">{{ old('catatan_petugas') }}</textarea>
                            <span class="text-[10px] text-slate-400 block mt-1">
                                * Catatan wajib diisi jika memilih status <strong>Perlu Perbaikan</strong> atau <strong>Ditolak</strong>.
                            </span>
                        </div>

                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-extrabold text-xs shadow-xs transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Simpan Pembaharuan Status</span>
                        </button>
                    </form>
                @else
                    @if($permohonan->status === 'Menunggu Persetujuan Lurah')
                        <div class="p-4 rounded-2xl bg-cyan-50/70 border border-cyan-200 text-center space-y-2">
                            <div class="w-10 h-10 mx-auto rounded-full bg-cyan-100 text-cyan-700 flex items-center justify-center text-lg">
                                ✒️
                            </div>
                            <h4 class="text-xs font-extrabold text-cyan-900">Menunggu Persetujuan Lurah</h4>
                            <p class="text-[11px] text-cyan-800 leading-relaxed">
                                Berkas ini telah diteruskan ke meja <strong>Lurah Poris Jaya</strong> untuk persetujuan dan pengesahan. Setelah disetujui Lurah, Anda dapat melanjutkan proses penerbitan surat.
                            </p>
                        </div>
                    @else
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-center space-y-3">
                            <div class="w-10 h-10 mx-auto rounded-full {{ $permohonan->status === 'Selesai' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }} flex items-center justify-center">
                                @if($permohonan->status === 'Selesai')
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                @else
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                @endif
                            </div>
                            <h4 class="text-xs font-bold text-slate-800">Permohonan Berstatus Akhir</h4>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Permohonan telah berstatus <strong>{{ $permohonan->status }}</strong>. Tidak ada aksi perubahan tahapan status lebih lanjut yang diperlukan.
                            </p>
                            @if($permohonan->status === 'Selesai' && $permohonan->arsipSurat)
                                <div class="pt-2 border-t border-slate-200/80 text-left space-y-1.5 text-[11px]">
                                    <div class="flex justify-between">
                                        <span class="text-slate-400">No. Surat:</span>
                                        <span class="font-mono font-bold text-slate-800">{{ $permohonan->arsipSurat->nomor_surat_resmi }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400">Kode QR:</span>
                                        <span class="font-mono font-bold text-emerald-700">{{ $permohonan->arsipSurat->kode_verifikasi }}</span>
                                    </div>
                                    <a href="{{ route('surat.cetak-resmi', $permohonan->nomor_tiket) }}" target="_blank"
                                       class="mt-2 w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition">
                                        <span>🖨️ Cetak Surat Resmi (PDF)</span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endif
                @endif
            </div>

            {{-- Ringkasan Jenis Layanan --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-3.5">
                <div class="flex items-center gap-2.5 pb-2 border-b border-slate-100">
                    <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                    <h3 class="text-xs font-extrabold text-[#0a2647] uppercase tracking-wider">Standar Pelayanan</h3>
                </div>

                <div class="space-y-2 text-xs">
                    <div>
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Jenis Surat</span>
                        <p class="font-bold text-slate-800">{{ $permohonan->jenisLayanan->nama_layanan ?? '-' }}</p>
                    </div>

                    <div>
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Estimasi Waktu Penyelesaian</span>
                        <p class="font-semibold text-slate-700">{{ $permohonan->jenisLayanan->estimasi_hari ?? 1 }} Hari Kerja</p>
                    </div>

                    <div>
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Biaya / Tarif Layanan</span>
                        <p class="font-extrabold text-emerald-700">Tidak Dipungut Biaya</p>
                    </div>

                    @if($permohonan->petugas)
                        <div class="pt-2 border-t border-slate-100">
                            <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider">Petugas Pemeriksa</span>
                            <p class="font-bold text-[#0a2647] mt-0.5">{{ $permohonan->petugas->name }}</p>
                            <p class="text-[10px] text-slate-400">NIP / Akun: {{ $permohonan->petugas->email }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Shortcut Bantuan Pelayanan --}}
            <div class="bg-gradient-to-br from-[#0a2647] to-[#144272] rounded-3xl p-5 text-white shadow-xs space-y-2.5">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-teal-400"></span>
                    <h4 class="text-xs font-bold text-teal-300 uppercase tracking-wider">SOP Pelayanan Petugas</h4>
                </div>
                <p class="text-[11px] text-slate-200 leading-relaxed">
                    Pastikan verifikasi berkas dilakukan secara teliti. Jika ada keraguan atas NIK atau domisili pemohon, gunakan tombol WhatsApp untuk konfirmasi langsung kepada pemohon.
                </p>
            </div>

        </div>

    </div>

</div>
@endsection
