@extends('layouts.petugas', ['title' => 'Detail Peminjaman'])

@section('content')
@php
    $labelStatusPinjam = function (?string $st): string {
        return match ($st) {
            'Diajukan' => 'Menunggu Persetujuan',
            'Disetujui' => 'Disetujui',
            'Sedang Dipinjam' => 'Sedang Digunakan',
            'Dikembalikan' => 'Selesai',
            'Ditolak' => 'Ditolak',
            'Dibatalkan' => 'Dibatalkan',
            default => (string) $st,
        };
    };

    $cleanHp = !empty($peminjaman->peminjam->no_hp)
        ? preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $peminjaman->peminjam->no_hp))
        : null;

    $extSurat = $peminjaman->surat_permohonan
        ? strtoupper(pathinfo((string) ($peminjaman->nama_surat_asli ?: $peminjaman->surat_permohonan), PATHINFO_EXTENSION) ?: 'PDF')
        : null;
@endphp

<div class="max-w-5xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-3">
        <div class="min-w-0">
            <nav class="flex flex-wrap items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-[#0d5c9f] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('petugas.peminjaman.index') }}" class="hover:text-[#0d5c9f] transition-colors">Peminjaman Fasilitas</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold font-mono">{{ $peminjaman->nomor_peminjaman }}</span>
            </nav>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">
                {{ $peminjaman->barang->nama_barang ?? 'Fasilitas Kelurahan' }}
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Nomor Peminjaman <strong class="font-mono text-slate-700">{{ $peminjaman->nomor_peminjaman }}</strong> &middot;
                Diajukan {{ $peminjaman->created_at->translatedFormat('d F Y, H:i') }} WIB
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <button type="button"
                    id="btn-open-riwayat"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors cursor-pointer"
                    title="Lihat log riwayat status peminjaman">
                <svg class="w-4 h-4 text-slate-900 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Riwayat Aktivitas</span>
                <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-bold leading-none">{{ $peminjaman->riwayatStatus->count() }}</span>
            </button>

            <a href="{{ route('petugas.peminjaman.surat-permohonan', $peminjaman->nomor_peminjaman) }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-[#0d5c9f] hover:text-white hover:border-[#0d5c9f] text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Surat Permohonan</span>
            </a>

            @if(in_array($peminjaman->status, ['Disetujui', 'Sedang Dipinjam', 'Dikembalikan'], true))
                <a href="{{ route('petugas.peminjaman.tanda-terima', $peminjaman->nomor_peminjaman) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-[#0d5c9f] hover:text-white hover:border-[#0d5c9f] text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    <span>Tanda Terima</span>
                </a>
            @endif

            <a href="{{ route('petugas.peminjaman.index') }}"
               class="inline-flex items-center px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                Kembali
            </a>
        </div>
    </div>

    {{-- ========== 1. DATA PEMINJAM & RINCIAN FASILITAS ========== --}}
    <section class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-6">
        <div class="pb-3.5 border-b border-slate-100">
            <h2 class="text-[15px] font-bold text-slate-900">Informasi Peminjaman</h2>
        </div>

        {{-- Sub-bagian 1: Data Peminjam --}}
        <div class="space-y-3.5">
            <h3 class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Data Peminjam</h3>
            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-5">
                <div>
                    <dt class="text-xs text-slate-500">Nama Lengkap</dt>
                    <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $peminjaman->peminjam->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">NIK Peminjam</dt>
                    <dd class="font-mono text-[13px] font-medium text-slate-900 mt-1">{{ $peminjaman->peminjam->nik ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Nomor HP / WhatsApp</dt>
                    <dd class="flex flex-wrap items-center gap-2 text-[13px] font-medium text-slate-900 mt-1">
                        <span>{{ $peminjaman->peminjam->no_hp ?? '-' }}</span>
                        @if($cleanHp)
                            <a href="https://wa.me/{{ $cleanHp }}?text={{ urlencode('Halo Bpk/Ibu ' . ($peminjaman->peminjam->name ?? 'Warga') . ', kami dari Kelurahan Poris Jaya mengenai peminjaman ' . ($peminjaman->barang->nama_barang ?? 'fasilitas') . ' nomor ' . $peminjaman->nomor_peminjaman . '.') }}"
                               target="_blank" rel="noopener"
                               class="inline-flex items-center gap-1 text-[11px] font-semibold text-[#0d5c9f] hover:underline transition-colors shrink-0">
                                <span>WhatsApp</span>
                            </a>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Wilayah Domisili</dt>
                    <dd class="text-[13px] font-medium text-slate-900 mt-1">RT {{ $peminjaman->peminjam->rt ?? '-' }} / RW {{ $peminjaman->peminjam->rw ?? '-' }}, Kel. Poris Jaya</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs text-slate-500">Alamat Domisili</dt>
                    <dd class="text-[13px] font-medium text-slate-900 mt-1 leading-relaxed">{{ $peminjaman->peminjam->alamat ?? '-' }}</dd>
                </div>
            </dl>
        </div>

        {{-- Sub-bagian 2: Rincian Fasilitas & Jadwal --}}
        <div class="pt-5 border-t border-slate-100 space-y-3.5">
            <h3 class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Rincian Fasilitas &amp; Jadwal</h3>
            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-5">
                <div>
                    <dt class="text-xs text-slate-500">Fasilitas</dt>
                    <dd class="text-[13px] font-medium text-slate-900 mt-1">
                        {{ $peminjaman->barang->nama_barang ?? '-' }}
                        @if($peminjaman->barang?->kode_barang)
                            <span class="font-mono text-xs text-slate-500 font-normal">({{ $peminjaman->barang->kode_barang }})</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Jumlah Unit</dt>
                    <dd class="text-[13px] font-medium text-slate-900 mt-1">
                        {{ $peminjaman->jumlah_pinjam }} Unit
                        <span class="font-normal text-slate-500">&middot; Tersedia {{ $peminjaman->barang->jumlah_tersedia ?? 0 }} Unit</span>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Lokasi Fasilitas</dt>
                    <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $peminjaman->barang->lokasi_penyimpanan ?? 'Kantor Kelurahan Poris Jaya' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Tanggal Mulai</dt>
                    <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $peminjaman->tanggal_mulai->translatedFormat('l, d F Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Tanggal Selesai</dt>
                    <dd class="text-[13px] font-medium text-slate-900 mt-1">
                        {{ $peminjaman->tanggal_selesai_rencana->translatedFormat('l, d F Y') }}
                        <span class="font-normal text-slate-500">({{ $peminjaman->durasi_hari }} Hari)</span>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Tanggal Selesai Aktual</dt>
                    <dd class="text-[13px] font-medium text-slate-900 mt-1">
                        {{ $peminjaman->tanggal_kembali_aktual ? $peminjaman->tanggal_kembali_aktual->translatedFormat('d F Y') : 'Belum selesai' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Kondisi Awal</dt>
                    <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $peminjaman->kondisi_sebelum ?? 'Baik & Lengkap' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Kondisi Akhir</dt>
                    <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $peminjaman->kondisi_sesudah ?? 'Belum dicatat' }}</dd>
                </div>
                @if($peminjaman->petugas)
                    <div>
                        <dt class="text-xs text-slate-500">Petugas Penanggung Jawab</dt>
                        <dd class="text-[13px] font-medium text-slate-900 mt-1">{{ $peminjaman->petugas->name }}</dd>
                    </div>
                @endif
                <div class="sm:col-span-2 lg:col-span-3 pt-1">
                    <dt class="text-xs text-slate-500">Keperluan &amp; Kegiatan Peminjaman</dt>
                    <dd class="text-[13px] font-medium text-slate-900 mt-1.5 leading-relaxed p-3.5 rounded-xl bg-slate-50/70 border border-slate-200/80 whitespace-pre-line">{{ $peminjaman->tujuan_peminjaman }}</dd>
                </div>
            </dl>
        </div>

        {{-- Dokumen & Arsip Peminjaman --}}
        <div class="pt-5 border-t border-slate-100 space-y-3">
            <h3 class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Dokumen &amp; Arsip Peminjaman</h3>

            {{-- 1. Surat Permohonan Peminjaman Otomatis (Untuk Audit & Arsip Petugas) --}}
            <div class="p-4 rounded-xl border border-slate-200 bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="w-9 h-11 shrink-0 text-slate-900">
                        <svg class="w-full h-full" viewBox="0 0 48 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M12 2H40C43.3137 2 46 4.68629 46 8V48C46 51.3137 43.3137 54 40 54H8C4.68629 54 2 51.3137 2 48V14L12 2Z" fill="#FFFFFF" stroke="currentColor" stroke-width="2.4"/>
                            <path d="M2 14L12 2H40C43.3137 2 46 4.68629 46 8V19H2V14Z" fill="currentColor"/>
                            <path d="M12 2V11C12 12.6569 10.6569 14 9 14H2L12 2Z" fill="#CBD5E1"/>
                            <path d="M13 30H35M13 38H35M13 45H25" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="font-bold text-slate-900">Surat Permohonan Peminjaman Fasilitas</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">
                            Dokumen permohonan peminjaman nomor <span class="font-mono font-semibold text-slate-700">{{ $peminjaman->nomor_peminjaman }}</span> untuk keperluan audit berkas &amp; arsip.
                        </p>
                    </div>
                </div>

                <a href="{{ route('petugas.peminjaman.surat-permohonan', $peminjaman->nomor_peminjaman) }}" target="_blank"
                   class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-semibold text-xs transition-colors shrink-0">
                    Lihat / Cetak
                </a>
            </div>

            {{-- 2. Dokumen Pendukung Tambahan (Opsional Unggahan Warga) --}}
            @if($peminjaman->surat_permohonan)
                <div class="p-4 rounded-xl border border-slate-200 bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-9 h-11 shrink-0 text-[#0d5c9f]">
                            <svg class="w-full h-full" viewBox="0 0 48 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M12 2H40C43.3137 2 46 4.68629 46 8V48C46 51.3137 43.3137 54 40 54H8C4.68629 54 2 51.3137 2 48V14L12 2Z" fill="#FFFFFF" stroke="currentColor" stroke-width="2.4"/>
                                <path d="M2 14L12 2H40C43.3137 2 46 4.68629 46 8V19H2V14Z" fill="currentColor"/>
                                <path d="M12 2V11C12 12.6569 10.6569 14 9 14H2L12 2Z" fill="#CBD5E1"/>
                                <path d="M13 30H35M13 38H35M13 45H25" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-slate-900">Dokumen Pendukung Tambahan (Opsional)</p>
                            <p class="text-[11px] text-slate-500 font-mono truncate mt-0.5">
                                {{ $peminjaman->nama_surat_asli ?? 'Lampiran Pendukung' }} &middot; {{ $extSurat }}
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('berkas.peminjaman', $peminjaman->nomor_peminjaman) }}" target="_blank"
                       class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors shrink-0">
                        Lihat Lampiran
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- ========== 2. TINDAK LANJUT & KEPUTUSAN VERIFIKATOR ========== --}}
    <section class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">
        <div class="pb-3.5 border-b border-slate-100">
            <h2 class="text-[15px] font-bold text-slate-900">Tindak Lanjut Peminjaman</h2>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui status persetujuan, pemakaian, atau penyelesaian peminjaman fasilitas.</p>
        </div>

        @if(empty($statusTujuan))
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
                <h3 class="text-xs font-bold text-slate-900">Peminjaman Berstatus {{ $peminjaman->label_status }}</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    @if($peminjaman->status === 'Dikembalikan')
                        Pemakaian fasilitas telah selesai dan ketersediaan inventaris sudah otomatis dipulihkan.
                    @else
                        Permohonan peminjaman telah ditutup dan tidak mengikat jadwal maupun stok inventaris.
                    @endif
                </p>
            </div>
        @else
            <form action="{{ route('petugas.peminjaman.status.update', $peminjaman->nomor_peminjaman) }}"
                  method="POST"
                  data-confirm-title="Konfirmasi Perubahan Status"
                  data-confirm-message="Apakah Anda yakin ingin memperbarui status peminjaman {{ $peminjaman->nomor_peminjaman }}?"
                  class="space-y-5">
                @csrf
                @method('PUT')

                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-800">
                        Pilih Tindakan <span class="text-rose-600">*</span>
                    </label>
                    @php $defaultStatusPinjam = old('status', $statusTujuan[0] ?? ''); @endphp
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($statusTujuan as $st)
                            @php
                                $sudahDisetujui = $peminjaman->status === 'Disetujui';
                                $labelOpsi = match($st) {
                                    'Disetujui'       => 'Setujui Peminjaman',
                                    'Sedang Dipinjam' => 'Mulai Pemakaian',
                                    'Dikembalikan'    => 'Selesai Pemakaian',
                                    'Ditolak'         => $sudahDisetujui ? 'Batalkan Peminjaman' : 'Tolak Peminjaman',
                                    default           => $st,
                                };
                                $descStatus = match($st) {
                                    'Disetujui'       => 'Setujui permohonan dan kunci jadwal pemakaian pada tanggal terpilih.',
                                    'Sedang Dipinjam' => 'Konfirmasi peminjam hadir dan fasilitas mulai digunakan (stok terpakai ' . $peminjaman->jumlah_pinjam . ' unit).',
                                    'Dikembalikan'    => 'Konfirmasi pemakaian fasilitas telah selesai dan kembali ke kelurahan (stok pulih ' . $peminjaman->jumlah_pinjam . ' unit).',
                                    'Ditolak'         => $sudahDisetujui
                                        ? 'Batalkan jadwal apabila peminjam tidak hadir atau kegiatan dibatalkan.'
                                        : 'Tolak permohonan apabila jadwal bentrok atau tidak memenuhi ketentuan.',
                                    default           => '',
                                };
                            @endphp
                            <label class="flex items-start gap-2.5 p-3.5 rounded-xl border border-slate-300 bg-white hover:border-[#0d5c9f] cursor-pointer transition-colors has-[:checked]:border-[#0d5c9f] has-[:checked]:bg-slate-50">
                                <input type="radio"
                                       name="status"
                                       value="{{ $st }}"
                                       class="mt-0.5 accent-[#0d5c9f] w-4 h-4 shrink-0"
                                       @checked($defaultStatusPinjam === $st)
                                       required>
                                <div class="text-xs">
                                    <span class="font-bold text-slate-900 block">{{ $labelOpsi }}</span>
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

                @if(in_array('Sedang Dipinjam', $statusTujuan, true))
                    <div id="wrap-kondisi-sebelum" class="space-y-1.5">
                        <label for="kondisi_sebelum" class="block text-xs font-bold text-slate-800">
                            Kondisi Awal Fasilitas
                        </label>
                        <input type="text"
                               id="kondisi_sebelum"
                               name="kondisi_sebelum"
                               value="{{ old('kondisi_sebelum', $peminjaman->kondisi_sebelum ?? 'Baik, bersih, dan siap digunakan') }}"
                               placeholder="Contoh: Baik, bersih, dan siap digunakan"
                               class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f]">
                    </div>
                @endif

                @if(in_array('Dikembalikan', $statusTujuan, true))
                    <div id="wrap-kondisi-sesudah" class="space-y-1.5">
                        <label for="kondisi_sesudah" class="block text-xs font-bold text-slate-800">
                            Kondisi Akhir Fasilitas <span class="text-rose-600">*</span>
                        </label>
                        <input type="text"
                               id="kondisi_sesudah"
                               name="kondisi_sesudah"
                               value="{{ old('kondisi_sesudah', 'Baik, bersih, dan lengkap') }}"
                               required
                               placeholder="Contoh: Bersih, lengkap, dan tidak ada kerusakan"
                               class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f]">
                    </div>
                @endif

                <div class="space-y-1.5">
                    <label for="catatan_petugas" class="block text-xs font-bold text-slate-800">
                        <span id="label-catatan-pinjam-text">Catatan Petugas</span>
                        <span id="label-catatan-pinjam-req" class="hidden text-rose-600">*</span>
                        <span id="label-catatan-pinjam-opt" class="font-normal text-slate-500">(Opsional)</span>
                    </label>
                    <textarea id="catatan_petugas"
                              name="catatan_petugas"
                              rows="3"
                              placeholder="Tuliskan catatan persetujuan, jadwal pengambilan, atau keterangan tambahan..."
                              class="w-full p-3 bg-white border border-slate-300 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] leading-relaxed">{{ old('catatan_petugas', $peminjaman->catatan_petugas) }}</textarea>
                    @error('catatan_petugas')
                        <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end pt-1">
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-bold text-xs shadow-2xs transition-colors cursor-pointer">
                        Simpan
                    </button>
                </div>
            </form>
        @endif
    </section>

