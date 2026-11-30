@extends('layouts.petugas', ['title' => 'Penanganan Pengaduan'])

@if($pengaduan->latitude && $pengaduan->longitude)
    @push('styles')
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
    <style>
        #detail-map { z-index: 1; }
    </style>
    @endpush
@endif

@section('content')
@php
    $badgeStatusSolid = function (string $st): string {
        return match ($st) {
            'Diajukan' => 'bg-amber-500 text-white',
            'Diverifikasi' => 'bg-blue-600 text-white',
            'Ditindaklanjuti' => 'bg-indigo-600 text-white',
            'Diteruskan ke Instansi Terkait' => 'bg-orange-600 text-white',
            'Selesai' => 'bg-emerald-600 text-white',
            'Ditolak' => 'bg-rose-600 text-white',
            default => 'bg-slate-600 text-white',
        };
    };

    $cleanHp = !empty($pengaduan->pelapor->no_hp)
        ? preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $pengaduan->pelapor->no_hp))
        : null;

    $hasMap = $pengaduan->latitude && $pengaduan->longitude;
    $hasFoto = !empty($pengaduan->foto_lampiran);
@endphp

<div class="max-w-5xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-3">
        <div class="min-w-0">
            <nav class="flex flex-wrap items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('petugas.pengaduan.index') }}" class="hover:text-[#0a2647] transition-colors">Tindak Lanjut Pengaduan</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold font-mono">{{ $pengaduan->nomor_pengaduan }}</span>
            </nav>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">
                    {{ $pengaduan->judul_pengaduan }}
                </h1>
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold leading-none shadow-2xs {{ $badgeStatusSolid($pengaduan->status) }}">
                    {{ $pengaduan->status }}
                </span>
                @if($pengaduan->is_anonim)
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold leading-none bg-slate-700 text-white">
                        Anonim
                    </span>
                @endif
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Nomor Aduan <strong class="font-mono text-slate-700">{{ $pengaduan->nomor_pengaduan }}</strong> &middot;
                Dilaporkan {{ $pengaduan->created_at->translatedFormat('d F Y, H:i') }} WIB
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <button type="button"
                    id="btn-open-riwayat"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors cursor-pointer"
                    title="Lihat log riwayat penanganan">
                <svg class="w-4 h-4 text-[#0a2647] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Riwayat Penanganan</span>
                <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-bold leading-none">{{ $pengaduan->tindakLanjut->count() }}</span>
            </button>

            <a href="{{ route('petugas.pengaduan.index') }}"
               class="inline-flex items-center px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                Kembali
            </a>
        </div>
    </div>

    {{-- ========== 1. IDENTITAS PELAPOR & RINCIAN PENGADUAN ========== --}}
    <section class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">
        <div class="pb-3.5 border-b border-slate-200/80">
            <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Informasi Laporan</p>
            <h2 class="text-sm sm:text-base font-extrabold text-[#0a2647] mt-0.5">Identitas Pelapor &amp; Detail Pengaduan</h2>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-4 text-xs">
            <div>
                <dt class="text-[11px] text-slate-500">Nama Pelapor</dt>
                <dd class="font-semibold text-slate-900 mt-0.5">
                    {{ $pengaduan->pelapor->name ?? 'Warga Poris Jaya' }}
                    @if($pengaduan->is_anonim)
                        <span class="text-[11px] font-normal text-slate-500">(Dirahasiakan ke publik)</span>
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-[11px] text-slate-500">NIK Pelapor</dt>
                <dd class="font-mono font-semibold text-[#0a2647] mt-0.5">{{ $pengaduan->pelapor->nik ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-[11px] text-slate-500">Nomor HP / WhatsApp</dt>
                <dd class="flex flex-wrap items-center gap-2 text-slate-800 font-medium mt-0.5">
                    <span>{{ $pengaduan->pelapor->no_hp ?? '-' }}</span>
                    @if($cleanHp)
                        <a href="https://wa.me/{{ $cleanHp }}?text={{ urlencode('Halo Bpk/Ibu ' . ($pengaduan->pelapor->name ?? 'Warga') . ', kami dari Kelurahan Poris Jaya mengenai laporan pengaduan nomor ' . $pengaduan->nomor_pengaduan . ' (' . $pengaduan->judul_pengaduan . ').') }}"
                           target="_blank" rel="noopener"
                           title="Hubungi pelapor melalui WhatsApp"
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
                <dt class="text-[11px] text-slate-500">Wilayah Domisili</dt>
                <dd class="text-slate-700 mt-0.5">RT {{ $pengaduan->pelapor->rt ?? '-' }} / RW {{ $pengaduan->pelapor->rw ?? '-' }}, Kel. Poris Jaya</dd>
            </div>
            <div>
                <dt class="text-[11px] text-slate-500">Kategori Masalah</dt>
                <dd class="font-semibold text-slate-800 mt-0.5">{{ $pengaduan->kategori }}</dd>
            </div>
            <div>
                <dt class="text-[11px] text-slate-500">Lokasi Kejadian</dt>
                <dd class="text-slate-800 mt-0.5 leading-relaxed">
                    <span>{{ $pengaduan->lokasi_kejadian }}</span>
                    @if($hasMap)
                        <a href="https://www.google.com/maps?q={{ $pengaduan->latitude }},{{ $pengaduan->longitude }}"
                           target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1 ml-1.5 text-[11px] font-semibold text-[#0a2647] hover:text-[#b58942] hover:underline">
                            <span>Buka Maps</span>
                        </a>
                    @else
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($pengaduan->lokasi_kejadian . ', Poris Jaya, Tangerang') }}"
                           target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1 ml-1.5 text-[11px] font-semibold text-[#0a2647] hover:text-[#b58942] hover:underline">
                            <span>Cari di Maps</span>
                        </a>
                    @endif
                </dd>
            </div>
            <div class="sm:col-span-2 lg:col-span-3 pt-1">
                <dt class="text-[11px] text-slate-500">Uraian Laporan</dt>
                <dd class="text-slate-800 mt-1 leading-relaxed p-3.5 rounded-lg bg-white border border-slate-300 whitespace-pre-line">{{ $pengaduan->isi_laporan }}</dd>
            </div>
        </dl>

        {{-- Bukti Foto & Peta Lokasi --}}
        <div class="pt-4 border-t border-slate-100 grid grid-cols-1 {{ ($hasFoto && $hasMap) ? 'lg:grid-cols-2' : '' }} gap-5">
            {{-- Lampiran Foto Pelapor --}}
            <div class="space-y-2">
                <p class="text-xs font-bold text-[#0a2647]">Foto Bukti dari Pelapor</p>
                @if($hasFoto)
                    <a href="{{ route('berkas.pengaduan', $pengaduan->nomor_pengaduan) }}" target="_blank"
                       class="block group relative rounded-xl border border-slate-200 overflow-hidden bg-slate-50">
                        <img src="{{ route('berkas.pengaduan', $pengaduan->nomor_pengaduan) }}" alt="Foto Bukti Pengaduan"
                             class="w-full h-60 object-contain bg-white group-hover:opacity-95 transition">
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 bg-slate-900/30 transition">
                            <span class="px-3 py-1.5 rounded-lg bg-white text-slate-800 font-semibold text-xs shadow">
                                Buka Resolusi Penuh
                            </span>
                        </div>
                    </a>
                @else
                    <div class="p-4 rounded-xl border border-dashed border-slate-200 bg-slate-50 text-xs text-slate-500">
                        Pelapor tidak menyertakan foto lampiran pada pengaduan ini.
                    </div>
                @endif
            </div>

            {{-- Peta Titik Kejadian (Jika Ada Koordinat) --}}
            @if($hasMap)
                <div class="space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-bold text-[#0a2647]">Titik Lokasi Kejadian</p>
                        <span class="text-[11px] font-mono text-slate-500">{{ $pengaduan->latitude }}, {{ $pengaduan->longitude }}</span>
                    </div>
                    <div id="detail-map" class="w-full h-60 rounded-xl border border-slate-300 overflow-hidden"></div>
                </div>
            @endif
        </div>
    </section>

    {{-- ========== 2. FORM TINDAK LANJUT & PEMBARUAN STATUS ========== --}}
    <section class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">
        <div class="pb-3.5 border-b border-slate-200/80">
            <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Tindak Lanjut Petugas</p>
            <h2 class="text-sm sm:text-base font-extrabold text-[#0a2647] mt-0.5">Penanganan Pengaduan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui status penanganan, tuliskan hasil tindak lanjut lapangan, dan lampirkan foto bukti bila tersedia.</p>
        </div>

        @if(empty($statusTujuan))
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
                <h3 class="text-xs font-extrabold text-slate-900">Pengaduan Berstatus {{ $pengaduan->status }}</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    @if($pengaduan->status === 'Selesai')
                        Laporan pengaduan ini telah tuntas ditangani dan ditutup. Tidak diperlukan tindak lanjut tambahan.
                    @else
                        Laporan pengaduan ini telah ditolak dan penanganan dihentikan.
                    @endif
                </p>
            </div>
        @else
            <form action="{{ route('petugas.pengaduan.tindak-lanjut', $pengaduan->nomor_pengaduan) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  data-confirm-title="Konfirmasi Tindak Lanjut"
                  data-confirm-message="Apakah Anda yakin ingin menyimpan catatan tindak lanjut dan memperbarui status pengaduan {{ $pengaduan->nomor_pengaduan }}?"
                  class="space-y-5">
                @csrf

                {{-- Pilihan Status Tujuan --}}
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-800">
                        Perbarui Status Pengaduan <span class="text-rose-600">*</span>
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($statusTujuan as $st)
                            @php
                                $descStatus = match($st) {
                                    'Diverifikasi' => 'Laporan valid dan masuk agenda penanganan.',
                                    'Ditindaklanjuti' => 'Petugas sedang/telah menangani di lapangan.',
                                    'Diteruskan ke Instansi Terkait' => 'Dikoordinasikan ke dinas teknis terkait.',
                                    'Selesai' => 'Permasalahan telah tuntas terselesaikan.',
                                    'Ditolak' => 'Laporan tidak valid atau di luar wewenang.',
                                    default => '',
                                };
                            @endphp
                            <label class="flex items-start gap-2.5 p-3.5 rounded-xl border border-slate-300 bg-white hover:border-[#0a2647] cursor-pointer transition-colors has-[:checked]:border-[#0a2647] has-[:checked]:bg-slate-50">
                                <input type="radio"
                                       name="status"
                                       value="{{ $st }}"
                                       class="mt-0.5 accent-[#0a2647] w-4 h-4 shrink-0"
                                       @checked(old('status') === $st || (count($statusTujuan) === 1 && $loop->first))
                                       required>
                                <div class="text-xs">
                                    <span class="font-bold text-slate-900 block">{{ $st }}</span>
                                    @if($descStatus)
                                        <span class="text-[11px] text-slate-500 block mt-0.5 leading-snug">{{ $descStatus }}</span>
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('status')
                        <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Ringkasan Tindakan --}}
                <div class="space-y-1.5">
                    <label for="tindakan" class="block text-xs font-bold text-slate-800">
                        Ringkasan Tindakan <span class="text-rose-600">*</span>
                    </label>
                    <input type="text"
                           id="tindakan"
                           name="tindakan"
                           value="{{ old('tindakan') }}"
                           required
                           placeholder="Contoh: Pengecekan saluran air RT 004 bersama tim lapangan"
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647]">
                    @error('tindakan')
                        <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Keterangan Rinci --}}
                <div class="space-y-1.5">
                    <label for="keterangan" class="block text-xs font-bold text-slate-800">
                        Uraian Hasil Penanganan <span class="text-rose-600">*</span>
                    </label>
                    <textarea id="keterangan"
                              name="keterangan"
                              rows="4"
                              required
                              placeholder="Jelaskan hasil pengecekan, tindakan yang dilakukan, atau koordinasi instansi terkait..."
                              class="w-full p-3 bg-white border border-slate-300 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] leading-relaxed">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Upload Foto Bukti Penanganan --}}
                <div class="space-y-1.5">
                    <label for="foto_bukti_tindak_lanjut" class="block text-xs font-bold text-slate-800">
                        Foto Bukti Penanganan <span class="font-normal text-slate-500">(Opsional, JPG/PNG maks. 3 MB)</span>
                    </label>
                    <label class="flex items-center gap-2.5 w-full px-3 py-2 rounded-xl bg-white border border-slate-300 hover:border-[#0a2647]/60 transition-colors cursor-pointer">
                        <span class="px-3 py-1 rounded-md bg-slate-200 hover:bg-[#0a2647] hover:text-white text-slate-800 text-xs font-semibold transition-colors shrink-0">
                            Pilih Foto
                        </span>
                        <span id="label-foto-bukti" class="text-xs text-slate-500 truncate">Belum ada berkas dipilih</span>
                        <input type="file"
                               id="foto_bukti_tindak_lanjut"
                               name="foto_bukti_tindak_lanjut"
                               accept="image/png,image/jpeg,image/jpg"
                               class="hidden">
                    </label>
                    @error('foto_bukti_tindak_lanjut')
                        <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end pt-1">
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs shadow-2xs transition-colors cursor-pointer">
                        Simpan
                    </button>
                </div>
            </form>
        @endif
    </section>

