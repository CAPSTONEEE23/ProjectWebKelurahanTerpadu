@extends('layouts.warga', ['title' => 'Formulir ' . $layanan->nama_layanan])

@section('content')
<div class="max-w-4xl mx-auto space-y-6 sm:space-y-8">

    {{-- Breadcrumb & Back --}}
    <div>
        <nav class="flex items-center gap-2 text-xs text-slate-500 mb-1">
            <a href="{{ route('warga.dashboard') }}" class="hover:text-[#144272] transition">Dashboard</a>
            <span>/</span>
            <a href="{{ route('warga.permohonan.create') }}" class="hover:text-[#144272] transition">Pilih Jenis Surat</a>
            <span>/</span>
            <span class="text-[#0a2647] font-semibold">{{ $layanan->nama_layanan }}</span>
        </nav>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mt-2">
            <div>
                <span class="px-2.5 py-0.5 text-[10px] font-bold rounded bg-[#144272]/10 text-[#144272] uppercase tracking-wider">
                    Formulir Permohonan
                </span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#0a2647] mt-1">{{ $layanan->nama_layanan }}</h2>
            </div>
            <div class="flex items-center gap-2 text-xs">
                @if($layanan->perlu_pengantar_rt_rw)
                    <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-800 font-bold border border-amber-200">
                        Alur: Verifikasi RT/RW &rarr; Kelurahan
                    </span>
                @else
                    <span class="px-3 py-1 rounded-full bg-blue-50 text-[#144272] font-bold border border-blue-200">
                        Alur: Langsung Kelurahan
                    </span>
                @endif
                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 font-medium border border-slate-200">
                    Est. {{ $layanan->estimasi_hari }} Hari Kerja
                </span>
            </div>
        </div>
    </div>

    {{-- Deskripsi Singkat Layanan --}}
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 text-xs text-slate-600 leading-relaxed shadow-xs flex items-start gap-3">
        <svg class="w-5 h-5 text-[#144272] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div>
            <span class="font-bold text-slate-800">Tentang Layanan Ini: </span>
            <span>{{ $layanan->deskripsi }}</span>
        </div>
    </div>

    @include('components.alert')

    {{-- Form Pengajuan Surat --}}
    <form method="POST" action="{{ route('warga.permohonan.store') }}" enctype="multipart/form-data" class="space-y-6 sm:space-y-8">
        @csrf
        <input type="hidden" name="jenis_layanan_id" value="{{ $layanan->id }}">

        {{-- BAGIAN 1: Data Identitas Pemohon --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-[#144272] text-white flex items-center justify-center font-bold text-xs">1</span>
                    <h3 class="text-sm font-bold text-slate-900">Data Identitas Pemohon (Warga)</h3>
                </div>
                <span class="text-[11px] text-slate-500 italic">Otomatis dari Akun</span>
            </div>
            <div class="p-6 space-y-4 text-xs">
                <div class="p-3.5 rounded-xl bg-blue-50/70 border border-blue-100 text-[11px] text-slate-600 flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-[#144272] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <span>Data di bawah ini disinkronkan secara otomatis dari profil kependudukan Anda. Jika terdapat perubahan data pribadi, silakan perbarui melalui menu <a href="{{ route('profile') }}" class="font-bold text-[#144272] underline">Profil Saya</a>.</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Nomor Induk Kependudukan (NIK)</label>
                        <input type="text" value="{{ $user->nik }}" readonly class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-xs font-mono font-bold text-slate-700 cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Nama Lengkap Sesuai KTP</label>
                        <input type="text" value="{{ $user->name }}" readonly class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Nomor HP / WhatsApp Aktif</label>
                        <input type="text" value="{{ $user->no_hp }}" readonly class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-xs font-medium text-slate-700 cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Wilayah Rukun Tetangga / Warga</label>
                        <input type="text" value="RT {{ $user->rt ?? '001' }} / RW {{ $user->rw ?? '001' }} — Kel. Poris Jaya" readonly class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-xs font-medium text-slate-700 cursor-not-allowed">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Alamat Domisili Terdaftar</label>
                        <input type="text" value="{{ $user->alamat }}" readonly class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-xs font-medium text-slate-700 cursor-not-allowed">
                    </div>
                </div>
            </div>
        </div>

        {{-- BAGIAN 2: Keperluan / Keterangan Pengajuan --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-[#144272] text-white flex items-center justify-center font-bold text-xs">2</span>
                    <h3 class="text-sm font-bold text-slate-900">Keperluan & Keterangan Pengajuan</h3>
                </div>
                <span class="text-[11px] font-bold text-rose-600">*Wajib Diisi</span>
            </div>
            <div class="p-6 space-y-2 text-xs">
                <label for="catatan_pemohon" class="block font-bold text-slate-700">
                    Jelaskan Maksud / Tujuan Pembuatan Surat Ini <span class="text-rose-600">*</span>
                </label>
                <textarea id="catatan_pemohon" name="catatan_pemohon" rows="3" required
                    placeholder="Contoh: Surat ini diajukan untuk kelengkapan berkas melamar pekerjaan di PT ..., pendaftaran beasiswa anak, pengurusan izin usaha mikro, dll."
                    class="w-full px-4 py-3 bg-slate-50/50 border @error('catatan_pemohon') border-rose-400 @else border-slate-200 @enderror rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-[#144272] focus:outline-hidden transition-all">{{ old('catatan_pemohon') }}</textarea>
                @error('catatan_pemohon')
                    <p class="text-rose-600 text-[11px] font-medium">{{ $message }}</p>
                @enderror
                <p class="text-slate-400 text-[11px]">Tuliskan secara jelas agar petugas dapat mencantumkan keterangan yang tepat pada surat resmi Anda.</p>
            </div>
        </div>

        {{-- BAGIAN 3: Unggah Berkas Persyaratan Dinamis --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-[#144272] text-white flex items-center justify-center font-bold text-xs">3</span>
                    <h3 class="text-sm font-bold text-slate-900">Unggah Berkas Dokumen Persyaratan</h3>
                </div>
                <span class="text-[11px] text-slate-500">Format: PDF, JPG, PNG (Maks. 2 MB)</span>
            </div>
            <div class="p-6 space-y-5">
                @foreach($layanan->syarat as $syarat)
                    @php $fieldName = 'syarat_' . $syarat->id; @endphp
                    <div class="p-4 rounded-xl border @error($fieldName) border-rose-300 bg-rose-50/30 @else border-slate-200 bg-slate-50/50 @enderror space-y-2.5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h4 class="text-xs font-bold text-slate-800">{{ $syarat->nama_syarat }}</h4>
                                    @if($syarat->is_wajib)
                                        <span class="px-2 py-0.5 text-[9px] font-extrabold rounded bg-rose-50 text-rose-700 border border-rose-200 uppercase">Wajib</span>
                                    @else
                                        <span class="px-2 py-0.5 text-[9px] font-semibold rounded bg-slate-200 text-slate-700">Opsional</span>
                                    @endif
                                </div>
                                @if($syarat->keterangan)
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $syarat->keterangan }}</p>
                                @endif
                            </div>
                            <span class="text-[10px] text-slate-400 font-mono shrink-0">Maks. {{ round($syarat->max_size_kb / 1024, 1) }} MB</span>
                        </div>

                        {{-- Input File Custom --}}
                        <div class="flex items-center gap-3">
                            <label class="cursor-pointer inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-white border border-slate-300 hover:border-[#144272] text-slate-700 text-xs font-semibold shadow-2xs transition">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                <span>Pilih Berkas</span>
                                <input type="file" name="{{ $fieldName }}" id="{{ $fieldName }}"
                                    accept=".pdf,.jpg,.jpeg,.png"
                                    class="hidden file-input-trigger"
                                    data-target="label-{{ $fieldName }}"
                                    {{ $syarat->is_wajib ? 'required' : '' }}>
                            </label>
                            <span id="label-{{ $fieldName }}" class="text-xs text-slate-400 italic truncate max-w-xs">Belum ada file dipilih</span>
                        </div>

                        @error($fieldName)
                            <p class="text-rose-600 text-[11px] font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </div>
        </div>

        {{-- BAGIAN 4: Pernyataan & Tombol Aksi --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-5">
            <label class="flex items-start gap-3 cursor-pointer group">
                <input type="checkbox" name="pernyataan" value="1" required class="w-4 h-4 rounded text-[#144272] border-slate-300 focus:ring-[#144272] mt-0.5">
                <span class="text-xs text-slate-600 leading-relaxed group-hover:text-slate-900 transition">
                    Saya menyatakan dengan sebenar-benarnya bahwa semua data dan dokumen lampiran yang saya unggah adalah <strong>asli, sah, dan dapat dipertanggungjawabkan</strong> secara hukum.
                </span>
            </label>
            @error('pernyataan')
                <p class="text-rose-600 text-[11px] font-medium">{{ $message }}</p>
            @enderror

            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                <a href="{{ route('warga.permohonan.create') }}" class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 text-center transition">
                    &larr; Batalkan & Kembali
                </a>
                <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Kirim Permohonan Surat Sekarang</span>
                </button>
            </div>
        </div>

    </form>

</div>

{{-- Script Update Nama File saat Dipilih --}}
<script>
    document.querySelectorAll('.file-input-trigger').forEach(input => {
        input.addEventListener('change', function() {
            const targetId = this.getAttribute('data-target');
            const label = document.getElementById(targetId);
            if (this.files && this.files.length > 0) {
                const file = this.files[0];
                const sizeMb = (file.size / 1024 / 1024).toFixed(2);
                label.textContent = `${file.name} (${sizeMb} MB)`;
                label.classList.remove('text-slate-400', 'italic');
                label.classList.add('text-emerald-700', 'font-semibold');
            } else {
                label.textContent = 'Belum ada file dipilih';
                label.classList.add('text-slate-400', 'italic');
                label.classList.remove('text-emerald-700', 'font-semibold');
            }
        });
    });
</script>
@endsection
