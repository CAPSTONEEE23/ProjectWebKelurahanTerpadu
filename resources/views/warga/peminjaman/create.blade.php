@extends('layouts.warga', ['title' => 'Ajukan Peminjaman'])

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas (Tanpa Kotak Banner) --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex flex-wrap items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('warga.dashboard') }}" class="hover:text-[#0d5c9f] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('warga.peminjaman.index') }}" class="hover:text-[#0d5c9f] transition-colors">Peminjaman Fasilitas</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Formulir</span>
            </nav>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Formulir Peminjaman Fasilitas</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Lengkapi permohonan peminjaman sarana kelurahan di bawah ini. Kolom bertanda <span class="text-rose-600 font-bold">*</span> wajib diisi.
            </p>
        </div>

        <div class="flex items-center gap-2 shrink-0 self-start sm:self-auto">
            <a href="{{ route('warga.peminjaman.katalog') }}"
               class="inline-flex items-center justify-center px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                Katalog &amp; Jadwal
            </a>
            <a href="{{ route('warga.peminjaman.index') }}"
               class="inline-flex items-center justify-center px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                Kembali
            </a>
        </div>
    </div>

    {{-- Satu Lembar Kartu Formulir Putih Utuh --}}
    <form id="form-peminjaman"
          action="{{ route('warga.peminjaman.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-8 space-y-8">
        @csrf

        {{-- ========== 1. KETENTUAN PEMINJAMAN ========== --}}
        <section class="space-y-3">
            <h2 class="text-sm font-bold uppercase tracking-wide text-slate-900">Ketentuan Peminjaman</h2>
            <div class="rounded-xl bg-[#fff3cd] border border-[#f0d37b] p-4 sm:p-5 text-xs sm:text-[13px] text-slate-900 leading-relaxed">
                <ol class="list-decimal list-inside space-y-1">
                    <li>Sarana dan prasarana kelurahan diperuntukkan bagi kegiatan sosial kemasyarakatan warga dan bersifat <strong>non-komersial</strong>.</li>
                    <li>Peminjam bertanggung jawab menjaga kebersihan, kelengkapan, dan keutuhan fasilitas selama masa pemakaian.</li>
                    <li>Penggunaan, pengambilan, dan pengembalian fasilitas dilakukan di <strong>Kantor Kelurahan Poris Jaya</strong> sesuai jadwal yang disetujui petugas.</li>
                </ol>
            </div>
        </section>

        {{-- ========== 2. DATA PEMINJAM ========== --}}
        <section class="space-y-4 pt-6 border-t border-slate-200">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wide text-slate-900">Data Peminjam</h2>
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
            </div>
        </section>

        {{-- ========== 3. FASILITAS & JADWAL PEMINJAMAN ========== --}}
        <section class="space-y-5 pt-6 border-t border-slate-200">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-sm font-bold uppercase tracking-wide text-slate-900">Fasilitas &amp; Jadwal Peminjaman</h2>
                <a href="{{ route('warga.peminjaman.katalog') }}"
                   class="text-xs font-semibold text-slate-900 hover:text-[#0d5c9f] hover:underline transition-colors shrink-0">
                    Lihat Katalog Lengkap
                </a>
            </div>

            {{-- Pilihan Fasilitas --}}
            <div class="space-y-1.5">
                <label for="barang_inventaris_id" class="block text-xs font-bold text-slate-800">
                    Fasilitas / Barang Inventaris <span class="text-rose-600">*</span>
                </label>
                <div class="relative">
                    <select id="barang_inventaris_id" name="barang_inventaris_id" required
                            onchange="updateFacilityAndAvailability()"
                            class="w-full appearance-none px-3.5 pr-9 py-2.5 rounded-lg border @error('barang_inventaris_id') border-rose-500 @else border-slate-300 @enderror bg-white text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition cursor-pointer">
                        <option value="">Pilih Fasilitas</option>
                        @foreach($barangList as $b)
                            <option value="{{ $b->id }}"
                                    data-stok="{{ $b->jumlah_tersedia }}"
                                    data-total="{{ $b->jumlah_total }}"
                                    data-kategori="{{ $b->kategori }}"
                                    data-kondisi="{{ $b->kondisi }}"
                                    data-lokasi="{{ $b->lokasi_penyimpanan ?? 'Kantor Kelurahan Poris Jaya' }}"
                                    {{ old('barang_inventaris_id', $barangTerpilih->id ?? '') == $b->id ? 'selected' : '' }}>
                                {{ $b->nama_barang }}
                            </option>
                        @endforeach
                    </select>
                    <svg class="w-4 h-4 text-slate-500 pointer-events-none absolute right-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
                <p class="text-[11px] text-slate-500">Hanya menampilkan fasilitas aktif yang memiliki stok tersedia.</p>
                @error('barang_inventaris_id')
                    <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                @enderror
            </div>

            {{-- Informasi Fasilitas Terpilih & Jadwal Terpakai --}}
            <div id="previewCard" class="hidden p-4 rounded-xl bg-white border border-slate-300 space-y-3">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                    <div>
                        <span class="text-slate-500 block text-[11px]">Kategori</span>
                        <span class="font-semibold text-slate-800 mt-0.5 block" id="previewKategori">-</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-[11px]">Kondisi Fisik</span>
                        <span class="font-semibold text-slate-800 mt-0.5 block" id="previewKondisi">-</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-[11px]">Stok Tersedia</span>
                        <span class="font-semibold text-slate-900 mt-0.5 block" id="previewStok">-</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-[11px]">Lokasi Fasilitas</span>
                        <span class="font-semibold text-slate-800 mt-0.5 block" id="previewLokasi">-</span>
                    </div>
                </div>

                <div id="previewSchedulesWrap" class="pt-3 border-t border-slate-200 space-y-1.5">
                    <span class="text-[11px] font-bold text-slate-700 block">Jadwal Terdaftar pada Fasilitas Ini:</span>
                    <div id="previewSchedulesList" class="text-[11px] text-slate-600 space-y-1"></div>
                </div>
            </div>

            {{-- Jumlah Unit --}}
            <div class="space-y-1.5">
                <label for="jumlah_pinjam" class="block text-xs font-bold text-slate-800">
                    Jumlah Unit yang Dipinjam <span class="text-rose-600">*</span>
                </label>
                <input type="number" id="jumlah_pinjam" name="jumlah_pinjam" value="{{ old('jumlah_pinjam', 1) }}"
                       min="1" required
                       oninput="updateFacilityAndAvailability()"
                       placeholder="Masukkan jumlah unit yang dibutuhkan"
                       class="w-full px-3.5 py-2.5 rounded-lg border @error('jumlah_pinjam') border-rose-500 @else border-slate-300 @enderror bg-white text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition">
                <p class="text-[11px] text-slate-500" id="jumlahHint">Jumlah unit tidak boleh melebihi sisa stok yang tersedia.</p>
                @error('jumlah_pinjam')
                    <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                @enderror
            </div>

            {{-- Rentang Tanggal --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="tanggal_mulai" class="block text-xs font-bold text-slate-800">
                        Tanggal Mulai Peminjaman <span class="text-rose-600">*</span>
                    </label>
                    <input type="date" id="tanggal_mulai" name="tanggal_mulai"
                           value="{{ old('tanggal_mulai', date('Y-m-d')) }}"
                           min="{{ date('Y-m-d') }}" required
                           onchange="updateFacilityAndAvailability()"
                           class="w-full px-3.5 py-2.5 rounded-lg border @error('tanggal_mulai') border-rose-500 @else border-slate-300 @enderror bg-white text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition">
                    @error('tanggal_mulai')
                        <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="tanggal_selesai_rencana" class="block text-xs font-bold text-slate-800">
                        Tanggal Selesai Peminjaman <span class="text-rose-600">*</span>
                    </label>
                    <input type="date" id="tanggal_selesai_rencana" name="tanggal_selesai_rencana"
                           value="{{ old('tanggal_selesai_rencana', date('Y-m-d')) }}"
                           min="{{ date('Y-m-d') }}" required
                           onchange="updateFacilityAndAvailability()"
                           class="w-full px-3.5 py-2.5 rounded-lg border @error('tanggal_selesai_rencana') border-rose-500 @else border-slate-300 @enderror bg-white text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition">
                    @error('tanggal_selesai_rencana')
                        <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Ringkasan Durasi & Ketersediaan Jadwal --}}
            <div id="availabilityBox" class="p-3.5 rounded-xl bg-white border border-slate-300 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                <div class="space-y-0.5">
                    <span class="text-slate-600 font-medium block">Durasi Peminjaman: <strong class="text-slate-900" id="durasiLabel">1 Hari</strong></span>
                    <span class="text-[11px] text-slate-500 block" id="slotAvailabilityText">Pilih fasilitas di atas untuk memeriksa sisa unit pada tanggal terpilih.</span>
                </div>
            </div>

            {{-- Tujuan Peminjaman --}}
            <div class="space-y-1.5">
                <label for="tujuan_peminjaman" class="block text-xs font-bold text-slate-800">
                    Tujuan Peminjaman &amp; Lokasi Kegiatan <span class="text-rose-600">*</span>
                </label>
                <textarea id="tujuan_peminjaman" name="tujuan_peminjaman" rows="4" required
                          placeholder="Jelaskan nama kegiatan, lokasi penggunaan, serta penanggung jawab lapangan (contoh: Kegiatan Posyandu RW 005 di Balai Warga RT 004)..."
                          class="w-full px-3.5 py-2.5 rounded-lg border @error('tujuan_peminjaman') border-rose-500 @else border-slate-300 @enderror bg-white text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] leading-relaxed transition">{{ old('tujuan_peminjaman') }}</textarea>
                <p class="text-[11px] text-slate-500">Minimal 10 karakter. Sertakan lokasi pemakaian agar mudah diverifikasi petugas.</p>
                @error('tujuan_peminjaman')
                    <p class="text-rose-600 text-[11px] font-semibold">{{ $message }}</p>
                @enderror
            </div>
        </section>

        {{-- ========== 4. SURAT PERMOHONAN OTOMATIS & DOKUMEN PENDUKUNG (OPSIONAL) ========== --}}
        <section class="space-y-4 pt-6 border-t border-slate-200">
            <h2 class="text-sm font-bold uppercase tracking-wide text-slate-900">Surat Permohonan &amp; Dokumen Pendukung</h2>

            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 leading-relaxed space-y-0.5">
                <p class="font-bold text-slate-900">Surat Permohonan Dibuat Otomatis oleh Sistem</p>
                <p class="text-slate-600">
                    Anda tidak perlu mengetik surat permohonan secara manual. Sistem otomatis menerbitkan <strong class="text-slate-800">Surat Permohonan Peminjaman Fasilitas</strong> resmi berdasarkan data formulir di atas untuk keperluan arsip petugas kelurahan.
                </p>
            </div>

            <div class="space-y-2.5 @error('surat_permohonan') p-3 rounded-xl bg-rose-50 border border-rose-300 @enderror">
                <label for="surat_permohonan" class="block text-xs sm:text-[13px] font-bold text-slate-900">
                    Dokumen Pendukung Tambahan <span class="font-normal text-slate-500">(Opsional)</span>
                </label>

                <div class="flex items-center gap-3.5">
                    <div id="icon-surat_permohonan" class="w-12 h-14 shrink-0 text-slate-900 transition-colors">
                        <svg class="w-full h-full" viewBox="0 0 48 56" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M12 2H40C43.3137 2 46 4.68629 46 8V48C46 51.3137 43.3137 54 40 54H8C4.68629 54 2 51.3137 2 48V14L12 2Z" fill="#FFFFFF" stroke="currentColor" stroke-width="2.2"/>
                            <path d="M2 14L12 2H40C43.3137 2 46 4.68629 46 8V20H2V14Z" fill="currentColor"/>
                            <path d="M12 2V11C12 12.6569 10.6569 14 9 14H2L12 2Z" fill="#CBD5E1"/>
                            <path d="M24 44V29M24 29L18 35M24 29L30 35" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <div class="flex-1 min-w-0 space-y-1.5">
                        <p id="meta-surat_permohonan" class="text-[11px] font-semibold text-slate-600 truncate">
                            Ukuran : <span class="font-normal text-slate-500">-</span>
                            <span class="mx-1 text-slate-300">|</span>
                            Tipe : <span class="font-normal text-slate-500">-</span>
                            <span class="mx-1 text-slate-300">|</span>
                            <span class="font-normal text-slate-500">Maks. 3 MB (PDF, JPG, PNG)</span>
                        </p>

                        <label class="relative flex items-center gap-2.5 w-full px-2.5 py-2 rounded-lg bg-white border @error('surat_permohonan') border-rose-400 @else border-slate-300 hover:border-[#0d5c9f]/60 @enderror transition-colors cursor-pointer">
                            <span class="px-3 py-1 rounded bg-slate-200 hover:bg-[#0d5c9f] hover:text-white text-slate-800 text-xs font-semibold transition-colors shrink-0">
                                Pilih Berkas
                            </span>
                            <span id="label-surat_permohonan" class="text-xs text-slate-500 truncate">
                                Tidak wajib — unggah jika ada lampiran pendukung
                            </span>
                            <input type="file" name="surat_permohonan" id="surat_permohonan"
                                   accept=".pdf,.jpg,.jpeg,.png"
                                   class="sr-only">
                        </label>
                    </div>
                </div>

                <p class="text-[11px] text-slate-500 pl-[62px]">
                    Boleh dikosongkan. Lampirkan hanya jika kegiatan Anda memiliki proposal acara, undangan, atau surat pengantar tambahan dari RT/RW.
                </p>
                @error('surat_permohonan')
                    <p class="text-rose-600 text-[11px] font-semibold pl-[62px]">{{ $message }}</p>
                @enderror
            </div>
        </section>

        {{-- ========== 5. PERNYATAAN & TOMBOL AKSI ========== --}}
        <section class="pt-6 border-t border-slate-200 space-y-5">
            <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" required class="w-4 h-4 rounded border-slate-300 accent-[#0d5c9f] focus:ring-[#0d5c9f] mt-0.5 shrink-0">
                <span class="text-xs text-slate-700 leading-relaxed">
                    Saya telah memeriksa ketersediaan jadwal serta menyetujui ketentuan tanggung jawab peminjaman fasilitas Kelurahan Poris Jaya. <span class="text-rose-600 font-bold">*</span>
                </span>
            </label>

            <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-3 pt-2">
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <a href="{{ route('warga.peminjaman.index') }}"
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
                    Kirim Pengajuan
                </button>
            </div>
        </section>
    </form>

</div>

@push('scripts')
<script>
    const jadwalAktifMap = @json($jadwalAktifMap ?? []);
    const draftKey = 'porisjaya_draft_peminjaman';

    function updateFacilityAndAvailability() {
        const selectElem = document.getElementById('barang_inventaris_id');
        const selected = selectElem.options[selectElem.selectedIndex];
        const preview = document.getElementById('previewCard');
        const jumlahInput = document.getElementById('jumlah_pinjam');
        const jumlahHint = document.getElementById('jumlahHint');
        const mulaiVal = document.getElementById('tanggal_mulai').value;
        const selesaiVal = document.getElementById('tanggal_selesai_rencana').value;
        const durasiLabel = document.getElementById('durasiLabel');
        const slotText = document.getElementById('slotAvailabilityText');
        const availabilityBox = document.getElementById('availabilityBox');
        const schedulesList = document.getElementById('previewSchedulesList');

        let validDates = false;
        if (mulaiVal && selesaiVal) {
            const d1 = new Date(mulaiVal);
            const d2 = new Date(selesaiVal);
            const diffDays = Math.ceil((d2 - d1) / (1000 * 60 * 60 * 24)) + 1;
            if (diffDays > 0) {
                durasiLabel.innerText = diffDays + ' Hari';
                validDates = true;
            } else {
                durasiLabel.innerText = 'Tanggal selesai harus sama atau setelah tanggal mulai';
            }
        }

        if (!selected || !selected.value) {
            preview.classList.add('hidden');
            jumlahInput.removeAttribute('max');
            jumlahHint.innerText = 'Jumlah unit tidak boleh melebihi sisa stok yang tersedia.';
            availabilityBox.className = 'p-3.5 rounded-xl bg-white border border-slate-300 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs';
            slotText.className = 'text-[11px] text-slate-500 block';
            slotText.innerText = 'Pilih fasilitas di atas untuk memeriksa sisa unit pada tanggal terpilih.';
            return;
        }

        const barangId = selected.value;
        const stokSistem = parseInt(selected.getAttribute('data-stok') || '0', 10);
        const totalUnit = parseInt(selected.getAttribute('data-total') || '0', 10);
        const kategori = selected.getAttribute('data-kategori') || '-';
        const kondisi = selected.getAttribute('data-kondisi') || '-';
        const lokasi = selected.getAttribute('data-lokasi') || 'Kantor Kelurahan Poris Jaya';

        document.getElementById('previewKategori').innerText = kategori;
        document.getElementById('previewKondisi').innerText = kondisi;
        document.getElementById('previewStok').innerText = stokSistem + ' dari ' + totalUnit + ' Unit';
        document.getElementById('previewLokasi').innerText = lokasi;
        preview.classList.remove('hidden');

        const jadwalBarang = jadwalAktifMap[barangId] || [];
        schedulesList.innerHTML = '';
        if (jadwalBarang.length === 0) {
            const p = document.createElement('p');
            p.className = 'text-slate-600';
            p.textContent = 'Belum ada jadwal peminjaman mendatang pada fasilitas ini.';
            schedulesList.appendChild(p);
        } else {
            jadwalBarang.forEach(function (j) {
                const row = document.createElement('div');
                row.className = 'flex flex-wrap items-center justify-between gap-2 py-1.5 px-2.5 rounded-lg bg-slate-50 border border-slate-200';
                const left = document.createElement('span');
                left.textContent = j.mulai_label + ' – ' + j.selesai_label + ' (' + j.jumlah + ' unit)';
                const right = document.createElement('span');
                right.className = 'font-bold text-slate-700';
                right.textContent = j.status;
                row.appendChild(left);
                row.appendChild(right);
                schedulesList.appendChild(row);
            });
        }

        let bookedInRange = 0;
        if (validDates) {
            jadwalBarang.forEach(function (j) {
                if (j.mulai <= selesaiVal && j.selesai >= mulaiVal) {
                    bookedInRange += j.jumlah;
                }
            });
        }

        const sisaPadaTanggal = Math.max(0, totalUnit - bookedInRange);
        jumlahInput.setAttribute('max', Math.max(1, sisaPadaTanggal));

        if (totalUnit <= 1) {
            jumlahInput.value = '1';
            jumlahInput.readOnly = true;
            jumlahInput.classList.remove('bg-white');
            jumlahInput.classList.add('bg-slate-50', 'cursor-not-allowed');
            jumlahHint.innerText = 'Fasilitas berkapasitas 1 unit (otomatis terisi 1).';
        } else {
            jumlahInput.readOnly = false;
            jumlahInput.classList.remove('bg-slate-50', 'cursor-not-allowed');
            jumlahInput.classList.add('bg-white');
            jumlahHint.innerText = 'Maksimal unit yang dapat diajukan pada jadwal terpilih: ' + sisaPadaTanggal + ' unit.';
        }

        const requested = parseInt(jumlahInput.value || '1', 10);
        if (!validDates) {
            availabilityBox.className = 'p-3.5 rounded-xl bg-white border border-rose-400 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs';
            slotText.className = 'text-[11px] text-rose-700 font-semibold block';
            slotText.innerText = 'Periksa kembali tanggal mulai dan tanggal selesai peminjaman.';
        } else if (sisaPadaTanggal <= 0 || requested > sisaPadaTanggal) {
            availabilityBox.className = 'p-3.5 rounded-xl bg-white border border-rose-400 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs';
            slotText.className = 'text-[11px] text-rose-700 font-semibold block';
            slotText.innerText = 'Pada tanggal terpilih tersisa ' + sisaPadaTanggal + ' dari ' + totalUnit + ' unit (terpakai ' + bookedInRange + ' unit). Sesuaikan tanggal atau jumlah unit.';
        } else {
            availabilityBox.className = 'p-3.5 rounded-xl bg-white border border-slate-300 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs';
            slotText.className = 'text-[11px] text-slate-600 block';
            slotText.innerText = 'Fasilitas tersedia pada tanggal terpilih (' + sisaPadaTanggal + ' dari ' + totalUnit + ' unit dapat dipinjam).';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('form-peminjaman');
        const tujuanEl = document.getElementById('tujuan_peminjaman');
        const suratInput = document.getElementById('surat_permohonan');
        const suratLabel = document.getElementById('label-surat_permohonan');
        const suratMeta = document.getElementById('meta-surat_permohonan');
        const suratIcon = document.getElementById('icon-surat_permohonan');

        function resetSuratDisplay() {
            if (suratLabel) {
                suratLabel.textContent = 'Tidak wajib — unggah jika ada lampiran pendukung';
                suratLabel.classList.add('text-slate-500');
                suratLabel.classList.remove('text-slate-800', 'font-semibold');
            }
            if (suratMeta) {
                suratMeta.innerHTML = 'Ukuran : <span class="font-normal text-slate-500">-</span> <span class="mx-1 text-slate-300">|</span> Tipe : <span class="font-normal text-slate-500">-</span> <span class="mx-1 text-slate-300">|</span> <span class="font-normal text-slate-500">Maks. 3 MB (PDF, JPG, PNG)</span>';
            }
        }

        suratInput?.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const file = this.files[0];
                const sizeText = file.size >= 1024 * 1024
                    ? (file.size / 1024 / 1024).toFixed(2) + ' MB'
                    : Math.max(1, Math.round(file.size / 1024)) + ' KB';
                const ext = (file.name.split('.').pop() || '-').toUpperCase();

                if (suratLabel) {
                    suratLabel.textContent = file.name;
                    suratLabel.classList.remove('text-slate-500');
                    suratLabel.classList.add('text-slate-800', 'font-semibold');
                }
                if (suratMeta) {
                    suratMeta.innerHTML = 'Ukuran : <span class="text-slate-800">' + sizeText + '</span> <span class="mx-1 text-slate-300">|</span> Tipe : <span class="text-slate-800">' + ext + '</span> <span class="mx-1 text-slate-300">|</span> <span class="font-normal text-slate-500">Maks. 3 MB</span>';
                }
            } else {
                resetSuratDisplay();
            }
        });

        if (tujuanEl && tujuanEl.value.trim() === '') {
            try {
                const saved = localStorage.getItem(draftKey);
                if (saved) tujuanEl.value = saved;
            } catch (e) {}
        }

        tujuanEl?.addEventListener('input', function () {
            try { localStorage.setItem(draftKey, this.value); } catch (e) {}
        });

        document.getElementById('btn-reset-form')?.addEventListener('click', function () {
            form?.reset();
            if (tujuanEl) tujuanEl.value = '';
            try { localStorage.removeItem(draftKey); } catch (e) {}
            resetSuratDisplay();
            updateFacilityAndAvailability();
        });

        function clearDraft() {
            try { localStorage.removeItem(draftKey); } catch (e) {}
        }

        form?.addEventListener('submit', clearDraft);
        form?.addEventListener('kelurahan:confirmed-submit', clearDraft);

        updateFacilityAndAvailability();
    });
</script>
@endpush
@endsection