</div>

{{-- ========== MODAL POP-UP RIWAYAT AKTIVITAS PEMINJAMAN ========== --}}
<div id="modal-riwayat-peminjaman"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-riwayat-title"
     class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50 backdrop-blur-[1px]">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-xl max-h-[82vh] flex flex-col overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3 shrink-0">
            <h3 id="modal-riwayat-title" class="text-[15px] font-bold text-slate-900">
                Riwayat Status Peminjaman
            </h3>
            <button type="button"
                    id="btn-close-riwayat"
                    aria-label="Tutup riwayat aktivitas"
                    class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="p-5 overflow-y-auto flex-1">
            @if($peminjaman->riwayatStatus->isNotEmpty())
                <div class="relative pl-6 space-y-4 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                    @foreach($peminjaman->riwayatStatus as $log)
                        <div class="relative space-y-1.5">
                            <span class="absolute -left-[22px] top-1.5 w-3 h-3 rounded-full bg-[#0d5c9f] ring-4 ring-white"></span>
                            <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs">
                                <span class="font-bold text-slate-900">{{ $labelStatusPinjam($log->status_baru) }}</span>
                                @if($log->status_sebelumnya)
                                    <span class="text-slate-400 text-[11px]">dari {{ $labelStatusPinjam($log->status_sebelumnya) }}</span>
                                @endif
                            </div>
                            <p class="text-[11px] text-slate-500">
                                {{ $log->created_at->translatedFormat('d M Y, H:i') }} WIB
                                @if($log->user)
                                    &middot; <strong class="text-slate-700">{{ $log->user->name }}</strong>
                                @endif
                                @if($log->kondisi_barang)
                                    &middot; Kondisi: {{ $log->kondisi_barang }}
                                @endif
                            </p>
                            <p class="text-xs text-slate-600 leading-relaxed bg-slate-50 p-3 rounded-xl border border-slate-200/80">
                                {{ $log->keterangan }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-500 text-center py-8">Belum ada catatan riwayat status peminjaman.</p>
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

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('modal-riwayat-peminjaman');
        const openBtn = document.getElementById('btn-open-riwayat');
        const closeBtn = document.getElementById('btn-close-riwayat');
        const tutupBtn = document.getElementById('btn-tutup-riwayat');

        function openModal() {
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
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

        // Form dinamis sesuai status peminjaman yang dipilih
        const statusRadios = document.querySelectorAll('input[name="status"]');
        const wrapSebelum = document.getElementById('wrap-kondisi-sebelum');
        const wrapSesudah = document.getElementById('wrap-kondisi-sesudah');
        const inputSesudah = document.getElementById('kondisi_sesudah');
        const inputCatatan = document.getElementById('catatan_petugas');
        const labelCatatanText = document.getElementById('label-catatan-pinjam-text');
        const labelCatatanReq = document.getElementById('label-catatan-pinjam-req');
        const labelCatatanOpt = document.getElementById('label-catatan-pinjam-opt');

        function syncPinjamForm() {
            const checked = document.querySelector('input[name="status"]:checked');
            if (!checked) return;
            const st = checked.value;

            if (wrapSebelum) wrapSebelum.classList.toggle('hidden', st !== 'Sedang Dipinjam');
            if (wrapSesudah) {
                wrapSesudah.classList.toggle('hidden', st !== 'Dikembalikan');
                if (inputSesudah) inputSesudah.required = (st === 'Dikembalikan');
            }
            if (inputCatatan) {
                const isReject = (st === 'Ditolak');
                const sudahDisetujui = @json($peminjaman->status === 'Disetujui');
                inputCatatan.required = isReject;
                if (labelCatatanText) {
                    labelCatatanText.textContent = isReject
                        ? (sudahDisetujui ? 'Alasan Pembatalan' : 'Alasan Penolakan')
                        : 'Catatan Petugas';
                }
                labelCatatanReq?.classList.toggle('hidden', !isReject);
                labelCatatanOpt?.classList.toggle('hidden', isReject);

                const placeholders = {
                    'Disetujui': 'Opsional. Contoh: Jadwal disetujui, silakan hadir sesuai tanggal pemakaian.',
                    'Sedang Dipinjam': 'Opsional. Contoh: Fasilitas telah diserahkan / mulai digunakan dalam kondisi baik.',
                    'Dikembalikan': 'Opsional. Contoh: Pemakaian selesai tepat waktu, fasilitas bersih dan lengkap.',
                    'Ditolak': sudahDisetujui
                        ? 'Jelaskan alasan pembatalan jadwal peminjaman...'
                        : 'Jelaskan alasan penolakan peminjaman (misal: jadwal bentrok atau fasilitas dalam perbaikan)...',
                };
                inputCatatan.placeholder = placeholders[st] || 'Tuliskan catatan tambahan bila diperlukan...';
            }
        }

        statusRadios.forEach(function (r) { r.addEventListener('change', syncPinjamForm); });
        syncPinjamForm();
    });
</script>
@endsection
