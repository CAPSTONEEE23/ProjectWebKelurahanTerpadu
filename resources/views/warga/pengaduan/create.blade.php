@extends('layouts.warga', ['title' => 'Buat Pengaduan'])

@push('styles')
<link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
<style>
    #map-picker { z-index: 1; }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas (Tanpa Kotak Banner) --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex flex-wrap items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('warga.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Buat Pengaduan</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Buat Pengaduan Masyarakat</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Sampaikan laporan permasalahan di wilayah Kelurahan Poris Jaya. Kolom bertanda <span class="text-rose-600 font-bold">*</span> wajib diisi.
            </p>
        </div>

        <a href="{{ route('warga.pengaduan.index') }}"
           class="inline-flex items-center justify-center px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors shrink-0 self-start sm:self-auto">
            Riwayat Pengaduan
        </a>
    </div>

    {{-- Satu Lembar Kartu Formulir Putih Utuh (Seragam dengan Formulir Surat) --}}
    <form id="form-pengaduan"
          method="POST"
          action="{{ route('warga.pengaduan.store') }}"
          enctype="multipart/form-data"
          class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-8 space-y-8">
        @csrf

        {{-- ========== 1. PANDUAN PENGADUAN ========== --}}
        <section class="space-y-3">
            <h2 class="text-sm font-extrabold uppercase tracking-wide text-[#0a2647]">Panduan Pengaduan</h2>
            <div class="rounded-xl bg-[#fff3cd] border border-[#f0d37b] p-4 sm:p-5 text-xs sm:text-[13px] text-slate-900 leading-relaxed">
                <ol class="list-decimal list-inside space-y-1">
                    <li>Laporkan permasalahan lingkungan, infrastruktur, ketertiban, atau pelayanan di wilayah <strong>Kelurahan Poris Jaya</strong>.</li>
                    <li>Cantumkan lokasi kejadian dan patokan yang jelas agar petugas dapat melakukan pemeriksaan lapangan dengan cepat.</li>
                    <li>Identitas pelapor dilindungi dan tidak ditampilkan pada halaman pelacakan publik.</li>
                </ol>
            </div>
        </section>

        {{-- ========== 2. DATA PELAPOR ========== --}}
        <section class="space-y-4 pt-6 border-t border-slate-200">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-extrabold uppercase tracking-wide text-[#0a2647]">Data Pelapor</h2>
                    <p class="text-[11px] text-slate-500 mt-0.5">Terisi otomatis dari profil akun Anda.</p>
                </div>
                <a href="{{ route('profile') }}"
                   class="text-xs font-semibold text-[#0a2647] hover:text-[#b58942] hover:underline transition-colors shrink-0">
                    Perbarui Profil
                </a>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1.5">Nomor Induk Kependudukan (NIK) <span class="text-rose-600">*</span></label>
                    <input type="text" value="{{ $user->masked_nik }}" disabled
                           class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-slate-300 text-xs sm:text-sm font-mono font-semibold text-slate-800 disabled:opacity-100 cursor-not-allowed select-none focus:outline-none">
                    <p class="text-[11px] text-slate-500 mt-1">Sebagian digit NIK disamarkan pada tampilan demi keamanan privasi Anda.</p>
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

                <div class="pt-1">
                    <label for="is_anonim" class="flex items-start gap-3 cursor-pointer p-3.5 rounded-xl bg-white border border-slate-300 hover:border-slate-400 transition-colors">
                        <input type="checkbox" name="is_anonim" value="1" id="is_anonim" {{ old('is_anonim') ? 'checked' : '' }}
                               class="mt-0.5 w-4 h-4 rounded border-slate-300 text-[#0a2647] focus:ring-[#0a2647] shrink-0">
                        <span class="text-xs text-slate-700 leading-relaxed">
                            <strong class="font-bold text-slate-900">Sembunyikan identitas saya (Laporan Anonim)</strong> — Nama Anda tidak akan ditampilkan pada pelacakan publik, namun tetap dapat diakses petugas kelurahan untuk verifikasi dan penanganan.
                        </span>
                    </label>
                </div>
            </div>
        </section>

        {{-- ========== 3. DETAIL PERMASALAHAN & LOKASI ========== --}}
        <section class="space-y-5 pt-6 border-t border-slate-200">
            <h2 class="text-sm font-extrabold uppercase tracking-wide text-[#0a2647]">Detail Permasalahan &amp; Lokasi</h2>

            {{-- Kategori Permasalahan --}}
            <div class="space-y-1.5">
                <label for="kategori" class="block text-xs font-bold text-slate-800">
                    Kategori Permasalahan <span class="text-rose-600">*</span>
                </label>
                <div class="relative">
                    <select name="kategori" id="kategori" required
                            class="w-full appearance-none px-3.5 pr-9 py-2.5 bg-white border @error('kategori') border-rose-500 @else border-slate-300 @enderror rounded-lg text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] transition cursor-pointer">
                        <option value="">— Pilih kategori permasalahan —</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                    <svg class="w-4 h-4 text-slate-500 pointer-events-none absolute right-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
                <p class="text-[11px] text-slate-500">Pilih kategori yang paling sesuai agar laporan diteruskan ke bidang terkait.</p>
                @error('kategori')
                    <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            {{-- Judul Pengaduan --}}
            <div class="space-y-1.5">
                <label for="judul_pengaduan" class="block text-xs font-bold text-slate-800">
                    Judul Pengaduan <span class="text-rose-600">*</span>
                </label>
                <input type="text" name="judul_pengaduan" id="judul_pengaduan" value="{{ old('judul_pengaduan') }}" required
                       placeholder="Contoh: Lampu Penerangan Jalan Padam di Gang Mawar RT 003"
                       class="w-full px-3.5 py-2.5 bg-white border @error('judul_pengaduan') border-rose-500 @else border-slate-300 @enderror rounded-lg text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] transition">
                <p class="text-[11px] text-slate-500">Tuliskan inti permasalahan secara singkat dan jelas (minimal 10 karakter).</p>
                @error('judul_pengaduan')
                    <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            {{-- Lokasi Kejadian --}}
            <div class="space-y-1.5">
                <label for="lokasi_kejadian" class="block text-xs font-bold text-slate-800">
                    Lokasi Kejadian / Alamat Permasalahan <span class="text-rose-600">*</span>
                </label>
                <input type="text" name="lokasi_kejadian" id="lokasi_kejadian" value="{{ old('lokasi_kejadian') }}" required
                       placeholder="Contoh: Jl. Poris Indah No. 45, RT 003/RW 005, depan Masjid Al-Hikmah"
                       class="w-full px-3.5 py-2.5 bg-white border @error('lokasi_kejadian') border-rose-500 @else border-slate-300 @enderror rounded-lg text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] transition">
                <p class="text-[11px] text-slate-500">Cantumkan nama jalan, nomor RT/RW, atau patokan terdekat agar lokasi mudah ditemukan.</p>
                @error('lokasi_kejadian')
                    <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            {{-- Penentuan Titik Peta GIS (Leaflet + Batas Wilayah Poris Jaya) --}}
            <div class="space-y-2.5 pt-1">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                    <div>
                        <span class="block text-xs font-bold text-slate-800">
                            Titik Koordinat Peta GIS <span class="font-normal text-slate-500">(Opsional &middot; Khusus Wilayah Poris Jaya)</span>
                        </span>
                        <p class="text-[11px] text-slate-500 mt-0.5">Klik di dalam garis batas wilayah Kelurahan Poris Jaya atau geser penanda untuk menentukan lokasi kejadian.</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" id="btn-gps"
                                class="px-3 py-1.5 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 rounded-lg text-[11px] font-semibold transition-colors inline-flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-[#0a2647] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span id="btn-gps-label">Lokasi Saya</span>
                        </button>
                        <button type="button" id="btn-kelurahan"
                                class="px-3 py-1.5 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 rounded-lg text-[11px] font-semibold transition-colors inline-flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-slate-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <span>Kantor Kelurahan</span>
                        </button>
                    </div>
                </div>

                <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">

                <div id="map-picker" class="w-full h-64 sm:h-80 rounded-xl border @error('latitude') border-rose-500 @else border-slate-300 @enderror overflow-hidden relative z-0"></div>

                {{-- Peringatan Validasi Batas Wilayah (Inline, Tanpa Popup Alert - Tailwind v4 Safe) --}}
                <div id="map-warning" class="{{ $errors->has('latitude') || $errors->has('longitude') ? 'flex' : 'hidden' }} items-start gap-2.5 p-3 rounded-lg bg-rose-50 border border-rose-300 text-rose-800 text-xs">
                    <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span id="map-warning-text" class="font-medium leading-relaxed">
                        {{ $errors->first('latitude') ?: $errors->first('longitude') }}
                    </span>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 text-[11px]">
                    <span id="coords-display" class="text-slate-500 font-medium">
                        Koordinat: Belum ditentukan (petugas akan merujuk alamat tertulis)
                    </span>
                    <button type="button" id="btn-clear-coords" class="text-rose-600 hover:underline text-[11px] hidden font-semibold cursor-pointer">
                        Hapus Titik Koordinat
                    </button>
                </div>
            </div>

            {{-- Uraian Permasalahan --}}
            <div class="space-y-1.5">
                <label for="isi_laporan" class="block text-xs font-bold text-slate-800">
                    Uraian Permasalahan Secara Rinci <span class="text-rose-600">*</span>
                </label>
                <textarea name="isi_laporan" id="isi_laporan" rows="5" required
                          placeholder="Jelaskan kondisi permasalahan yang ditemukan, sejak kapan terjadi, serta dampaknya terhadap lingkungan atau aktivitas warga sekitar..."
                          class="w-full px-3.5 py-2.5 bg-white border @error('isi_laporan') border-rose-500 @else border-slate-300 @enderror rounded-lg text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0a2647]/15 focus:border-[#0a2647] leading-relaxed transition">{{ old('isi_laporan') }}</textarea>
                <p class="text-[11px] text-slate-500">Uraikan permasalahan secara jelas minimal 20 karakter agar tindak lanjut tepat sasaran.</p>
                @error('isi_laporan')
                    <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                @enderror
            </div>
        </section>

        {{-- ========== 4. UNGGAH BUKTI FOTO PENDUKUNG ========== --}}
        <section class="space-y-4 pt-6 border-t border-slate-200">
            <h2 class="text-sm font-extrabold uppercase tracking-wide text-[#0a2647]">Unggah Bukti Foto Pendukung</h2>

            <div class="space-y-3 @error('foto_lampiran') p-3 rounded-xl bg-rose-50 border border-rose-300 @enderror">
                <label for="foto_lampiran" class="block text-xs sm:text-[13px] font-bold text-slate-900">
                    Foto Kondisi Lapangan <span class="text-[11px] font-normal text-slate-500">(Opsional)</span>
                </label>

                <div class="flex items-center gap-3.5">
                    {{-- Ikon Upload Seragam --}}
                    <div id="icon-foto_lampiran" class="w-12 h-14 shrink-0 text-[#0a2647] transition-colors">
                        <svg class="w-full h-full" viewBox="0 0 48 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M12 2H40C43.3137 2 46 4.68629 46 8V48C46 51.3137 43.3137 54 40 54H8C4.68629 54 2 51.3137 2 48V14L12 2Z" fill="#FFFFFF" stroke="currentColor" stroke-width="2.2"/>
                            <path d="M2 14L12 2H40C43.3137 2 46 4.68629 46 8V20H2V14Z" fill="currentColor"/>
                            <path d="M12 2V11C12 12.6569 10.6569 14 9 14H2L12 2Z" fill="#CBD5E1"/>
                            <path d="M24 44V29M24 29L18 35M24 29L30 35" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <div class="flex-1 min-w-0 space-y-1.5">
                        <p id="meta-foto_lampiran" class="text-[11px] font-semibold text-slate-600 truncate">
                            Ukuran : <span class="font-normal text-slate-500">-</span>
                            <span class="mx-1 text-slate-300">|</span>
                            Tipe : <span class="font-normal text-slate-500">-</span>
                            <span class="mx-1 text-slate-300">|</span>
                            <span class="font-normal text-slate-500">Maks. 3 MB (JPG, JPEG, PNG)</span>
                        </p>

                        <label class="flex items-center gap-2.5 w-full px-2.5 py-2 rounded-lg bg-white border @error('foto_lampiran') border-rose-400 @else border-slate-300 hover:border-[#0a2647]/60 @enderror transition-colors cursor-pointer">
                            <span class="px-3 py-1 rounded bg-slate-200 hover:bg-[#0a2647] hover:text-white text-slate-800 text-xs font-semibold transition-colors shrink-0">
                                Pilih Berkas
                            </span>
                            <span id="label-foto_lampiran" class="text-xs text-slate-500 truncate">
                                Belum ada foto dipilih
                            </span>
                            <input type="file" name="foto_lampiran" id="foto_lampiran"
                                   accept="image/jpeg,image/png,image/jpg"
                                   class="hidden">
                        </label>
                    </div>
                </div>

                {{-- Pratinjau Foto Jika Dipilih --}}
                <div id="preview-container" class="hidden pt-2 pl-[62px]">
                    <div class="inline-flex flex-col gap-2 p-2.5 rounded-xl border border-slate-200 bg-white">
                        <img id="foto-preview" src="" alt="Pratinjau Bukti Foto" class="max-h-48 rounded-lg object-contain">
                        <button type="button" id="btn-clear-foto"
                                class="self-start text-[11px] font-semibold text-rose-600 hover:underline cursor-pointer">
                            Hapus Foto Terpilih
                        </button>
                    </div>
                </div>

                @error('foto_lampiran')
                    <p class="text-[11px] text-rose-600 font-semibold pl-[62px]">{{ $message }}</p>
                @enderror
            </div>
        </section>

        {{-- ========== 5. TOMBOL AKSI ========== --}}
        <section class="pt-6 border-t border-slate-200">
            <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-3">
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <a href="{{ route('warga.pengaduan.index') }}"
                       class="flex-1 sm:flex-none px-4 py-2.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 text-center transition-colors">
                        Batal
                    </a>
                    <button type="button" id="btn-reset-form"
                            class="flex-1 sm:flex-none px-4 py-2.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 text-center transition-colors cursor-pointer">
                        Reset Isian
                    </button>
                </div>

                <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-2.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs sm:text-sm shadow-2xs transition-colors cursor-pointer">
                    Kirim Pengaduan
                </button>
            </div>
        </section>
    </form>

</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('form-pengaduan');
    const draftKey = 'porisjaya_draft_pengaduan';
    const draftFields = ['kategori', 'judul_pengaduan', 'lokasi_kejadian', 'isi_laporan'];

    // Pulihkan draf lokal jika tidak ada nilai old() dari server
    try {
        const savedRaw = localStorage.getItem(draftKey);
        if (savedRaw) {
            const saved = JSON.parse(savedRaw);
            draftFields.forEach(function (id) {
                const el = document.getElementById(id);
                if (el && el.value.trim() === '' && saved[id]) {
                    el.value = saved[id];
                }
            });
        }
    } catch (e) {}

    function saveDraft() {
        try {
            const data = {};
            draftFields.forEach(function (id) {
                const el = document.getElementById(id);
                if (el) data[id] = el.value;
            });
            localStorage.setItem(draftKey, JSON.stringify(data));
        } catch (e) {}
    }

    draftFields.forEach(function (id) {
        const el = document.getElementById(id);
        el?.addEventListener('input', saveDraft);
        el?.addEventListener('change', saveDraft);
    });

    // Pengaturan Upload & Pratinjau Foto
    const fotoInput = document.getElementById('foto_lampiran');
    const fotoLabel = document.getElementById('label-foto_lampiran');
    const fotoMeta = document.getElementById('meta-foto_lampiran');
    const fotoIcon = document.getElementById('icon-foto_lampiran');
    const previewContainer = document.getElementById('preview-container');
    const fotoPreview = document.getElementById('foto-preview');
    const clearFotoBtn = document.getElementById('btn-clear-foto');

    function resetFotoDisplay() {
        if (fotoInput) fotoInput.value = '';
        if (fotoLabel) {
            fotoLabel.textContent = 'Belum ada foto dipilih';
            fotoLabel.classList.add('text-slate-500');
            fotoLabel.classList.remove('text-emerald-700', 'font-semibold');
        }
        if (fotoMeta) {
            fotoMeta.innerHTML = 'Ukuran : <span class="font-normal text-slate-500">-</span> <span class="mx-1 text-slate-300">|</span> Tipe : <span class="font-normal text-slate-500">-</span> <span class="mx-1 text-slate-300">|</span> <span class="font-normal text-slate-500">Maks. 3 MB (JPG, JPEG, PNG)</span>';
        }
        if (fotoIcon) {
            fotoIcon.classList.remove('text-emerald-600');
            fotoIcon.classList.add('text-[#0a2647]');
        }
        if (fotoPreview) fotoPreview.src = '';
        previewContainer?.classList.add('hidden');
    }

    fotoInput?.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            const sizeText = file.size >= 1024 * 1024
                ? (file.size / 1024 / 1024).toFixed(2) + ' MB'
                : Math.max(1, Math.round(file.size / 1024)) + ' KB';
            const ext = (file.name.split('.').pop() || '-').toUpperCase();

            if (fotoLabel) {
                fotoLabel.textContent = file.name;
                fotoLabel.classList.remove('text-slate-500');
                fotoLabel.classList.add('text-emerald-700', 'font-semibold');
            }
            if (fotoMeta) {
                fotoMeta.innerHTML = 'Ukuran : <span class="text-slate-800">' + sizeText + '</span> <span class="mx-1 text-slate-300">|</span> Tipe : <span class="text-slate-800">' + ext + '</span> <span class="mx-1 text-slate-300">|</span> <span class="font-normal text-slate-500">Maks. 3 MB</span>';
            }
            if (fotoIcon) {
                fotoIcon.classList.remove('text-[#0a2647]');
                fotoIcon.classList.add('text-emerald-600');
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                if (fotoPreview) fotoPreview.src = e.target.result;
                previewContainer?.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            resetFotoDisplay();
        }
    });

    clearFotoBtn?.addEventListener('click', resetFotoDisplay);

    // Peta WebGIS Kelurahan Poris Jaya (Polygon Batas Wilayah + Geofencing + Layer Satelit)
    const gisConfig = @json($gisConfig);
    const kantorLat = gisConfig.kantor[0];
    const kantorLng = gisConfig.kantor[1];
    const polygonRing = gisConfig.polygonLngLat;
    const borderTolSq = gisConfig.toleranceDeg * gisConfig.toleranceDeg;

    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const coordsDisplay = document.getElementById('coords-display');
    const clearCoordsBtn = document.getElementById('btn-clear-coords');
    const gpsBtn = document.getElementById('btn-gps');
    const gpsLabel = document.getElementById('btn-gps-label');
    const mapWarning = document.getElementById('map-warning');
    const mapWarningText = document.getElementById('map-warning-text');

    function showMapWarning(message) {
        if (mapWarningText) mapWarningText.textContent = message;
        mapWarning?.classList.remove('hidden');
        mapWarning?.classList.add('flex');
    }

    function hideMapWarning() {
        mapWarning?.classList.add('hidden');
        mapWarning?.classList.remove('flex');
    }

    function pointToSegmentDistSq(px, py, x1, y1, x2, y2) {
        const dx = x2 - x1;
        const dy = y2 - y1;
        const lenSq = dx * dx + dy * dy;
        if (lenSq === 0) return (px - x1) * (px - x1) + (py - y1) * (py - y1);
        const t = Math.max(0, Math.min(1, ((px - x1) * dx + (py - y1) * dy) / lenSq));
        const projX = x1 + t * dx;
        const projY = y1 + t * dy;
        return (px - projX) * (px - projX) + (py - projY) * (py - projY);
    }

    function isInsidePorisJaya(lat, lng) {
        let inside = false;
        for (let i = 0, j = polygonRing.length - 1; i < polygonRing.length; j = i++) {
            const xi = polygonRing[i][0], yi = polygonRing[i][1];
            const xj = polygonRing[j][0], yj = polygonRing[j][1];
            const intersect = ((yi > lat) !== (yj > lat))
                && (lng < (xj - xi) * (lat - yi) / ((yj - yi) || 1e-12) + xi);
            if (intersect) inside = !inside;
        }
        if (inside) return true;

        for (let i = 0, j = polygonRing.length - 1; i < polygonRing.length; j = i++) {
            const dSq = pointToSegmentDistSq(lng, lat, polygonRing[j][0], polygonRing[j][1], polygonRing[i][0], polygonRing[i][1]);
            if (dSq <= borderTolSq) return true;
        }
        return false;
    }

    const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    });

    const satelitLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 19,
        attribution: 'Tiles &copy; Esri'
    });

    const map = L.map('map-picker', {
        layers: [osmLayer],
        minZoom: 14,
        maxZoom: 19,
        maxBounds: gisConfig.maxBounds,
        maxBoundsViscosity: 0.85
    }).setView(gisConfig.center, 15);

    L.control.layers(
        { 'Peta Jalan': osmLayer, 'Citra Satelit': satelitLayer },
        null,
        { position: 'topright' }
    ).addTo(map);

    // Layer Poligon Batas Administratif Kelurahan Poris Jaya
    const boundaryLayer = L.geoJSON(gisConfig.geojson, {
        interactive: false,
        style: {
            color: '#0a2647',
            weight: 2.2,
            dashArray: '6, 5',
            fillColor: '#0a2647',
            fillOpacity: 0.08
        }
    }).addTo(map);

    // Penanda Tetap Kantor Kelurahan Poris Jaya
    const kantorIcon = L.divIcon({
        className: 'kantor-anchor-pin',
        html: '<div style="width:28px;height:28px;border-radius:9999px;background:#0a2647;border:2.5px solid #e2b86b;color:#ffffff;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 6px rgba(10,38,71,0.35);"><svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg></div>',
        iconSize: [28, 28],
        iconAnchor: [14, 14],
        popupAnchor: [0, -14]
    });

    L.marker([kantorLat, kantorLng], { icon: kantorIcon })
        .addTo(map)
        .bindPopup('<div style="font-size:11px;line-height:1.4;"><strong style="color:#0a2647;">Kantor Kelurahan Poris Jaya</strong><br><span style="color:#64748b;">Kec. Batuceper, Kota Tangerang</span></div>');

    let marker = null;
    let lastValidCoords = null;

    function updateMarker(lat, lng, silent) {
        const numLat = parseFloat(lat);
        const numLng = parseFloat(lng);

        if (!isInsidePorisJaya(numLat, numLng)) {
            if (!silent) {
                showMapWarning('Titik yang dipilih berada di luar batas wilayah administratif Kelurahan Poris Jaya. Silakan pilih titik di dalam area garis batas biru.');
            }
            return false;
        }

        hideMapWarning();
        const fixedLat = numLat.toFixed(6);
        const fixedLng = numLng.toFixed(6);
        lastValidCoords = [numLat, numLng];

        latInput.value = fixedLat;
        lngInput.value = fixedLng;
        coordsDisplay.innerHTML = 'Koordinat terpilih: <strong class="font-semibold text-emerald-700">' + fixedLat + ', ' + fixedLng + '</strong> <span class="text-slate-400">(Dalam Wilayah Poris Jaya)</span>';
        coordsDisplay.classList.remove('text-slate-500');
        coordsDisplay.classList.add('text-slate-700');
        clearCoordsBtn.classList.remove('hidden');

        if (marker) {
            marker.setLatLng([numLat, numLng]);
        } else {
            marker = L.marker([numLat, numLng], { draggable: true }).addTo(map);
            marker.on('dragend', function () {
                const pos = marker.getLatLng();
                if (!updateMarker(pos.lat, pos.lng)) {
                    if (lastValidCoords) {
                        marker.setLatLng(lastValidCoords);
                    }
                }
            });
        }
        return true;
    }

    function clearCoords() {
        if (marker) {
            map.removeLayer(marker);
            marker = null;
        }
        lastValidCoords = null;
        latInput.value = '';
        lngInput.value = '';
        coordsDisplay.textContent = 'Koordinat: Belum ditentukan (petugas akan merujuk alamat tertulis)';
        coordsDisplay.classList.remove('text-slate-700');
        coordsDisplay.classList.add('text-slate-500');
        clearCoordsBtn.classList.add('hidden');
        hideMapWarning();
    }

    const hasInitialCoords = Boolean(latInput.value && lngInput.value);
    if (hasInitialCoords && updateMarker(latInput.value, lngInput.value, true)) {
        map.setView([parseFloat(latInput.value), parseFloat(lngInput.value)], 17);
    } else {
        map.fitBounds(boundaryLayer.getBounds(), { padding: [16, 16] });
    }

    map.on('click', function (e) {
        updateMarker(e.latlng.lat, e.latlng.lng);
    });

    clearCoordsBtn.addEventListener('click', clearCoords);

    gpsBtn.addEventListener('click', function () {
        if (!navigator.geolocation) {
            showMapWarning('Peramban Anda tidak mendukung fitur deteksi lokasi GPS.');
            return;
        }
        gpsBtn.disabled = true;
        if (gpsLabel) gpsLabel.textContent = 'Mencari...';

        navigator.geolocation.getCurrentPosition(
            function (position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                if (updateMarker(lat, lng, true)) {
                    map.setView([lat, lng], 17);
                } else {
                    showMapWarning('Lokasi GPS Anda saat ini berada di luar wilayah Kelurahan Poris Jaya. Silakan klik langsung titik kejadian di dalam area garis batas biru pada peta.');
                    map.fitBounds(boundaryLayer.getBounds(), { padding: [16, 16] });
                }
                gpsBtn.disabled = false;
                if (gpsLabel) gpsLabel.textContent = 'Lokasi Saya';
            },
            function (error) {
                showMapWarning('Gagal mendeteksi lokasi GPS: ' + (error.message || 'Izin akses lokasi belum diaktifkan.'));
                gpsBtn.disabled = false;
                if (gpsLabel) gpsLabel.textContent = 'Lokasi Saya';
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    });

    document.getElementById('btn-kelurahan').addEventListener('click', function () {
        map.setView([kantorLat, kantorLng], 17);
        updateMarker(kantorLat, kantorLng);
    });

    // Reset Isian Formulir
    document.getElementById('btn-reset-form')?.addEventListener('click', function () {
        form?.reset();
        draftFields.forEach(function (id) {
            const el = document.getElementById(id);
            if (el) el.value = '';
        });
        try { localStorage.removeItem(draftKey); } catch (e) {}
        resetFotoDisplay();
        clearCoords();
        map.fitBounds(boundaryLayer.getBounds(), { padding: [16, 16] });
    });

    form?.addEventListener('submit', function () {
        try { localStorage.removeItem(draftKey); } catch (e) {}
    });

    setTimeout(function () {
        map.invalidateSize();
        if (!hasInitialCoords) {
            map.fitBounds(boundaryLayer.getBounds(), { padding: [16, 16] });
        }
    }, 300);
});
</script>
@endpush
