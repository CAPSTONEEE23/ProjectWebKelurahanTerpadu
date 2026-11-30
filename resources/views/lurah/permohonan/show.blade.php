@extends('layouts.lurah', ['title' => 'Pengesahan Berkas'])

@section('content')
@php
    $badgeStatusSolid = match ($permohonan->status) {
        'Diajukan' => 'bg-amber-500 text-white',
        'Perlu Perbaikan' => 'bg-orange-600 text-white',
        'Diverifikasi', 'Diproses' => 'bg-blue-600 text-white',
        'Menunggu Persetujuan Lurah' => 'bg-indigo-600 text-white',
        'Disetujui', 'Selesai' => 'bg-emerald-600 text-white',
        'Ditolak' => 'bg-rose-600 text-white',
        default => 'bg-slate-600 text-white',
    };
@endphp

<div class="max-w-5xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-3">
        <div class="min-w-0">
            <nav class="flex flex-wrap items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('lurah.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('lurah.permohonan.index') }}" class="hover:text-[#0a2647] transition-colors">Persetujuan Surat</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold font-mono">{{ $permohonan->nomor_tiket }}</span>
            </nav>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">
                    {{ $permohonan->jenisLayanan->nama_layanan ?? 'Pengesahan Berkas' }}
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

            <button type="button"
                    id="btn-open-riwayat"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors cursor-pointer">
                <svg class="w-4 h-4 text-[#0a2647] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Riwayat Aktivitas</span>
                <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-bold leading-none">{{ $permohonan->riwayatStatus->count() }}</span>
            </button>

            <a href="{{ route('lurah.permohonan.index') }}"
               class="inline-flex items-center px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                Kembali
            </a>
        </div>
    </div>

    {{-- Strip Arsip Surat Resmi Jika Sudah Selesai --}}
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

    {{-- ========== 1. DATA WARGA PEMOHON & KEPERLUAN ========== --}}
    <section class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">
        <div class="pb-3.5 border-b border-slate-200/80">
            <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Data Pemohon</p>
            <h2 class="text-sm sm:text-base font-extrabold text-[#0a2647] mt-0.5">Identitas Warga Pemohon &amp; Keperluan</h2>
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
                <dt class="text-[11px] text-slate-500">Wilayah RT / RW</dt>
                <dd class="text-slate-700 mt-0.5">RT {{ $permohonan->pemohon->rt ?? '-' }} / RW {{ $permohonan->pemohon->rw ?? '-' }}, Kel. Poris Jaya</dd>
            </div>
            <div>
                <dt class="text-[11px] text-slate-500">Petugas Verifikator</dt>
                <dd class="font-semibold text-[#0a2647] mt-0.5">{{ $permohonan->petugas->name ?? 'Telah Diverifikasi Loket' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-[11px] text-slate-500">Alamat Domisili</dt>
                <dd class="text-slate-700 mt-0.5 leading-relaxed">{{ $permohonan->pemohon->alamat ?? '-' }}</dd>
            </div>
            @if($permohonan->catatan_pemohon)
                <div class="sm:col-span-2 lg:col-span-3 pt-1">
                    <dt class="text-[11px] text-slate-500">Keperluan Pengajuan</dt>
                    <dd class="text-slate-800 mt-1 leading-relaxed p-3 rounded-lg bg-white border border-slate-300">{{ $permohonan->catatan_pemohon }}</dd>
                </div>
            @endif
        </dl>

        @if($permohonan->catatan_petugas || $permohonan->catatan_rt_rw)
            <div class="pt-3 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                @if($permohonan->catatan_rt_rw)
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#b58942] block">Catatan Pengantar RT/RW</span>
                        <p class="text-slate-700 leading-relaxed">{{ $permohonan->catatan_rt_rw }}</p>
                    </div>
                @endif
                @if($permohonan->catatan_petugas)
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#b58942] block">Catatan Verifikasi Petugas</span>
                        <p class="text-slate-700 leading-relaxed">{{ $permohonan->catatan_petugas }}</p>
                    </div>
                @endif
            </div>
        @endif
    </section>

    {{-- ========== 2. LAMPIRAN BERKAS PERSYARATAN ========== --}}
    <section class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 gap-2">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Dokumen Terverifikasi</p>
                <h2 class="text-sm sm:text-base font-extrabold text-[#0a2647] mt-0.5">Lampiran Berkas Persyaratan</h2>
            </div>
            <span class="text-xs font-semibold text-slate-500">{{ $permohonan->dokumen->count() }} berkas</span>
        </div>

        <div class="space-y-3">
            @forelse($permohonan->dokumen as $dok)
                @php
                    $ext = strtoupper(pathinfo((string) $dok->nama_file_asli, PATHINFO_EXTENSION) ?: 'FILE');
                    $badgeDok = match($dok->status_validasi) {
                        'Valid'       => ['bg-emerald-600 text-white', 'Valid'],
                        'Tidak Valid' => ['bg-rose-600 text-white', 'Tidak Valid'],
                        default       => ['bg-amber-500 text-white', 'Belum Diperiksa'],
                    };
                @endphp
                <div class="p-4 rounded-xl border border-slate-200 bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-9 h-11 shrink-0 text-[#0a2647]">
                            <svg class="w-full h-full" viewBox="0 0 48 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M12 2H40C43.3137 2 46 4.68629 46 8V48C46 51.3137 43.3137 54 40 54H8C4.68629 54 2 51.3137 2 48V14L12 2Z" fill="#FFFFFF" stroke="currentColor" stroke-width="2.4"/>
                                <path d="M2 14L12 2H40C43.3137 2 46 4.68629 46 8V19H2V14Z" fill="currentColor"/>
                                <path d="M12 2V11C12 12.6569 10.6569 14 9 14H2L12 2Z" fill="#CBD5E1"/>
                                <path d="M13 30H35M13 38H35M13 45H25" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-bold text-slate-900">{{ $dok->syarat->nama_syarat ?? 'Dokumen Lampiran' }}</p>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold leading-none {{ $badgeDok[0] }}">
                                    {{ $badgeDok[1] }}
                                </span>
                            </div>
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

    {{-- ========== 3. KEPUTUSAN OTORISASI LURAH ========== --}}
    <section class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">
        <div class="pb-3.5 border-b border-slate-200/80">
            <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Otorisasi Pimpinan</p>
            <h2 class="text-sm sm:text-base font-extrabold text-[#0a2647] mt-0.5">Keputusan Lurah Poris Jaya</h2>
        </div>

        @if($permohonan->status === 'Menunggu Persetujuan Lurah')
            <form action="{{ route('lurah.permohonan.keputusan', $permohonan->nomor_tiket) }}"
                  method="POST"
                  data-confirm-title="Konfirmasi Keputusan Lurah"
                  data-confirm-message="Apakah Anda yakin ingin menyimpan keputusan otorisasi untuk berkas {{ $permohonan->nomor_tiket }}?"
                  class="space-y-5 text-xs">
                @csrf
                @method('PUT')

                <div class="space-y-2">
                    <label class="block font-bold text-slate-800">
                        Pilih Keputusan <span class="text-rose-600">*</span>
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="flex items-start gap-2.5 p-3.5 rounded-xl border border-slate-300 bg-white hover:border-[#0a2647] cursor-pointer transition-colors has-[:checked]:border-[#0a2647] has-[:checked]:bg-slate-50">
                            <input type="radio" name="keputusan" value="Disetujui" @checked(old('keputusan', 'Disetujui') === 'Disetujui')
                                   class="mt-0.5 accent-[#0a2647] w-4 h-4 shrink-0">
                            <div>
                                <span class="font-bold text-slate-900 block">Setujui &amp; Sahkan Permohonan</span>
                                <span class="text-[11px] text-slate-500 leading-snug block mt-0.5">
                                    Memberikan persetujuan Lurah agar surat diterbitkan dan diserahkan oleh petugas loket.
                                </span>
                            </div>
                        </label>

                        <label class="flex items-start gap-2.5 p-3.5 rounded-xl border border-slate-300 bg-white hover:border-[#0a2647] cursor-pointer transition-colors has-[:checked]:border-[#0a2647] has-[:checked]:bg-slate-50">
                            <input type="radio" name="keputusan" value="Ditolak" @checked(old('keputusan') === 'Ditolak')
                                   class="mt-0.5 accent-[#0a2647] w-4 h-4 shrink-0">
                            <div>
                                <span class="font-bold text-slate-900 block">Tolak Permohonan</span>
                                <span class="text-[11px] text-slate-500 leading-snug block mt-0.5">
                                    Menolak penerbitan surat apabila terdapat ketidaksesuaian substansi atau kewenangan.
                                </span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label for="catatan_lurah" class="block font-bold text-slate-800">
                        Catatan / Disposisi Lurah
                    </label>
                    <textarea id="catatan_lurah"
                              name="catatan_lurah"
                              rows="3"
                              placeholder="Tambahkan arahan disposisi untuk petugas atau alasan penolakan apabila berkas ditolak..."
                              class="w-full p-3 bg-white border border-slate-300 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] leading-relaxed">{{ old('catatan_lurah') }}</textarea>
                    <p class="text-[11px] text-slate-500">Wajib diisi apabila memilih <strong>Tolak Permohonan</strong>.</p>
                    @error('catatan_lurah')
                        <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end pt-1">
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs shadow-2xs transition-colors cursor-pointer">
                        Simpan
                    </button>
                </div>
            </form>
        @else
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2 text-xs">
                <h3 class="font-extrabold text-slate-900">Permohonan Berstatus {{ $permohonan->status }}</h3>
                <p class="text-slate-600 leading-relaxed">
                    @if(in_array($permohonan->status, ['Diajukan', 'Perlu Perbaikan', 'Diverifikasi'], true))
                        Berkas masih dalam tahap pemeriksaan kelengkapan dokumen di loket petugas pelayanan.
                    @else
                        Keputusan otorisasi untuk berkas ini sudah tercatat di dalam sistem dan tidak memerlukan tindakan lanjutan.
                    @endif
                </p>
                @if($permohonan->catatan_lurah)
                    <div class="pt-2 border-t border-slate-200">
                        <span class="text-[11px] font-bold text-slate-500 block">Catatan / Disposisi Lurah:</span>
                        <p class="text-slate-800 mt-0.5">{{ $permohonan->catatan_lurah }}</p>
                    </div>
                @endif
            </div>
        @endif
    </section>

</div>

{{-- ========== MODAL POP-UP RIWAYAT AKTIVITAS ========== --}}
<div id="modal-riwayat-lurah"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-riwayat-title"
     class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50 backdrop-blur-[1px]">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-xl max-h-[82vh] flex flex-col overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3 shrink-0">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Jejak Aktivitas</p>
                <h3 id="modal-riwayat-title" class="text-sm sm:text-base font-extrabold text-[#0a2647] mt-0.5">
                    Riwayat Tahapan Pelayanan
                </h3>
            </div>
            <button type="button" id="btn-close-riwayat" aria-label="Tutup" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="p-5 overflow-y-auto flex-1">
            @if($permohonan->riwayatStatus->isNotEmpty())
                <div class="relative pl-6 space-y-4 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                    @foreach($permohonan->riwayatStatus as $log)
                        <div class="relative space-y-1.5">
                            <span class="absolute -left-[22px] top-1.5 w-3 h-3 rounded-full bg-[#0a2647] ring-4 ring-white"></span>
                            <div class="flex flex-wrap items-center gap-x-2 text-xs">
                                <span class="font-bold text-[#0a2647]">{{ $log->status_baru }}</span>
                                <span class="text-slate-400 text-[11px]">{{ $log->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                @if($log->user)
                                    <span class="text-slate-700 font-semibold text-[11px]">&middot; {{ $log->user->name }}</span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed bg-slate-50 p-3 rounded-xl border border-slate-200/80">{{ $log->keterangan }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-500 text-center py-8">Belum ada catatan riwayat perubahan status.</p>
            @endif
        </div>

        <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/70 flex justify-end shrink-0">
            <button type="button" id="btn-tutup-riwayat" class="px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 font-semibold text-xs transition-colors cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('modal-riwayat-lurah');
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
            if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) closeModal();
        });
    });
</script>
@endsection
