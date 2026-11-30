@extends('layouts.petugas', ['title' => 'Pemeriksaan Berkas'])

@section('content')
@php
    $totalDok   = $permohonan->dokumen->count();
    $validDok   = $permohonan->dokumen->where('status_validasi', 'Valid')->count();
    $invalidDok = $permohonan->dokumen->where('status_validasi', 'Tidak Valid')->count();
    $allValid   = ($totalDok > 0) && ($validDok === $totalDok);
    $bolehValidasiDokumen = in_array($permohonan->status, ['Diajukan', 'Perlu Perbaikan'], true);

    $badgeStatusSolid = match ($permohonan->status) {
        'Diajukan' => 'bg-amber-500 text-white',
        'Perlu Perbaikan' => 'bg-orange-600 text-white',
        'Diverifikasi', 'Diproses' => 'bg-blue-600 text-white',
        'Menunggu Persetujuan Lurah' => 'bg-indigo-600 text-white',
        'Disetujui', 'Selesai' => 'bg-emerald-600 text-white',
        'Ditolak' => 'bg-rose-600 text-white',
        default => 'bg-slate-600 text-white',
    };

    $badgeRtRwSolid = match ($permohonan->rekomendasi_rt_rw) {
        'Menunggu', 'Menunggu Verifikasi RT', 'Menunggu Verifikasi RW' => 'bg-amber-500 text-white',
        'Disetujui', 'Disetujui RT & RW' => 'bg-emerald-600 text-white',
        'Catatan Khusus' => 'bg-orange-600 text-white',
        'Ditolak RT/RW' => 'bg-rose-600 text-white',
        default => 'bg-slate-600 text-white',
    };

    $cleanHp = $permohonan->pemohon->no_hp
        ? preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $permohonan->pemohon->no_hp))
        : null;
@endphp

