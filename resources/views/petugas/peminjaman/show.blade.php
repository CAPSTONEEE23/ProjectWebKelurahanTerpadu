@extends('layouts.petugas', ['title' => 'Detail Peminjaman'])

@section('content')
@php
    $badgeStatusSolid = function (string $st): string {
        return match ($st) {
            'Diajukan' => 'bg-amber-500 text-white',
            'Disetujui' => 'bg-emerald-600 text-white',
            'Sedang Dipinjam' => 'bg-blue-600 text-white',
            'Dikembalikan' => 'bg-emerald-700 text-white',
            'Ditolak', 'Dibatalkan' => 'bg-rose-600 text-white',
            default => 'bg-slate-600 text-white',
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
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('petugas.peminjaman.index') }}" class="hover:text-[#0a2647] transition-colors">Peminjaman Fasilitas</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold font-mono">{{ $peminjaman->nomor_peminjaman }}</span>
            </nav>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">
                    {{ $peminjaman->barang->nama_barang ?? 'Fasilitas Kelurahan' }}
                </h1>
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold leading-none shadow-2xs {{ $badgeStatusSolid($peminjaman->status) }}">
                    {{ $peminjaman->status }}
                </span>
            </div>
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
                <svg class="w-4 h-4 text-[#0a2647] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Riwayat Aktivitas</span>
                <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-bold leading-none">{{ $peminjaman->riwayatStatus->count() }}</span>
            </button>

            @if(in_array($peminjaman->status, ['Disetujui', 'Sedang Dipinjam', 'Dikembalikan'], true))
                <a href="{{ route('petugas.peminjaman.tanda-terima', $peminjaman->nomor_peminjaman) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#b58942] hover:bg-[#9e7636] text-white font-bold text-xs shadow-2xs transition-colors">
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
        <div class="pb-3.5 border-b border-slate-200/80">
            <h2 class="text-sm sm:text-base font-extrabold text-[#0a2647]">Informasi Peminjaman</h2>
        </div>

        {{-- Sub-bagian 1: Data Peminjam --}}
        <div class="space-y-3.5">
            <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Data Peminjam</p>
            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-4 text-xs">
                <div>
                    <dt class="text-[11px] text-slate-500">Nama Lengkap</dt>
                    <dd class="font-semibold text-slate-900 mt-0.5">{{ $peminjaman->peminjam->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] text-slate-500">NIK Peminjam</dt>
                    <dd class="font-mono font-semibold text-[#0a2647] mt-0.5">{{ $peminjaman->peminjam->nik ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] text-slate-500">Nomor HP / WhatsApp</dt>
                    <dd class="flex flex-wrap items-center gap-2 text-slate-800 font-medium mt-0.5">
                        <span>{{ $peminjaman->peminjam->no_hp ?? '-' }}</span>
                        @if($cleanHp)
                            <a href="https://wa.me/{{ $cleanHp }}?text={{ urlencode('Halo Bpk/Ibu ' . ($peminjaman->peminjam->name ?? 'Warga') . ', kami dari Kelurahan Poris Jaya mengenai peminjaman ' . ($peminjaman->barang->nama_barang ?? 'fasilitas') . ' nomor ' . $peminjaman->nomor_peminjaman . '.') }}"
                               target="_blank" rel="noopener"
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
                    <dd class="text-slate-700 mt-0.5">RT {{ $peminjaman->peminjam->rt ?? '-' }} / RW {{ $peminjaman->peminjam->rw ?? '-' }}, Kel. Poris Jaya</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-[11px] text-slate-500">Alamat Domisili</dt>
                    <dd class="text-slate-700 mt-0.5 leading-relaxed">{{ $peminjaman->peminjam->alamat ?? '-' }}</dd>
                </div>
            </dl>
        </div>

        {{-- Sub-bagian 2: Rincian Fasilitas & Jadwal --}}
        <div class="pt-5 border-t border-slate-200/80 space-y-4">
            <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Rincian Fasilitas &amp; Jadwal</p>
            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-4 text-xs">
                <div>
                    <dt class="text-[11px] text-slate-500">Fasilitas / Barang</dt>
                    <dd class="font-semibold text-slate-900 mt-0.5">
                        {{ $peminjaman->barang->nama_barang ?? '-' }}
                        @if($peminjaman->barang?->kode_barang)
                            <span class="font-mono text-[11px] text-slate-500 font-normal">({{ $peminjaman->barang->kode_barang }})</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-[11px] text-slate-500">Jumlah Pinjam</dt>
                    <dd class="font-bold text-[#0a2647] mt-0.5">
                        {{ $peminjaman->jumlah_pinjam }} Unit
                        <span class="font-normal text-slate-500">&middot; Tersedia {{ $peminjaman->barang->jumlah_tersedia ?? 0 }} Unit</span>
                    </dd>
                </div>
                <div>
                    <dt class="text-[11px] text-slate-500">Lokasi Fasilitas</dt>
                    <dd class="text-slate-700 mt-0.5">{{ $peminjaman->barang->lokasi_penyimpanan ?? 'Kantor Kelurahan Poris Jaya' }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] text-slate-500">Tanggal Mulai</dt>
                    <dd class="font-semibold text-slate-800 mt-0.5">{{ $peminjaman->tanggal_mulai->translatedFormat('l, d F Y') }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] text-slate-500">Rencana Kembali</dt>
                    <dd class="font-semibold text-slate-800 mt-0.5">
                        {{ $peminjaman->tanggal_selesai_rencana->translatedFormat('l, d F Y') }}
                        <span class="font-normal text-slate-500">({{ $peminjaman->durasi_hari }} Hari)</span>
                    </dd>
                </div>
                <div>
                    <dt class="text-[11px] text-slate-500">Tanggal Kembali Aktual</dt>
                    <dd class="font-semibold text-slate-800 mt-0.5">
                        {{ $peminjaman->tanggal_kembali_aktual ? $peminjaman->tanggal_kembali_aktual->translatedFormat('d F Y') : 'Belum dikembalikan' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-[11px] text-slate-500">Kondisi Awal</dt>
                    <dd class="text-slate-800 mt-0.5">{{ $peminjaman->kondisi_sebelum ?? 'Baik & Lengkap' }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] text-slate-500">Kondisi Akhir</dt>
                    <dd class="text-slate-800 mt-0.5">{{ $peminjaman->kondisi_sesudah ?? 'Menunggu Pengembalian' }}</dd>
                </div>
                @if($peminjaman->petugas)
                    <div>
                        <dt class="text-[11px] text-slate-500">Petugas Penanggung Jawab</dt>
                        <dd class="font-semibold text-slate-800 mt-0.5">{{ $peminjaman->petugas->name }}</dd>
                    </div>
                @endif
                <div class="sm:col-span-2 lg:col-span-3 pt-1">
                    <dt class="text-[11px] text-slate-500">Keperluan &amp; Kegiatan Peminjaman</dt>
                    <dd class="text-slate-800 mt-1 leading-relaxed p-3 rounded-lg bg-white border border-slate-300 whitespace-pre-line">{{ $peminjaman->tujuan_peminjaman }}</dd>
                </div>
            </dl>
        </div>

        {{-- Lampiran Surat Permohonan / Pengantar --}}
        <div class="pt-5 border-t border-slate-200/80 space-y-2.5">
            <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Lampiran Dokumen</p>
            <div class="p-4 rounded-xl border border-slate-200 bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <div class="flex items-center gap-3.5 min-w-0">
                    @if($peminjaman->surat_permohonan)
                        <div class="w-9 h-11 shrink-0 text-[#0a2647]">
                            <svg class="w-full h-full" viewBox="0 0 48 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M12 2H40C43.3137 2 46 4.68629 46 8V48C46 51.3137 43.3137 54 40 54H8C4.68629 54 2 51.3137 2 48V14L12 2Z" fill="#FFFFFF" stroke="currentColor" stroke-width="2.4"/>
                                <path d="M2 14L12 2H40C43.3137 2 46 4.68629 46 8V19H2V14Z" fill="currentColor"/>
                                <path d="M12 2V11C12 12.6569 10.6569 14 9 14H2L12 2Z" fill="#CBD5E1"/>
                                <path d="M13 30H35M13 38H35M13 45H25" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-slate-900">Surat Permohonan / Pengantar RT/RW</p>
                            <p class="text-[11px] text-slate-500 font-mono truncate mt-0.5">
                                {{ $peminjaman->nama_surat_asli ?? 'Surat Permohonan Peminjaman' }} &middot; {{ $extSurat }}
                            </p>
                        </div>
                    @else
                        <div>
                            <p class="font-bold text-slate-800">Surat Permohonan / Pengantar RT/RW</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Tidak ada lampiran surat permohonan pada pengajuan ini.</p>
                        </div>
                    @endif
                </div>

                @if($peminjaman->surat_permohonan)
                    <a href="{{ route('berkas.peminjaman', $peminjaman->nomor_peminjaman) }}" target="_blank"
                       class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors shrink-0">
                        Lihat
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- ========== 2. TINDAK LANJUT & KEPUTUSAN VERIFIKATOR ========== --}}
    <section class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">
        <div class="pb-3.5 border-b border-slate-200/80">
            <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942]">Keputusan Verifikator</p>
            <h2 class="text-sm sm:text-base font-extrabold text-[#0a2647] mt-0.5">Tindak Lanjut Peminjaman</h2>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui status persetujuan, serah terima, atau pengembalian fasilitas kelurahan.</p>
        </div>

        @if(empty($statusTujuan))
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
                <h3 class="text-xs font-extrabold text-slate-900">Peminjaman Berstatus {{ $peminjaman->status }}</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    @if($peminjaman->status === 'Dikembalikan')
                        Fasilitas telah dikembalikan dan stok inventaris sudah otomatis dipulihkan.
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
                        Pilih Status Tujuan <span class="text-rose-600">*</span>
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($statusTujuan as $st)
                            @php
                                $descStatus = match($st) {
                                    'Disetujui' => 'Setujui permohonan dan kunci jadwal peminjaman pada tanggal terpilih.',
                                    'Sedang Dipinjam' => 'Konfirmasi penyerahan fasilitas kepada peminjam (stok tersedia berkurang ' . $peminjaman->jumlah_pinjam . ' unit).',
                                    'Dikembalikan' => 'Konfirmasi penerimaan fasilitas kembali (stok tersedia pulih ' . $peminjaman->jumlah_pinjam . ' unit).',
                                    'Ditolak' => 'Tolak permohonan apabila jadwal bentrok atau syarat belum terpenuhi.',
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

                @if(in_array('Sedang Dipinjam', $statusTujuan, true))
                    <div class="space-y-1.5">
                        <label for="kondisi_sebelum" class="block text-xs font-bold text-slate-800">
                            Kondisi Awal Saat Penyerahan
                        </label>
                        <input type="text"
                               id="kondisi_sebelum"
                               name="kondisi_sebelum"
                               value="{{ old('kondisi_sebelum', $peminjaman->kondisi_sebelum ?? 'Baik & Lengkap') }}"
                               placeholder="Contoh: Baik dan lengkap, perlengkapan utuh"
                               class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647]">
                    </div>
                @endif

                @if(in_array('Dikembalikan', $statusTujuan, true))
                    <div class="space-y-1.5">
                        <label for="kondisi_sesudah" class="block text-xs font-bold text-slate-800">
                            Kondisi Akhir Saat Pengembalian <span class="text-rose-600">*</span>
                        </label>
                        <input type="text"
                               id="kondisi_sesudah"
                               name="kondisi_sesudah"
                               value="{{ old('kondisi_sesudah', 'Kembali dalam kondisi baik dan lengkap') }}"
                               required
                               placeholder="Contoh: Lengkap, bersih, tidak ada kerusakan"
                               class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647]">
                    </div>
                @endif

                <div class="space-y-1.5">
                    <label for="catatan_petugas" class="block text-xs font-bold text-slate-800">
                        Catatan Petugas
                    </label>
                    <textarea id="catatan_petugas"
                              name="catatan_petugas"
                              rows="3"
                              placeholder="Tuliskan catatan verifikasi, jadwal pengambilan, atau alasan penolakan..."
                              class="w-full p-3 bg-white border border-slate-300 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] leading-relaxed">{{ old('catatan_petugas', $peminjaman->catatan_petugas) }}</textarea>
                    @error('catatan_petugas')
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

{{-- ========== MODAL POP-UP RIWAYAT AKTIVITAS PEMINJAMAN ========== --}}
<div id="modal-riwayat-peminjaman"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-riwayat-title"
     class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50 backdrop-blur-[1px]">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-xl max-h-[82vh] flex flex-col overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3 shrink-0">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Jejak Aktivitas</p>
                <h3 id="modal-riwayat-title" class="text-sm sm:text-base font-extrabold text-[#0a2647] mt-0.5">
                    Riwayat Status Peminjaman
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

        <div class="p-5 overflow-y-auto flex-1">
            @if($peminjaman->riwayatStatus->isNotEmpty())
                <div class="relative pl-6 space-y-4 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                    @foreach($peminjaman->riwayatStatus as $log)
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
