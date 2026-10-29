@extends('layouts.petugas', ['title' => 'Penanganan Peminjaman: ' . $peminjaman->nomor_peminjaman])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Breadcrumb & Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-teal-700 transition">Dashboard</a>
                <span>/</span>
                <a href="{{ route('petugas.peminjaman.index') }}" class="hover:text-teal-700 transition">Peminjaman Inventaris</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">{{ $peminjaman->nomor_peminjaman }}</span>
            </nav>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-xl sm:text-2xl font-extrabold text-[#0a2647] tracking-tight">
                    {{ $peminjaman->barang->nama_barang ?? 'Fasilitas Kelurahan' }}
                </h1>
                <span class="px-2.5 py-1 rounded-lg text-xs font-extrabold border {{ $peminjaman->status_badge }}">
                    {{ $peminjaman->status }}
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1 font-mono">
                Nomor Tiket: <strong class="text-[#0a2647]">{{ $peminjaman->nomor_peminjaman }}</strong> &bull; Diajukan pada {{ $peminjaman->created_at->isoFormat('dddd, D MMMM Y [pukul] HH:mm') }} WIB
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('petugas.peminjaman.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs shadow-2xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Antrean</span>
            </a>

            <a href="{{ route('warga.peminjaman.tanda-terima', $peminjaman->nomor_peminjaman) }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs shadow-2xs transition"
               title="Cetak Berita Acara Peminjaman">
                <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak Tanda Terima</span>
            </a>
        </div>
    </div>

    @include('components.alert')

    {{-- Main Content Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- LEFT COLUMN: Data Pemohon & Rincian Barang (8 Cols) --}}
        <div class="lg:col-span-8 space-y-6">

            {{-- 1. Data Pemohon --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                        <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Identitas Pemohon</h2>
                    </div>
                    <span class="text-[11px] font-mono text-slate-400">ID Warga #{{ $peminjaman->peminjam->id ?? '-' }}</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Nama Lengkap</span>
                        <p class="font-bold text-slate-900 text-sm mt-0.5">{{ $peminjaman->peminjam->name ?? '-' }}</p>
                    </div>

                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">NIK Kependudukan</span>
                        <p class="font-mono font-bold text-[#0a2647] text-sm mt-0.5">{{ $peminjaman->peminjam->nik ?? '-' }}</p>
                    </div>

                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Nomor Telepon / WhatsApp</span>
                        <div class="flex items-center justify-between mt-0.5">
                            <p class="font-bold text-slate-800">{{ $peminjaman->peminjam->no_hp ?? '-' }}</p>
                            @if(!empty($peminjaman->peminjam->no_hp))
                                @php
                                    $cleanHp = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $peminjaman->peminjam->no_hp));
                                @endphp
                                <a href="https://wa.me/{{ $cleanHp }}?text=Halo%20Bpk/Ibu%20{{ urlencode($peminjaman->peminjam->name ?? 'Warga') }},%20kami%20dari%20Kelurahan%20Poris%20Jaya%20mengenai%20permohonan%20peminjaman%20{{ urlencode($peminjaman->barang->nama_barang ?? 'aset') }}%20dengan%20nomor%20tiket%20{{ $peminjaman->nomor_peminjaman }}."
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
                            RT {{ $peminjaman->peminjam->rt ?? '001' }} / RW {{ $peminjaman->peminjam->rw ?? '001' }}, Kel. Poris Jaya
                        </p>
                    </div>
                </div>
            </div>

            {{-- 2. Rincian Barang & Ketersediaan Stok --}}
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Rincian Sarana & Jadwal</h2>
                    </div>
                    <span class="font-mono text-xs text-slate-400">{{ $peminjaman->barang->kode_barang ?? '-' }}</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Nama Barang</span>
                        <p class="font-bold text-slate-900 text-sm mt-0.5">{{ $peminjaman->barang->nama_barang ?? '-' }}</p>
                        <span class="text-[11px] text-slate-500">{{ $peminjaman->barang->kategori ?? 'Umum' }}</span>
                    </div>

                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Jumlah Permohonan</span>
                        <p class="font-extrabold text-amber-800 text-base mt-0.5">{{ $peminjaman->jumlah_pinjam }} Unit</p>
                        <span class="text-[11px] text-slate-500">Sisa Stok Gudang: <strong>{{ $peminjaman->barang->jumlah_tersedia }}</strong> Unit</span>
                    </div>

                    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70">
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Kondisi & Lokasi</span>
                        <div class="mt-0.5">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ $peminjaman->barang->kondisi_badge }}">
                                {{ $peminjaman->barang->kondisi }}
                            </span>
                        </div>
                        <span class="text-[11px] text-slate-500 block mt-1 truncate">{{ $peminjaman->barang->lokasi_penyimpanan ?? 'Kantor Kelurahan' }}</span>
                    </div>
                </div>

                {{-- Jadwal Peminjaman --}}
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                    <div>
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Tanggal Mulai Pinjam</span>
                        <p class="font-bold text-slate-900 mt-0.5">{{ $peminjaman->tanggal_mulai->isoFormat('dddd, D MMMM Y') }}</p>
                    </div>
                    <div>
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Rencana Kembali</span>
                        <p class="font-bold text-slate-900 mt-0.5">{{ $peminjaman->tanggal_selesai_rencana->isoFormat('dddd, D MMMM Y') }}</p>
                    </div>
                    <div>
                        <span class="text-slate-400 text-[10px] font-bold uppercase tracking-wider block">Durasi Peminjaman</span>
                        <p class="font-extrabold text-teal-800 mt-0.5">{{ $peminjaman->durasi_hari }} Hari</p>
                        @if($peminjaman->tanggal_kembali_aktual)
                            <span class="text-[10px] text-emerald-700 block font-semibold">
                                Kembali aktual: {{ $peminjaman->tanggal_kembali_aktual->isoFormat('D MMM Y') }}
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Tujuan Kegiatan --}}
                <div class="bg-amber-50/40 p-4 rounded-2xl border border-amber-200/60 space-y-1.5">
                    <span class="text-amber-800 text-[10px] font-extrabold uppercase tracking-wider block flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Keperluan & Rangkaian Kegiatan Acara:
                    </span>
                    <p class="text-slate-800 text-xs sm:text-sm leading-relaxed bg-white/90 p-3.5 rounded-xl border border-amber-200/50 whitespace-pre-line">
                        {{ $peminjaman->tujuan_peminjaman }}
                    </p>
                </div>

                {{-- Status Kondisi Barang --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-0.5">
                        <span class="text-slate-400 text-[10px] block font-bold uppercase tracking-wider">Kondisi Saat Penyerahan</span>
                        <span class="font-bold text-slate-900">{{ $peminjaman->kondisi_sebelum ?? 'Baik & Lengkap' }}</span>
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-0.5">
                        <span class="text-slate-400 text-[10px] block font-bold uppercase tracking-wider">Kondisi Saat Pengembalian</span>
                        <span class="font-bold text-slate-900">{{ $peminjaman->kondisi_sesudah ?? 'Menunggu Pengembalian' }}</span>
                    </div>
                </div>
            </div>

            {{-- 3. Log Catatan Verifikator --}}
            @if($peminjaman->catatan_petugas)
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-3">
                    <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
                        <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                        <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Catatan Petugas Kelurahan</h2>
                    </div>
                    <div class="p-4 rounded-2xl bg-teal-50/50 border border-teal-200/70 text-xs text-slate-800 leading-relaxed">
                        {{ $peminjaman->catatan_petugas }}
                    </div>
                    @if($peminjaman->petugas)
                        <div class="text-[11px] text-slate-400">
                            Petugas verifikator: <strong class="text-slate-600">{{ $peminjaman->petugas->name }}</strong>
                        </div>
                    @endif
                </div>
            @endif

        </div>

        {{-- RIGHT COLUMN: Form Aksi Petugas (4 Cols) --}}
        <div class="lg:col-span-4 space-y-6">

            {{-- Formulir Pembaruan Status --}}
            @if(empty($statusTujuan))
                {{-- Status Final (Dikembalikan atau Ditolak) --}}
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <span class="w-2.5 h-2.5 rounded-full {{ $peminjaman->status === 'Dikembalikan' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                        <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Status Peminjaman</h2>
                    </div>

                    @if($peminjaman->status === 'Dikembalikan')
                        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-4 text-emerald-900 space-y-2">
                            <div class="flex items-center gap-2 text-sm font-extrabold text-emerald-800">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Peminjaman Telah Selesai</span>
                            </div>
                            <p class="text-xs text-emerald-800 leading-relaxed">
                                Seluruh barang inventaris telah dikembalikan ke kelurahan. Stok inventaris telah otomatis dipulihkan ke gudang.
                            </p>
                        </div>
                    @else
                        <div class="bg-rose-50 border border-rose-200 rounded-2xl p-4 text-rose-900 space-y-2">
                            <div class="flex items-center gap-2 text-sm font-extrabold text-rose-800">
                                <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                <span>Permohonan Ditolak / Dibatalkan</span>
                            </div>
                            <p class="text-xs text-rose-800 leading-relaxed">
                                Permohonan peminjaman ini telah ditolak atau dibatalkan. Tidak ada alokasi aset yang terikat.
                            </p>
                        </div>
                    @endif
                </div>
            @else
                {{-- Form Aksi Berjenjang Aktif --}}
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                        <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">Aksi Verifikasi Petugas</h2>
                    </div>

                    <form action="{{ route('petugas.peminjaman.status.update', $peminjaman->nomor_peminjaman) }}"
                          method="POST"
                          class="space-y-4"
                          onsubmit="return confirm('Apakah Anda yakin ingin memproses pembaruan status peminjaman ini?')">
                        @csrf
                        @method('PUT')

                        {{-- Pilihan Status Tujuan --}}
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700">
                                Pilih Tindakan / Status Baru <span class="text-rose-500">*</span>
                            </label>
                            
                            @foreach($statusTujuan as $st)
                                <label class="flex items-start gap-2.5 p-3 rounded-xl border border-slate-200 hover:border-teal-500 hover:bg-teal-50/30 cursor-pointer transition has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50/50">
                                    <input type="radio" name="status" value="{{ $st }}"
                                           class="mt-0.5 text-teal-600 focus:ring-teal-500"
                                           {{ old('status') === $st || (count($statusTujuan) === 1 && $loop->first) ? 'checked' : '' }} required>
                                    <div class="text-xs">
                                        <span class="font-extrabold text-slate-900 block">{{ $st }}</span>
                                        <span class="text-[11px] text-slate-500 block mt-0.5">
                                            @if($st === 'Disetujui')
                                                Setujui permohonan. Stok barang otomatis dialokasikan (berkurang {{ $peminjaman->jumlah_pinjam }} unit).
                                            @elseif($st === 'Sedang Dipinjam')
                                                Serahkan barang kepada warga. Barang mulai berada di bawah tanggung jawab pemohon.
                                            @elseif($st === 'Dikembalikan')
                                                Konfirmasi penerimaan barang kembali. Stok otomatis bertambah kembali (pulih {{ $peminjaman->jumlah_pinjam }} unit).
                                            @elseif($st === 'Ditolak')
                                                Tolak permohonan (jadwal bentrok, stok tidak mencukupi, dsb).
                                            @endif
                                        </span>
                                    </div>
                                </label>
                            @endforeach
                            @error('status')
                                <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Kondisi Sebelum (Jika menuju 'Sedang Dipinjam') --}}
                        @if(in_array('Sedang Dipinjam', $statusTujuan))
                            <div class="space-y-1">
                                <label for="kondisi_sebelum" class="block text-xs font-bold text-slate-700">
                                    Kondisi Fisik Saat Penyerahan
                                </label>
                                <input type="text" id="kondisi_sebelum" name="kondisi_sebelum"
                                       value="{{ old('kondisi_sebelum', $peminjaman->kondisi_sebelum ?? 'Baik & Lengkap') }}"
                                       placeholder="Contoh: Baik & Lengkap, Baut lengkap"
                                       class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                            </div>
                        @endif

                        {{-- Kondisi Sesudah (Jika menuju 'Dikembalikan') --}}
                        @if(in_array('Dikembalikan', $statusTujuan))
                            <div class="space-y-1">
                                <label for="kondisi_sesudah" class="block text-xs font-bold text-slate-700">
                                    Kondisi Fisik Saat Pengembalian <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" id="kondisi_sesudah" name="kondisi_sesudah"
                                       value="{{ old('kondisi_sesudah', 'Kembali dalam kondisi baik dan lengkap') }}" required
                                       placeholder="Contoh: Lengkap, bersih, tidak ada cacat"
                                       class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                            </div>
                        @endif

                        {{-- Catatan Petugas --}}
                        <div class="space-y-1">
                            <label for="catatan_petugas" class="block text-xs font-bold text-slate-700">
                                Catatan / Pesan Petugas untuk Warga
                            </label>
                            <textarea id="catatan_petugas" name="catatan_petugas" rows="3"
                                      placeholder="Tuliskan catatan verifikasi, jam pengambilan yang disepakati, atau alasan penolakan jika ditolak..."
                                      class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600 leading-relaxed">{{ old('catatan_petugas', $peminjaman->catatan_petugas) }}</textarea>
                            @error('catatan_petugas')
                                <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Submit Button --}}
                        <button type="submit"
                                class="w-full py-2.5 px-4 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-bold text-xs shadow-md shadow-teal-700/20 transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Simpan Perubahan Status</span>
                        </button>
                    </form>
                </div>
            @endif

            {{-- SOP Pelayanan Inventaris --}}
            <div class="bg-slate-50 rounded-3xl border border-slate-200/80 p-5 space-y-3">
                <div class="flex items-center gap-2 text-xs font-extrabold text-[#0a2647] uppercase tracking-wider">
                    <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>SOP Penanganan Peminjaman</span>
                </div>
                <ul class="text-[11px] text-slate-600 space-y-1.5 list-disc pl-4 leading-relaxed">
                    <li>Periksa jadwal acara dan ketersediaan stok agar tidak terjadi bentrok antar RW.</li>
                    <li>Sistem secara otomatis mengunci kuota stok ketika status diubah menjadi <strong>Disetujui</strong>.</li>
                    <li>Saat penyerahan barang, pastikan pemohon menandatangani lembar serah terima.</li>
                    <li>Saat pengembalian, periksa kelengkapan fisik sebelum mengubah status menjadi <strong>Dikembalikan</strong>.</li>
                </ul>
            </div>

        </div>

    </div>

</div>
@endsection