</div>

{{-- ========== MODAL POP-UP RIWAYAT PENANGANAN ========== --}}
<div id="modal-riwayat-pengaduan"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-riwayat-title"
     class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50 backdrop-blur-[1px]">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-2xl max-h-[84vh] flex flex-col overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3 shrink-0">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Jejak Penanganan</p>
                <h3 id="modal-riwayat-title" class="text-sm sm:text-base font-extrabold text-[#0a2647] mt-0.5">
                    Riwayat Tindak Lanjut Pengaduan
                </h3>
            </div>
            <button type="button"
                    id="btn-close-riwayat"
                    aria-label="Tutup riwayat penanganan"
                    class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="p-5 overflow-y-auto flex-1">
            @if($pengaduan->tindakLanjut->isNotEmpty())
                <div class="relative pl-6 space-y-5 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                    @foreach($pengaduan->tindakLanjut as $tl)
                        <div class="relative space-y-2">
                            <span class="absolute -left-[22px] top-1.5 w-3 h-3 rounded-full bg-[#0a2647] ring-4 ring-white"></span>
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2.5">
                                <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-slate-200/70">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-bold text-[#0a2647] text-xs">{{ $tl->tindakan }}</span>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold leading-none {{ $badgeStatusSolid($tl->status_pengaduan) }}">
                                            {{ $tl->status_pengaduan }}
                                        </span>
                                    </div>
                                    <span class="text-[11px] text-slate-500">{{ $tl->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                </div>

                                <p class="text-xs text-slate-700 leading-relaxed whitespace-pre-line">{{ $tl->keterangan }}</p>

                                @if($tl->foto_bukti_tindak_lanjut)
                                    <div class="pt-1">
                                        <span class="text-[11px] font-semibold text-slate-500 block mb-1.5">Bukti Foto Penanganan:</span>
                                        <a href="{{ route('berkas.tindak-lanjut', $tl->id) }}" target="_blank"
                                           class="inline-block rounded-lg overflow-hidden border border-slate-200 hover:opacity-90 transition">
                                            <img src="{{ route('berkas.tindak-lanjut', $tl->id) }}" alt="Bukti Penanganan"
                                                 class="h-28 w-auto object-cover bg-white">
                                        </a>
                                    </div>
                                @endif

                                <p class="text-[11px] text-slate-500">
                                    Petugas: <strong class="text-slate-700">{{ $tl->petugas->name ?? 'Petugas Kelurahan' }}</strong>
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-500 text-center py-8">Belum ada catatan tindak lanjut pada pengaduan ini.</p>
            @endif
        </div>

        <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/70 flex justify-end shrink-0">
            <button type="button"
                    id="btn-tutup-riwayat"
                    class="px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 font-semibold text-xs transition-colors cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

@push('scripts')
@if($hasMap)
<script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
@endif
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Modal Riwayat Penanganan
    const modal = document.getElementById('modal-riwayat-pengaduan');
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

    // 2. Preview Nama File Upload Foto Bukti
    const fileInput = document.getElementById('foto_bukti_tindak_lanjut');
    const fileLabel = document.getElementById('label-foto-bukti');
    fileInput?.addEventListener('change', function () {
        if (this.files && this.files.length > 0) {
            fileLabel.textContent = this.files[0].name;
            fileLabel.classList.remove('text-slate-500');
            fileLabel.classList.add('text-slate-800', 'font-semibold');
        } else {
            fileLabel.textContent = 'Belum ada berkas dipilih';
            fileLabel.classList.add('text-slate-500');
            fileLabel.classList.remove('text-slate-800', 'font-semibold');
        }
    });

    @if($hasMap)
    // 3. Peta Leaflet Lokasi Pengaduan + Batas Poris Jaya
    const lat = {{ (float) $pengaduan->latitude }};
    const lng = {{ (float) $pengaduan->longitude }};
    const gisConfig = @json($gisConfig ?? \App\Support\WilayahPorisJaya::leafletConfig());

    const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    });

    const satelitLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 19,
        attribution: 'Tiles &copy; Esri'
    });

    const map = L.map('detail-map', {
        layers: [osmLayer],
        minZoom: 14,
        maxZoom: 19
    }).setView([lat, lng], 16);

    L.control.layers(
        { 'Peta Jalan': osmLayer, 'Citra Satelit': satelitLayer },
        null,
        { position: 'topright' }
    ).addTo(map);

    L.geoJSON(gisConfig.geojson, {
        interactive: false,
        style: {
            color: '#0a2647',
            weight: 2,
            dashArray: '5, 5',
            fillColor: '#0a2647',
            fillOpacity: 0.06
        }
    }).addTo(map);

    const marker = L.marker([lat, lng]).addTo(map);
    marker.bindPopup(`
        <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 11px;">
            <strong style="color: #0a2647;">{{ $pengaduan->nomor_pengaduan }}</strong><br>
            {{ addslashes($pengaduan->lokasi_kejadian) }}
        </div>
    `).openPopup();

    setTimeout(() => { map.invalidateSize(); }, 300);
    @endif
});
</script>
@endpush
@endsection
