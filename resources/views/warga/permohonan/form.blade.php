@extends('layouts.warga', ['title' => 'Formulir ' . $layanan->nama_layanan])

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas (Tanpa Kotak Banner) --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex flex-wrap items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('warga.dashboard') }}" class="hover:text-[#0d5c9f] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('warga.permohonan.create') }}" class="hover:text-[#0d5c9f] transition-colors">Ajukan Surat Baru</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Formulir</span>
            </nav>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">{{ $layanan->nama_layanan }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Lengkapi formulir di bawah ini dengan benar. Kolom bertanda <span class="text-rose-600 font-bold">*</span> wajib diisi.
            </p>
        </div>

        <a href="{{ route('warga.permohonan.create') }}"
           class="inline-flex items-center justify-center px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors shrink-0 self-start sm:self-auto">
            Kembali
        </a>
    </div>

    {{-- Satu Lembar Kartu Formulir Putih Utuh (Gaya Formulir Layanan Pemerintahan) --}}
    <form id="form-pengajuan-surat"
          method="POST"
          action="{{ route('warga.permohonan.store') }}"
          enctype="multipart/form-data"
          class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-8 space-y-8">
        @csrf
        <input type="hidden" name="jenis_layanan_id" value="{{ $layanan->id }}">

        {{-- ========== 1. DESKRIPSI LAYANAN ========== --}}
        <section class="space-y-3">
            <h2 class="text-sm font-bold uppercase tracking-wide text-slate-900">Deskripsi Layanan</h2>
            <div class="rounded-xl bg-[#fff3cd] border border-[#f0d37b] p-4 sm:p-5 text-xs sm:text-[13px] text-slate-900 space-y-1.5 leading-relaxed">
                @if($layanan->deskripsi)
                    <p>{{ $layanan->deskripsi }}</p>
                @endif
                <p>
                    Waktu Penyelesaian: Estimasi penyelesaian layanan adalah <strong>{{ $layanan->estimasi_hari }} hari kerja</strong> setelah berkas dinyatakan lengkap.
                </p>
                <p class="italic text-slate-700 text-xs">
                    Catatan: Hari Sabtu, Minggu, dan hari libur nasional (tanggal merah) tidak termasuk dalam perhitungan waktu penyelesaian layanan.
                </p>
            </div>
        </section>

        {{-- ========== 2. DATA PEMOHON (BERJEJER RAPI KE BAWAH) ========== --}}
        <section class="space-y-4 pt-6 border-t border-slate-200">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wide text-slate-900">Data Pemohon</h2>
                    <p class="text-[11px] text-slate-500 mt-0.5">Terisi otomatis dari profil akun Anda.</p>
                </div>
                <a href="{{ route('profile') }}"
                   class="text-xs font-semibold text-slate-900 hover:text-[#0d5c9f] hover:underline transition-colors shrink-0">
                    Perbarui Profil
                </a>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1.5">Nomor Induk Kependudukan (NIK) <span class="text-rose-600">*</span></label>
                    <input type="text" value="{{ $user->nik }}" disabled
                           class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-slate-300 text-xs sm:text-sm font-medium text-slate-800 disabled:opacity-100 cursor-not-allowed select-none focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1.5">Nama Lengkap <span class="text-rose-600">*</span></label>
                    <input type="text" value="{{ $user->name }}" disabled
                           class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-slate-300 text-xs sm:text-sm font-medium text-slate-800 disabled:opacity-100 cursor-not-allowed select-none focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1.5">Nomor Handphone / WhatsApp <span class="text-rose-600">*</span></label>
                    <input type="text" value="{{ $user->no_hp ?? '-' }}" disabled
                           class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-slate-300 text-xs sm:text-sm font-medium text-slate-800 disabled:opacity-100 cursor-not-allowed select-none focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1.5">Wilayah Domisili (RT / RW) <span class="text-rose-600">*</span></label>
                    <input type="text" value="RT {{ $user->rt ?? '001' }} / RW {{ $user->rw ?? '001' }}, Kelurahan Poris Jaya" disabled
                           class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-slate-300 text-xs sm:text-sm font-medium text-slate-800 disabled:opacity-100 cursor-not-allowed select-none focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1.5">Alamat Lengkap <span class="text-rose-600">*</span></label>
                    <input type="text" value="{{ $user->alamat ?? '-' }}" disabled
                           class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-slate-300 text-xs sm:text-sm font-medium text-slate-800 disabled:opacity-100 cursor-not-allowed select-none focus:outline-none">
                </div>
            </div>
        </section>

        {{-- ========== 2B. DATA USAHA (KHUSUS SKU) ========== --}}
        @if(strtoupper((string) $layanan->kode_layanan) === 'SKU')
            <section class="space-y-4 pt-6 border-t border-slate-200">
                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wide text-slate-900">Data Usaha</h2>
                    <p class="text-[11px] text-slate-500 mt-0.5">Informasi usaha yang akan dicantumkan pada Surat Keterangan Usaha (SKU).</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="nama_usaha" class="block text-xs font-bold text-slate-800">
                            Nama Usaha <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" id="nama_usaha" name="nama_usaha" value="{{ old('nama_usaha') }}" required
                               placeholder="Contoh: Warung Sembako Berkah Jaya"
                               class="w-full px-3.5 py-2.5 bg-white border @error('nama_usaha') border-rose-500 @else border-slate-300 @enderror rounded-lg text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition">
                        @error('nama_usaha')
                            <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="jenis_usaha" class="block text-xs font-bold text-slate-800">
                            Jenis / Bidang Usaha <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" id="jenis_usaha" name="jenis_usaha" value="{{ old('jenis_usaha') }}" required
                               placeholder="Contoh: Perdagangan Sembako / Kuliner"
                               class="w-full px-3.5 py-2.5 bg-white border @error('jenis_usaha') border-rose-500 @else border-slate-300 @enderror rounded-lg text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition">
                        @error('jenis_usaha')
                            <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2 space-y-1.5">
                        <label for="alamat_usaha" class="block text-xs font-bold text-slate-800">
                            Alamat Lokasi Usaha <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" id="alamat_usaha" name="alamat_usaha" value="{{ old('alamat_usaha', $user->alamat) }}" required
                               placeholder="Contoh: Jl. KH. Maulana Hasanudin No. 12, RT 004/RW 005, Kel. Poris Jaya"
                               class="w-full px-3.5 py-2.5 bg-white border @error('alamat_usaha') border-rose-500 @else border-slate-300 @enderror rounded-lg text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition">
                        @error('alamat_usaha')
                            <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>
        @endif

        {{-- ========== 3. KEPERLUAN PENGAJUAN ========== --}}
        <section class="space-y-4 pt-6 border-t border-slate-200">
            <h2 class="text-sm font-bold uppercase tracking-wide text-slate-900">Keperluan Pengajuan</h2>

            <div class="space-y-1.5">
                <label for="catatan_pemohon" class="block text-xs font-bold text-slate-800">
                    Tujuan / Keperluan Pembuatan Surat <span class="text-rose-600">*</span>
                </label>
                @php
                    $contohKeperluan = strtoupper((string) $layanan->kode_layanan) === 'SKBMR'
                        ? 'Contoh: Persyaratan pengajuan KPR rumah bersubsidi (FLPP) di Bank BTN Cabang Tangerang.'
                        : 'Contoh: Persyaratan administrasi melamar pekerjaan di PT ..., pengajuan beasiswa pendidikan anak, atau pengurusan usaha mikro.';
                @endphp
                <textarea id="catatan_pemohon" name="catatan_pemohon" rows="3" required
                          placeholder="{{ $contohKeperluan }}"
                          class="w-full px-3.5 py-2.5 bg-white border @error('catatan_pemohon') border-rose-500 @else border-slate-300 @enderror rounded-lg text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition">{{ old('catatan_pemohon') }}</textarea>
                @error('catatan_pemohon')
                    <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                @enderror
                <p class="text-[11px] text-slate-500">
                    Tuliskan tujuan pengajuan secara spesifik agar redaksi keterangan pada surat resmi sesuai dengan kebutuhan Anda.
                </p>
            </div>
        </section>

        {{-- ========== 4. UNGGAH FILE PERSYARATAN ========== --}}
        <section class="space-y-4 pt-6 border-t border-slate-200">
            <h2 class="text-sm font-bold uppercase tracking-wide text-slate-900">Unggah Berkas Persyaratan</h2>

            {{-- Kotak Panduan Foto/Scan Berkas (Kuning Solid Jelas) --}}
            <div class="rounded-xl bg-[#fff3cd] border border-[#f0d37b] p-4 sm:p-5 text-xs text-slate-900 leading-relaxed">
                <ol class="list-decimal list-inside space-y-1">
                    <li>Pastikan dokumen yang difoto atau dipindai adalah dokumen <strong>ASLI</strong>.</li>
                    <li>Pastikan tulisan dan foto pada dokumen terlihat jelas, terang, dan tidak buram agar mudah diverifikasi petugas.</li>
                    <li>Pastikan seluruh bagian dokumen <strong>tidak terpotong</strong> atau tertutupi objek apa pun.</li>
                    <li>Dokumen dapat diunggah dalam format <strong>PDF, JPG, JPEG, atau PNG</strong> sesuai batas ukuran tiap berkas.</li>
                </ol>
            </div>

            {{-- Daftar Kolom Upload Persyaratan (Grid 2 Kolom + Ikon Dokumen + Info Ukuran & Tipe) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5 pt-2">
                @forelse($layanan->syarat as $syarat)
                    @php
                        $fieldName = 'syarat_' . $syarat->id;
                        $maxMb = round(($syarat->max_size_kb ?? 2048) / 1024, 1);
                    @endphp
                    <div class="space-y-2 @error($fieldName) p-3 rounded-xl bg-rose-50 border border-rose-300 @enderror">
                        <label for="{{ $fieldName }}" class="block text-xs sm:text-[13px] font-bold text-slate-900">
                            {{ $syarat->nama_syarat }}
                            @if($syarat->is_wajib)
                                <span class="text-rose-600">*</span>
                            @elseif(!str_contains(strtolower($syarat->nama_syarat), '(opsional)'))
                                <span class="text-[11px] font-normal text-slate-500">(Opsional)</span>
                            @endif
                        </label>

                        <div class="flex items-center gap-3.5">
                            {{-- Ikon Dokumen Upload --}}
                            <div id="icon-{{ $fieldName }}" class="w-12 h-14 shrink-0 text-slate-900 transition-colors">
                                <svg class="w-full h-full" viewBox="0 0 48 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M12 2H40C43.3137 2 46 4.68629 46 8V48C46 51.3137 43.3137 54 40 54H8C4.68629 54 2 51.3137 2 48V14L12 2Z" fill="#FFFFFF" stroke="currentColor" stroke-width="2.2"/>
                                    <path d="M2 14L12 2H40C43.3137 2 46 4.68629 46 8V20H2V14Z" fill="currentColor"/>
                                    <path d="M12 2V11C12 12.6569 10.6569 14 9 14H2L12 2Z" fill="#CBD5E1"/>
                                    <path d="M24 44V29M24 29L18 35M24 29L30 35" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>

                            {{-- Meta Ukuran/Tipe + Kotak Pilih Berkas --}}
                            <div class="flex-1 min-w-0 space-y-1.5">
                                <p id="meta-{{ $fieldName }}" class="text-[11px] font-semibold text-slate-600 truncate">
                                    Ukuran : <span class="font-normal text-slate-500">-</span>
                                    <span class="mx-1 text-slate-300">|</span>
                                    Tipe : <span class="font-normal text-slate-500">-</span>
                                    <span class="mx-1 text-slate-300">|</span>
                                    <span class="font-normal text-slate-500">Maks. {{ $maxMb }} MB</span>
                                </p>

                                <label class="relative flex items-center gap-2.5 w-full px-2.5 py-2 rounded-lg bg-white border @error($fieldName) border-rose-400 @else border-slate-300 hover:border-[#0d5c9f]/60 @enderror transition-colors cursor-pointer">
                                    <span class="px-3 py-1 rounded bg-slate-200 hover:bg-[#0d5c9f] hover:text-white text-slate-800 text-xs font-semibold transition-colors shrink-0">
                                        Pilih Berkas
                                    </span>
                                    <span id="label-{{ $fieldName }}" class="text-xs text-slate-500 truncate">
                                        Belum ada berkas
                                    </span>
                                    <input type="file" name="{{ $fieldName }}" id="{{ $fieldName }}"
                                           accept=".pdf,.jpg,.jpeg,.png"
                                           class="sr-only file-input-trigger"
                                           data-target="label-{{ $fieldName }}"
                                           data-meta="meta-{{ $fieldName }}"
                                           data-icon="icon-{{ $fieldName }}"
                                           data-max="{{ $maxMb }}"
                                           {{ $syarat->is_wajib ? 'required' : '' }}>
                                </label>
                            </div>
                        </div>

                        @if($syarat->keterangan)
                            <p class="text-[11px] text-slate-500 pl-[62px]">{{ $syarat->keterangan }}</p>
                        @endif
                        @error($fieldName)
                            <p class="text-rose-600 text-[11px] font-semibold pl-[62px]">{{ $message }}</p>
                        @enderror
                    </div>
                @empty
                    <p class="text-xs text-slate-500 md:col-span-2">Layanan ini tidak memerlukan unggahan dokumen tambahan.</p>
                @endforelse
            </div>
        </section>

        {{-- ========== 5. PERNYATAAN & TOMBOL AKSI ========== --}}
        <section class="pt-6 border-t border-slate-200 space-y-5">
            <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" name="pernyataan" value="1" required
                       class="w-4 h-4 rounded text-slate-900 border-slate-300 focus:ring-[#0d5c9f] mt-0.5 shrink-0">
                <span class="text-xs text-slate-700 leading-relaxed">
                    Saya menyatakan bahwa seluruh data dan berkas persyaratan yang saya unggah adalah benar, sah, dan sesuai dengan dokumen asli. <span class="text-rose-600 font-bold">*</span>
                </span>
            </label>
            @error('pernyataan')
                <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
            @enderror

            <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-3 pt-2">
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <a href="{{ route('warga.permohonan.create') }}"
                       class="flex-1 sm:flex-none px-4 py-2.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 text-center transition-colors">
                        Kembali
                    </a>
                    <button type="button" id="btn-reset-form"
                            class="flex-1 sm:flex-none px-4 py-2.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 text-center transition-colors cursor-pointer">
                        Reset Isian
                    </button>
                </div>

                <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-2.5 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-bold text-xs sm:text-sm shadow-2xs transition-colors cursor-pointer">
                    Kirim Permohonan
                </button>
            </div>
        </section>

    </form>

</div>

@push('scripts')
<script>
(function() {
    const form = document.getElementById('form-pengajuan-surat');
    const catatanEl = document.getElementById('catatan_pemohon');
    const resetBtn = document.getElementById('btn-reset-form');
    const draftKey = 'porisjaya_draft_surat_{{ $layanan->id }}';

    // Pulihkan draf teks keperluan dari browser jika sebelumnya sempat terisi
    if (catatanEl && catatanEl.value.trim() === '') {
        try {
            const saved = localStorage.getItem(draftKey);
            if (saved) catatanEl.value = saved;
        } catch (e) {}
    }

    catatanEl?.addEventListener('input', function() {
        try {
            localStorage.setItem(draftKey, this.value);
        } catch (e) {}
    });

    function resetFileDisplay(input) {
        const label = document.getElementById(input.getAttribute('data-target'));
        const meta = document.getElementById(input.getAttribute('data-meta'));
        const icon = document.getElementById(input.getAttribute('data-icon'));
        const maxMb = input.getAttribute('data-max') || '2';

        if (label) {
            label.textContent = 'Belum ada berkas';
            label.classList.add('text-slate-500');
            label.classList.remove('text-slate-800', 'font-semibold');
        }
        if (meta) {
            meta.innerHTML = `Ukuran : <span class="font-normal text-slate-500">-</span> <span class="mx-1 text-slate-300">|</span> Tipe : <span class="font-normal text-slate-500">-</span> <span class="mx-1 text-slate-300">|</span> <span class="font-normal text-slate-500">Maks. ${maxMb} MB</span>`;
        }
    }

    // Preview nama, ukuran, & tipe berkas terpilih
    document.querySelectorAll('.file-input-trigger').forEach(input => {
        input.addEventListener('change', function() {
            const label = document.getElementById(this.getAttribute('data-target'));
            const meta = document.getElementById(this.getAttribute('data-meta'));
            const icon = document.getElementById(this.getAttribute('data-icon'));
            const maxMb = this.getAttribute('data-max') || '2';

            if (this.files && this.files.length > 0) {
                const file = this.files[0];
                const sizeText = file.size >= 1024 * 1024
                    ? `${(file.size / 1024 / 1024).toFixed(2)} MB`
                    : `${Math.max(1, Math.round(file.size / 1024))} KB`;
                const ext = (file.name.split('.').pop() || '-').toUpperCase();

                if (label) {
                    label.textContent = file.name;
                    label.classList.remove('text-slate-500');
                    label.classList.add('text-slate-800', 'font-semibold');
                }
                if (meta) {
                    meta.innerHTML = `Ukuran : <span class="text-slate-800">${sizeText}</span> <span class="mx-1 text-slate-300">|</span> Tipe : <span class="text-slate-800">${ext}</span> <span class="mx-1 text-slate-300">|</span> <span class="font-normal text-slate-500">Maks. ${maxMb} MB</span>`;
                }
            } else {
                resetFileDisplay(this);
            }
        });
    });

    // Reset isian formulir & hapus draf browser
    resetBtn?.addEventListener('click', function() {
        form?.reset();
        if (catatanEl) catatanEl.value = '';
        try { localStorage.removeItem(draftKey); } catch (e) {}
        document.querySelectorAll('.file-input-trigger').forEach(resetFileDisplay);
    });

    function clearDraft() {
        try { localStorage.removeItem(draftKey); } catch (e) {}
    }

    form?.addEventListener('submit', clearDraft);
    form?.addEventListener('kelurahan:confirmed-submit', clearDraft);
})();
</script>
@endpush
@endsection
