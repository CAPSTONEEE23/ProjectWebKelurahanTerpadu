@extends('layouts.warga', ['title' => 'Detail Peminjaman ' . $peminjaman->nomor_peminjaman])

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- Page Header Standar (Konsisten dengan Detail Pengajuan Surat & Detail Pengaduan) --}}
    <x-page-header
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('warga.dashboard')],
            ['label' => 'Peminjaman Fasilitas', 'url' => route('warga.peminjaman.index')],
            ['label' => $peminjaman->nomor_peminjaman],
        ]"
        title="Detail Peminjaman Fasilitas"
        :description="'Nomor Peminjaman ' . $peminjaman->nomor_peminjaman . ' — ' . ($peminjaman->barang->nama_barang ?? 'Fasilitas Kelurahan')"
    >
        <x-slot:actions>
            <a href="{{ route('warga.peminjaman.tanda-terima', $peminjaman->nomor_peminjaman) }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Cetak Tanda Terima</span>
            </a>
            <a href="{{ route('warga.peminjaman.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                <span>Kembali</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('components.alert')

    {{-- Pemberitahuan Status Penting --}}
    @if($peminjaman->status === 'Ditolak')
        <div class="p-4 sm:p-5 rounded-xl bg-rose-50 border border-rose-200 text-rose-950 space-y-1.5">
            <div class="flex items-center gap-2 font-bold text-xs sm:text-sm text-rose-900">
                <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Permohonan Peminjaman Ditolak / Dibatalkan</span>
            </div>
            <p class="text-xs text-rose-900 leading-relaxed">
                Keterangan: <strong>{{ $peminjaman->catatan_petugas ?? 'Permohonan peminjaman tidak dapat diproses lebih lanjut.' }}</strong>
            </p>
        </div>
    @elseif($peminjaman->status === 'Disetujui')
        <div class="p-4 sm:p-5 rounded-xl bg-emerald-50/80 border border-emerald-200 text-emerald-950 space-y-1.5">
            <div class="flex items-center gap-2 font-bold text-xs sm:text-sm text-emerald-900">
                <svg class="w-5 h-5 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Permohonan Peminjaman Telah Disetujui</span>
            </div>
            <p class="text-xs text-emerald-900 leading-relaxed">
                Silakan cetak bukti tanda terima dan tunjukkan kepada petugas di Kantor Kelurahan Poris Jaya pada tanggal <strong>{{ $peminjaman->tanggal_mulai->translatedFormat('d F Y') }}</strong> untuk pengambilan barang.
            </p>
        </div>
    @elseif($peminjaman->status === 'Dikembalikan')
        <div class="p-4 sm:p-5 rounded-xl bg-emerald-50/80 border border-emerald-200 text-emerald-950 space-y-1.5">
            <div class="flex items-center gap-2 font-bold text-xs sm:text-sm text-emerald-900">
                <svg class="w-5 h-5 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Peminjaman Fasilitas Telah Selesai</span>
            </div>
            <p class="text-xs text-emerald-800 leading-relaxed">
                Sarana inventaris telah dikembalikan{{ $peminjaman->tanggal_kembali_aktual ? ' pada ' . $peminjaman->tanggal_kembali_aktual->translatedFormat('d F Y') : '' }}. Terima kasih telah menjaga aset kelurahan dengan baik.
            </p>
        </div>
    @endif

    {{-- Tahapan Peminjaman Fasilitas --}}
    @php
        $stages = [
            ['label' => 'Pengajuan Dikirim', 'desc' => 'Permohonan tercatat'],
            ['label' => 'Verifikasi Petugas', 'desc' => 'Pemeriksaan jadwal & stok'],
            ['label' => 'Pemakaian Fasilitas', 'desc' => 'Serah terima sarana'],
            ['label' => 'Pengembalian Selesai', 'desc' => 'Sarana dikembalikan'],
        ];

        $doneUpTo = match($peminjaman->status) {
            'Ditolak', 'Dibatalkan'    => 0,
            'Diajukan'                 => 1,
            'Disetujui'                => 2,
            'Sedang Dipinjam'          => 3,
            'Dikembalikan', 'Selesai'  => 4,
            default                    => 1,
        };

        $activeStage = in_array($peminjaman->status, ['Dikembalikan', 'Selesai', 'Ditolak', 'Dibatalkan'], true) ? 0 : ($doneUpTo + 1);
    @endphp

    <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 space-y-4">
        <div>
            <h2 class="text-sm font-bold text-slate-900">Tahapan Peminjaman Fasilitas</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            @foreach($stages as $idx => $stage)
                @php
                    $num = $idx + 1;
                    $isDone = $num <= $doneUpTo;
                    $isActive = $num === $activeStage;
                @endphp
                <div class="p-3.5 rounded-lg border {{ $isDone ? 'border-emerald-200 bg-emerald-50/50' : ($isActive ? 'border-[#144272]/30 bg-slate-50' : 'border-slate-200 bg-white') }} space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="w-6 h-6 rounded-full flex items-center justify-center font-bold text-xs {{ $isDone ? 'bg-emerald-600 text-white' : ($isActive ? 'bg-[#0a2647] text-white' : 'bg-slate-200 text-slate-600') }}">
                            {{ $num }}
                        </span>
                        @if($isDone)
                            <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        @endif
                    </div>
                    <p class="text-xs font-bold text-slate-900 pt-0.5">{{ $stage['label'] }}</p>
                    <p class="text-[11px] text-slate-500 leading-snug">{{ $stage['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Informasi Peminjaman & Status Barang --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:items-stretch">

        {{-- Kartu Informasi Peminjaman --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-5 sm:p-6 flex flex-col justify-between gap-5">
            <div class="space-y-5">
                <div class="pb-3 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-sm font-bold text-slate-900">Informasi Peminjaman</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold border {{ $peminjaman->status_badge }}">
                        {{ $peminjaman->status }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-500 block">Nomor Peminjaman</span>
                        <p class="font-bold text-slate-900 mt-0.5">{{ $peminjaman->nomor_peminjaman }}</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Tanggal Pengajuan</span>
                        <p class="font-semibold text-slate-800 mt-0.5">{{ $peminjaman->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Nama Fasilitas</span>
                        <p class="font-semibold text-slate-800 mt-0.5">{{ $peminjaman->barang->nama_barang ?? '-' }}</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Kategori &amp; Kode Inventaris</span>
                        <p class="font-semibold text-slate-800 mt-0.5">
                            {{ $peminjaman->barang->kategori ?? 'Umum' }}
                            @if($peminjaman->barang?->kode_barang)
                                <span class="font-normal text-slate-500">({{ $peminjaman->barang->kode_barang }})</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Jumlah Dipinjam</span>
                        <p class="font-semibold text-slate-800 mt-0.5">
                            {{ $peminjaman->jumlah_pinjam }} Unit
                            @if($peminjaman->barang)
                                <span class="font-normal text-slate-500">(dari {{ $peminjaman->barang->jumlah_total }} unit sistem)</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Durasi Peminjaman</span>
                        <p class="font-semibold text-slate-800 mt-0.5">{{ $peminjaman->durasi_hari }} Hari</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Jadwal Pemakaian</span>
                        <p class="font-semibold text-slate-800 mt-0.5">
                            {{ $peminjaman->tanggal_mulai->translatedFormat('d F Y') }} – {{ $peminjaman->tanggal_selesai_rencana->translatedFormat('d F Y') }}
                        </p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Petugas Verifikator</span>
                        <p class="text-slate-700 mt-0.5">{{ $peminjaman->petugas->name ?? 'Menunggu Verifikasi Petugas' }}</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Nama Peminjam</span>
                        <p class="font-semibold text-slate-800 mt-0.5">{{ $peminjaman->peminjam->name ?? '-' }}</p>
                    </div>
                    <div>
                        <span class="text-slate-500 block">NIK Peminjam</span>
                        <p class="font-semibold text-slate-700 mt-0.5">{{ $peminjaman->peminjam?->masked_nik ?? '-' }}</p>
                    </div>

                    <div class="sm:col-span-2 pt-3 border-t border-slate-100">
                        <span class="text-slate-500 block mb-1">Tujuan Peminjaman</span>
                        <p class="text-slate-800 leading-relaxed whitespace-pre-line">{{ $peminjaman->tujuan_peminjaman }}</p>
                    </div>

                    @if($peminjaman->catatan_petugas)
                        <div class="sm:col-span-2 pt-3 border-t border-slate-100">
                            <span class="text-slate-500 block mb-1">Catatan Petugas Kelurahan</span>
                            <p class="text-slate-700 leading-relaxed">{{ $peminjaman->catatan_petugas }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-start gap-2 text-[11px] text-slate-500 leading-relaxed">
                <svg class="w-4 h-4 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>
                    Pengambilan dan pengembalian sarana dilakukan secara langsung di Kantor Kelurahan Poris Jaya pada jam operasional pelayanan.
                </span>
            </div>
        </div>

        {{-- Kartu Kondisi Sarana & Tindakan Pemohon --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 flex flex-col justify-between gap-4">
            <div class="space-y-4">
                <div class="pb-3 border-b border-slate-200">
                    <h2 class="text-sm font-bold text-slate-900">Kondisi Sarana &amp; Tindakan</h2>
                </div>

                <div class="divide-y divide-slate-200 text-xs">
                    <div class="py-3 first:pt-0 space-y-0.5">
                        <span class="text-slate-500 text-[11px] block">Lokasi Pengambilan</span>
                        <p class="font-semibold text-slate-800">{{ $peminjaman->barang->lokasi_penyimpanan ?? 'Kantor Kelurahan Poris Jaya' }}</p>
                    </div>

                    <div class="py-3 space-y-0.5">
                        <span class="text-slate-500 text-[11px] block">Kondisi Saat Penyerahan</span>
                        <p class="font-semibold text-slate-800">{{ $peminjaman->kondisi_sebelum ?? 'Baik & Lengkap' }}</p>
                    </div>

                    <div class="py-3 last:pb-0 space-y-0.5">
                        <span class="text-slate-500 text-[11px] block">Kondisi Saat Pengembalian</span>
                        <p class="font-semibold text-slate-800">
                            {{ $peminjaman->kondisi_sesudah ?? 'Menunggu Pengembalian' }}
                        </p>
                        @if($peminjaman->tanggal_kembali_aktual)
                            <p class="text-[11px] text-slate-500">Dikembalikan: {{ $peminjaman->tanggal_kembali_aktual->translatedFormat('d F Y') }}</p>
                        @endif
                    </div>
                </div>

                {{-- Panduan & Tombol Tindakan Kontekstual --}}
                <div class="pt-3 border-t border-slate-100 space-y-3 text-xs">
                    @if($peminjaman->status === 'Diajukan')
                        <p class="text-slate-600 leading-relaxed text-[11px]">
                            Permohonan Anda sedang menunggu verifikasi ketersediaan jadwal oleh petugas sarana prasarana kelurahan.
                        </p>

                        <form action="{{ route('warga.peminjaman.batal', $peminjaman->nomor_peminjaman) }}"
                              method="POST"
                              data-confirm-title="Batalkan Permohonan Peminjaman?"
                              data-confirm-message="Permohonan peminjaman fasilitas ini akan dibatalkan dan jadwal pada tanggal tersebut dikosongkan kembali."
                              data-confirm-btn="Ya, Batalkan Peminjaman"
                              data-confirm-type="danger">
                            @csrf
                            @method('PUT')
                            <button type="submit"
                                    class="w-full py-2.5 px-4 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold text-xs transition-colors cursor-pointer">
                                Batalkan Permohonan
                            </button>
                        </form>
                    @elseif(in_array($peminjaman->status, ['Disetujui', 'Sedang Dipinjam'], true))
                        <p class="text-slate-600 leading-relaxed text-[11px]">
                            Harap kembalikan fasilitas paling lambat tanggal <strong>{{ $peminjaman->tanggal_selesai_rencana->translatedFormat('d F Y') }}</strong> dalam keadaan bersih dan lengkap.
                        </p>
                        <a href="{{ route('warga.peminjaman.tanda-terima', $peminjaman->nomor_peminjaman) }}" target="_blank"
                           class="w-full py-2.5 px-4 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs transition-colors inline-flex items-center justify-center gap-2">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                            <span>Cetak Tanda Terima</span>
                        </a>

                        @if($peminjaman->status === 'Disetujui')
                            {{-- Masih bisa dibatalkan selama barang belum diserahkan --}}
                            <form action="{{ route('warga.peminjaman.batal', $peminjaman->nomor_peminjaman) }}"
                                  method="POST"
                                  data-confirm-title="Batalkan Peminjaman?"
                                  data-confirm-message="Peminjaman yang sudah disetujui ini akan dibatalkan dan jadwal pada tanggal tersebut dikosongkan kembali."
                                  data-confirm-btn="Ya, Batalkan Peminjaman"
                                  data-confirm-type="danger">
                                @csrf
                                @method('PUT')
                                <button type="submit"
                                        class="w-full py-2.5 px-4 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold text-xs transition-colors cursor-pointer">
                                    Batalkan Peminjaman
                                </button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-500 leading-relaxed">
                Apabila terdapat perubahan jadwal kegiatan mendadak, harap segera menginformasikan kepada petugas loket Kelurahan Poris Jaya.
            </div>
        </div>

    </div>

    {{-- Riwayat Proses Peminjaman --}}
    <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 space-y-4">
        <div class="pb-3 border-b border-slate-200">
            <h2 class="text-sm font-bold text-slate-900">Riwayat Proses Peminjaman</h2>
        </div>

        <div class="relative pl-6 space-y-5 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-px before:bg-slate-200">
            @forelse($peminjaman->riwayatStatus as $log)
                <div class="relative space-y-1">
                    <span class="absolute -left-[21px] top-1 w-2.5 h-2.5 rounded-full bg-[#0a2647] ring-4 ring-white"></span>
                    <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs">
                        <span class="font-bold text-slate-900">{{ $log->status_baru }}</span>
                        <span class="text-slate-300">&bull;</span>
                        <span class="text-slate-500 text-[11px]">{{ $log->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                        @if($log->user)
                            <span class="text-slate-300">&bull;</span>
                            <span class="text-slate-600 font-medium text-[11px]">{{ $log->user->name }}</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        {{ $log->keterangan ?? 'Status peminjaman diperbarui.' }}
                    </p>
                </div>
            @empty
                <div class="relative space-y-1">
                    <span class="absolute -left-[21px] top-1 w-2.5 h-2.5 rounded-full bg-[#0a2647] ring-4 ring-white"></span>
                    <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs">
                        <span class="font-bold text-slate-900">Diajukan</span>
                        <span class="text-slate-300">&bull;</span>
                        <span class="text-slate-500 text-[11px]">{{ $peminjaman->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                        @if($peminjaman->peminjam)
                            <span class="text-slate-300">&bull;</span>
                            <span class="text-slate-600 font-medium text-[11px]">{{ $peminjaman->peminjam->name }}</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Permohonan peminjaman fasilitas diajukan dan tercatat pada sistem Kelurahan Poris Jaya.
                    </p>
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