<div class="max-w-5xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-3">
        <div class="min-w-0">
            <nav class="flex flex-wrap items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('petugas.permohonan.index') }}" class="hover:text-[#0a2647] transition-colors">Verifikasi Permohonan</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold font-mono">{{ $permohonan->nomor_tiket }}</span>
            </nav>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">
                    {{ $permohonan->jenisLayanan->nama_layanan ?? 'Pelayanan Surat' }}
                </h1>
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
            @if(in_array($permohonan->status, ['Disetujui', 'Diproses', 'Selesai']))
                <a href="{{ route('surat.cetak-resmi', $permohonan->nomor_tiket) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#b58942] hover:bg-[#9e7636] text-white font-bold text-xs shadow-2xs transition-colors">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Cetak Surat</span>
                </a>
            @endif

            {{-- Tombol Modal Riwayat Aktivitas --}}
            <button type="button"
                    id="btn-open-riwayat"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors cursor-pointer"
                    title="Lihat log riwayat verifikasi dan status">
                <svg class="w-4 h-4 text-[#0a2647] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Riwayat Aktivitas</span>
                <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-bold leading-none">{{ $permohonan->riwayatStatus->count() }}</span>
            </button>

            <a href="{{ route('surat.tanda-terima', $permohonan->nomor_tiket) }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                <svg class="w-4 h-4 text-[#0a2647] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Tanda Terima</span>
            </a>

            <a href="{{ route('petugas.permohonan.index') }}"
               class="inline-flex items-center px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                Kembali
            </a>
        </div>
    </div>

    {{-- Strip Pengingat Pengantar RT/RW (Hanya Jika Belum Tuntas) --}}
    @if(!$permohonan->pengantarRtRwSelesai() && !in_array($permohonan->status, ['Selesai', 'Ditolak'], true))
        <div class="p-4 rounded-xl bg-[#fff3cd] border border-[#f5d982] text-xs text-amber-950 leading-relaxed">
            <strong>Menunggu Pengantar RT/RW ({{ $permohonan->label_pengantar_wilayah }}):</strong> Berkas sudah dapat diperiksa, namun verifikasi lanjut menunggu pengesahan RT/RW. Sementara ini petugas hanya dapat mengembalikan berkas untuk perbaikan atau menolak.
        </div>
    @endif

    {{-- Strip Arsip Surat Resmi (Hanya Jika Sudah Selesai) --}}
    @if($permohonan->status === 'Selesai' && $permohonan->arsipSurat)
        <div class="bg-white rounded-2xl border border-emerald-200 shadow-xs p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
            <div>
                <span class="text-[11px] text-slate-500 block">Nomor Surat Resmi</span>
                <span class="font-mono font-bold text-[#0a2647] mt-0.5 block">{{ $permohonan->arsipSurat->nomor_surat_resmi }}</span>
            </div>
            <div>
                <span class="text-[11px] text-slate-500 block">Kode Verifikasi QR</span>
                <span class="font-mono font-bold text-emerald-700 mt-0.5 block">{{ $permohonan->arsipSurat->kode_verifikasi }}</span>
            </div>
            <div>
                <span class="text-[11px] text-slate-500 block">Penandatangan Surat</span>
                <span class="font-semibold text-slate-800 mt-0.5 block">{{ $permohonan->arsipSurat->pejabat_penandatangan ?? '-' }}</span>
            </div>
        </div>
    @endif

    {{-- ========== 1. IDENTITAS PEMOHON & KEPERLUAN ========== --}}
    <section class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">
        <div class="pb-3.5 border-b border-slate-200/80">
            <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Data Pemohon</p>
            <h2 class="text-sm sm:text-base font-extrabold text-[#0a2647] mt-0.5">Identitas Pemohon &amp; Keperluan</h2>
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
                <dt class="text-[11px] text-slate-500">Nomor HP / WhatsApp</dt>
                <dd class="flex flex-wrap items-center gap-2 text-slate-800 font-medium mt-0.5">
                    <span>{{ $permohonan->pemohon->no_hp ?? '-' }}</span>
                    @if($cleanHp)
                        <a href="https://wa.me/{{ $cleanHp }}?text={{ urlencode('Halo Bpk/Ibu ' . ($permohonan->pemohon->name ?? '') . ', kami dari Kelurahan Poris Jaya mengenai permohonan surat nomor tiket ' . $permohonan->nomor_tiket) }}"
                           target="_blank" rel="noopener"
                           title="Hubungi pemohon melalui WhatsApp"
                           class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 hover:text-emerald-800 hover:underline transition-colors shrink-0">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            <span>WhatsApp</span>
                        </a>
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-[11px] text-slate-500">Email</dt>
                <dd class="text-slate-700 mt-0.5 truncate">{{ $permohonan->pemohon->email ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-[11px] text-slate-500">Wilayah Domisili</dt>
                <dd class="text-slate-700 mt-0.5">RT {{ $permohonan->pemohon->rt ?? '-' }} / RW {{ $permohonan->pemohon->rw ?? '-' }}, Kel. Poris Jaya</dd>
            </div>
            <div>
                <dt class="text-[11px] text-slate-500">Alamat Domisili</dt>
                <dd class="text-slate-700 mt-0.5 leading-relaxed">{{ $permohonan->pemohon->alamat ?? '-' }}</dd>
            </div>
            <div class="sm:col-span-2 lg:col-span-3 pt-1">
                <dt class="text-[11px] text-slate-500">Keperluan Pengajuan</dt>
                <dd class="text-slate-800 mt-1 leading-relaxed p-3 rounded-lg bg-white border border-slate-300">
                    {{ $permohonan->catatan_pemohon ?: 'Tidak ada catatan atau keperluan khusus yang dicantumkan pemohon.' }}
                </dd>
            </div>
        </dl>

        @if(($permohonan->rekomendasi_rt_rw && $permohonan->rekomendasi_rt_rw !== 'Tidak Diperlukan') || $permohonan->catatan_rt_rw)
            <div class="pt-3 border-t border-slate-100">
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-bold text-[#0a2647]">Pengantar Berjenjang RT / RW</span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold leading-none {{ $badgeRtRwSolid }}">
                            {{ $permohonan->label_pengantar_wilayah }}
                        </span>
                    </div>
                    @if($permohonan->catatan_rt_rw)
                        <p class="text-xs text-slate-700 leading-relaxed bg-white p-2.5 rounded-lg border border-slate-200">
                            "{{ $permohonan->catatan_rt_rw }}"
                        </p>
                    @endif
                    @if($permohonan->verifikatorRtRw)
                        <p class="text-[11px] text-slate-500">
                            Dikonfirmasi oleh <strong class="text-slate-700">{{ $permohonan->verifikatorRtRw->name }}</strong>
                            @if($permohonan->tanggal_rekomendasi_rt_rw)
                                &middot; {{ $permohonan->tanggal_rekomendasi_rt_rw->translatedFormat('d M Y, H:i') }} WIB
                            @endif
                        </p>
                    @endif
                </div>
            </div>
        @endif
    </section>

    {{-- ========== 2. PEMERIKSAAN BERKAS PERSYARATAN ========== --}}
    <section class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3 border-b border-slate-100 gap-2">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Verifikasi Dokumen</p>
                <h2 class="text-base font-extrabold text-[#0a2647] mt-0.5">Berkas Persyaratan Pemohon</h2>
                <p class="text-xs text-slate-500 mt-0.5">Buka tiap dokumen untuk memeriksa kejelasan dan kesesuaian data sebelum memberi status validasi.</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-md text-xs font-bold shrink-0 self-start sm:self-center {{ $allValid ? 'bg-emerald-600 text-white' : 'bg-[#0a2647] text-white' }}">
                {{ $validDok }} / {{ $totalDok }} Valid
            </span>
        </div>

        @if(!$allValid && $bolehValidasiDokumen)
            <div class="p-3.5 rounded-xl bg-[#fff3cd] border border-[#f5d982] text-xs text-amber-950 leading-relaxed">
                <strong>Panduan Pemeriksaan:</strong> Buka setiap dokumen, lalu pilih <strong>Tandai Valid</strong> jika sesuai atau <strong>Tidak Valid</strong> dengan catatan alasan jika dokumen buram/keliru.
            </div>
        @elseif($allValid && $bolehValidasiDokumen)
            <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 leading-relaxed">
                <strong>Seluruh berkas telah dinyatakan Valid.</strong> Silakan lanjutkan pembaruan status ke <strong>Diverifikasi</strong> pada bagian Tindak Lanjut di bawah.
            </div>
        @endif

        <div class="space-y-3">
            @forelse($permohonan->dokumen as $dok)
                @php
                    $ext = strtolower(pathinfo($dok->nama_file_asli ?? '', PATHINFO_EXTENSION));
                    $isPdf = $ext === 'pdf' || str_contains(strtolower($dok->tipe_mime ?? ''), 'pdf');
                    $badgeDok = match($dok->status_validasi) {
                        'Valid'       => ['bg-emerald-600 text-white', 'Valid'],
                        'Tidak Valid' => ['bg-rose-600 text-white', 'Tidak Valid'],
                        default       => ['bg-amber-500 text-white', 'Belum Diperiksa'],
                    };
                @endphp
                <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3.5 min-w-0 flex-1">
                            {{-- Ikon Dokumen File (Seragam dengan Halaman Warga) --}}
                            <div class="w-9 h-11 shrink-0 {{ $isPdf ? 'text-[#0a2647]' : 'text-[#144272]' }}">
                                <svg class="w-full h-full" viewBox="0 0 48 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M12 2H40C43.3137 2 46 4.68629 46 8V48C46 51.3137 43.3137 54 40 54H8C4.68629 54 2 51.3137 2 48V14L12 2Z" fill="#FFFFFF" stroke="currentColor" stroke-width="2.4"/>
                                    <path d="M2 14L12 2H40C43.3137 2 46 4.68629 46 8V19H2V14Z" fill="currentColor"/>
                                    <path d="M12 2V11C12 12.6569 10.6569 14 9 14H2L12 2Z" fill="#CBD5E1"/>
                                    <path d="M13 30H35M13 38H35M13 45H25" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/>
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1 space-y-0.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">
                                        {{ $dok->syarat->nama_syarat ?? 'Persyaratan Surat' }}
                                    </h3>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold leading-none {{ $badgeDok[0] }}">
                                        {{ $badgeDok[1] }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 font-mono truncate">
                                    {{ $dok->nama_file_asli }} &middot; {{ round(($dok->ukuran_file ?? 0) / 1024, 1) }} KB &middot; {{ strtoupper($ext ?: 'FILE') }}
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <a href="{{ route('berkas.permohonan', $dok->id) }}" target="_blank"
                               class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                                Lihat
                            </a>

                            @if($bolehValidasiDokumen)
                                <form method="POST" action="{{ route('petugas.permohonan.dokumen.validasi', $dok->id) }}" class="inline">
                                    @csrf
                                    <input type="hidden" name="status_validasi" value="Valid">
                                    <button type="submit"
                                            class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg text-xs font-bold transition-colors cursor-pointer {{ $dok->status_validasi === 'Valid' ? 'bg-emerald-600 text-white' : 'border border-emerald-300 bg-white hover:bg-emerald-600 hover:text-white hover:border-emerald-600 text-emerald-700' }}">
                                        {{ $dok->status_validasi === 'Valid' ? 'Valid' : 'Tandai Valid' }}
                                    </button>
                                </form>

                                <button type="button"
                                        onclick="document.getElementById('form-invalid-{{ $dok->id }}').classList.toggle('hidden')"
                                        class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg text-xs font-bold transition-colors cursor-pointer {{ $dok->status_validasi === 'Tidak Valid' ? 'bg-rose-600 text-white' : 'border border-rose-300 bg-white hover:bg-rose-600 hover:text-white hover:border-rose-600 text-rose-700' }}">
                                    Tidak Valid
                                </button>
                            @endif
                        </div>
                    </div>

                    @if($dok->status_validasi === 'Tidak Valid' && $dok->catatan_validasi)
                        <div class="p-3 rounded-lg bg-rose-50 border border-rose-200 text-xs text-rose-900">
                            <span class="font-bold text-[10px] uppercase tracking-wider text-rose-700 block mb-0.5">Catatan Perbaikan</span>
                            <p class="leading-relaxed">{{ $dok->catatan_validasi }}</p>
                        </div>
                    @endif

                    @if($bolehValidasiDokumen)
                        <div id="form-invalid-{{ $dok->id }}" class="hidden pt-1">
                            <form method="POST" action="{{ route('petugas.permohonan.dokumen.validasi', $dok->id) }}"
                                  class="p-3.5 rounded-xl bg-slate-50 border border-rose-200 space-y-2.5">
                                @csrf
                                <input type="hidden" name="status_validasi" value="Tidak Valid">
                                <label for="catatan-invalid-{{ $dok->id }}" class="block text-xs font-bold text-slate-800">
                                    Alasan Dokumen Tidak Valid <span class="text-rose-600">*</span>
                                </label>
                                <textarea id="catatan-invalid-{{ $dok->id }}"
                                          name="catatan_validasi"
                                          rows="2"
                                          required
                                          placeholder="Contoh: Foto dokumen buram atau terpotong, mohon unggah ulang dengan pencahayaan jelas."
                                          class="w-full p-2.5 bg-white border border-slate-300 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647]">{{ $dok->catatan_validasi }}</textarea>
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button"
                                            onclick="document.getElementById('form-invalid-{{ $dok->id }}').classList.add('hidden')"
                                            class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors cursor-pointer">
                                        Batal
                                    </button>
                                    <button type="submit"
                                            class="px-3.5 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs transition-colors cursor-pointer">
                                        Simpan Tidak Valid
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-8 text-center text-xs text-slate-500 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                    Tidak ada berkas persyaratan yang terlampir pada permohonan ini.
                </div>
            @endforelse
        </div>
    </section>

    {{-- ========== 3. TINDAK LANJUT & KEPUTUSAN VERIFIKATOR ========== --}}
    <section class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">
        <div class="pb-3 border-b border-slate-100">
            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Keputusan Verifikator</p>
            <h2 class="text-base font-extrabold text-[#0a2647] mt-0.5">Tindak Lanjut Permohonan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Tetapkan langkah berikutnya setelah seluruh berkas persyaratan selesai diperiksa.</p>
        </div>

        @if(!empty($statusTujuan))
            <form method="POST"
                  action="{{ route('petugas.permohonan.status.update', $permohonan->nomor_tiket) }}"
                  data-confirm-title="Konfirmasi Perubahan Status"
                  data-confirm-message="Apakah Anda yakin ingin memperbarui status permohonan {{ $permohonan->nomor_tiket }}?"
                  class="space-y-5">
                @csrf
                @method('PUT')

                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-800">
                        Pilih Status Tujuan <span class="text-rose-600">*</span>
                    </label>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @foreach($statusTujuan as $targetStatus)
                            @php
                                $isDisabled = false;
                                $note = '';

                                if ($targetStatus === 'Diverifikasi' && !$allValid) {
                                    $isDisabled = true;
                                    $note = 'Semua berkas harus Valid dulu.';
                                } elseif ($targetStatus === 'Perlu Perbaikan' && $invalidDok === 0) {
                                    $isDisabled = true;
                                    $note = 'Tandai minimal 1 berkas Tidak Valid.';
                                }
                            @endphp

                            <label class="relative flex flex-col justify-between p-3.5 rounded-xl border transition-colors {{ $isDisabled ? 'opacity-55 cursor-not-allowed bg-slate-50 border-slate-200' : 'cursor-pointer bg-white border-slate-300 hover:border-[#0a2647] has-[:checked]:border-[#0a2647] has-[:checked]:bg-slate-50' }}">
                                <div class="flex items-center gap-2.5">
                                    <input type="radio"
                                           name="status"
                                           value="{{ $targetStatus }}"
                                           {{ $isDisabled ? 'disabled' : '' }}
                                           @checked(old('status') === $targetStatus)
                                           class="accent-[#0a2647] w-4 h-4 shrink-0">
                                    <span class="font-bold text-xs text-slate-900">{{ $targetStatus }}</span>
                                </div>
                                @if($note)
                                    <span class="text-[11px] text-rose-600 mt-1.5 pl-6 block leading-snug">{{ $note }}</span>
                                @endif
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label for="catatan_petugas" class="block text-xs font-bold text-slate-800">
                        Catatan Petugas
                    </label>
                    <textarea id="catatan_petugas"
                              name="catatan_petugas"
                              rows="3"
                              placeholder="Tuliskan catatan pemeriksaan, informasi pengambilan surat, atau alasan perbaikan/penolakan..."
                              class="w-full p-3 bg-white border border-slate-300 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] leading-relaxed">{{ old('catatan_petugas') }}</textarea>
                    <p class="text-[11px] text-slate-500">
                        Wajib diisi apabila memilih status <strong>Perlu Perbaikan</strong> atau <strong>Ditolak</strong>.
                    </p>
                </div>

                <div class="flex justify-end pt-1">
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs shadow-2xs transition-colors cursor-pointer">
                        Simpan
                    </button>
                </div>
            </form>
        @elseif($permohonan->status === 'Menunggu Persetujuan Lurah')
            <div class="flex items-start gap-3 p-4 rounded-xl bg-indigo-50 border border-indigo-200">
                <span class="w-9 h-9 rounded-lg bg-indigo-600 text-white flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
                <div class="space-y-0.5">
                    <h3 class="text-xs font-extrabold text-indigo-950">Menunggu Persetujuan Lurah</h3>
                    <p class="text-xs text-indigo-900/90 leading-relaxed">
                        Berkas telah diverifikasi dan diteruskan ke meja Lurah Poris Jaya untuk persetujuan. Proses penerbitan surat dapat dilanjutkan setelah Lurah menyetujui.
                    </p>
                </div>
            </div>
        @else
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200">
                <div class="space-y-0.5">
                    <h3 class="text-xs font-extrabold text-slate-900">Permohonan Berstatus {{ $permohonan->status }}</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Tahapan pemeriksaan telah selesai dan tidak memerlukan pembaruan status lebih lanjut.
                    </p>
                </div>
                @if($permohonan->status === 'Selesai' && $permohonan->arsipSurat)
                    <a href="{{ route('surat.cetak-resmi', $permohonan->nomor_tiket) }}" target="_blank"
                       class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#b58942] hover:bg-[#9e7636] text-white font-bold text-xs transition-colors shrink-0">
                        Cetak Surat
                    </a>
                @endif
            </div>
        @endif
    </section>

</div>

{{-- ========== MODAL POP-UP RIWAYAT AKTIVITAS ========== --}}
<div id="modal-riwayat-aktivitas"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-riwayat-title"
     class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50 backdrop-blur-[1px]">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-xl max-h-[82vh] flex flex-col overflow-hidden">
        {{-- Header Modal --}}
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3 shrink-0">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Jejak Aktivitas</p>
                <h3 id="modal-riwayat-title" class="text-sm sm:text-base font-extrabold text-[#0a2647] mt-0.5">
                    Riwayat Verifikasi &amp; Status
                </h3>
            </div>
            <button type="button"
                    id="btn-close-riwayat"
                    aria-label="Tutup riwayat aktivitas"
                    class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Isi Modal (Scrollable) --}}
        <div class="p-5 overflow-y-auto flex-1">
            @if($permohonan->riwayatStatus->isNotEmpty())
                <div class="relative pl-6 space-y-4 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                    @foreach($permohonan->riwayatStatus as $log)
                        <div class="relative space-y-1.5">
                            <span class="absolute -left-[22px] top-1.5 w-3 h-3 rounded-full bg-[#0a2647] ring-4 ring-white"></span>
                            <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs">
                                <span class="font-bold text-[#0a2647]">{{ $log->status_baru }}</span>
                                @if($log->status_sebelumnya)
                                    <span class="text-slate-400 text-[11px]">dari {{ $log->status_sebelumnya }}</span>
                                @endif
                            </div>
                            <p class="text-[11px] text-slate-500">
                                {{ $log->created_at->translatedFormat('d M Y, H:i') }} WIB
                                @if($log->user)
                                    &middot; <strong class="text-slate-700">{{ $log->user->name }}</strong>
                                @endif
                            </p>
                            <p class="text-xs text-slate-600 leading-relaxed bg-slate-50 p-3 rounded-xl border border-slate-200/80">
                                {{ $log->keterangan }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-500 text-center py-8">Belum ada catatan riwayat perubahan status.</p>
            @endif
        </div>

        {{-- Footer Modal --}}
        <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/70 flex justify-end shrink-0">
            <button type="button"
                    id="btn-tutup-riwayat"
                    class="px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 font-semibold text-xs transition-colors cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('modal-riwayat-aktivitas');
        const openBtn = document.getElementById('btn-open-riwayat');
        const closeBtn = document.getElementById('btn-close-riwayat');
        const tutupBtn = document.getElementById('btn-tutup-riwayat');

        function openModal() {
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeModal() {
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        openBtn?.addEventListener('click', openModal);
        closeBtn?.addEventListener('click', closeModal);
        tutupBtn?.addEventListener('click', closeModal);

        modal?.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });
    });
</script>
@endsection
